<?php
$page_title = "Viewer Dashboard";
require_once __DIR__ . "/../includes/header.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/db.php";

require_role('viewer');

$stmt = $pdo->prepare("SELECT id, title, location, price, house_type, image, created_at FROM properties ORDER BY created_at DESC LIMIT 8");
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<div class="card">
  <h2>Viewer Dashboard</h2>
  <p>Welcome, <b><?= e($_SESSION['user']['username']) ?></b></p>

  <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:14px;">
    <a class="btn" href="search.php">Search Properties (Live)</a>
  </div>

  <h3>Latest Properties</h3>
  <?php if (!$rows): ?>
    <p class="muted">No properties found yet.</p>
  <?php else: ?>
    <table>
      <tr>
        <th>Image</th><th>Title</th><th>Location</th><th>Price</th><th>Type</th><th>View</th>
      </tr>
      <?php foreach ($rows as $r): ?>
      <tr>
        <td>
          <?php if (!empty($r['image'])): ?>
            <img class="thumb" src="../uploads/<?= e($r['image']) ?>">
          <?php else: ?>No Image<?php endif; ?>
        </td>
        <td><?= e($r['title']) ?></td>
        <td><?= e($r['location']) ?></td>
        <td><?= e($r['price']) ?></td>
        <td><?= e($r['house_type']) ?></td>
        <td><a class="btn btn-outline" href="property_view.php?id=<?= (int)$r['id'] ?>">Open</a></td>
      </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
