<?php
require_once __DIR__ . '/db.php';

function list_categories() {
  return db()->query("SELECT * FROM categories ORDER BY name")->fetchAll();
}
function add_category($name) {
  $stmt = db()->prepare("INSERT INTO categories(name) VALUES(?)");
  return $stmt->execute([$name]);
}
function update_category($id,$name) {
  $stmt = db()->prepare("UPDATE categories SET name=? WHERE id=?");
  return $stmt->execute([$name,(int)$id]);
}
function delete_category($id) {
  $stmt = db()->prepare("DELETE FROM categories WHERE id=?");
  return $stmt->execute([(int)$id]);
}
