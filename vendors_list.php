<?php
require 'db.php';
include 'header.php';

// Vendors fetch karna
$stmt = $pdo->query("SELECT * FROM vendors ORDER BY created_at DESC");
$vendors = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 class="mb-4 text-center">Our Vendors</h2>

<div class="row">
<?php if (count($vendors) > 0): ?>
    <?php foreach ($vendors as $v): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="uploads/<?= htmlspecialchars($v['image_path']) ?>" class="card-img-top" alt="<?= htmlspecialchars($v['name']) ?>" style="height: 200px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($v['name']) ?></h5>
                    <p class="card-text text-muted"><?= htmlspecialchars($v['category']) ?></p>
                    <p class="small"><?= htmlspecialchars(mb_strimwidth($v['description'], 0, 80, "...")) ?></p>
                    <a href="vendor.php?id=<?= $v['id'] ?>" class="btn btn-primary w-100">View Vendor</a>
                </div>
                <div class="card-footer text-muted small">
                    📍 <?= htmlspecialchars($v['location']) ?> <br>
                    Visits: <?= (int)$v['visits'] ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="col-12 text-center">
        <p>No vendors found!</p>
    </div>
<?php endif; ?>
</div>

<?php include 'footer.php'; ?>
