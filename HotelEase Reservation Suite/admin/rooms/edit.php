<?php
require_once __DIR__ . '/../../config/config.php';
$base = rtrim(BASE_URL, '/');

if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . $base . '/admin/');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
$room = null;
if ($id) {
    try {
        $stmt = getDB()->prepare('SELECT * FROM rooms WHERE id = ?');
        $stmt->execute([$id]);
        $room = $stmt->fetch();
    } catch (Exception $e) {}
}

if (!$room) {
    header('Location: ' . $base . '/admin/dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $roomType = trim($_POST['room_type'] ?? 'Standard');
    $description = trim($_POST['description'] ?? '');
    $capacity = (int)($_POST['capacity'] ?? 2);
    $pricePerNight = (float)($_POST['price_per_night'] ?? 0);
    $features = trim($_POST['features'] ?? '');
    $isAvailable = isset($_POST['is_available']) ? 1 : 0;
    $imageUrl = $room['image_url'];

    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
            $dir = __DIR__ . '/../../assets/photos/';
            $filename = 'room_' . time() . '_' . uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $dir . $filename)) {
                $imageUrl = $base . '/assets/photos/' . $filename;
            }
        }
    }

    if ($name && $pricePerNight > 0) {
        try {
            $stmt = getDB()->prepare('UPDATE rooms SET name=?, room_type=?, description=?, capacity=?, price_per_night=?, features=?, image_url=?, is_available=? WHERE id=?');
            $stmt->execute([$name, $roomType, $description, $capacity, $pricePerNight, $features, $imageUrl, $isAvailable, $id]);
            header('Location: ' . $base . '/admin/dashboard.php');
            exit;
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    } else {
        $error = 'Room name and price are required.';
    }
}

$pageTitle = 'Edit Room - Admin';
include __DIR__ . '/../includes/admin_header.php';
?>
<section style="min-height:100vh;background:linear-gradient(135deg,#0f1419,#1a1f26);padding:30px 0;margin-top:60px;">
    <div class="container" style="max-width:800px;">
        <div style="margin-bottom:30px;padding:20px;background:linear-gradient(135deg,#1a1f26,#242a31);border-radius:12px;border:1px solid rgba(76,175,80,0.2);">
            <h1 style="color:#4CAF50;font-size:2rem;margin:0;"><i class="fas fa-edit" style="margin-right:12px;"></i>Edit Room</h1>
        </div>
        <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data" style="background:linear-gradient(135deg,#1a1f26,#242a31);border-radius:12px;padding:30px;border:1px solid rgba(76,175,80,0.2);">
            <div class="mb-3">
                <label class="form-label" style="color:#4CAF50;">Room Image</label>
                <input type="file" name="image" accept="image/*" class="form-control" style="background:#0f1419;color:#e0e0e0;border:2px solid rgba(76,175,80,0.3);" />
                <?php if (!empty($room['image_url'])): ?><p class="text-muted small">Current: <img src="<?= htmlspecialchars($room['image_url']) ?>" alt="" style="max-height:80px;" /></p><?php endif; ?>
            </div>
            <div class="mb-3">
                <label class="form-label" style="color:#4CAF50;">Room Name *</label>
                <input type="text" name="name" value="<?= htmlspecialchars($room['name']) ?>" class="form-control" required style="background:#0f1419;color:#e0e0e0;border:2px solid rgba(76,175,80,0.3);" />
            </div>
            <div class="mb-3">
                <label class="form-label" style="color:#4CAF50;">Room Type</label>
                <select name="room_type" class="form-control" style="background:#0f1419;color:#e0e0e0;border:2px solid rgba(76,175,80,0.3);">
                    <?php foreach (['Single','Double','Suite','Deluxe','Premium'] as $t): ?>
                    <option value="<?= $t ?>" <?= ($room['room_type'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" style="color:#4CAF50;">Description</label>
                <textarea name="description" rows="4" class="form-control" style="background:#0f1419;color:#e0e0e0;border:2px solid rgba(76,175,80,0.3);"><?= htmlspecialchars($room['description'] ?? '') ?></textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label" style="color:#4CAF50;">Capacity</label>
                    <input type="number" name="capacity" value="<?= $room['capacity'] ?>" min="1" class="form-control" style="background:#0f1419;color:#e0e0e0;border:2px solid rgba(76,175,80,0.3);" />
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label" style="color:#4CAF50;">Price Per Night ($) *</label>
                    <input type="number" name="price_per_night" step="0.01" min="0" value="<?= $room['price_per_night'] ?>" class="form-control" required style="background:#0f1419;color:#e0e0e0;border:2px solid rgba(76,175,80,0.3);" />
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" style="color:#4CAF50;">Features (comma-separated)</label>
                <input type="text" name="features" value="<?= htmlspecialchars($room['features'] ?? '') ?>" class="form-control" style="background:#0f1419;color:#e0e0e0;border:2px solid rgba(76,175,80,0.3);" />
            </div>
            <div class="mb-4">
                <label class="form-check-label" style="color:#e0e0e0;">
                    <input type="checkbox" name="is_available" value="1" <?= ($room['is_available'] ?? 1) ? 'checked' : '' ?> class="form-check-input" /> Room is Available
                </label>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn" style="background:#4CAF50;color:#fff;">Save Changes</button>
                <a href="<?= $base ?>/admin/dashboard.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</section>
<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
