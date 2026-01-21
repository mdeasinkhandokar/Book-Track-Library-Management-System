<?php require_once __DIR__ . '/../partials/header.php'; ?>
<div class="card">
  <h2>Reset Password</h2>
  <form method="post" action="<?php echo APP_URL; ?>/controller/auth_controller.php?action=reset&email=<?php echo urlencode($_GET['email'] ?? ''); ?>&token=<?php echo urlencode($_GET['token'] ?? ''); ?>">
    <label>New Password</label>
    <input name="new_password" type="password" minlength="6" required>
    <button type="submit">Reset</button>
  </form>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
