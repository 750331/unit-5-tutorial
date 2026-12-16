<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bean There</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-sm bg-light">
  <div class="container-fluid">
    <!-- Links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" href="menu.php">Menu</a>
      <?php if (isset($_SESSION['user_id'])): ?>
        <li class="nav-item"><span class="navbar-text me-3">Hi, <?= htmlspecialchars ($_SESSION['name']) ?></span></li>
        <li class="nav-item"><a class="nav-link" href="signout.php">Sign out</a></li>
      <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="signin.php">Sign in</a></li>
        <?php endif; ?>
    </ul>
  </div>
</nav>