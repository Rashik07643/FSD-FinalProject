<?php
$page_title = "Home";
require_once __DIR__ . "/../includes/header.php";

if (!empty($_SESSION['user'])) {
  header("Location: " . ($_SESSION['user']['role']==='admin' ? "admin_dashboard.php" : "viewer_dashboard.php"));
  exit;
}
?>
<div class="card">
  <h1>Welcome</h1>
  <p class="muted">Choose your access:</p>

  <div style="display:flex; gap:10px; flex-wrap:wrap;">
    <a class="btn" href="login_admin.php">Admin Login</a>
    <a class="btn btn-outline" href="register_viewer.php">Viewer Register</a>
    <a class="btn btn-outline" href="login_viewer.php">Viewer Login</a>
  </div>
</div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
