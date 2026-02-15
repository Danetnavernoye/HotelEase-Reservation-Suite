<?php
require_once __DIR__ . '/config/config.php';
$pageTitle = 'Book Now - HotelEase Reservation Suite';
$base = rtrim(BASE_URL, '/');
$rooms = getRooms(true);
$selectedRoomId = (int)($_GET['roomId'] ?? 0);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomId = (int)($_POST['RoomId'] ?? 0);
    $guestName = trim($_POST['GuestName'] ?? '');
    $email = trim($_POST['Email'] ?? '');
    $phone = trim($_POST['Phone'] ?? '');
    $checkIn = $_POST['CheckInDate'] ?? '';
    $checkOut = $_POST['CheckOutDate'] ?? '';
    $adults = (int)($_POST['Adults'] ?? 1);
    $children = (int)($_POST['Children'] ?? 0);
    $couponCode = trim($_POST['CouponCode'] ?? '');
    
    if (!$roomId || !$guestName || !$email || !$phone || !$checkIn || !$checkOut) {
        $error = 'Please fill all required fields.';
    } else {
        try {
            $pdo = getDB();
            $stmt = $pdo->prepare('SELECT price_per_night FROM rooms WHERE id = ?');
            $stmt->execute([$roomId]);
            $room = $stmt->fetch();
            if (!$room) {
                $error = 'Invalid room selected.';
            } else {
                $checkInDate = new DateTime($checkIn);
                $checkOutDate = new DateTime($checkOut);
                $nights = $checkOutDate->diff($checkInDate)->days;
                $totalPrice = $nights * $room['price_per_night'];
                
                $stmt = $pdo->prepare('INSERT INTO bookings (room_id, check_in_date, check_out_date, adults, children, guest_name, email, phone, total_price, status, coupon_code) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
                $stmt->execute([$roomId, $checkIn, $checkOut, $adults, $children, $guestName, $email, $phone, $totalPrice, 'Pending', $couponCode ?: null]);
                $bookingId = $pdo->lastInsertId();
                header('Location: ' . $base . '/confirmation.php?id=' . $bookingId);
                exit;
            }
        } catch (Exception $e) {
            $error = 'Booking failed. Please try again.';
        }
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Book Your Stay</h2>
            <p>Reserve your perfect room in just a few clicks</p>
        </div>
        <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" class="booking-form" onsubmit="return validateBookingForm(this)">
            <div class="form-row">
                <div class="form-group">
                    <label for="RoomId">Select Room *</label>
                    <select id="RoomId" name="RoomId" class="form-control" required>
                        <option value="">Choose a room...</option>
                        <?php foreach ($rooms as $r): ?>
                        <option value="<?= $r['id'] ?>" data-price="<?= $r['price_per_night'] ?>" <?= $selectedRoomId == $r['id'] ? 'selected' : '' ?>><?= htmlspecialchars($r['name']) ?> - $<?= number_format($r['price_per_night']) ?>/night</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="GuestName">Guest Name *</label>
                    <input type="text" id="GuestName" name="GuestName" class="form-control" required />
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="Email">Email *</label>
                    <input type="email" id="Email" name="Email" class="form-control" required />
                </div>
                <div class="form-group">
                    <label for="Phone">Phone *</label>
                    <input type="tel" id="Phone" name="Phone" class="form-control" required />
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="CheckInDate">Check-In *</label>
                    <input type="date" id="CheckInDate" name="CheckInDate" class="form-control" required />
                </div>
                <div class="form-group">
                    <label for="CheckOutDate">Check-Out *</label>
                    <input type="date" id="CheckOutDate" name="CheckOutDate" class="form-control" required />
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="Adults">Adults *</label>
                    <input type="number" id="Adults" name="Adults" class="form-control" min="1" value="1" required />
                </div>
                <div class="form-group">
                    <label for="Children">Children</label>
                    <input type="number" id="Children" name="Children" class="form-control" min="0" value="0" />
                </div>
            </div>
            <div class="form-group">
                <label for="CouponCode">Coupon Code (Optional)</label>
                <input type="text" id="CouponCode" name="CouponCode" class="form-control" placeholder="Enter coupon code" />
            </div>
            <div class="alert alert-info">
                <p><strong>Estimated Total:</strong> <span id="totalPrice">$0.00</span></p>
                <p><strong>Nights:</strong> <span id="numberOfNights">0</span></p>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100"><i class="fas fa-lock"></i> Proceed to Checkout</button>
        </form>
    </div>
</section>
<script>
document.getElementById('RoomId').addEventListener('change', calc);
document.getElementById('CheckInDate').addEventListener('change', calc);
document.getElementById('CheckOutDate').addEventListener('change', calc);
function calc(){
    var sel=document.getElementById('RoomId');var ci=document.getElementById('CheckInDate');var co=document.getElementById('CheckOutDate');
    if(!sel.value||!ci.value||!co.value)return;
    var price=parseFloat(sel.options[sel.selectedIndex].dataset.price);
    var nights=Math.ceil((new Date(co.value)-new Date(ci.value))/(86400000));
    document.getElementById('totalPrice').textContent='$'+((nights>0?nights:0)*price).toFixed(2);
    document.getElementById('numberOfNights').textContent=nights>0?nights:0;
}
function validateBookingForm(f){
    var co=new Date(f.CheckOutDate.value);var ci=new Date(f.CheckInDate.value);
    if(co<=ci){alert('Check-out must be after check-in');return false;}
    return true;
}
var t=new Date();var tm=new Date(t.getTime()+86400000);
document.getElementById('CheckInDate').min=t.toISOString().split('T')[0];
document.getElementById('CheckOutDate').min=tm.toISOString().split('T')[0];
calc();
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
