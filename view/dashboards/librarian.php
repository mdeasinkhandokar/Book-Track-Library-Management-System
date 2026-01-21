<?php
require_once __DIR__ . '/../../controller/session_guard.php';
require_once __DIR__ . '/../../controller/librarian_controller.php';

require_once __DIR__ . '/../../model/category_model.php';
require_once __DIR__ . '/../../model/book_model.php';
require_once __DIR__ . '/../../model/issue_model.php';
require_once __DIR__ . '/../../model/borrow_model.php';
require_once __DIR__ . '/../../model/user_model.php';

$cats = list_categories();
$books = list_books();
$issues = list_issues();
$borrowRecs = list_borrow_records();
$users = list_users();

require_once __DIR__ . '/../partials/header.php';
?>
<h2>Librarian Dashboard</h2>

<div class="grid3">
  <div class="card">
    <h3>Book Inventory Management</h3>
    <form method="post" action="<?php echo APP_URL; ?>/controller/librarian_controller.php?task=book_add">
      <select name="category_id">
        <option value="">No category</option>
        <?php foreach($cats as $c): ?>
          <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
        <?php endforeach; ?>
      </select>
      <input name="title" placeholder="Title" required>
      <input name="author" placeholder="Author" required>
      <input name="isbn" placeholder="ISBN">
      <input name="available_qty" type="number" min="0" value="0" required>
      <select name="status">
        <option value="available">available</option>
        <option value="unavailable">unavailable</option>
      </select>
      <button>Add</button>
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
              <a class="btn sm danger" href="<?php echo APP_URL; ?>/controller/librarian_controller.php?task=book_delete&id=<?php echo $b['id']; ?>" onclick="return confirm('Delete?')">Del</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>

  <div class="card">
    <h3>Issue & Return Management</h3>
    <form method="post" action="<?php echo APP_URL; ?>/controller/librarian_controller.php?task=issue_create">
      <label>Book</label>
      <select name="book_id" required>
        <?php foreach($books as $b): ?>
          <option value="<?php echo $b['id']; ?>"><?php echo htmlspecialchars($b['title']); ?></option>
        <?php endforeach; ?>
      </select>
      <label>Student</label>
      <select name="student_id" required>
        <?php foreach($users as $u): if($u['role'] !== 'student') continue; ?>
          <option value="<?php echo $u['id']; ?>"><?php echo htmlspecialchars($u['full_name']); ?></option>
        <?php endforeach; ?>
      </select>
      <input name="issue_date" type="date" required>
      <input name="due_date" type="date" required>
      <button>Issue</button>
    </form>

    <form class="mt" method="post" action="<?php echo APP_URL; ?>/controller/librarian_controller.php?task=issue_return">
      <label>Return Issue ID</label>
      <input name="issue_id" type="number" min="1" required>
      <input name="return_date" type="date" required>
      <input name="fine_amount" type="number" step="0.01" min="0" placeholder="Fine">
      <button>Mark Returned</button>
    </form>

    <div class="tableWrap">
      <table>
        <tr><th>ID</th><th>Book</th><th>Student</th><th>Status</th><th>Fine</th><th>Action</th></tr>
        <?php foreach($issues as $i): ?>
          <tr>
            <td><?php echo $i['id']; ?></td>
            <td><?php echo htmlspecialchars($i['title']); ?></td>
            <td><?php echo htmlspecialchars($i['student_name']); ?></td>
            <td><?php echo htmlspecialchars($i['return_status']); ?></td>
            <td><?php echo htmlspecialchars($i['fine_amount']); ?></td>
            <td>
              <a class="btn sm danger" href="<?php echo APP_URL; ?>/controller/librarian_controller.php?task=issue_delete&id=<?php echo $i['id']; ?>" onclick="return confirm('Delete?')">Del</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>

  <div class="card">
    <h3>Borrow Record Management</h3>
    <form method="post" action="<?php echo APP_URL; ?>/controller/librarian_controller.php?task=borrow_add">
      <input name="issue_id" type="number" min="1" placeholder="Issue ID" required>
      <input name="notes" placeholder="Notes (fine/return details)">
      <button>Add Record</button>
    </form>

    <div class="tableWrap">
      <table>
        <tr><th>ID</th><th>Issue</th><th>Notes</th><th>Action</th></tr>
        <?php foreach($borrowRecs as $br): ?>
          <tr>
            <td><?php echo $br['id']; ?></td>
            <td><?php echo $br['issue_id']; ?></td>
            <td><?php echo htmlspecialchars($br['notes'] ?? ''); ?></td>
            <td>
              <a class="btn sm danger" href="<?php echo APP_URL; ?>/controller/librarian_controller.php?task=borrow_delete&id=<?php echo $br['id']; ?>" onclick="return confirm('Delete?')">Del</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
