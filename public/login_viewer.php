<?php
$page_title = "Viewer Login";
require_once __DIR__ . "/../includes/header.php";
require_once __DIR__ . "/../config/db.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify(); //CSRF check
  $username = trim($_POST['username'] ?? "");
  $password = trim($_POST['password'] ?? "");
  $stmt = $pdo->prepare(
    "SELECT id, username, password, role 
     FROM users 
     WHERE username = ? AND role = 'viewer' 
     LIMIT 1"
  );
  $stmt->execute([$username]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user'] = [
      'id' => $user['id'],
      'username' => $user['username'],
      'role' => $user['role']
    ];
    header("Location: viewer_dashboard.php");
    exit;
  } else {
    $error = "Invalid viewer credentials (register first)";
  }
}
?>
<div class="card">
  <h2>Viewer Login</h2>

  <?php if (!empty($_SESSION['success'])): ?>
    <div class="msg-ok"><?= e($_SESSION['success']) ?></div>
    <?php unset($_SESSION['success']); ?>
  <?php endif; ?>
  
  <?php if ($error): ?>
    <div class="msg-error"><?= e($error) ?></div>
  <?php endif; ?>

  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Username</label>
    <input name="username" required>
    <label>Password</label>
    <input name="password" type="password" required>
    <br><br>
    <button class="btn" type="submit">Login</button>
  </form>
  <div style="margin-top:14px;">
    <span class="muted">Don't have an account?</span>
    <a href="register_viewer.php" class="link-btn">Register</a>
  </div>
</div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
