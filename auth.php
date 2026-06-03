<?php
// auth.php
require_once __DIR__ . '/config.php';

// ================== AUTH STATE ==================
function auth_user() {
  return $_SESSION['auth_user'] ?? null;
}

function auth_check() {
  return !!auth_user();
}

function auth_login(array $user) {
  $_SESSION['auth_user'] = [
    'id'    => (int)($user['id'] ?? 0),
    'name'  => $user['name'] ?? '',
    'email' => $user['email'] ?? '',
    'role'  => $user['role'] ?? 'viewer',
  ];
  session_regenerate_id(true);
}

function auth_logout() {
  $_SESSION = [];
  if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
  }
  session_destroy();
}

// ================== GUARDS ==================
function require_login($redirect = 'login') {
  if (!auth_check()) {
    header("Location: {$redirect}");
    exit;
  }
}

function require_role($roles, $redirect = 'login') {
  require_login($redirect);

  $u = auth_user();
  $roles = (array)$roles;

  if (!$u || !in_array($u['role'], $roles, true)) {
    http_response_code(403);
    echo "<h3 style='font-family:system-ui'>403 Forbidden</h3>";
    echo "<p>You don't have permission to access this page.</p>";
    exit;
  }
}

// ================== CSRF ==================
function csrf_token() {
  if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf_token'];
}

function csrf_field() {
  $t = csrf_token();
  // avoid calling h() to prevent redeclare collisions
  $safe = htmlspecialchars($t, ENT_QUOTES, 'UTF-8');
  return '<input type="hidden" name="csrf_token" value="'.$safe.'">';
}

function csrf_check() {
  $ok = isset($_POST['csrf_token'], $_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
  if (!$ok) {
    http_response_code(419);
    die("CSRF token mismatch.");
  }
}
