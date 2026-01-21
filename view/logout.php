<?php
require_once __DIR__ . '/../controller/session_guard.php';
logout_user();
header("Location: " . APP_URL . "/view/auth/login.php?ok=Logged%20out");
exit;
