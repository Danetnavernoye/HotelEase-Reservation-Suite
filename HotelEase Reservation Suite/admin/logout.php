<?php
require_once __DIR__ . '/../config/config.php';
unset($_SESSION['admin_id'], $_SESSION['AdminUsername']);
$base = rtrim(BASE_URL, '/');
header('Location: ' . $base . '/admin/');
exit;
