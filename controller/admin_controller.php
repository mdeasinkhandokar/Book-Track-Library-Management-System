<?php
require_once __DIR__ . '/session_guard.php';
require_once __DIR__ . '/../model/user_model.php';
require_once __DIR__ . '/../model/book_model.php';
require_once __DIR__ . '/../model/category_model.php';

require_role(['admin']);

function post($k,$d=''){ return $_POST[$k] ?? $d; }
function get($k,$d=''){ return $_GET[$k] ?? $d; }

$task = get('task','');

if ($task === 'user_create') {
  create_user(post('role'),post('full_name'),post('email'),post('phone'),post('student_id'),post('password'));
  header("Location: " . APP_URL . "/view/dashboards/admin.php");
  exit;
}
if ($task === 'user_update') {
  update_user(post('id'),post('role'),post('full_name'),post('phone'),post('student_id'),post('is_active',1));
  header("Location: " . APP_URL . "/view/dashboards/admin.php");
  exit;
}
if ($task === 'user_delete') {
  delete_user(get('id'));
  header("Location: " . APP_URL . "/view/dashboards/admin.php");
  exit;
}

if ($task === 'cat_add') { add_category(post('name')); header("Location: " . APP_URL . "/view/dashboards/admin.php"); exit; }
if ($task === 'cat_update') { update_category(post('id'),post('name')); header("Location: " . APP_URL . "/view/dashboards/admin.php"); exit; }
if ($task === 'cat_delete') { delete_category(get('id')); header("Location: " . APP_URL . "/view/dashboards/admin.php"); exit; }

if ($task === 'book_add') {
  add_book(post('category_id'),post('title'),post('author'),post('isbn'),post('available_qty'),post('status'));
  header("Location: " . APP_URL . "/view/dashboards/admin.php");
  exit;
}
if ($task === 'book_update') {
  update_book(post('id'),post('category_id'),post('title'),post('author'),post('isbn'),post('available_qty'),post('status'));
  header("Location: " . APP_URL . "/view/dashboards/admin.php");
  exit;
}
if ($task === 'book_delete') { delete_book(get('id')); header("Location: " . APP_URL . "/view/dashboards/admin.php"); exit; }
