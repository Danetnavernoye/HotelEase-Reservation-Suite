<?php
session_start();

// Database configuration - adjust for your XAMPP MySQL
define('DB_HOST', 'localhost');
define('DB_NAME', 'hotelease_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Base URL - adjust if needed
define('BASE_URL', '/HotelEase%20Reservation%20Suite');
define('ASSETS_URL', BASE_URL . '/assets');

// Database connection
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die('Database connection failed: ' . $e->getMessage());
        }
    }
    return $pdo;
}

// Helper: fetch rooms
function getRooms($availableOnly = false) {
    try {
        $pdo = getDB();
        $sql = 'SELECT * FROM rooms';
        if ($availableOnly) $sql .= ' WHERE is_available = 1';
        $sql .= ' ORDER BY name';
        return $pdo->query($sql)->fetchAll();
    } catch (Exception $e) { return []; }
}

// Helper: fetch facilities
function getFacilities() {
    try { return getDB()->query('SELECT * FROM facilities ORDER BY name')->fetchAll(); }
    catch (Exception $e) { return []; }
}

// Helper: fetch testimonials
function getTestimonials($limit = 3) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare('SELECT * FROM testimonials ORDER BY id LIMIT ?');
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (Exception $e) { return []; }
}

// Helper: fetch team members
function getTeamMembers() {
    try { return getDB()->query('SELECT * FROM team_members ORDER BY name')->fetchAll(); }
    catch (Exception $e) { return []; }
}
