<?php
/**
 * Run this once to create database and default admin.
 * Visit: http://localhost/HotelEase%20Reservation%20Suite/database/setup.php
 * Default admin: username=admin, password=admin123
 */
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'hotelease_db';

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    $pdo->exec("USE `$dbname`");
    
    $sql = file_get_contents(__DIR__ . '/schema.sql');
    $sql = preg_replace('/CREATE DATABASE.*?;/s', '', $sql);
    $sql = preg_replace('/USE.*?;/s', '', $sql);
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $stmt) {
        if (!empty($stmt) && stripos($stmt, 'INSERT INTO admins') === false) {
            $pdo->exec($stmt);
        }
    }
    
    // Create admin with proper hash
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO admins (username, password_hash) VALUES ('admin', ?) ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)");
    $stmt->execute([$hash]);
    
    echo "<h2>Setup complete!</h2>";
    echo "<p>Database created. Admin login: <strong>admin</strong> / <strong>admin123</strong></p>";
    $base = '/HotelEase%20Reservation%20Suite';
    echo "<p><a href='$base'>Go to Home</a> | <a href='$base/admin/'>Admin Login</a></p>";
    echo "<p style='color:red'>Delete this file (database/setup.php) for security.</p>";
} catch (Exception $e) {
    die("Error: " . $e->getMessage());
}
