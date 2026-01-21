<?php require_once __DIR__ . '/../partials/header.php'; ?>
<div class="card">
  <h2>Forgot Password</h2>
  <?php if (!empty($_GET['ok'])): ?><div class="msg ok"><?php echo htmlspecialchars($_GET['ok']); ?></div><?php endif; ?>
  <?php if (!empty($_GET['link'])): ?>
    <div class="msg ok">
      Demo reset link: <a class="link" href="<?php echo htmlspecialchars($_GET['link']); ?>">Open Reset</a>
    </div>
  <?php endif; ?>

  <form method="post" action="<?php echo APP_URL; ?>/controller/auth_controller.php?action=forgot">
    <label>Email</label>
    <input name="email" type="email" required>
    <button type="submit">Generate reset link</button>
  </form>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
