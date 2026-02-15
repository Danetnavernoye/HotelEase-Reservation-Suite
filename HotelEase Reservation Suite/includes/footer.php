<?php $base = rtrim(BASE_URL, '/'); ?>
</main>
<footer style="font-family:'Inter',sans-serif;">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h4 style="font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;letter-spacing:0.8px;color:#4CAF50;display:flex;align-items:center;gap:10px;">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 240' width='40' height='48'%3E%3Ccircle cx='100' cy='100' r='95' fill='%23001a33' stroke='%234CAF50' stroke-width='2'/%3E%3Crect x='40' y='110' width='120' height='20' rx='5' fill='%234CAF50'/%3E%3C/svg%3E" alt="HotelEase" style="height:40px;width:auto;" /> HotelEase
                </h4>
                <p style="color:#b0b0b0;font-weight:400;font-size:0.95rem;line-height:1.7;">Your perfect destination for luxury and comfort. Experience world-class hospitality.</p>
            </div>
            <div class="footer-section">
                <h4 style="font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;letter-spacing:0.8px;color:#4CAF50;">Quick Links</h4>
                <ul>
                    <li><a href="<?= $base ?>/index.php" style="font-weight:500;font-size:0.95rem;color:#b0b0b0;">Home</a></li>
                    <li><a href="<?= $base ?>/rooms.php" style="font-weight:500;font-size:0.95rem;color:#b0b0b0;">Rooms</a></li>
                    <li><a href="<?= $base ?>/about.php" style="font-weight:500;font-size:0.95rem;color:#b0b0b0;">About Us</a></li>
                    <li><a href="<?= $base ?>/contact.php" style="font-weight:500;font-size:0.95rem;color:#b0b0b0;">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4 style="font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;letter-spacing:0.8px;color:#4CAF50;">Contact Info</h4>
                <ul>
                    <li style="font-weight:500;font-size:0.95rem;color:#b0b0b0;"><i class="fas fa-map-marker-alt"></i> 123 Hotel St, City</li>
                    <li style="font-weight:500;font-size:0.95rem;color:#b0b0b0;"><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                    <li style="font-weight:500;font-size:0.95rem;color:#b0b0b0;"><i class="fas fa-envelope"></i> info@hotelease.com</li>
                </ul>
            </div>
            <div class="footer-section">
                <h4 style="font-family:'Playfair Display',serif;font-size:1.1rem;font-weight:700;letter-spacing:0.8px;color:#4CAF50;">Follow Us</h4>
                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p style="font-weight:400;font-size:0.9rem;color:#707070;">&copy; <?= date('Y') ?> HotelEase Reservation Suite. All rights reserved.</p>
        </div>
    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base ?>/assets/js/main.js"></script>
<?php if (isset($pageScripts)) echo $pageScripts; ?>
</body>
</html>
