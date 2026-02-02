<?php
$page_title = "Admin Login";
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
    WHERE username=? AND role='admin' 
    LIMIT 1"
  );
  $stmt->execute([$username]);
  $user = $stmt->fetch();

  if ($user && password_verify($password, $user['password'])) {
  $_SESSION['user'] = [
    'id'=>$user['id'], 
    'username'=>$user['username'], 
    'role'=>$user['role']
  ];
  header("Location: admin_dashboard.php"); exit;
} else {
  $error = "Invalid admin credentials";
}
}
?>
<div class="card">
  <h2>Admin Login</h2>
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
</div>
<?php require_once __DIR__ . "/../includes/footer.php"; ?>
