<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Booking Confirmation - HotelEase Reservation Suite';
$base = rtrim(BASE_URL, '/');
$booking = null;
$roomName = '';
$pricePerNight = 0;
$numberOfNights = 0;

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare('SELECT b.*, r.name as room_name, r.price_per_night FROM bookings b JOIN rooms r ON b.room_id=r.id WHERE b.id=?');
        $stmt->execute([$id]);
        $booking = $stmt->fetch();
        if ($booking) {
            $roomName = $booking['room_name'];
            $pricePerNight = $booking['price_per_night'];
            $numberOfNights = (new DateTime($booking['check_out_date']))->diff(new DateTime($booking['check_in_date']))->days;
        }
    } catch (Exception $e) {}
}
include __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <div style="font-size:4rem;color:#28a745;"><i class="fas fa-check-circle"></i></div>
            <h2>Booking Confirmed!</h2>
            <p class="text-muted">Your reservation has been successfully created.</p>
        </div>
        <?php if ($booking): ?>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg" style="background:linear-gradient(135deg,#1a1f26,#242a31);border:1px solid rgba(76,175,80,0.2);">
                    <div class="card-header" style="background:#4CAF50;color:#fff;"><h5 class="card-title mb-0">Booking Details</h5></div>
                    <div class="card-body" style="color:#e0e0e0;">
                        <div class="row mb-3">
                            <div class="col-md-6"><p><strong>Booking ID:</strong></p><p style="font-size:1.2rem;color:#4CAF50;"><?= $booking['id'] ?></p></div>
                            <div class="col-md-6"><p><strong>Status:</strong></p><p><span class="badge bg-success"><?= htmlspecialchars($booking['status']) ?></span></p></div>
                        </div>
                        <hr style="border-color:rgba(76,175,80,0.3);" />
                        <h6 class="mb-3">Guest Information</h6>
                        <div class="row mb-3">
                            <div class="col-md-6"><p><strong>Guest Name:</strong> <?= htmlspecialchars($booking['guest_name']) ?></p><p><strong>Email:</strong> <?= htmlspecialchars($booking['email']) ?></p></div>
                            <div class="col-md-6"><p><strong>Phone:</strong> <?= htmlspecialchars($booking['phone']) ?></p><p><strong>Guests:</strong> <?= $booking['adults'] ?> Adults, <?= $booking['children'] ?> Children</p></div>
                        </div>
                        <hr style="border-color:rgba(76,175,80,0.3);" />
                        <h6 class="mb-3">Room Information</h6>
                        <div class="row mb-3">
                            <div class="col-md-6"><p><strong>Room:</strong> <?= htmlspecialchars($roomName) ?></p><p><strong>Check-In:</strong> <?= $booking['check_in_date'] ?></p></div>
                            <div class="col-md-6"><p><strong>Check-Out:</strong> <?= $booking['check_out_date'] ?></p><p><strong>Nights:</strong> <?= $numberOfNights ?></p></div>
                        </div>
                        <hr style="border-color:rgba(76,175,80,0.3);" />
                        <div class="row">
                            <div class="col-md-6"><p><strong>Room Rate:</strong> $<?= number_format($pricePerNight, 2) ?>/night</p></div>
                            <div class="col-md-6 text-end"><p style="font-size:1.3rem;"><strong>Total: $<?= number_format($booking['total_price'], 2) ?></strong></p></div>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-5">
                    <a href="<?= $base ?>/index.php" class="btn btn-primary btn-lg me-2"><i class="fas fa-home"></i> Back to Home</a>
                    <a href="<?= $base ?>/rooms.php" class="btn btn-outline-primary btn-lg"><i class="fas fa-door-open"></i> View Other Rooms</a>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="alert alert-warning">
            <h4>Booking Not Found</h4>
            <p>We couldn't find the booking. Please check the ID and try again.</p>
            <a href="<?= $base ?>/book.php" class="btn btn-primary">Make a New Booking</a>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
