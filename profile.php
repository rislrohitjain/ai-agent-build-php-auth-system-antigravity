<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$isAdmin = ($user_id == 1); 

// Handle Profile Picture Upload
$upload_msg = '';
$upload_err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_pic'])) {
    $file = $_FILES['profile_pic'];
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $max_size = 2 * 1024 * 1024;
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $upload_err = "Upload failed with error code " . $file['error'];
    } elseif (!in_array($file['type'], $allowed_types)) {
        $upload_err = "Invalid file type. Only JPG, PNG, WEBP, and GIF are allowed.";
    } elseif ($file['size'] > $max_size) {
        $upload_err = "File is too large. Maximum size is 2MB.";
    } elseif (!getimagesize($file['tmp_name'])) {
        $upload_err = "File content is not a valid image.";
    } else {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $new_filename = 'user_' . $user_id . '_' . time() . '.' . $ext;
        $upload_dir = __DIR__ . '/uploads/';
        $upload_path = $upload_dir . $new_filename;
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        
        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
            // Windows IIS ACL workaround
            exec('icacls "' . realpath($upload_path) . '" /reset /q');
            
            $stmt = $pdo->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
            if ($stmt->execute([$new_filename, $user_id])) {
                $upload_msg = "Profile picture updated successfully!";
            } else {
                $upload_err = "Database update failed.";
            }
        } else {
            $upload_err = "Failed to save file to server.";
        }
    }
}

