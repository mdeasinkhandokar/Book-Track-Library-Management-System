<?php
require_once __DIR__ . '/../model/db.php';

function login_user(array $user, bool $remember=false) {
  session_regenerate_id(true);
  $_SESSION['user'] = [
    'id' => (int)$user['id'],
    'role' => $user['role'],
    'name' => $user['full_name'],
    'email' => $user['email']
  ];

  if ($remember) {
    $token = bin2hex(random_bytes(32));
    $tokenHash = password_hash($token, PASSWORD_DEFAULT);
    $expires = date('Y-m-d H:i:s', time() + (7*24*60*60));

    $stmt = db()->prepare("INSERT INTO user_tokens(user_id, token_hash, expires_at) VALUES(?,?,?)");
    $stmt->execute([$_SESSION['user']['id'], $tokenHash, $expires]);

    setcookie('remember_me', $token, time() + (7*24*60*60), '/', '', false, true);
  }
}

function try_cookie_login() {
  if (!empty($_SESSION['user'])) return;
  if (empty($_COOKIE['remember_me'])) return;

  $token = $_COOKIE['remember_me'];
  $stmt = db()->query("SELECT ut.*, u.* FROM user_tokens ut JOIN users u ON u.id=ut.user_id WHERE ut.expires_at > NOW()");
  $rows = $stmt->fetchAll();

  foreach ($rows as $r) {
    if (password_verify($token, $r['token_hash'])) {
      login_user($r, false);
      return;
    }
  }
}

function require_login() {
  try_cookie_login();
  if (empty($_SESSION['user'])) {
    header("Location: " . APP_URL . "/view/auth/login.php");
    exit;
  }
}

function require_role(array $roles) {
  require_login();
  $role = $_SESSION['user']['role'] ?? '';
  if (!in_array($role, $roles)) {
    http_response_code(403);
    echo "403 Forbidden";
    exit;
  }
}

function logout_user() {
  if (!empty($_COOKIE['remember_me'])) {
    setcookie('remember_me', '', time()-3600, '/', '', false, true);
  }
  $_SESSION = [];
  session_destroy();
}
