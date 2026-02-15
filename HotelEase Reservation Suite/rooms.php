<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Our Rooms - HotelEase Reservation Suite';
$base = rtrim(BASE_URL, '/');
$rooms = getRooms(true);
include __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Our Rooms</h2>
            <p>Choose from our selection of luxury accommodations</p>
        </div>
        <div class="row mb-4">
            <div class="col-md-3">
                <label for="capacityFilter">Filter by Capacity:</label>
                <select id="capacityFilter" class="form-control" onchange="filterByCapacity()">
                    <option value="">All Capacities</option>
                    <option value="1">1 Guest</option>
                    <option value="2">2 Guests</option>
                    <option value="4">4 Guests</option>
                    <option value="6">6+ Guests</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="priceFilter">Filter by Price:</label>
                <select id="priceFilter" class="form-control" onchange="filterByPrice()">
                    <option value="">All Prices</option>
                    <option value="0-100">$0 - $100</option>
                    <option value="100-200">$100 - $200</option>
                    <option value="200-500">$200 - $500</option>
                    <option value="500">$500+</option>
                </select>
            </div>
            <div class="col-md-6"><label>&nbsp;</label><button class="btn btn-secondary w-100" onclick="resetFilters()">Reset Filters</button></div>
        </div>
        <div class="rooms-grid">
            <?php foreach ($rooms as $room): 
                $img = !empty($room['image_url']) ? $room['image_url'] : $base.'/assets/photos/F1Rm.png';
                $features = $room['features'] ?? 'WiFi, TV';
            ?>
            <div class="room-card room-filter-item" data-room-id="<?= $room['id'] ?>" data-capacity="<?= $room['capacity'] ?>" data-price="<?= $room['price_per_night'] ?>">
                <div class="room-image" style="height:250px;background:url('<?= htmlspecialchars($img) ?>') center/cover;position:relative;">
                    <div class="room-price">$<?= number_format($room['price_per_night']) ?>/night</div>
                </div>
                <div class="room-content">
                    <h3><?= htmlspecialchars($room['name']) ?></h3>
                    <p class="room-description"><?= htmlspecialchars($room['description'] ?? '') ?></p>
                    <div class="room-features">
                        <?php foreach (array_filter(array_map('trim', explode(',', $features))) as $f): ?>
                        <span class="feature-badge"><?= htmlspecialchars($f) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="room-footer">
                        <span class="room-capacity"><i class="fas fa-users"></i> Up to <?= $room['capacity'] ?> guests</span>
                        <a href="<?= $base ?>/book.php?roomId=<?= $room['id'] ?>" class="btn btn-primary btn-sm">Book</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php if (empty($rooms)): ?>
        <div class="alert alert-info text-center">
            <h4>No rooms available</h4>
            <p>Please check back later or contact us.</p>
        </div>
        <?php endif; ?>
    </div>
</section>
<script>
function filterByCapacity(){var c=document.getElementById('capacityFilter').value;document.querySelectorAll('.room-filter-item').forEach(function(el){el.style.display=(!c||parseInt(el.dataset.capacity)>=parseInt(c))?'block':'none';});}
function filterByPrice(){var v=document.getElementById('priceFilter').value;if(!v){resetFilters();return;}var p=v.split('-');var min=parseInt(p[0]);var max=p[1]?parseInt(p[1]):99999;document.querySelectorAll('.room-filter-item').forEach(function(el){var pr=parseFloat(el.dataset.price);el.style.display=(pr>=min&&pr<=max)?'block':'none';});}
function resetFilters(){document.getElementById('capacityFilter').value='';document.getElementById('priceFilter').value='';document.querySelectorAll('.room-filter-item').forEach(function(el){el.style.display='block';});}
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
