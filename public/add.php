<?php
$page_title = "Add Property";
require_once __DIR__ . "/../includes/header.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../includes/functions.php";

require_role('admin');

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

    $img = null; // image optional
    $uploadDirAbs = realpath(__DIR__ . "/../uploads");
    if (!$uploadDirAbs) {
      $error = "uploads/ folder missing";
    } else {
      if (!empty($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        $up = upload_image_simple($_FILES['image'], $uploadDirAbs);
        if (is_array($up) && isset($up['error'])) {
          $error = $up['error'];
        } else {
          $img = $up['filename'] ?? null;
        }
      }
    }

    if ($error === "") {
      $stmt = $pdo->prepare(
        "INSERT INTO properties (title, location, price, house_type, description, contact_phone, image)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
      );
      $stmt->execute([$title, $location, $price, $house_type, $desc, $contact_phone, $img]);

      header("Location: admin_dashboard.php");
      exit;
    }
  }
}
?>
<div class="card">
  <h2>Add Property</h2>
  <?php if ($error): ?><div class="msg-error"><?= e($error) ?></div><?php endif; ?>

  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="grid">
      <div>
        <label>Title *</label>
        <input name="title" required>
      </div>
      <div>

        <label>Location *</label>
        <input name="location" required>
      </div>
      <div>

        <label>Price *</label>
        <input name="price" required>
      </div>
      <div>
        <label>House Type *</label>
        <select name="house_type" required>
          <option value="">Select</option>
          <option value="House">House</option>
          <option value="Apartment">Apartment</option>
        </select>
      </div>
    </div>

    <label>Description</label>
    <textarea name="description"></textarea>

    <label>Contact Number *</label>
    <input name="contact_phone" required placeholder="e.g. 98XXXXXXXX" value="<?= e($_POST['contact_phone'] ?? '') ?>">


    <label>Image</label>
    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">

    <br><br>
    <button class="btn" type="submit">Save</button>
    <a class="btn btn-outline" href="admin_dashboard.php">Back</a>
  </form>
</div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
