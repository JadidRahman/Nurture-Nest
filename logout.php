<?php
require_once __DIR__ . '/auth.php';

auth_logout();

// slug redirect
header("Location: login");
exit;
