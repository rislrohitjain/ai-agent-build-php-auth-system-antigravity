<?php
session_start();
require_once 'db.php'; // Triggers PDO connection and monitoring config

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        try {
            // @security: Prepared statements against SQL Injection
            $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE username = ?');
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            // @security: Secure password verification
            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $username;
                header("Location: profile.php");
                exit;
            } else {
                $error = 'Invalid username or password.';
                error_log("Failed login attempt for username: $username");
            }
        } catch (Exception $e) {
            error_log("Login Exception: " . $e->getMessage());
            $error = 'An internal system error occurred.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PHP Auth System</title>
    <!-- @designer: Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .login-card { width: 100%; max-width: 400px; padding: 2.5rem; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); background: white; }
        .btn-primary { background-color: #0d6efd; border: none; padding: 0.6rem; font-weight: 500; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-dark">Welcome Back</h3>
        <p class="text-muted small">Sign in to access your profile</p>
    </div>
    
    <?php if ($error): ?>
        <div class="alert alert-danger py-2" role="alert">
            <!-- @security: Prevent XSS by escaping output -->
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="login.php">
        <div class="mb-3">
            <label for="username" class="form-label text-secondary fw-semibold">Username</label>
            <input type="text" class="form-control" id="username" name="username" required autofocus>
        </div>
        <div class="mb-4">
            <label for="password" class="form-label text-secondary fw-semibold">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100 rounded-3">Sign In</button>
    </form>
</div>

</body>
</html>
