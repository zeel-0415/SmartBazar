<?php
session_start();

// Fixed admin credentials (can be moved to DB in future)
$admin_email = "admin@gmail.com";
// For production, use: password_hash('admin123', PASSWORD_DEFAULT)
$admin_password = "admin123";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Verify credentials
    if ($username === $admin_email && $password === $admin_password) {
        $_SESSION['admin'] = true; 
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: linear-gradient(135deg, #74ABE2, #5563DE);
        font-family: 'Segoe UI', sans-serif;
    }
    .login-card {
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        padding: 2rem;
    }
    .form-control {
        border-radius: 10px;
    }
    .btn-primary {
        border-radius: 10px;
        background: #5563DE;
        border: none;
    }
    .btn-primary:hover {
        background: #4051c4;
    }
</style>
</head>
<body>
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="col-md-4">
        <div class="login-card">
            <h3 class="text-center mb-4">🔐 Admin Login</h3>
            <?php if($error): ?>
                <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form method="post" autocomplete="off">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="username" class="form-control" placeholder="Enter admin email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>
                <button class="btn btn-primary w-100 py-2">Login</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
