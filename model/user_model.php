<?php
require_once __DIR__ . '/db.php';

function user_by_email(string $email) {
  $stmt = db()->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
  $stmt->execute([$email]);
  return $stmt->fetch();
}

function user_by_id(int $id) {
  $stmt = db()->prepare("SELECT * FROM users WHERE id=? LIMIT 1");
  $stmt->execute([$id]);
  return $stmt->fetch();
}

function create_user($role,$name,$email,$phone,$student_id,$pass) {
  $hash = password_hash($pass, PASSWORD_DEFAULT);
  $stmt = db()->prepare("INSERT INTO users(role,full_name,email,phone,student_id,password_hash) VALUES(?,?,?,?,?,?)");
  $stmt->execute([$role,$name,$email,$phone,$student_id,$hash]);
  return db()->lastInsertId();
}

function list_users() {
  return db()->query("SELECT id,role,full_name,email,phone,student_id,is_active,created_at FROM users ORDER BY id DESC")->fetchAll();
}

function update_user($id,$role,$name,$phone,$student_id,$is_active) {
  $stmt = db()->prepare("UPDATE users SET role=?, full_name=?, phone=?, student_id=?, is_active=? WHERE id=?");
  return $stmt->execute([$role,$name,$phone,$student_id,(int)$is_active,(int)$id]);
}

function delete_user($id) {
  $stmt = db()->prepare("DELETE FROM users WHERE id=?");
  return $stmt->execute([(int)$id]);
}
