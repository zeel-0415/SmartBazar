<?php
require 'db.php';
session_start();

// Only admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Approve vendor if requested
if (isset($_GET['approve']) && is_numeric($_GET['approve'])) {
    $vendor_id = intval($_GET['approve']);
    $stmt = $pdo->prepare("UPDATE vendors SET status = 'approved' WHERE id = ?");
    $stmt->execute([$vendor_id]);
    header("Location: admin_dashboard.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT v.*, u.email AS user_email 
                       FROM vendors v 
                       JOIN users u ON v.user_id = u.id 
                       WHERE v.id = ?");
$stmt->execute([$id]);
$vendor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$vendor) {
    echo "Vendor not found.";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Vendor Details</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h2>Vendor Details</h2>
    <table class="table table-bordered">
        <tr><th>Name</th><td><?= htmlspecialchars($vendor['name']) ?></td></tr>
        <tr><th>Category</th><td><?= htmlspecialchars($vendor['category']) ?></td></tr>
        <tr><th>Description</th><td><?= nl2br(htmlspecialchars($vendor['description'])) ?></td></tr>
        <tr><th>Location</th><td><?= htmlspecialchars($vendor['location']) ?></td></tr>
        <tr><th>Phone</th><td><?= htmlspecialchars($vendor['phone']) ?></td></tr>
        <tr><th>UPI ID</th><td><?= htmlspecialchars($vendor['upi_id']) ?></td></tr>
        <tr><th>Email</th><td><?= htmlspecialchars($vendor['user_email']) ?></td></tr>
        <tr><th>Image</th>
            <td>
                <?php if (!empty($vendor['image_path'])): ?>
                    <img src="uploads/<?= htmlspecialchars($vendor['image_path']) ?>" width="200">
                <?php else: ?>
                    No image uploaded
                <?php endif; ?>
            </td>
        </tr>
        <tr><th>Status</th><td><?= htmlspecialchars($vendor['status']) ?></td></tr>
        <tr><th>Created At</th><td><?= $vendor['created_at'] ?></td></tr>
    </table>

    <a href="admin_dashboard.php" class="btn btn-secondary">Back</a>

    <?php if ($vendor['status'] === 'pending'): ?>
        <a href="view_vendor.php?approve=<?= $vendor['id'] ?>" class="btn btn-success">Approve</a>
    <?php endif; ?>
</body>
</html>