// Fetch fresh user data
$stmt = $pdo->prepare("SELECT username, profile_pic FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$username = $user['username'];
$profile_pic = $user['profile_pic'] ?? 'default.svg';

$pic_url = 'uploads/' . htmlspecialchars($profile_pic);
if (empty($profile_pic) || $profile_pic === 'default.svg' || !file_exists(__DIR__ . '/uploads/' . $profile_pic)) {
    $pic_url = 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="150" height="150" viewBox="0 0 150 150"><rect width="150" height="150" fill="#e9ecef"/><circle cx="75" cy="60" r="30" fill="#adb5bd"/><path d="M 25 150 Q 75 90 125 150 Z" fill="#adb5bd"/></svg>');
}

$_SESSION['username'] = $username;

// === NEW: Admin Dashboard Metrics ===
$total_users = 0;
$today_users = 0;
$chart_labels = [];
$chart_data = [];

if ($isAdmin) {
    try {
        $total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $today_users = $pdo->query("SELECT COUNT(*) FROM users WHERE DATE(created_at) = CURDATE()")->fetchColumn();
        
        $stmtMetrics = $pdo->query("SELECT DATE(created_at) as reg_date, COUNT(*) as cnt FROM users GROUP BY DATE(created_at) ORDER BY reg_date ASC LIMIT 7");
        while ($row = $stmtMetrics->fetch(PDO::FETCH_ASSOC)) {
            $chart_labels[] = $row['reg_date'];
            $chart_data[] = $row['cnt'];
        }
    } catch(PDOException $e) {}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - PHP Auth System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Chart.js for graphical presentation -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .gold-badge { background: linear-gradient(135deg, #ffd700, #ffb300); color: #4a3f00 !important; border: 1px solid #d39e00; box-shadow: 0 2px 4px rgba(255,215,0,0.3); font-weight: bold; }
        .admin-panel { border-left: 4px solid #ffc107; background: #fffdf5; }
        .profile-img { width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 3px solid #dee2e6; padding: 3px; background: white; }
        .stat-card { transition: transform 0.2s ease, box-shadow 0.2s ease; cursor: pointer; text-decoration: none; color: inherit; }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="profile.php">AuthSystem</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" href="profile.php"><i class="bi bi-house-door-fill me-1"></i> Dashboard</a>
                </li>
                <?php if ($isAdmin): ?>
                <li class="nav-item">
                    <a class="nav-link" href="admin_users.php"><i class="bi bi-people-fill me-1"></i> Manage Users</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-gear-fill me-1"></i> Admin Tools
                    </a>
                    <ul class="dropdown-menu shadow-sm">
                        <li><a class="dropdown-item" href="export_users.php"><i class="bi bi-file-earmark-excel-fill text-success me-2"></i> Export Users</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-shield-lock-fill text-primary me-2"></i> Audit Logs</a></li>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center mt-2 mt-lg-0">
                <span class="text-light me-3"><i class="bi bi-person-circle me-1"></i> <?php echo htmlspecialchars($username); ?></span>
                <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right me-1"></i> Log Out</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row layout-row">
        <div class="col-lg-9 mx-auto">
        
            <?php if ($upload_msg): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <?php echo htmlspecialchars($upload_msg); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($upload_err): ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <?php echo htmlspecialchars($upload_err); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Identity Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4 d-flex align-items-center">
                    <div class="me-4 text-center">
                        <img src="<?php echo $pic_url; ?>" alt="Profile Picture" class="profile-img mb-2 shadow-sm">
                    </div>
                    <div class="flex-grow-1">
                        <h2 class="card-title d-flex align-items-center mb-0 text-dark">
                            <?php echo htmlspecialchars($username); ?>
                            <?php if ($isAdmin): ?>
                                <span class="badge gold-badge ms-3 py-2 px-3 align-middle" style="font-size: 0.5em; letter-spacing: 0.5px;">
                                    &#9733; GOLD ADMIN
                                </span>
                            <?php endif; ?>
                        </h2>
                        <p class="text-muted mt-2 mb-3">Internal User ID: <?php echo htmlspecialchars($user_id); ?></p>
                        <form action="profile.php" method="POST" enctype="multipart/form-data" class="d-flex align-items-center">
                            <input type="file" name="profile_pic" class="form-control form-control-sm me-2 w-auto" accept="image/jpeg, image/png, image/webp, image/gif" required>
                            <button type="submit" class="btn btn-secondary btn-sm">Upload New Picture</button>
                        </form>
                    </div>
                </div>
            </div>

            <?php if ($isAdmin): ?>
                <!-- Executive Analytics Dashboard -->
                <div class="card shadow-sm border-0 admin-panel mt-4">
                    <div class="card-body p-4">
                        <h4 class="text-warning text-dark fw-bold border-bottom pb-2 mb-4 d-flex align-items-center">
                            <span class="fs-3 me-2">&#9881;</span> Administrator Analytics Dashboard
                        </h4>
                        
                        <!-- Metric Cards -->
                        <div class="row mb-4">
                            <!-- Clickable Card redirecting to admin_users -->
                            <div class="col-md-6 mb-3 mb-md-0">
                                <a href="admin_users.php" class="card text-center text-white bg-primary stat-card shadow-sm h-100 border-0">
                                    <div class="card-body py-4">
                                        <h6 class="text-white-50 text-uppercase fw-bold mb-2">Total Registered Users</h6>
                                        <h1 class="display-4 fw-bold mb-0"><?= $total_users ?></h1>
                                        <div class="mt-2 text-white-50 small">Click to Manage Credentials &rarr;</div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6">
                                <div class="card text-center text-dark bg-warning shadow-sm h-100 border-0" style="cursor:default;">
                                    <div class="card-body py-4">
                                        <h6 class="text-dark-50 text-uppercase fw-bold mb-2" style="opacity:0.7">New Users Today</h6>
                                        <h1 class="display-4 fw-bold mb-0 text-dark"><?= $today_users ?></h1>
                                        <div class="mt-2 small text-dark" style="opacity:0.7">Registrations in last 24h</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Graphical Presentation -->
                        <div class="card shadow-none border rounded">
                            <div class="card-header bg-light fw-bold text-secondary text-uppercase py-3">
                                Registration Velocity (Past 7 Days Data)
                            </div>
                            <div class="card-body p-4">
                                <canvas id="registrationChart" height="100"></canvas>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Initialize Chart.js -->
                <script>
                    const ctx = document.getElementById('registrationChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: <?php echo json_encode($chart_labels); ?>,
                            datasets: [{
                                label: 'New User Accounts',
                                data: <?php echo json_encode($chart_data); ?>,
                                borderColor: '#0d6efd',
                                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.3,
                                pointBackgroundColor: '#ffc107',
                                pointRadius: 5
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: { display: false }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: { stepSize: 1 }
                                }
                            }
                        }
                    });
                </script>

            <?php else: ?>
                <!-- Normal User Content -->
                <div class="card shadow-sm border-0 mt-4">
                    <div class="card-body p-4 text-center text-muted">
                        <p class="mb-0">You have standard user privileges. Admin tools are hidden.</p>
                    </div>
                </div>
            <?php endif; ?>
            
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
