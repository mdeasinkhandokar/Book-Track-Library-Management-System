<?php require_once __DIR__ . '/../partials/header.php'; ?>
<div class="card">
  <h2>Registration</h2>
  <?php if (!empty($_GET['err'])): ?><div class="msg err"><?php echo htmlspecialchars($_GET['err']); ?></div><?php endif; ?>
  <form method="post" action="<?php echo APP_URL; ?>/controller/auth_controller.php?action=register">
    <label>Role</label>
    <select name="role" id="roleSel">
      <option value="student">Student</option>
      <option value="librarian">Librarian</option>
      <option value="admin">Admin</option>
    </select>
    <label>Full Name</label>
    <input name="full_name" required>
    <label>Email</label>
    <input name="email" type="email" required>
    <label>Phone</label>
    <input name="phone">
    <div id="studentIdWrap">
      <label>Student ID</label>
      <input name="student_id">
    </div>
    <label>Password</label>
    <input name="password" type="password" minlength="6" required>
    <button type="submit">Create</button>
  </form>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
