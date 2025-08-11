<?php
if (session_status() === PHP_SESSION_NONE) session_start();

require 'config.php';
require 'email_helper.php';

// Only admin can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = '';

// Approve vendor via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve']) && is_numeric($_POST['approve'])) {
    $vendor_id = intval($_POST['approve']);
    $stmt = $pdo->prepare("
        SELECT u.email, v.name 
        FROM vendors v
        JOIN users u ON v.user_id = u.id
        WHERE v.id = ? AND v.status = 'pending'
    ");
    $stmt->execute([$vendor_id]);
    $vendorData = $stmt->fetch();

    if ($vendorData) {
        // Update status to approved
        $pdo->prepare("UPDATE vendors SET status = 'approved' WHERE id = ?")->execute([$vendor_id]);

        // Send email notification
        $emailBody = "
            <h2>Hello {$vendorData['name']},</h2>
            <p>Congratulations! Your vendor account has been approved.</p>
            <p>You can now log in and start listing your products on Smart Bazar.</p>
            <br><p>Regards,<br>Smart Bazar Team</p>
        ";
        $altBody = "Hello {$vendorData['name']},\nYour vendor account has been approved.\nYou can now log in and start listing your products on Smart Bazar.\nRegards,\nSmart Bazar Team";

        $emailResult = sendEmail(
            $vendorData['email'],
            $vendorData['name'],
            'Vendor Approval - Smart Bazar',
            $emailBody,
            $altBody
        );

        if ($emailResult['success']) {
            $message = "Vendor approved successfully and notification email sent.";
        } else {
            $message = "Vendor approved, but email failed: " . $emailResult['error'];
        }
    } else {
        $message = "Invalid or already approved vendor.";
}
}

