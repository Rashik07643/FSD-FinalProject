<?php
$page_title = "Edit Property";
require_once __DIR__ . "/../includes/header.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../includes/functions.php";

require_role('admin');

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { die("Invalid ID"); }

$stmt = $pdo->prepare("SELECT * FROM properties WHERE id=? LIMIT 1");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) { die("Not found"); }

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify();

  $title = trim($_POST['title'] ?? "");
  $location = trim($_POST['location'] ?? "");
  $price = trim($_POST['price'] ?? "");
  $house_type = trim($_POST['house_type'] ?? "");
  $desc = trim($_POST['description'] ?? "");
  $contact_phone = trim($_POST['contact_phone'] ?? "");

  if ($title === "" || $location === "" || $price === "" || $house_type === "" || $contact_phone === "") {
    $error = "Please fill required fields";
  } elseif (!is_numeric($price) || (float)$price <= 0) {
    $error = "Price must be a valid number";
  } elseif (!in_array($house_type, ["House","Apartment"], true)) {
    $error = "Invalid house type";
  } else {

    $newImg = $row['image']; // keep old
    $uploadDirAbs = realpath(__DIR__ . "/../uploads");

    // optional image replace
    if ($uploadDirAbs && !empty($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
      $up = upload_image_simple($_FILES['image'], $uploadDirAbs);

      if (is_array($up) && isset($up['error'])) {
        $error = $up['error'];
      } else {
        if (!empty($row['image'])) {
          $old = $uploadDirAbs . DIRECTORY_SEPARATOR . $row['image'];
          if (file_exists($old)) @unlink($old);
        }
        $newImg = $up['filename'] ?? $newImg;
      }
    }

    if ($error === "") {
      $upStmt = $pdo->prepare(
        "UPDATE properties
         SET title=?, location=?, price=?, house_type=?, description=?, contact_phone=?, image=?
         WHERE id=? LIMIT 1"
      );
      $upStmt->execute([$title, $location, $price, $house_type, $desc, $contact_phone, $newImg, $id]);

      header("Location: admin_dashboard.php");
      exit;
    }
  }
}
?>

<div class="card">
  <h2>Edit Property</h2>
  <?php if ($error): ?><div class="msg-error"><?= e($error) ?></div><?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

    <div class="grid">
      <div>
        <label>Title *</label>
        <input name="title" required value="<?= e($_POST['title'] ?? $row['title']) ?>">
      </div>

      <div>
        <label>Location *</label>
        <input name="location" required value="<?= e($_POST['location'] ?? $row['location']) ?>">
      </div>

      <div>
        <label>Price *</label>
        <input name="price" required value="<?= e($_POST['price'] ?? $row['price']) ?>">
      </div>

      <div>
        <label>House Type *</label>
        <?php $sel = $_POST['house_type'] ?? $row['house_type']; ?>
        <select name="house_type" required>
          <option value="">Select</option>
          <option value="House" <?= ($sel === 'House') ? 'selected' : '' ?>>House</option>
          <option value="Apartment" <?= ($sel === 'Apartment') ? 'selected' : '' ?>>Apartment</option>
        </select>
      </div>
    </div>

    <label>Description</label>
    <textarea name="description"><?= e($_POST['description'] ?? $row['description']) ?></textarea>

    <label>Contact Number *</label>
    <input name="contact_phone" required
           value="<?= e($_POST['contact_phone'] ?? $row['contact_phone']) ?>"
           placeholder="e.g. 98XXXXXXXX">

    <label>Current Image</label>
    <?php if (!empty($row['image'])): ?>
      <img class="thumb" src="../uploads/<?= e($row['image']) ?>">
    <?php else: ?>
      <p class="muted">No image</p>
    <?php endif; ?>

    <label>Replace Image (optional)</label>
    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">

    <br><br>
    <button class="btn" type="submit">Update</button>
    <a class="btn btn-outline" href="admin_dashboard.php">Back</a>
  </form>
</div>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
