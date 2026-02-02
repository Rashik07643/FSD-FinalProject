<?php
$page_title = "Admin Dashboard";
require_once __DIR__ . "/../includes/header.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/db.php";

require_role('admin');

$stmt = $pdo->prepare("SELECT * FROM properties ORDER BY created_at DESC");
$stmt->execute();
$rows = $stmt->fetchAll();
?>
<div class="card">
  <h2>Admin Dashboard</h2>
  <a class="btn" href="add.php">+ Add Property</a>

  <?php if (!$rows): ?>
    <p class="muted" style="margin-top:12px;">No properties yet.</p>
  <?php else: ?>
    <table>
      <tr>
        <th>Image</th><th>Title</th><th>Location</th><th>Price</th><th>House Type</th><th>Actions</th>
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
        <td style="white-space:nowrap;">
          <a class="btn btn-outline" href="edit.php?id=<?= (int)$r['id'] ?>">Edit</a>
          <form method="post" action="delete.php" style="display:inline;">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <form method="post" action="delete.php" style="display:inline;">
              <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
              <button class="btn btn-danger" type="submit"
                      onclick="return confirm('Delete this property?')">
                Delete
              </button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
