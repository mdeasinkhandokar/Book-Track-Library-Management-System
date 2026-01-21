<?php
require_once __DIR__ . '/../../controller/session_guard.php';
require_login();
require_once __DIR__ . '/../../model/user_model.php';
$u = user_by_id($_SESSION['user']['id']);
require_once __DIR__ . '/../partials/header.php';
?>
<div class="card">
  <h2>Profile (View + Update)</h2>
  <?php if (!empty($_GET['ok'])): ?><div class="msg ok"><?php echo htmlspecialchars($_GET['ok']); ?></div><?php endif; ?>

  <div class="mini">
    <div><b>Name:</b> <?php echo htmlspecialchars($u['full_name']); ?></div>
    <div><b>Email:</b> <?php echo htmlspecialchars($u['email']); ?></div>
    <div><b>Role:</b> <?php echo htmlspecialchars($u['role']); ?></div>
  </div>

  <form method="post" action="<?php echo APP_URL; ?>/controller/auth_controller.php?action=profile_update">
    <label>Full Name</label>
    <input name="full_name" value="<?php echo htmlspecialchars($u['full_name']); ?>" required>
    <label>Phone</label>
    <input name="phone" value="<?php echo htmlspecialchars($u['phone'] ?? ''); ?>">
    <label>Student ID</label>
    <input name="student_id" value="<?php echo htmlspecialchars($u['student_id'] ?? ''); ?>">
    <button type="submit">Save</button>
  </form>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
