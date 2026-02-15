<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Contact Us - HotelEase Reservation Suite';
$base = rtrim(BASE_URL, '/');
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['Name'] ?? '');
    $email = trim($_POST['Email'] ?? '');
    $subject = trim($_POST['Subject'] ?? '');
    $message = trim($_POST['Message'] ?? '');
    if ($name && $email && $subject && $message) {
        $successMessage = 'Thank you! Your message has been sent. We will get back to you soon.';
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Get In Touch</h2>
            <p>We'd love to hear from you. Send us a message!</p>
        </div>
        <div class="row">
            <div class="col-md-6">
                <h4 class="mb-4">Send us a Message</h4>
                <form method="post">
                    <div class="form-group"><label for="Name">Your Name *</label><input type="text" id="Name" name="Name" class="form-control" required /></div>
                    <div class="form-group"><label for="Email">Email *</label><input type="email" id="Email" name="Email" class="form-control" required /></div>
                    <div class="form-group"><label for="Phone">Phone</label><input type="tel" id="Phone" name="Phone" class="form-control" /></div>
                    <div class="form-group"><label for="Subject">Subject *</label><input type="text" id="Subject" name="Subject" class="form-control" required /></div>
                    <div class="form-group"><label for="Message">Message *</label><textarea id="Message" name="Message" class="form-control" rows="5" required></textarea></div>
                    <?php if ($successMessage): ?><div class="alert alert-success"><?= htmlspecialchars($successMessage) ?></div><?php endif; ?>
                    <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-paper-plane"></i> Send Message</button>
                </form>
            </div>
            <div class="col-md-6">
                <h4 class="mb-4">Contact Information</h4>
                <div class="mb-4">
                    <h6><i class="fas fa-map-marker-alt"></i> Address</h6>
                    <p>HotelEase Reservation Suite<br>123 Hotel Street<br>Downtown District<br>City, State 12345</p>
                </div>
                <div class="mb-4">
                    <h6><i class="fas fa-phone"></i> Phone</h6>
                    <p>Main: +1 (555) 123-4567<br>Reservations: +1 (555) 123-4568</p>
                </div>
                <div class="mb-4">
                    <h6><i class="fas fa-envelope"></i> Email</h6>
                    <p>info@hotelease.com<br>bookings@hotelease.com</p>
                </div>
                <div class="mb-4">
                    <h6><i class="fas fa-clock"></i> Business Hours</h6>
                    <p>Monday - Friday: 8:00 AM - 6:00 PM<br>Saturday: 9:00 AM - 5:00 PM</p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
