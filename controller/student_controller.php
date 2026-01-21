<?php
require_once __DIR__ . '/session_guard.php';
require_once __DIR__ . '/../model/book_model.php';
require_once __DIR__ . '/../model/borrow_model.php';

require_role(['student']);

function post($k,$d=''){ return $_POST[$k] ?? $d; }
function get($k,$d=''){ return $_GET[$k] ?? $d; }

$task = get('task','');

if ($task === 'borrow') {
  add_history($_SESSION['user']['id'], post('book_id'), 'borrowed');
  header("Location: " . APP_URL . "/view/dashboards/student.php"); exit;
}
if ($task === 'confirm_return') {
  confirm_return(get('id'), $_SESSION['user']['id']);
  header("Location: " . APP_URL . "/view/dashboards/student.php"); exit;
}
if ($task === 'history_delete') {
  delete_old_history(get('id'), $_SESSION['user']['id']);
  header("Location: " . APP_URL . "/view/dashboards/student.php"); exit;
}
