<?php
require_once __DIR__ . '/session_guard.php';
require_once __DIR__ . '/../model/book_model.php';
require_once __DIR__ . '/../model/issue_model.php';
require_once __DIR__ . '/../model/borrow_model.php';

require_role(['librarian']);

function post($k,$d=''){ return $_POST[$k] ?? $d; }
function get($k,$d=''){ return $_GET[$k] ?? $d; }

$task = get('task','');

if ($task === 'book_add') {
  add_book(post('category_id'),post('title'),post('author'),post('isbn'),post('available_qty'),post('status'));
  header("Location: " . APP_URL . "/view/dashboards/librarian.php"); exit;
}
if ($task === 'book_update') {
  update_book(post('id'),post('category_id'),post('title'),post('author'),post('isbn'),post('available_qty'),post('status'));
  header("Location: " . APP_URL . "/view/dashboards/librarian.php"); exit;
}
if ($task === 'book_delete') { delete_book(get('id')); header("Location: " . APP_URL . "/view/dashboards/librarian.php"); exit; }

if ($task === 'issue_create') {
  create_issue(post('book_id'),post('student_id'),$_SESSION['user']['id'],post('issue_date'),post('due_date'));
  add_history(post('student_id'),post('book_id'),'borrowed');
  header("Location: " . APP_URL . "/view/dashboards/librarian.php"); exit;
}
if ($task === 'issue_return') {
  mark_returned(post('issue_id'),post('return_date'),post('fine_amount',0));
  $issue_id = (int)post('issue_id');
  $row = db()->prepare("SELECT * FROM issues WHERE id=?"); $row->execute([$issue_id]); $i = $row->fetch();
  if ($i) add_history($i['student_id'],$i['book_id'],'returned');
  header("Location: " . APP_URL . "/view/dashboards/librarian.php"); exit;
}
if ($task === 'issue_delete') { delete_issue(get('id')); header("Location: " . APP_URL . "/view/dashboards/librarian.php"); exit; }

if ($task === 'borrow_add') { add_borrow_record(post('issue_id'),post('notes')); header("Location: " . APP_URL . "/view/dashboards/librarian.php"); exit; }
if ($task === 'borrow_update') { update_borrow_record(post('id'),post('notes')); header("Location: " . APP_URL . "/view/dashboards/librarian.php"); exit; }
if ($task === 'borrow_delete') { delete_borrow_record(get('id')); header("Location: " . APP_URL . "/view/dashboards/librarian.php"); exit; }
