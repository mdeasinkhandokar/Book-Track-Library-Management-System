<?php require_once __DIR__ . '/../../config/config.php'; ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/style.css">
  <script defer src="<?php echo APP_URL; ?>/assets/js/app.js"></script>
  <title>Book Track</title>
</head>
<body>
<div class="topbar">
  <div class="brand">Book Track</div>
  <div class="nav">
    <?php if (!empty($_SESSION['user'])): ?>
      <span class="pill"><?php echo htmlspecialchars($_SESSION['user']['role']); ?></span>
      <a href="<?php echo APP_URL; ?>/view/auth/profile.php">Profile</a>
      <a href="<?php echo APP_URL; ?>/view/auth/change_password.php">Change Password</a>
      <a href="<?php echo APP_URL; ?>/view/logout.php">Logout</a>
    <?php else: ?>
      <a href="<?php echo APP_URL; ?>/view/auth/login.php">Login</a>
      <a href="<?php echo APP_URL; ?>/view/auth/register.php">Register</a>
    <?php endif; ?>
  </div>
</div>
<div class="container">
