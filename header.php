<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SmartBazar</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.navbar-brand {
    font-weight: bold;
    font-size: 1.6rem;
}
.nav-link {
    font-size: 1.05rem;
}
.navbar-greeting {
    color: #fff;
    font-weight: 500;
    margin-right: 15px;
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="index.php">SmartBazar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="vendors_list.php">Vendors</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>

        <?php if (!empty($_SESSION['role'])): ?>
            <span class="navbar-greeting">👋 Hello, <?= htmlspecialchars($_SESSION['name'] ?? 'User') ?></span>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <li class="nav-item"><a class="nav-link" href="admin_dashboard.php">Dashboard</a></li>
            <?php elseif ($_SESSION['role'] === 'vendor'): ?>
                <li class="nav-item"><a class="nav-link" href="vendor_dashboard.php">Dashboard</a></li>
            <?php elseif ($_SESSION['role'] === 'customer'): ?>
                <li class="nav-item"><a class="nav-link" href="customer_dashboard.php">Dashboard</a></li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="btn btn-outline-light btn-sm ms-2" href="logout.php">Logout</a>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a class="btn btn-outline-light btn-sm ms-2" href="login.php">Login</a>
            </li>
            <li class="nav-item">
                <a class="btn btn-warning btn-sm ms-2" href="register.php">Register</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<div class="container my-4">