// Fetch Data
$pendingVendors = $pdo->query("
    SELECT v.id, v.name, v.category, u.email 
    FROM vendors v
    JOIN users u ON v.user_id = u.id
    WHERE v.status = 'pending'
")->fetchAll();

$approvedVendors = $pdo->query("
    SELECT v.id, v.name, v.category, v.location, v.visits, u.email 
    FROM vendors v
    JOIN users u ON v.user_id = u.id
    WHERE v.status = 'approved'
")->fetchAll();

$feedbacks = $pdo->query("
    SELECT f.*, v.name AS vendor_name 
    FROM feedback f 
    JOIN vendors v ON f.vendor_id = v.id 
    ORDER BY f.created_at DESC
")->fetchAll();
$feedback_count = $pdo->query("SELECT COUNT(*) FROM feedback")->fetchColumn();

$visits = $pdo->query("SELECT * FROM visits ORDER BY count DESC")->fetchAll();
$total_visits = $pdo->query("SELECT SUM(count) FROM visits")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 2rem 0;
            color: #333;
        }
        .dashboard-card {
            max-width: 1200px;
            margin: 0 auto;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
            border-radius: 15px;
            background: white;
            padding: 2rem;
        }
        .table {
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
        }
        .table thead {
            background: #2c3e50;
            color: #fff;
        }
        .table th, .table td {
            vertical-align: middle;
            padding: 1rem;
        }
        .alert {
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .card-stats {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 10px;
            background: linear-gradient(145deg, #ffffff, #f1f3f5);
            border: none;
        }
        .card-stats:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }
        .card-stats h5 {
            color: #495057;
            font-weight: 600;
        }
        .card-stats h2 {
            color: #2c3e50;
            font-weight: bold;
        }
        .btn {
            border-radius: 8px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .btn:hover {
            transform: scale(1.05);
        }
        .btn-sm i {
            margin-right: 6px;
        }
        .section-title {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }
        .section-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background: #2c3e50;
        }
        hr {
            border: 0;
            height: 1px;
            background: linear-gradient(to right, transparent, #ced4da, transparent);
            margin: 2rem 0;
        }
        @media (max-width: 768px) {
            .dashboard-card {
                padding: 1.5rem;
            }
            .table th, .table td {
                font-size: 0.9rem;
                padding: 0.75rem;
            }
            .card-stats h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card dashboard-card">
            <h1 class="text-center mb-4">Welcome, Admin</h1>
            <div class="text-center mb-4">
                <a href="logout.php" class="btn btn-danger"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
            </div>

            <?php if ($message || (isset($_GET['msg']) && $_GET['msg'] == 'approved')): ?>
            <div class="alert alert-<?= $message && strpos($message, 'failed') !== false ? 'danger' : 'success' ?> text-center">
                <?= htmlspecialchars($message ?: 'Vendor Approved Successfully! Email Sent.') ?>
            </div>
            <?php endif; ?>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <div class="card card-stats p-3">
                        <h5><i class="fas fa-comment me-2"></i>Total Feedback</h5>
                        <h2><?= htmlspecialchars($feedback_count) ?></h2>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card card-stats p-3">
                        <h5><i class="fas fa-eye me-2"></i>Total Visits</h5>
                        <h2><?= htmlspecialchars($total_visits) ?></h2>
                    </div>
                </div>
            </div>

            <!-- Pending Vendors -->
            <h2 class="section-title">Pending Vendor Requests</h2>
            <?php if ($pendingVendors): ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingVendors as $pv): ?>
                        <tr>
                            <td><?= htmlspecialchars($pv['name']) ?></td>
                            <td><?= htmlspecialchars($pv['category']) ?></td>
                            <td><?= htmlspecialchars($pv['email']) ?></td>
                            <td>
                                <a href="view_vendor.php?id=<?= $pv['id'] ?>" class="btn btn-info btn-sm"><i class="fas fa-eye"></i>View</a>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="approve" value="<?= $pv['id'] ?>">
                                    <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-check"></i>Approve</button>
                                </form>
                                <a href="javascript:void(0);" onclick="if(confirm('Are you sure you want to delete this vendor?')) window.location='delete_vendor.php?id=<?= $pv['id'] ?>';" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i>Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <p class="text-center text-muted">No pending vendor requests.</p>
            <?php endif; ?>

            <hr>

            <!-- Approved Vendors -->
            <h2 class="section-title">Approved Vendors</h2>
            <div class="mb-3">
                <a href="vendor_form.php" class="btn btn-success"><i class="fas fa-plus me-2"></i>Add Vendor</a>
            </div>
            <?php if ($approvedVendors): ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Location</th>
                            <th>Visits</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($approvedVendors as $v): ?>
                        <tr>
                            <td><?= htmlspecialchars($v['name']) ?></td>
                            <td><?= htmlspecialchars($v['category']) ?></td>
                            <td><?= htmlspecialchars($v['location']) ?></td>
                            <td><?= htmlspecialchars($v['visits']) ?></td>
                            <td><?= htmlspecialchars($v['email']) ?></td>
                            <td>
                                <a href="view_vendor.php?id=<?= $v['id'] ?>" class="btn btn-info btn-sm"><i class="fas fa-eye"></i>View</a>
                                <a href="vendor_form.php?id=<?= $v['id'] ?>" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i>Edit</a>
                                <a href="javascript:void(0);" onclick="if(confirm('Are you sure you want to delete this vendor?')) window.location='delete_vendor.php?id=<?= $v['id'] ?>';" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i>Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <p class="text-center text-muted">No approved vendors yet.</p>
            <?php endif; ?>

            <hr>

            <!-- Feedback -->
            <h2 class="section-title">Feedback</h2>
            <?php if ($feedbacks): ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Vendor</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Message</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($feedbacks as $f): ?>
                        <tr>
                            <td><?= htmlspecialchars($f['vendor_name']) ?></td>
                            <td><?= htmlspecialchars($f['name']) ?></td>
                            <td><?= htmlspecialchars($f['email']) ?></td>
                            <td><?= nl2br(htmlspecialchars($f['message'])) ?></td>
                            <td><?= htmlspecialchars($f['created_at']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <p class="text-center text-muted">No feedback available.</p>
            <?php endif; ?>

            <hr>

            <!-- Visitor Stats -->
            <h2 class="section-title">Visitor Stats</h2>
            <?php if ($visits): ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Page</th>
                            <th>Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($visits as $vs): ?>
                        <tr>
                            <td><?= htmlspecialchars($vs['page']) ?></td>
                            <td><?= htmlspecialchars($vs['count']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <p class="text-center text-muted">No visitor stats available.</p>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>