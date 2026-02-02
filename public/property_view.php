<?php
$page_title = "Property Details";
require_once __DIR__ . "/../includes/header.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/db.php";

require_login();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM properties WHERE id=? LIMIT 1");
$stmt->execute([$id]);
$r = $stmt->fetch();
if (!$r) { echo "Not found"; exit; }
?>
<div class="card">
  <a href="javascript:history.back()" class="btn btn-outline">← Back</a>
  <h2><?= e($r['title']) ?></h2>

  <?php if (!empty($r['image'])): ?>
    <img src="../uploads/<?= e($r['image']) ?>" style="max-width:100%; border-radius:14px; border:1px solid #e5e7eb;">
    <br><br>
  <?php endif; ?>

  <p><b>Location:</b> <?= e($r['location']) ?></p>
  <p><b>Price:</b> <?= e($r['price']) ?></p>
  <p><b>House Type:</b> <?= e($r['house_type']) ?></p>
  <p><b>Description:</b><br><?= nl2br(e($r['description'])) ?></p>
  <p><b>Contact:</b>
    <a href="tel:<?= e($r['contact_phone']) ?>"><?= e($r['contact_phone']) ?></a>
  </p>
</div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
