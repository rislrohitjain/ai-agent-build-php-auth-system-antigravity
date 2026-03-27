<?php
session_start();
require_once 'db.php';

// Security check: Only User ID 1 (Admin) can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 1) {
    header("Location: profile.php");
    exit;
}

$msg = '';
$err = '';

// Handle Secure CRUD Operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    // Add New User
    if ($action === 'add') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($username && $password) {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            try {
                $stmt = $pdo->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
                $stmt->execute([$username, $hash]);
                $msg = "User '$username' added successfully.";
            } catch (Exception $e) {
                $err = "Could not add user. Username may already exist.";
            }
        } else {
            $err = "Username and password required.";
        }
    
    // Edit User Credentials
    } elseif ($action === 'edit') {
        $id = (int)($_POST['user_id'] ?? 0);
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if ($id && $username) {
            try {
                if ($password) {
                    $hash = password_hash($password, PASSWORD_BCRYPT);
                    $stmt = $pdo->prepare("UPDATE users SET username = ?, password_hash = ? WHERE id = ?");
                    $stmt->execute([$username, $hash, $id]);
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET username = ? WHERE id = ?");
                    $stmt->execute([$username, $id]);
                }
                $msg = "User #$id updated successfully.";
            } catch (Exception $e) {
                $err = "Update failed or duplicated username.";
            }
        }
        
    // Delete User
    } elseif ($action === 'delete') {
        $id = (int)($_POST['user_id'] ?? 0);
        if ($id && $id !== 1) { // Hard constraint preventing deletion of primary admin
            try {
                $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                $stmt->execute([$id]);
                $msg = "User deleted forever.";
            } catch(Exception $e) {
                $err = "Failed to delete user.";
            }
        } else {
            $err = "SECURITY CONSTRAINT: Cannot delete the primary system administrator account (ID 1).";
        }
    }
}

// Fetch all registered users
$stmt = $pdo->query("SELECT id, username, profile_pic, created_at FROM users ORDER BY id ASC");
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Users</title>
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .gold-badge { background: linear-gradient(135deg, #ffd700, #ffb300); color: #4a3f00 !important; border: 1px solid #d39e00; font-weight: bold; }
        .avatar-sm { width: 42px; height: 42px; object-fit: cover; border-radius: 50%; border: 2px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        body { background-color: #f8f9fa; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="profile.php">
            AuthSystem <span class="badge gold-badge ms-2" style="font-size:0.6em; vertical-align: middle;">&#9733; ADMIN</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ps-lg-3">
                <li class="nav-item">
                    <a class="nav-link" href="profile.php"><i class="bi bi-house-door-fill me-1"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="admin_users.php"><i class="bi bi-people-fill me-1"></i> Manage Users</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-gear-fill me-1"></i> Admin Tools
                    </a>
                    <ul class="dropdown-menu shadow-sm">
                        <li><a class="dropdown-item" href="export_users.php"><i class="bi bi-file-earmark-excel-fill text-success me-2"></i> Export Excel Report</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-shield-lock-fill text-primary me-2"></i> Audit Logs</a></li>
                    </ul>
                </li>
            </ul>
            <div class="d-flex align-items-center mt-2 mt-lg-0">
                <a href="logout.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right me-1"></i> Log Out</a>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark m-0"><i class="bi bi-people-fill text-primary me-2"></i> Manage Active Users</h2>
        <div>
            <a href="export_users.php" class="btn btn-warning shadow-sm rounded-pill px-3 me-2 fw-bold" title="Generate Report via SP">
                <i class="bi bi-file-earmark-excel-fill text-dark"></i> Export Excel
            </a>
            <button class="btn btn-primary shadow-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="bi bi-person-plus-fill me-1"></i> Add New User
            </button>
        </div>
    </div>

    <!-- Alert Notifications -->
    <?php if ($msg): ?>
        <div class="alert alert-success shadow-sm alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?= htmlspecialchars($msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if ($err): ?>
        <div class="alert alert-danger shadow-sm alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($err) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow border-0 radius-10">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Identity</th>
                            <th>Role & Account</th>
                            <th>Registered On</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                        <?php 
                            // Parse Avatar path or fallback safely to inline SVG
                            $pic = $u['profile_pic'] ?? 'default.svg';
                            $avatar = 'uploads/' . htmlspecialchars($pic); 
                            if (empty($pic) || $pic === 'default.svg' || !file_exists(__DIR__ . '/uploads/' . $pic)) {
                                $avatar = 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="150" height="150" viewBox="0 0 150 150"><rect width="150" height="150" fill="#e9ecef"/><circle cx="75" cy="60" r="30" fill="#adb5bd"/><path d="M 25 150 Q 75 90 125 150 Z" fill="#adb5bd"/></svg>');
                            }
                        ?>
                        <tr>
                            <td class="ps-4 text-muted">#<?= $u['id'] ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="<?= $avatar ?>" class="avatar-sm me-3" alt="Avatar">
                                    <span class="fw-bold text-dark"><?= htmlspecialchars($u['username']) ?></span>
                                </div>
                            </td>
                            <td>
                                <?php if ($u['id'] == 1): ?>
                                    <span class="badge gold-badge py-2 px-3"><i class="bi bi-star-fill me-1"></i> SuperAdmin</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary py-2 px-3"><i class="bi bi-person me-1"></i> Standard User</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-muted small">
                                <i class="bi bi-clock me-1"></i> <?= htmlspecialchars($u['created_at']) ?>
                            </td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-outline-primary shadow-sm rounded border-0 bg-light me-1" data-bs-toggle="modal" data-bs-target="#editUserModal<?= $u['id'] ?>" title="Edit User">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <?php if ($u['id'] != 1): ?>
                                <form method="POST" action="admin_users.php" class="d-inline" onsubmit="return confirm('WARNING: Are you sure you want to permanently delete user #<?= $u['id'] ?>?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger shadow-sm rounded border-0 bg-light" title="Delete User">
                                        <i class="bi bi-trash3-fill"></i>
                                    </button>
                                </form>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-outline-secondary shadow-sm rounded border-0 bg-light disabled" title="System Admins cannot be deleted">
                                        <i class="bi bi-lock-fill"></i>
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php foreach ($users as $u): ?>
<!-- Interactive Edit Modal -->
<div class="modal fade" id="editUserModal<?= $u['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="admin_users.php" class="modal-content shadow">
            <div class="modal-header bg-primary border-0 text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i> Edit User Card</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                <p class="text-muted small">Modifying credentials for Internal ID: #<?= $u['id'] ?></p>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Username Identifer</label>
                    <input type="text" class="form-control rounded" name="username" value="<?= htmlspecialchars($u['username']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Force New Password</label>
                    <input type="password" class="form-control rounded" name="password" placeholder="(Leave blank to maintain current secure hash)">
                </div>
            </div>
            <div class="modal-footer border-0 bg-white">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4">Update Profile</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>

<!-- Modal For Adding A New User -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="admin_users.php" class="modal-content shadow">
            <div class="modal-header bg-success border-0 text-white">
                <h5 class="modal-title fw-bold"><i class="bi bi-person-plus-fill me-2"></i> Provision New User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-light">
                <input type="hidden" name="action" value="add">
                <p class="text-muted small">Allocate a new record. A standard user role will be dynamically assigned.</p>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">New Username</label>
                    <input type="text" class="form-control rounded" name="username" placeholder="john.doe" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold text-secondary">Temporary Password</label>
                    <input type="password" class="form-control rounded" name="password" placeholder="SuperSecret#123" required>
                </div>
            </div>
            <div class="modal-footer border-0 bg-white">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success rounded-pill px-4">Commit Account</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
