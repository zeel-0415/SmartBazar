<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require 'db.php';

try {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $stmt = $pdo->prepare("SELECT * FROM vendors WHERE id = ? AND status = 'approved'");
    $stmt->execute([$id]);
    $vendor = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$vendor) {
        die("Vendor not found or not approved.");
    }

    // Update visit count
    $pdo->prepare("UPDATE vendors SET visits = visits + 1 WHERE id = ?")->execute([$id]);

    // Get products
    $prodStmt = $pdo->prepare("SELECT * FROM products WHERE vendor_id = ?");
    $prodStmt->execute([$id]);
    $products = $prodStmt->fetchAll(PDO::FETCH_ASSOC);

    // Get feedback
    $fbStmt = $pdo->prepare("SELECT * FROM feedback WHERE vendor_id = ? ORDER BY created_at DESC");
    $fbStmt->execute([$id]);
    $feedbacks = $fbStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    die("An error occurred while fetching vendor details.");
}

// QR Code for UPI
$qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=upi://pay?pa=" . urlencode($vendor['upi_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($vendor['name']) ?> - Smart Bazar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            padding: 2rem 0;
            color: #333;
        }
        .vendor-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .vendor-card {
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
            border-radius: 15px;
            background: white;
            padding: 2rem;
        }
        .vendor-img {
            border-radius: 10px;
            max-height: 300px;
            object-fit: cover;
            width: 100%;
        }
        .qr-img {
            border-radius: 10px;
            max-width: 150px;
            margin: 1rem 0;
        }
        h3, h4 {
            color: #2c3e50;
            font-weight: 600;
            position: relative;
            padding-bottom: 0.5rem;
        }
        h3::after, h4::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background: #2c3e50;
        }
        .vendor-info p {
            color: #495057;
            line-height: 1.6;
        }
        .btn {
            border-radius: 8px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .btn:hover {
            transform: scale(1.05);
        }
        .btn-success {
            background-color: #28a745;
        }
        .btn-success:hover {
            background-color: #218838;
        }
        .btn-primary {
            background-color: #2c3e50;
        }
        .btn-primary:hover {
            background-color: #1a252f;
        }
        .product-card {
            border-radius: 10px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: white;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }
        .product-card img {
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            height: 150px;
            object-fit: cover;
        }
        .product-card .card-body {
            padding: 1rem;
        }
        .feedback-form .form-control, .feedback-form .input-group-text {
            border-radius: 8px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .feedback-form .form-control:focus {
            border-color: #2c3e50;
            box-shadow: 0 0 8px rgba(44, 62, 80, 0.2);
        }
        .feedback-form .input-group-text {
            background: #e9ecef;
            color: #2c3e50;
        }
        .feedback-item {
            border: none;
            border-left: 4px solid #2c3e50;
            border-radius: 8px;
            background: #f8f9fa;
            padding: 1rem;
            margin-bottom: 1rem;
            transition: transform 0.3s ease;
        }
        .feedback-item:hover {
            transform: translateY(-3px);
        }
        .feedback-item strong {
            color: #2c3e50;
        }
        .feedback-item small {
            color: #6c757d;
        }
        .no-content {
            color: #6c757d;
            font-style: italic;
        }
        @media (max-width: 768px) {
            .vendor-card {
                padding: 1.5rem;
            }
            h3 {
                font-size: 1.5rem;
            }
            h4 {
                font-size: 1.2rem;
            }
            .vendor-img {
                max-height: 200px;
            }
            .qr-img {
                max-width: 120px;
            }
            .product-card img {
                height: 120px;
            }
            .product-card .card-body {
                padding: 0.75rem;
            }
            .product-card h5 {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container vendor-container my-5">
    <div class="vendor-card">
        <div class="row">
            <!-- Vendor Info -->
            <div class="col-md-5 vendor-info">
                <img src="Uploads/<?= htmlspecialchars($vendor['image_path'] ?: 'default.jpg') ?>" class="vendor-img mb-3 animate__animated animate__fadeIn" alt="<?= htmlspecialchars($vendor['name']) ?>">
                <h3><?= htmlspecialchars($vendor['name']) ?></h3>
                <p><i class="fas fa-tag me-2"></i><?= htmlspecialchars($vendor['category']) ?> | <i class="fas fa-map-marker-alt me-2"></i><?= htmlspecialchars($vendor['location'] ?: 'Not specified') ?></p>
                <p class="description"><?= nl2br(htmlspecialchars($vendor['description'])) ?></p>
                <img src="<?= $qr_url ?>" alt="UPI QR Code" class="qr-img animate__animated animate__zoomIn">
                <p>
                    <a href="https://wa.me/91<?= htmlspecialchars($vendor['phone']) ?>?text=Hi%20I%20want%20to%20order%20from%20<?= urlencode($vendor['name']) ?>" class="btn btn-success w-100 mb-2"><i class="fab fa-whatsapp me-2"></i>WhatsApp Order</a>
                </p>
                <p>
                    <a href="tel:<?= htmlspecialchars($vendor['phone']) ?>" class="btn btn-primary w-100"><i class="fas fa-phone me-2"></i>Call Vendor</a>
                </p>
            </div>

            <!-- Products and Feedback -->
            <div class="col-md-7">
                <!-- Products -->
                <h4 class="mb-3">Products</h4>
                <div class="row">
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $p): ?>
                        <div class="col-md-4 col-sm-6 mb-3">
                            <div class="card product-card animate__animated animate__fadeIn">
                                <img src="Uploads/<?= htmlspecialchars($p['image_path'] ?: 'default.jpg') ?>" class="card-img-top" alt="<?= htmlspecialchars($p['product_name']) ?>">
                                <div class="card-body">
                                    <h5 class="card-title"><?= htmlspecialchars($p['product_name']) ?></h5>
                                    <p class="card-text">₹<?= htmlspecialchars($p['price']) ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="no-content">No products available for this vendor.</p>
                    <?php endif; ?>
                </div>

                <!-- Feedback Form -->
                <h4 class="mt-4 mb-3">Feedback</h4>
                <form method="post" action="vendor_feedback.php" class="feedback-form">
                    <input type="hidden" name="vendor_id" value="<?= $vendor['id'] ?>">
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <textarea name="message" class="form-control" rows="4" placeholder="Your Feedback" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-paper-plane me-2"></i>Submit Feedback</button>
                </form>

                <!-- Show Feedbacks -->
                <?php if (!empty($feedbacks)): ?>
                    <?php foreach ($feedbacks as $fb): ?>
                    <div class="feedback-item animate__animated animate__fadeInUp">
                        <strong><?= htmlspecialchars($fb['name']) ?></strong>
                        <small class="d-block mb-1"><?= htmlspecialchars($fb['created_at']) ?></small>
                        <p><?= nl2br(htmlspecialchars($fb['message'])) ?></p>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-content mt-3">No feedback available for this vendor.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>