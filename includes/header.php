<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . "/functions.php";
//ensure token exists
csrf_token();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= isset($page_title) ? e($page_title) : "Real Estate" ?></title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="site-header">
  <div class="wrap header-inner">
    <div class="brand">
      <div class="logo">🏠</div>
      <div>
        <div class="brand-title">Real Estate Listing Platform</div>
        <!-- <div class="brand-sub">CRUD • Image Upload • Live Search (Ajax)</div> -->
      </div>
    </div>

    <?php if (!empty($_SESSION['user'])): ?>
      <div class="user-pill">
        <?= e($_SESSION['user']['username']) ?> (<?= e($_SESSION['user']['role']) ?>)
        <a class="pill-link" href="logout.php">Logout</a>
      </div>
    <?php endif; ?>
  </div>
</header>

<main class="wrap">
