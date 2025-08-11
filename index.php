<?php
require 'db.php';

// Recent Vendors
$stmt = $pdo->query("SELECT * FROM vendors ORDER BY created_at DESC LIMIT 4");
$recent_vendors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Popular Vendors
$stmt2 = $pdo->query("SELECT * FROM vendors ORDER BY visits DESC LIMIT 4");
$popular_vendors = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>

<?php include 'header.php'; ?>

<style>
.hero {
    position: relative;
    background: url('images/market-bg.jpg') center/cover no-repeat;
    min-height: 350px;
}
.hero::before {
    content: "";
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
}
.hero-content {
    position: relative;
    z-index: 2;
}
.vendor-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.vendor-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}
.vendor-card img {
    height: 180px;
    object-fit: cover;
}
.section-title {
    border-left: 4px solid #0d6efd;
    padding-left: 10px;
    margin-bottom: 20px;
}
.search-box {
    border-radius: 30px;
    padding: 10px 20px;
}
</style>

<!-- Hero Section -->
<section class="hero d-flex align-items-center text-center text-white">
  <div class="container hero-content animate__animated animate__fadeInDown">
    <h1 class="display-4 fw-bold">Connect with Local Vendors</h1>
    <p class="lead">Promoting cashless transactions for Mira Bhayandar</p>
    <form class="d-flex justify-content-center mt-3" action="vendors.php" method="get">
      <input type="text" name="search" class="form-control w-50 search-box" placeholder="🔍 Search vendors...">
      <button class="btn btn-warning ms-2 px-4">Search</button>
    </form>
  </div>
</section>

<!-- Recently Added Vendors -->
<section class="container my-5">
  <h2 class="section-title">🆕 Recently Added Vendors</h2>
  <div class="row">
    <?php foreach($recent_vendors as $v): ?>
    <div class="col-md-3">
      <div class="card mb-3 vendor-card">
        <img src="uploads/<?= htmlspecialchars($v['image_path']) ?>" class="card-img-top" alt="<?= htmlspecialchars($v['name']) ?>">
        <div class="card-body">
          <h5 class="card-title"><?= htmlspecialchars($v['name']) ?></h5>
          <p class="text-muted"><?= htmlspecialchars($v['category']) ?></p>
          <a href="vendor.php?id=<?= $v['id'] ?>" class="btn btn-outline-primary btn-sm">View Profile</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Popular Vendors -->
<section class="container my-5">
  <h2 class="section-title">🔥 Popular Vendors</h2>
  <div class="row">
    <?php foreach($popular_vendors as $v): ?>
    <div class="col-md-3">
      <div class="card mb-3 vendor-card">
        <img src="uploads/<?= htmlspecialchars($v['image_path']) ?>" class="card-img-top" alt="<?= htmlspecialchars($v['name']) ?>">
        <div class="card-body">
          <h5 class="card-title"><?= htmlspecialchars($v['name']) ?></h5>
          <p class="text-muted"><?= htmlspecialchars($v['category']) ?></p>
          <a href="vendor.php?id=<?= $v['id'] ?>" class="btn btn-outline-primary btn-sm">View Profile</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include 'footer.php'; ?>
