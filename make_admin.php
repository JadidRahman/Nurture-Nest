<?php
require_once __DIR__ . "/config.php"; // must create $mysqli + session_start

$plain = "Admin@1234";
$hash  = password_hash($plain, PASSWORD_BCRYPT);

$email = "admin@nurturenest.com";
$name  = "Admin";
$role  = "admin";

$stmt = $mysqli->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();
$exists = $res && $res->fetch_assoc();
$stmt->close();

if ($exists) {
  $stmt = $mysqli->prepare("UPDATE users SET password=?, is_active=1, role=? WHERE email=?");
  $stmt->bind_param("sss", $hash, $role, $email);
  $stmt->execute();
  $stmt->close();
  echo "✅ Admin password UPDATED.<br>New hash: <code>{$hash}</code>";
} else {
  $stmt = $mysqli->prepare("INSERT INTO users (name,email,password,role,is_active) VALUES (?,?,?,?,1)");
  $stmt->bind_param("ssss", $name, $email, $hash, $role);
  $stmt->execute();
  $stmt->close();
  echo "✅ Admin user CREATED.<br>Hash: <code>{$hash}</code>";
}
