<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Home - HotelEase Reservation Suite';
$base = rtrim(BASE_URL, '/');
$facilities = getFacilities();
$testimonials = getTestimonials(3);
$featuredRooms = getRooms(true);
// Fallback featured rooms if DB empty
if (empty($featuredRooms)) {
    $featuredRooms = [
        ['id'=>1,'name'=>'Deluxe Ocean View','price_per_night'=>299,'description'=>'Stunning ocean views','image_url'=>$base.'/assets/photos/F1Rm.png','capacity'=>2,'features'=>'2 Guests, King Bed, Balcony'],
        ['id'=>2,'name'=>'Premium Executive','price_per_night'=>449,'description'=>'Spacious suite with separate living area','image_url'=>$base.'/assets/photos/F2Rm.png','capacity'=>4,'features'=>'4 Guests, Twin Beds, Lounge'],
        ['id'=>3,'name'=>'Family Suite','price_per_night'=>599,'description'=>'Perfect for families','image_url'=>$base.'/assets/photos/F3Rm.png','capacity'=>6,'features'=>'6 Guests, Multi-Bed, Kitchen'],
    ];
}
include __DIR__ . '/includes/header.php';
?>
<!-- Welcome Modal -->
<div id="welcomeModal" class="modal fade" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:630px;">
        <div class="modal-content" style="background:rgba(20,40,20,0.85);border-radius:20px;overflow:hidden;">
            <div style="display:flex;height:auto;">
                <div class="login-form-container" style="flex:1;padding:28px;border-right:1px solid rgba(255,255,255,0.1);">
                    <h2 style="color:#fff;font-size:19px;font-weight:600;margin-bottom:21px;text-align:center;">Login</h2>
                    <form onsubmit="return handleLoginSubmit(event)">
                        <div style="margin-bottom:14px;"><label style="display:block;color:#b8d4b8;margin-bottom:5px;font-size:10px;">Username</label>
                            <input type="text" name="username" placeholder="Enter username" required style="width:100%;padding:10px;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.1);border-radius:7px;color:#fff;" /></div>
                        <div style="margin-bottom:14px;"><label style="display:block;color:#b8d4b8;margin-bottom:5px;font-size:10px;">Password</label>
                            <input type="password" name="password" placeholder="Enter password" required style="width:100%;padding:10px;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.1);border-radius:7px;color:#fff;" /></div>
                        <button type="submit" style="width:100%;padding:10px;background:#4CAF50;border:none;border-radius:7px;color:#fff;font-weight:500;cursor:pointer;">Sign in</button>
                    </form>
                    <p style="text-align:center;margin-top:17px;color:#b8d4b8;font-size:10px;">Don't have an account? <a href="#" onclick="switchToRegister();return false;" style="color:#4CAF50;">Register</a></p>
                </div>
                <div class="register-form-container" style="flex:1;padding:28px;display:none;">
                    <h2 style="color:#fff;font-size:19px;font-weight:600;margin-bottom:21px;text-align:center;">Register</h2>
                    <form onsubmit="return handleRegisterSubmit(event)">
                        <div style="margin-bottom:14px;"><label style="display:block;color:#b8d4b8;margin-bottom:5px;font-size:10px;">Username</label>
                            <input type="text" name="username" placeholder="Create username" required style="width:100%;padding:10px;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.1);border-radius:7px;color:#fff;" /></div>
                        <div style="margin-bottom:14px;"><label style="display:block;color:#b8d4b8;margin-bottom:5px;font-size:10px;">Email</label>
                            <input type="email" name="email" placeholder="Enter email" required style="width:100%;padding:10px;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.1);border-radius:7px;color:#fff;" /></div>
                        <div style="margin-bottom:14px;"><label style="display:block;color:#b8d4b8;margin-bottom:5px;font-size:10px;">Password</label>
                            <input type="password" name="password" placeholder="Create password" required style="width:100%;padding:10px;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.1);border-radius:7px;color:#fff;" /></div>
                        <div style="margin-bottom:14px;"><label style="display:block;color:#b8d4b8;margin-bottom:5px;font-size:10px;">Confirm Password</label>
                            <input type="password" name="confirmPassword" placeholder="Confirm password" required style="width:100%;padding:10px;background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.1);border-radius:7px;color:#fff;" /></div>
                        <label style="display:flex;align-items:center;gap:8px;color:#b8d4b8;font-size:10px;margin-bottom:14px;"><input type="checkbox" name="agreeToTerms" required /> I agree to terms</label>
                        <button type="submit" style="width:100%;padding:10px;background:#4CAF50;border:none;border-radius:7px;color:#fff;font-weight:500;cursor:pointer;">Sign Up</button>
                    </form>
                    <p style="text-align:center;margin-top:17px;color:#b8d4b8;font-size:10px;">Already have an account? <a href="#" onclick="switchToLogin();return false;" style="color:#4CAF50;">Login</a></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hero -->
