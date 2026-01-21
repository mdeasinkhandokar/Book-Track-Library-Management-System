<?php
require_once __DIR__ . '/../../controller/session_guard.php';
require_once __DIR__ . '/../../controller/student_controller.php';

require_once __DIR__ . '/../../model/book_model.php';
require_once __DIR__ . '/../../model/borrow_model.php';

$books = list_books();
$history = student_history($_SESSION['user']['id']);

require_once __DIR__ . '/../partials/header.php';
?>
<h2>Student Dashboard</h2>

<div class="grid3">
  <div class="card">
    <h3>Profile Management</h3>
    <div class="mini">
      <div><b>Name:</b> <?php echo htmlspecialchars($_SESSION['user']['name']); ?></div>
      <div><b>Email:</b> <?php echo htmlspecialchars($_SESSION['user']['email']); ?></div>
    </div>
    <a class="btn" href="<?php echo APP_URL; ?>/view/auth/profile.php">Update Profile</a>
    <a class="btn danger" href="<?php echo APP_URL; ?>/view/logout.php">Logout</a>
  </div>

  <div class="card">
    <h3>Book Borrowing</h3>
    <form method="post" action="<?php echo APP_URL; ?>/controller/student_controller.php?task=borrow">
      <select name="book_id" required>
        <?php foreach($books as $b): ?>
          <option value="<?php echo $b['id']; ?>">
            <?php echo htmlspecialchars($b['title']); ?> (<?php echo (int)$b['available_qty']; ?>)
          </option>
        <?php endforeach; ?>
      </select>
      <button>Borrow (request)</button>
    </form>
    <div class="msg ok" id="domMsg" style="display:none;"></div>
  </div>

  <div class="card">
    <h3>Borrow History</h3>
    <div class="tableWrap">
      <table>
        <tr><th>ID</th><th>Book</th><th>Action</th><th>Confirmed</th><th>Action</th></tr>
        <?php foreach($history as $h): ?>
          <tr>
            <td><?php echo $h['id']; ?></td>
            <td><?php echo htmlspecialchars($h['title']); ?></td>
            <td><?php echo htmlspecialchars($h['action']); ?></td>
            <td><?php echo (int)$h['confirmed_by_student']; ?></td>
            <td>
              <a class="btn sm" href="<?php echo APP_URL; ?>/controller/student_controller.php?task=confirm_return&id=<?php echo $h['id']; ?>">Confirm</a>
              <a class="btn sm danger" href="<?php echo APP_URL; ?>/controller/student_controller.php?task=history_delete&id=<?php echo $h['id']; ?>" onclick="return confirm('Delete old record?')">Del</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
