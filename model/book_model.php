<?php
require_once __DIR__ . '/db.php';

function list_books() {
  $sql = "SELECT b.*, c.name AS category_name
          FROM books b LEFT JOIN categories c ON c.id=b.category_id
          ORDER BY b.id DESC";
  return db()->query($sql)->fetchAll();
}
function add_book($category_id,$title,$author,$isbn,$qty,$status) {
  $stmt = db()->prepare("INSERT INTO books(category_id,title,author,isbn,available_qty,status) VALUES(?,?,?,?,?,?)");
  return $stmt->execute([$category_id?:null,$title,$author,$isbn?:null,(int)$qty,$status]);
}
function update_book($id,$category_id,$title,$author,$isbn,$qty,$status) {
  $stmt = db()->prepare("UPDATE books SET category_id=?, title=?, author=?, isbn=?, available_qty=?, status=? WHERE id=?");
  return $stmt->execute([$category_id?:null,$title,$author,$isbn?:null,(int)$qty,$status,(int)$id]);
}
function delete_book($id) {
  $stmt = db()->prepare("DELETE FROM books WHERE id=?");
  return $stmt->execute([(int)$id]);
}
