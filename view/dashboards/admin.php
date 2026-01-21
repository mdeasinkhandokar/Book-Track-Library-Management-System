<?php
require_once __DIR__ . '/../../controller/session_guard.php';
require_once __DIR__ . '/../../controller/admin_controller.php';

require_once __DIR__ . '/../../model/user_model.php';
require_once __DIR__ . '/../../model/category_model.php';
require_once __DIR__ . '/../../model/book_model.php';

$users = list_users();
$cats = list_categories();
$books = list_books();

require_once __DIR__ . '/../partials/header.php';
?>
<h2>Admin Dashboard</h2>

<div class="grid3">
  <div class="card">
    <h3>User Management</h3>
    <form method="post" action="<?php echo APP_URL; ?>/controller/admin_controller.php?task=user_create">
      <select name="role">
        <option value="student">student</option>
        <option value="librarian">librarian</option>
        <option value="admin">admin</option>
      </select>
      <input name="full_name" placeholder="Full name" required>
      <input name="email" type="email" placeholder="Email" required>
      <input name="phone" placeholder="Phone">
      <input name="student_id" placeholder="Student ID (if student)">
      <input name="password" type="password" placeholder="Password" required>
      <button>Add User</button>
    </form>

    <div class="tableWrap">
      <table>
        <tr><th>ID</th><th>Role</th><th>Name</th><th>Email</th><th>Active</th><th>Action</th></tr>
        <?php foreach($users as $u): ?>
          <tr>
            <td><?php echo $u['id']; ?></td>
            <td><?php echo htmlspecialchars($u['role']); ?></td>
            <td><?php echo htmlspecialchars($u['full_name']); ?></td>
            <td><?php echo htmlspecialchars($u['email']); ?></td>
            <td><?php echo (int)$u['is_active']; ?></td>
            <td>
              <a class="btn sm danger" href="<?php echo APP_URL; ?>/controller/admin_controller.php?task=user_delete&id=<?php echo $u['id']; ?>" onclick="return confirm('Delete?')">Del</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>

  <div class="card">
    <h3>Category Management</h3>
    <form method="post" action="<?php echo APP_URL; ?>/controller/admin_controller.php?task=cat_add">
      <input name="name" placeholder="Category name" required>
      <button>Add</button>
    </form>

    <div class="tableWrap">
      <table>
        <tr><th>ID</th><th>Name</th><th>Action</th></tr>
        <?php foreach($cats as $c): ?>
          <tr>
            <td><?php echo $c['id']; ?></td>
            <td><?php echo htmlspecialchars($c['name']); ?></td>
            <td>
              <a class="btn sm danger" href="<?php echo APP_URL; ?>/controller/admin_controller.php?task=cat_delete&id=<?php echo $c['id']; ?>" onclick="return confirm('Delete?')">Del</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>

  <div class="card">
    <h3>Book Management</h3>
    <form method="post" action="<?php echo APP_URL; ?>/controller/admin_controller.php?task=book_add">
      <select name="category_id">
        <option value="">No category</option>
        <?php foreach($cats as $c): ?>
          <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
        <?php endforeach; ?>
      </select>
      <input name="title" placeholder="Title" required>
      <input name="author" placeholder="Author" required>
      <input name="isbn" placeholder="ISBN">
      <input name="available_qty" type="number" placeholder="Qty" min="0" value="0" required>
      <select name="status">
        <option value="available">available</option>
        <option value="unavailable">unavailable</option>
      </select>
      <button>Add Book</button>
    </form>

    <div class="tableWrap">
      <table>
        <tr><th>ID</th><th>Title</th><th>Qty</th><th>Status</th><th>Action</th></tr>
        <?php foreach($books as $b): ?>
          <tr>
            <td><?php echo $b['id']; ?></td>
            <td><?php echo htmlspecialchars($b['title']); ?></td>
            <td><?php echo (int)$b['available_qty']; ?></td>
            <td><?php echo htmlspecialchars($b['status']); ?></td>
            <td>
              <a class="btn sm danger" href="<?php echo APP_URL; ?>/controller/admin_controller.php?task=book_delete&id=<?php echo $b['id']; ?>" onclick="return confirm('Delete?')">Del</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
