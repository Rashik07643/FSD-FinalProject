<?php
function e($s) {
  return htmlspecialchars($s ?? "", ENT_QUOTES, "UTF-8");
}

function upload_image_simple($file, $uploadDirAbs) {
  if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
  if ($file['error'] !== UPLOAD_ERR_OK) return ["error" => "Upload error"];

  $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
  $allowed = ["jpg","jpeg","png","webp"];
  if (!in_array($ext, $allowed)) return ["error" => "Only JPG, JPEG, PNG, WEBP allowed"];
  if ($file['size'] > 2 * 1024 * 1024) return ["error" => "Max image size is 2MB"];

  $newName = uniqid("img_", true) . "." . $ext;
  $dest = rtrim($uploadDirAbs, "/\\") . DIRECTORY_SEPARATOR . $newName;

  if (!move_uploaded_file($file['tmp_name'], $dest)) return ["error" => "Failed to save image"];

  return ["filename" => $newName];
}

//Generate / return CSRF token
function csrf_token() {
  if (session_status() === PHP_SESSION_NONE) session_start();

  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf_token'];
}

//Validate CSRF token for POST requests
function csrf_verify() {
  if (session_status() === PHP_SESSION_NONE) session_start();

  $token = $_POST['csrf_token'] ?? '';
  $sessionToken = $_SESSION['csrf_token'] ?? '';

  if (!$token || !$sessionToken || !hash_equals($sessionToken, $token)) {
    die("Invalid CSRF token");
  }
}