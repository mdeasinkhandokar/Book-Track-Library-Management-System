<?php
require_once __DIR__ . '/../../controller/session_guard.php';
require_login();
require_once __DIR__ . '/../partials/header.php';
?>
<div class="card">
  <h2>Change Password</h2>
  <?php if (!empty($_GET['err'])): ?><div class="msg err"><?php echo htmlspecialchars($_GET['err']); ?></div><?php endif; ?>
  <?php if (!empty($_GET['ok'])): ?><div class="msg ok"><?php echo htmlspecialchars($_GET['ok']); ?></div><?php endif; ?>

  <form method="post" action="<?php echo APP_URL; ?>/controller/auth_controller.php?action=change_password">
    <label>Current Password</label>
    <input name="current_password" type="password" required>
    <label>New Password</label>
    <input name="new_password" type="password" minlength="6" required>
    <button type="submit">Update</button>
  </form>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
