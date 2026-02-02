<?php
$page_title = "Viewer Registration";
require_once __DIR__ . "/../includes/header.php";
require_once __DIR__ . "/../config/db.php";

$error = "";
$ok = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify(); //CSRF check
  $username = trim($_POST['username'] ?? "");
  $rawPassword = trim($_POST['password'] ?? "");

  if ($username === "" || $rawPassword === "") {
    $error = "Please fill all fields";
  } else {
    $check = $pdo->prepare("SELECT id FROM users WHERE username=? LIMIT 1");
    $check->execute([$username]);

    if ($check->fetch()) {
      $error = "Username already taken";
    } else {
      $passwordHash = password_hash($rawPassword, PASSWORD_DEFAULT);

      $ins = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'viewer')");
      $ins->execute([$username, $passwordHash]);
      $_SESSION['success'] = "Registration successful! Now login as Viewer.";
      header("Location: login_viewer.php");
      exit;
    }
  }
}
?>
<div class="card">
  <h2>Viewer Registration</h2>
  <?php if ($error): ?><div class="msg-error"><?= e($error) ?></div><?php endif; ?>
  <?php if ($ok): ?><div class="msg-ok"><?= e($ok) ?></div><?php endif; ?>

  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label>Username</label>
    <input name="username" required>
    <label>Password</label>
    <input name="password" type="password" required>
    <br><br>
    <button class="btn" type="submit">Register</button>
  </form>
  <div style="margin-top:14px;">
    <span class="muted">Already have an account?</span>
    <a href="login_viewer.php" class="link-btn">Login</a>
  </div>
</div>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
