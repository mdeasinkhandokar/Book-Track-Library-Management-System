<?php
require_once __DIR__ . '/db.php';

function list_borrow_records() {
  $sql = "SELECT br.*, i.book_id, i.student_id, i.return_status, i.fine_amount
          FROM borrow_records br
          JOIN issues i ON i.id=br.issue_id
          ORDER BY br.id DESC";
  return db()->query($sql)->fetchAll();
}

function add_borrow_record($issue_id,$notes) {
  $stmt = db()->prepare("INSERT INTO borrow_records(issue_id,notes) VALUES(?,?)");
  return $stmt->execute([(int)$issue_id,$notes]);
}

function update_borrow_record($id,$notes) {
  $stmt = db()->prepare("UPDATE borrow_records SET notes=? WHERE id=?");
  return $stmt->execute([$notes,(int)$id]);
}

function delete_borrow_record($id) {
  $stmt = db()->prepare("DELETE FROM borrow_records WHERE id=?");
  return $stmt->execute([(int)$id]);
}

function student_history($student_id) {
  $stmt = db()->prepare("SELECT h.*, b.title FROM borrow_history h JOIN books b ON b.id=h.book_id WHERE h.student_id=? ORDER BY h.id DESC");
  $stmt->execute([(int)$student_id]);
  return $stmt->fetchAll();
}

function add_history($student_id,$book_id,$action) {
  $stmt = db()->prepare("INSERT INTO borrow_history(student_id,book_id,action,action_date) VALUES(?,?,?,NOW())");
  return $stmt->execute([(int)$student_id,(int)$book_id,$action]);
}

function confirm_return($history_id,$student_id) {
  $stmt = db()->prepare("UPDATE borrow_history SET confirmed_by_student=1 WHERE id=? AND student_id=?");
  return $stmt->execute([(int)$history_id,(int)$student_id]);
}

function delete_old_history($history_id,$student_id) {
  $stmt = db()->prepare("DELETE FROM borrow_history WHERE id=? AND student_id=?");
  return $stmt->execute([(int)$history_id,(int)$student_id]);
}
