<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'About Us - HotelEase Reservation Suite';
$base = rtrim(BASE_URL, '/');
$teamMembers = getTeamMembers();
$totalRooms = 0;
$totalBookings = 0;
try {
    $pdo = getDB();
    $totalRooms = $pdo->query('SELECT COUNT(*) FROM rooms')->fetchColumn();
    $totalBookings = $pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn();
} catch (Exception $e) {}
$totalTeamMembers = count($teamMembers) ?: 3;
include __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>About HotelEase</h2>
            <p>Discover our story of hospitality and excellence</p>
        </div>
        <div class="row align-items-center mb-5">
            <div class="col-md-6">
                <img src="https://via.placeholder.com/500x400?text=About+Us" alt="About HotelEase" class="img-fluid rounded" style="border:1px solid rgba(76,175,80,0.2);" />
            </div>
            <div class="col-md-6">
                <h3 class="mb-3">Welcome to HotelEase</h3>
                <p>Founded in 2010, HotelEase has been committed to providing exceptional hospitality experiences for over a decade. Our mission is simple: to make every guest feel at home while enjoying the luxury and comfort they deserve.</p>
                <p>We understand that travel is about creating memories, and we're dedicated to making your stay unforgettable. With our prime locations, world-class amenities, and dedicated staff, HotelEase is your perfect destination.</p>
            </div>
        </div>
        <?php if (!empty($teamMembers)): ?>
        <div class="section-title mt-5">
            <h2>Our Team</h2>
            <p>Meet the talented people behind HotelEase</p>
        </div>
        <div class="team-grid">
            <?php foreach ($teamMembers as $m): ?>
            <div class="team-member">
                <div class="member-image" style="height:200px;background:url('<?= htmlspecialchars($m['image_url'] ?? '') ?>') center/cover;"></div>
                <div class="member-info">
                    <h3><?= htmlspecialchars($m['name']) ?></h3>
                    <p class="role"><?= htmlspecialchars($m['role']) ?></p>
                    <div class="social-links">
                        <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="section mt-5" style="background:linear-gradient(135deg,#4CAF50,#45a049);color:white;margin:60px 0;padding:40px;border-radius:12px;">
            <div class="container">
                <div class="row text-center">
                    <div class="col-md-4"><div style="font-size:2.5rem;font-weight:bold;"><?= $totalRooms ?></div><p>Luxury Rooms</p></div>
                    <div class="col-md-4"><div style="font-size:2.5rem;font-weight:bold;"><?= $totalBookings ?>+</div><p>Happy Guests</p></div>
                    <div class="col-md-4"><div style="font-size:2.5rem;font-weight:bold;"><?= $totalTeamMembers ?></div><p>Dedicated Staff</p></div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
