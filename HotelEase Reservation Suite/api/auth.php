<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';

$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true) ?? [];

if ($action === 'login') {
    $username = $input['username'] ?? '';
    $password = $input['password'] ?? '';
    if (!$username || !$password) {
        echo json_encode(['success' => false, 'error' => 'Username and password required']);
        exit;
    }
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare('SELECT id, username, password_hash FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Invalid username or password']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => 'Login failed']);
    }
} elseif ($action === 'register') {
    $username = trim($input['username'] ?? '');
    $email = trim($input['email'] ?? '');
    $password = $input['password'] ?? '';
    if (!$username || !$email || !$password) {
        echo json_encode(['success' => false, 'error' => 'All fields required']);
        exit;
    }
    if (strlen($username) < 3) {
        echo json_encode(['success' => false, 'error' => 'Username must be at least 3 characters']);
        exit;
    }
    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'error' => 'Password must be at least 6 characters']);
        exit;
    }
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'error' => 'Username or email already exists']);
            exit;
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)');
        $stmt->execute([$username, $email, $hash]);
        echo json_encode(['success' => true]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => 'Registration failed. Database may not be set up.']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid action']);
}
