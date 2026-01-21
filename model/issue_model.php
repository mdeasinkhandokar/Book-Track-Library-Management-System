<?php
require_once __DIR__ . '/db.php';

function list_issues() {
  $sql = "SELECT i.*, b.title, u.full_name AS student_name
          FROM issues i
          JOIN books b ON b.id=i.book_id
          JOIN users u ON u.id=i.student_id
          ORDER BY i.id DESC";
  return db()->query($sql)->fetchAll();
}

function create_issue($book_id,$student_id,$issued_by,$issue_date,$due_date) {
  $stmt = db()->prepare("INSERT INTO issues(book_id,student_id,issued_by,issue_date,due_date) VALUES(?,?,?,?,?)");
  return $stmt->execute([(int)$book_id,(int)$student_id,(int)$issued_by,$issue_date,$due_date]);
}

function mark_returned($issue_id,$return_date,$fine) {
  $stmt = db()->prepare("UPDATE issues SET return_date=?, return_status='returned', fine_amount=? WHERE id=?");
  return $stmt->execute([$return_date,(float)$fine,(int)$issue_id]);
}

function delete_issue($id) {
  $stmt = db()->prepare("DELETE FROM issues WHERE id=?");
  return $stmt->execute([(int)$id]);
}
