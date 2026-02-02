<?php
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../includes/header.php";      
require_once __DIR__ . "/../includes/functions.php"; 
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  die("Invalid request");
}

csrf_verify(); //CSRF check

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
  header("Location: admin_dashboard.php");
  exit;
}

$stmt = $pdo->prepare("SELECT image FROM properties WHERE id=? LIMIT 1");
$stmt->execute([$id]);
$row = $stmt->fetch();

if ($row && !empty($row['image'])) {
  $uploadDirAbs = realpath(__DIR__ . "/../uploads");
  if ($uploadDirAbs) {
    $path = $uploadDirAbs . DIRECTORY_SEPARATOR . $row['image'];
    if (file_exists($path)) @unlink($path);
  }
}

$del = $pdo->prepare("DELETE FROM properties WHERE id=? LIMIT 1");
$del->execute([$id]);

header("Location: admin_dashboard.php");
exit;
