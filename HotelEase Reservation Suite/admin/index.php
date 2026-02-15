<?php
require_once __DIR__ . '/../config/config.php';
$base = rtrim(BASE_URL, '/');

if (isset($_SESSION['admin_id'])) {
    header('Location: ' . $base . '/admin/dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['Username'] ?? '');
    $password = $_POST['Password'] ?? '';
    if ($username && $password) {
        try {
            $pdo = getDB();
            $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = ?');
            $stmt->execute([$username]);
            $admin = $stmt->fetch();
            if ($admin && password_verify($password, $admin['password_hash'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['AdminUsername'] = $admin['username'];
                header('Location: ' . $base . '/admin/dashboard.php');
                exit;
            }
        } catch (Exception $e) {}
        $error = 'Invalid username or password.';
    } else {
        $error = 'Please enter username and password.';
    }
}
$pageTitle = 'Admin Login - HotelEase';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" /><meta name="viewport" content="width=device-width,initial-scale=1" />
    <title><?= $pageTitle ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins&family=Inter&family=Playfair+Display&display=swap" rel="stylesheet" />
</head>
<body style="min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#0f1419,#1a1f26);padding:20px;font-family:'Inter',sans-serif;">
<div class="container" style="max-width:450px;">
    <div style="background:linear-gradient(135deg,#1a1f26,#242a31);border-radius:16px;padding:40px;box-shadow:0 20px 60px rgba(0,0,0,0.5);border:1px solid rgba(76,175,80,0.2);">
        <div style="text-align:center;margin-bottom:30px;">
            <h1 style="color:#4CAF50;font-size:2rem;font-weight:900;font-family:'Playfair Display',serif;"><i class="fas fa-lock" style="margin-right:10px;"></i>Admin Dashboard</h1>
            <p style="color:#b0b0b0;">Secure admin access</p>
        </div>
        <form method="post">
            <div class="mb-3">
                <label for="Username" style="color:#4CAF50;font-weight:600;">Username</label>
                <input type="text" id="Username" name="Username" class="form-control" placeholder="Enter admin username" required style="background:#0f1419;color:#e0e0e0;border:2px solid rgba(76,175,80,0.3);" />
            </div>
            <div class="mb-3">
                <label for="Password" style="color:#4CAF50;font-weight:600;">Password</label>
                <input type="password" id="Password" name="Password" class="form-control" placeholder="Enter admin password" required style="background:#0f1419;color:#e0e0e0;border:2px solid rgba(76,175,80,0.3);" />
            </div>
            <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
            <button type="submit" class="btn w-100" style="background:linear-gradient(135deg,#4CAF50,#45a049);color:#fff;padding:12px;font-weight:700;"><i class="fas fa-sign-in-alt" style="margin-right:8px;"></i>Sign In</button>
        </form>
        <div style="text-align:center;margin-top:25px;padding-top:20px;border-top:1px solid rgba(76,175,80,0.2);">
            <a href="<?= $base ?>/index.php" style="color:#4CAF50;text-decoration:none;"><i class="fas fa-arrow-left" style="margin-right:6px;"></i>Back to Home</a>
        </div>
    </div>
</div>
</body>
</html>
