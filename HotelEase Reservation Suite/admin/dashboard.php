<?php
require_once __DIR__ . '/../config/config.php';
$base = rtrim(BASE_URL, '/');

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . $base . '/admin/');
    exit;
}

$totalRooms = 0; $availableRooms = 0; $bookedRooms = 0; $rooms = [];
try {
    $pdo = getDB();
    $totalRooms = $pdo->query('SELECT COUNT(*) FROM rooms')->fetchColumn();
    $availableRooms = $pdo->query('SELECT COUNT(*) FROM rooms WHERE is_available = 1')->fetchColumn();
    $bookedRooms = $totalRooms - $availableRooms;
    $rooms = $pdo->query('SELECT * FROM rooms ORDER BY name')->fetchAll();
} catch (Exception $e) {
    $errorMsg = $e->getMessage();
}
$pageTitle = 'Admin Dashboard - HotelEase';
include __DIR__ . '/includes/admin_header.php';
?>
<section style="min-height:100vh;background:linear-gradient(135deg,#0f1419,#1a1f26);padding:30px 0;margin-top:60px;">
    <div class="container-fluid" style="padding:0 20px;">
        <?php if (!empty($errorMsg)): ?>
        <div class="alert alert-danger">Database Error: <?= htmlspecialchars($errorMsg) ?>. Run <a href="<?= $base ?>/database/setup.php">setup.php</a> first.</div>
        <?php endif; ?>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;padding:20px;background:linear-gradient(135deg,#1a1f26,#242a31);border-radius:12px;border:1px solid rgba(76,175,80,0.2);flex-wrap:wrap;gap:20px;">
            <div>
                <h1 style="color:#4CAF50;font-size:2rem;font-weight:900;margin:0;"><i class="fas fa-tachometer-alt" style="margin-right:12px;"></i>Admin Dashboard</h1>
                <p style="color:#b0b0b0;margin:8px 0 0 0;">Welcome, <strong><?= htmlspecialchars($_SESSION['AdminUsername'] ?? 'Admin') ?></strong></p>
            </div>
            <a href="<?= $base ?>/admin/logout.php" class="btn btn-danger" style="background:linear-gradient(135deg,#F44336,#D32F2F);color:#fff;padding:10px 20px;border:none;border-radius:8px;text-decoration:none;"><i class="fas fa-sign-out-alt" style="margin-right:8px;"></i>Logout</a>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;margin-bottom:30px;">
            <div style="background:linear-gradient(135deg,#1a1f26,#242a31);border-radius:12px;padding:20px;border:1px solid rgba(76,175,80,0.2);">
                <p style="color:#b0b0b0;font-size:0.9rem;margin:0;">Total Rooms</p>
                <h2 style="color:#4CAF50;font-size:2.5rem;font-weight:900;margin:8px 0 0 0;"><?= $totalRooms ?></h2>
            </div>
            <div style="background:linear-gradient(135deg,#1a1f26,#242a31);border-radius:12px;padding:20px;border:1px solid rgba(76,175,80,0.2);">
                <p style="color:#b0b0b0;font-size:0.9rem;margin:0;">Available Rooms</p>
                <h2 style="color:#2196F3;font-size:2.5rem;font-weight:900;margin:8px 0 0 0;"><?= $availableRooms ?></h2>
            </div>
            <div style="background:linear-gradient(135deg,#1a1f26,#242a31);border-radius:12px;padding:20px;border:1px solid rgba(76,175,80,0.2);">
                <p style="color:#b0b0b0;font-size:0.9rem;margin:0;">Booked Rooms</p>
                <h2 style="color:#FF9800;font-size:2.5rem;font-weight:900;margin:8px 0 0 0;"><?= $bookedRooms ?></h2>
            </div>
        </div>
        <div style="background:linear-gradient(135deg,#1a1f26,#242a31);border-radius:12px;padding:25px;border:1px solid rgba(76,175,80,0.2);">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:25px;border-bottom:1px solid rgba(76,175,80,0.2);padding-bottom:15px;flex-wrap:wrap;gap:15px;">
                <h2 style="color:#4CAF50;font-size:1.5rem;margin:0;"><i class="fas fa-list" style="margin-right:12px;"></i>Room Management</h2>
                <a href="<?= $base ?>/admin/rooms/create.php" class="btn" style="background:linear-gradient(135deg,#4CAF50,#45a049);color:#fff;padding:10px 20px;border:none;border-radius:8px;text-decoration:none;font-weight:600;"><i class="fas fa-plus" style="margin-right:8px;"></i>Add New Room</a>
            </div>
            <?php if (!empty($rooms)): ?>
            <div style="overflow-x:auto;">
                <table style="width:100%;border-collapse:collapse;color:#e0e0e0;">
                    <thead>
                        <tr style="background:rgba(76,175,80,0.1);border-bottom:2px solid rgba(76,175,80,0.3);">
                            <th style="padding:12px;text-align:left;">Room Name</th>
                            <th style="padding:12px;text-align:left;">Type</th>
                            <th style="padding:12px;text-align:left;">Price</th>
                            <th style="padding:12px;text-align:left;">Capacity</th>
                            <th style="padding:12px;text-align:left;">Status</th>
                            <th style="padding:12px;text-align:center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rooms as $r): ?>
                        <tr style="border-bottom:1px solid rgba(76,175,80,0.1);">
                            <td style="padding:12px;"><?= htmlspecialchars($r['name']) ?></td>
                            <td style="padding:12px;color:#b0b0b0;"><?= htmlspecialchars($r['room_type'] ?? 'Standard') ?></td>
                            <td style="padding:12px;color:#4CAF50;">$<?= number_format($r['price_per_night'], 2) ?></td>
                            <td style="padding:12px;color:#b0b0b0;"><?= $r['capacity'] ?> guests</td>
                            <td style="padding:12px;">
                                <span style="background:<?= $r['is_available'] ? 'rgba(76,175,80,0.2)' : 'rgba(255,152,0,0.2)' ?>;color:<?= $r['is_available'] ? '#4CAF50' : '#FF9800' ?>;padding:4px 12px;border-radius:20px;font-size:0.8rem;"><?= $r['is_available'] ? 'Available' : 'Booked' ?></span>
                            </td>
                            <td style="padding:12px;text-align:center;">
                                <a href="<?= $base ?>/admin/rooms/edit.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-primary me-1" style="text-decoration:none;">Edit</a>
                                <a href="<?= $base ?>/admin/rooms/delete.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-danger" style="text-decoration:none;" onclick="return confirm('Delete this room?');">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div style="text-align:center;padding:40px;color:#b0b0b0;">
                <p>No rooms found. <a href="<?= $base ?>/admin/rooms/create.php" style="color:#4CAF50;">Create first room</a></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/admin_footer.php'; ?>
