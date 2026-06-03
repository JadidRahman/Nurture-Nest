<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['admin_user'])) {
  header("Location: login.php");
  exit;
}

function require_role($roles = []) {
  $u = $_SESSION['admin_user'] ?? null;
  if (!$u) {
    header("Location: login.php"); exit;
  }
  if ($roles && !in_array($u['role'], $roles, true)) {
    http_response_code(403);
    echo "Access denied."; exit;
  }
}
