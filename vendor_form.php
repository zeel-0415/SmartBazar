<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require 'config.php';
require 'email_helper.php';

// Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name']);
    $category    = trim($_POST['category']);
    $location    = trim($_POST['location']);
    $address     = trim($_POST['address']);
    $phone       = trim($_POST['phone']);
    $vendorEmail = trim($_POST['vendor_email']);
    $upi_id      = trim($_POST['upi_id']);
    $description = trim($_POST['description']);
    $user_id     = intval($_POST['user_id']);

    // File uploads
    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $documentName = null;
    if (!empty($_FILES['document']['name'])) {
        $documentName = time() . '_' . basename($_FILES['document']['name']);
        move_uploaded_file($_FILES['document']['tmp_name'], $uploadDir . $documentName);
    }

    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
    }

    if (!empty($name) && !empty($category) && $user_id > 0) {
        $stmt = $pdo->prepare("
    INSERT INTO vendors (user_id, name, category, location, status)
    VALUES (?, ?, ?, ?, 'pending')
");
$stmt->execute([$user_id, $name, $category, $location]);

        $vendor_id = $pdo->lastInsertId();

        // Send email to vendor
        sendEmail(
            $vendorEmail,
            $name,
            'Vendor Added - Smart Bazar',
            "<h2>Hello {$name},</h2>
             <p>Your vendor profile has been added successfully and is pending approval.</p>
             <p>We will notify you once it's approved.</p>
             <br><p>Regards,<br>Smart Bazar Team</p>"
        );

        header("Location: admin_dashboard.php?msg=vendor_added");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Vendor</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
<h2>Add Vendor</h2>
<form method="post" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Category</label>
        <input type="text" name="category" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
        <label>Location</label>
        <input type="text" name="location" class="form-control">
    </div>
    <div class="mb-3">
        <label>Address</label>
        <textarea name="address" class="form-control" required></textarea>
    </div>
    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Vendor Email</label>
        <input type="email" name="vendor_email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>UPI ID</label>
        <input type="text" name="upi_id" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Document (PDF/Image)</label>
        <input type="file" name="document" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
    </div>
    <div class="mb-3">
        <label>Shop's Photo</label>
        <input type="file" name="image" class="form-control" accept="image/*" required>
    </div>
    <div class="mb-3">
        <label>User ID</label>
        <input type="number" name="user_id" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Add Vendor</button>
</form>
</body>
</html>
