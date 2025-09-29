
<?php
require_once __DIR__ . '/../lib/auth.php';
$me = current_user();
?><!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Basic App</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="index.php">NIG BOARD GA</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <?php if ($me): ?>
          <li class="nav-item"><a class="nav-link" href="post_new.php">New Post</a></li>
          <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
          <?php if (is_admin()): ?>
            <li class="nav-item"><a class="nav-link" href="admin/index.php">Admin</a></li>
          <?php endif; ?>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav ms-auto">
        <?php if ($me): ?>
          <li class="nav-item"><span class="navbar-text me-2">Hello, <?=h($me['username'])?></span></li>
          <li class="nav-item"><a class="btn btn-outline-danger" href="logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="btn btn-outline-primary me-2" href="login.php">Login</a></li>
          <li class="nav-item"><a class="btn btn-primary" href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<main class="container my-4">
