<?php
require_once __DIR__ . '/../../config/config.php';
$base = rtrim(BASE_URL, '/');

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . $base . '/admin/');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    try {
        getDB()->prepare('DELETE FROM rooms WHERE id = ?')->execute([$id]);
    } catch (Exception $e) {}
}
header('Location: ' . $base . '/admin/dashboard.php');
exit;
