<?php
$pageTitle = $pageTitle ?? 'CineScope';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | CineScope</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php"><span class="brand-mark">C</span><span>Cine<span>Scope</span><small>FILM REVIEWS & DISCOVERY</small></span></a>
  <nav>
    <a href="index.php">Home</a><a href="movies.php">Movies</a>
    <?php if (is_logged_in()): ?>
      <a href="watchlist.php">Watchlist</a>
      <?php if (is_admin()): ?><a href="admin.php">Admin</a><?php endif; ?>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Sign in</a><a class="nav-cta" href="register.php">Join CineScope</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
