<?php require_once __DIR__ . '/../partials/header.php'; ?>
<div class="card">
  <h2>Login</h2>
  <?php if (!empty($_GET['err'])): ?><div class="msg err"><?php echo htmlspecialchars($_GET['err']); ?></div><?php endif; ?>
  <?php if (!empty($_GET['ok'])): ?><div class="msg ok"><?php echo htmlspecialchars($_GET['ok']); ?></div><?php endif; ?>

  <form method="post" action="<?php echo APP_URL; ?>/controller/auth_controller.php?action=login">
    <label>Email</label>
    <input name="email" type="email" required>
    <label>Password</label>
    <input name="password" type="password" required>
    <div class="row">
      <label class="chk"><input type="checkbox" name="remember"> Remember me</label>
      <a class="link" href="<?php echo APP_URL; ?>/view/auth/forgot_password.php">Forgot?</a>
    </div>
    <button type="submit">Sign in</button>
  </form>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
