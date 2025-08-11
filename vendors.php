<?php
require 'db.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$location = isset($_GET['location']) ? trim($_GET['location']) : '';

$query = "SELECT * FROM vendors WHERE 1=1";
$params = [];

if ($search) {
    $query .= " AND name LIKE ?";
    $params[] = "%$search%";
}
if ($category) {
    $query .= " AND category = ?";
    $params[] = $category;
}
if ($location) {
    $query .= " AND location = ?";
    $params[] = $location;
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$vendors = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch unique categories & locations
$catStmt = $pdo->query("SELECT DISTINCT category FROM vendors");
$categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);

$locStmt = $pdo->query("SELECT DISTINCT location FROM vendors");
$locations = $locStmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Vendors</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
</head>
<body>
<?php include 'header.php'; ?>

<div class="container my-5">
  <h1>All Vendors</h1>
  <form method="get" class="row mb-4">
    <div class="col-md-3">
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control" placeholder="Search...">
    </div>
    <div class="col-md-3">
      <select name="category" class="form-control">
        <option value="">All Categories</option>
        <?php foreach($categories as $c): ?>
        <option value="<?= htmlspecialchars($c) ?>" <?= ($category==$c)?'selected':'' ?>><?= htmlspecialchars($c) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <select name="location" class="form-control">
        <option value="">All Locations</option>
        <?php foreach($locations as $l): ?>
        <option value="<?= htmlspecialchars($l) ?>" <?= ($location==$l)?'selected':'' ?>><?= htmlspecialchars($l) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <button class="btn btn-primary w-100">Filter</button>
    </div>
  </form>

  <div class="row">
    <?php if($vendors): ?>
    <?php foreach($vendors as $v): ?>
    <div class="col-md-3 animate__animated animate__fadeInUp">
      <div class="card mb-3">
        <img src="uploads/<?= htmlspecialchars($v['image_path']) ?>" class="card-img-top" alt="">
        <div class="card-body">
          <h5><?= htmlspecialchars($v['name']) ?></h5>
          <p><?= htmlspecialchars($v['category']) ?> - <?= htmlspecialchars($v['location']) ?></p>
          <a href="vendor.php?id=<?= $v['id'] ?>" class="btn btn-primary">View</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php else: ?>
    <p>No vendors found.</p>
    <?php endif; ?>
  </div>
</div>

<?php include 'footer.php'; ?>
<script src="js/app.js"></script>
</body>
</html>