<section class="hero-section d-flex align-items-center justify-content-center text-center text-white" style="height:100vh;position:relative;overflow:hidden;">
    <video autoplay muted loop playsinline style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;">
        <source src="<?= $base ?>/assets/videos/Luxury Resort Video.mp4" type="video/mp4">Your browser does not support video.
    </video>
    <div class="hero-overlay" style="position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(15,20,25,0.55);"></div>
    <div class="hero-content container position-relative z-index-1">
        <h1 class="display-4 fw-bold mb-3" style="text-shadow:2px 2px 4px rgba(0,0,0,0.7);color:#4CAF50;font-size:4.5rem;font-weight:900;">Welcome to HotelEase</h1>
        <p class="lead mb-4" style="font-size:1.5rem;color:#e0e0e0;">Your Perfect Stay Awaits</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="<?= $base ?>/book.php" class="btn btn-primary btn-lg px-4 py-2 hero-btn-primary">Book Now</a>
            <a href="<?= $base ?>/rooms.php" class="btn btn-outline-light btn-lg px-4 py-2 hero-btn-secondary">View Rooms</a>
        </div>
    </div>
</section>

<!-- Search Bar -->
<div class="search-bar py-5" style="background:linear-gradient(135deg,#1a1f26 0%,#242a31 100%);">
    <div class="container">
        <h3 class="text-center mb-4 fw-bold" style="color:#4CAF50;">Find Your Perfect Room</h3>
        <div class="row g-3 justify-content-center">
            <div class="col-md-3">
                <label class="form-label fw-semibold" style="color:#4CAF50;">Check-In</label>
                <input type="date" id="checkInDate" class="form-control rounded-pill" style="background:#0f1419;color:#e0e0e0;border:2px solid rgba(76,175,80,0.3);" />
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold" style="color:#4CAF50;">Check-Out</label>
                <input type="date" id="checkOutDate" class="form-control rounded-pill" style="background:#0f1419;color:#e0e0e0;border:2px solid rgba(76,175,80,0.3);" />
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold" style="color:#4CAF50;">Guests</label>
                <input type="number" id="guests" class="form-control rounded-pill" style="background:#0f1419;color:#e0e0e0;border:2px solid rgba(76,175,80,0.3);" min="1" value="1" />
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-primary w-100 rounded-pill fw-bold" onclick="searchRooms()" style="background:linear-gradient(135deg,#4CAF50,#45a049);border:none;">Search</button>
            </div>
        </div>
    </div>
</div>

<!-- Featured Rooms -->
<section class="section py-5" style="background:#0f1419;">
    <div class="container">
        <div class="section-title text-center mb-5">
            <h2 class="fw-bold mb-3" style="color:#4CAF50;">Featured Rooms</h2>
            <p class="lead text-muted" style="color:#b0b0b0;">Discover our handpicked luxury accommodations</p>
        </div>
        <div class="featured-rooms-scroll-wrapper" style="position:relative;">
            <button class="scroll-nav-btn" onclick="scrollFeaturedRooms(-400)" style="position:absolute;left:0;top:50%;transform:translateY(-50%);z-index:10;width:50px;height:50px;border-radius:50%;background:#4CAF50;border:none;color:#fff;cursor:pointer;"><i class="fas fa-chevron-left"></i></button>
            <div class="featured-rooms-carousel" id="featuredRoomsCarousel" style="overflow-x:auto;display:flex;gap:20px;padding:20px 60px;scroll-behavior:smooth;">
                <?php foreach (array_slice($featuredRooms, 0, 5) as $r): 
                    $img = !empty($r['image_url']) ? $r['image_url'] : $base.'/assets/photos/F1Rm.png';
                    $price = $r['price_per_night'] ?? 299;
                    $feats = $r['features'] ?? 'WiFi, TV';
                ?>
                <div class="featured-room-item" style="flex:0 0 320px;min-width:320px;">
                    <div class="room-item-card" style="background:linear-gradient(135deg,#1a1f26,#242a31);border-radius:12px;overflow:hidden;border:1px solid rgba(76,175,80,0.2);">
                        <div style="height:220px;overflow:hidden;"><img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($r['name']) ?>" style="width:100%;height:100%;object-fit:cover;" /></div>
                        <div style="padding:16px;">
                            <h4 style="color:#4CAF50;font-size:1.25rem;margin-bottom:8px;"><?= htmlspecialchars($r['name']) ?></h4>
                            <p style="color:#b0b0b0;font-size:0.85rem;margin-bottom:10px;"><?= htmlspecialchars($r['description'] ?? '') ?></p>
                            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:10px;">
                                <?php foreach (explode(',', $feats) as $f): ?><span class="room-feature-tag" style="background:rgba(76,175,80,0.15);color:#4CAF50;padding:4px 10px;border-radius:15px;font-size:0.75rem;"><?= trim($f) ?></span><?php endforeach; ?>
                            </div>
                            <div style="display:flex;justify-content:space-between;align-items:center;border-top:1px solid rgba(76,175,80,0.2);padding-top:10px;">
                                <span style="color:#4CAF50;font-size:1.3rem;font-weight:700;">$<?= number_format($price) ?></span><span style="color:#b0b0b0;font-size:0.75rem;">/night</span>
                                <a href="<?= $base ?>/book.php?roomId=<?= $r['id'] ?>" class="btn btn-sm" style="background:#4CAF50;color:#fff;padding:8px 16px;border-radius:8px;">Book</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <button class="scroll-nav-btn" onclick="scrollFeaturedRooms(400)" style="position:absolute;right:0;top:50%;transform:translateY(-50%);z-index:10;width:50px;height:50px;border-radius:50%;background:#4CAF50;border:none;color:#fff;cursor:pointer;"><i class="fas fa-chevron-right"></i></button>
        </div>
    </div>
</section>

<!-- Facilities -->
<?php if (!empty($facilities)): ?>
<section class="section py-5" style="background:linear-gradient(135deg,#1a1f26,#242a31);">
    <div class="container">
        <div class="section-title text-center mb-5">
            <h2 class="fw-bold mb-3" style="color:#4CAF50;">Our Facilities</h2>
            <p class="lead text-muted" style="color:#b0b0b0;">World-class amenities</p>
        </div>
        <div class="row g-4">
            <?php foreach ($facilities as $f): ?>
            <div class="col-lg-3 col-md-6">
                <div class="facility-card card h-100 shadow-sm border-0 text-center p-4 rounded-3" style="background:linear-gradient(135deg,#242a31,#1a1f26);border:1px solid rgba(76,175,80,0.2);">
                    <div class="facility-icon mb-3" style="font-size:3rem;color:#4CAF50;"><i class="fas <?= htmlspecialchars($f['icon']) ?>"></i></div>
                    <h3 class="card-title fw-bold mb-2" style="color:#4CAF50;"><?= htmlspecialchars($f['name']) ?></h3>
                    <p class="card-text text-muted" style="color:#b0b0b0;"><?= htmlspecialchars($f['description']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Testimonials -->
<?php if (!empty($testimonials)): ?>
<section class="section py-5" style="background:#0f1419;">
    <div class="container">
        <div class="section-title text-center mb-5">
            <h2 class="fw-bold mb-3" style="color:#4CAF50;">Guest Reviews</h2>
            <p class="lead text-muted" style="color:#b0b0b0;">What our guests say</p>
        </div>
        <div class="row g-4">
            <?php foreach ($testimonials as $t): ?>
            <div class="col-lg-4">
                <div class="testimonial-card card h-100 shadow-lg border-0 p-4 rounded-3" style="background:linear-gradient(135deg,#1a1f26,#242a31);border:1px solid rgba(76,175,80,0.2);">
                    <p style="color:#b0b0b0;font-style:italic;line-height:1.8;"><?= htmlspecialchars($t['review']) ?></p>
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle me-3" style="width:50px;height:50px;background:url('<?= htmlspecialchars($t['image_url'] ?? '') ?>') center/cover;border:2px solid #4CAF50;"></div>
                        <div>
                            <h4 class="mb-1" style="color:#e0e0e0;"><?= htmlspecialchars($t['name']) ?></h4>
                            <div><?php for($i=0;$i<($t['rating']??5);$i++) echo '<i class="fas fa-star" style="color:#FFD700;"></i>'; ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA -->
<section class="section py-5 text-white" style="background:linear-gradient(135deg,#4CAF50,#45a049);">
    <div class="container text-center">
        <h2 class="display-5 fw-bold mb-3">Ready for your next adventure?</h2>
        <p class="lead mb-4">Book your stay with us today</p>
        <a href="<?= $base ?>/book.php" class="btn btn-light btn-lg px-5 py-3 rounded-pill fw-bold" style="color:#4CAF50;">Book Your Room</a>
    </div>
</section>

<script>
function handleLoginSubmit(e){e.preventDefault();var f=e.target;var u=f.querySelector('[name=username]').value;var p=f.querySelector('[name=password]').value;
fetch('<?= $base ?>/api/auth.php?action=login',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({username:u,password:p})})
.then(r=>r.json()).then(d=>{if(d.success){var msg=document.createElement('div');msg.style.cssText='position:fixed;top:20px;right:20px;background:#4CAF50;color:#fff;padding:15px 25px;border-radius:8px;z-index:9999;';msg.textContent='Login successful!';document.body.appendChild(msg);setTimeout(function(){msg.remove();closeWelcomeModal();f.reset();},1500);}else alert(d.error||'Login failed');}).catch(()=>alert('Error'));return false;}
function handleRegisterSubmit(e){e.preventDefault();var f=e.target;if(f.querySelector('[name=password]').value!==f.querySelector('[name=confirmPassword]').value){alert('Passwords do not match');return false;}
fetch('<?= $base ?>/api/auth.php?action=register',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({username:f.querySelector('[name=username]').value,email:f.querySelector('[name=email]').value,password:f.querySelector('[name=password]').value})})
.then(r=>r.json()).then(d=>{if(d.success){var msg=document.createElement('div');msg.style.cssText='position:fixed;top:20px;right:20px;background:#4CAF50;color:#fff;padding:15px 25px;border-radius:8px;z-index:9999;';msg.textContent='Account created!';document.body.appendChild(msg);setTimeout(function(){msg.remove();switchToLogin();var lin=document.querySelector('.login-form-container input[name=username]');if(lin)lin.value=f.querySelector('[name=username]').value;},1500);}else alert(d.error||'Registration failed');}).catch(()=>alert('Error'));return false;}
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
