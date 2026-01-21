<?php
require_once __DIR__ . '/../model/user_model.php';
require_once __DIR__ . '/session_guard.php';
require_once __DIR__ . '/../model/db.php';

function post($k,$d=''){ return $_POST[$k] ?? $d; }
function get($k,$d=''){ return $_GET[$k] ?? $d; }

$action = get('action','');

if ($action === 'login') {
  $email = trim(post('email'));
  $pass  = post('password');
  $remember = !empty(post('remember'));

  $u = user_by_email($email);
  if ($u && $u['is_active'] == 1 && password_verify($pass, $u['password_hash'])) {
    login_user($u, $remember);
    $role = $_SESSION['user']['role'];
    header("Location: " . APP_URL . "/view/dashboards/{$role}.php");
    exit;
  }
  header("Location: " . APP_URL . "/view/auth/login.php?err=Invalid%20credentials");
  exit;
}

if ($action === 'register') {
  $role = post('role','student');
  $name = trim(post('full_name'));
  $email = trim(post('email'));
  $phone = trim(post('phone'));
  $student_id = trim(post('student_id'));
  $pass = post('password');

  if (user_by_email($email)) {
    header("Location: " . APP_URL . "/view/auth/register.php?err=Email%20already%20used");
    exit;
  }
  create_user($role,$name,$email,$phone,$student_id,$pass);
  header("Location: " . APP_URL . "/view/auth/login.php?ok=Account%20created");
  exit;
}

if ($action === 'forgot') {
  $email = trim(post('email'));
  $u = user_by_email($email);

  if (!$u) {
    header("Location: " . APP_URL . "/view/auth/forgot_password.php?ok=If%20email%20exists,%20a%20reset%20link%20will%20appear");
    exit;
  }

  $token = bin2hex(random_bytes(16));
  $tokenHash = password_hash($token, PASSWORD_DEFAULT);
  $expires = date('Y-m-d H:i:s', time() + 15*60);

  $stmt = db()->prepare("INSERT INTO password_resets(user_id,token_hash,expires_at) VALUES(?,?,?)");
  $stmt->execute([$u['id'],$tokenHash,$expires]);

  header("Location: " . APP_URL . "/view/auth/forgot_password.php?link=" . urlencode(APP_URL . "/view/auth/reset_password.php?token=" . $token . "&email=" . $email));
  exit;
}

if ($action === 'reset') {
  $email = get('email','');
  $token = get('token','');
  $newpass = post('new_password');

  $u = user_by_email($email);
  if (!$u) { header("Location: " . APP_URL . "/view/auth/login.php?err=Invalid%20reset"); exit; }

  $stmt = db()->prepare("SELECT * FROM password_resets WHERE user_id=? AND expires_at > NOW() ORDER BY id DESC");
  $stmt->execute([$u['id']]);
  $rows = $stmt->fetchAll();

  $ok = false;
  foreach ($rows as $r) {
    if (password_verify($token, $r['token_hash'])) { $ok = true; break; }
  }
  if (!$ok) { header("Location: " . APP_URL . "/view/auth/login.php?err=Expired%20or%20invalid%20token"); exit; }

  $hash = password_hash($newpass, PASSWORD_DEFAULT);
  db()->prepare("UPDATE users SET password_hash=? WHERE id=?")->execute([$hash,$u['id']]);
  db()->prepare("DELETE FROM password_resets WHERE user_id=?")->execute([$u['id']]);

  header("Location: " . APP_URL . "/view/auth/login.php?ok=Password%20reset%20done");
  exit;
}

if ($action === 'change_password') {
  require_login();
  $current = post('current_password');
  $newpass = post('new_password');

  $u = user_by_id($_SESSION['user']['id']);
  if (!$u || !password_verify($current, $u['password_hash'])) {
    header("Location: " . APP_URL . "/view/auth/change_password.php?err=Wrong%20current%20password");
    exit;
  }
  $hash = password_hash($newpass, PASSWORD_DEFAULT);
  db()->prepare("UPDATE users SET password_hash=? WHERE id=?")->execute([$hash,$u['id']]);
  header("Location: " . APP_URL . "/view/auth/change_password.php?ok=Password%20updated");
  exit;
}

if ($action === 'profile_update') {
  require_login();
  $name = trim(post('full_name'));
  $phone = trim(post('phone'));
  $student_id = trim(post('student_id'));

  db()->prepare("UPDATE users SET full_name=?, phone=?, student_id=? WHERE id=?")
     ->execute([$name,$phone,$student_id,$_SESSION['user']['id']]);

  $_SESSION['user']['name'] = $name;
  header("Location: " . APP_URL . "/view/auth/profile.php?ok=Profile%20updated");
  exit;
}
