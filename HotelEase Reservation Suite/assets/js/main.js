// HotelEase - Main JavaScript
const BASE = (document.querySelector('script[src*="main.js"]')?.src?.split('/').slice(0, -2).join('/') || '');

// Scroll effect for header
window.addEventListener('scroll', function() {
    const header = document.querySelector('.transparent-header');
    if (header) header.classList.toggle('scrolled', window.scrollY > 50);
});

// Room search
function searchRooms() {
    const checkIn = document.getElementById('checkInDate')?.value;
    const checkOut = document.getElementById('checkOutDate')?.value;
    const guests = document.getElementById('guests')?.value || 1;
    if (!checkIn || !checkOut) { alert('Please select dates'); return; }
    if (new Date(checkOut) <= new Date(checkIn)) { alert('Check-out must be after check-in'); return; }
    const base = document.querySelector('a[href*="rooms.php"]')?.href?.split('/').slice(0,-1).join('/') || window.location.origin + '/HotelEase%20Reservation%20Suite';
    window.location.href = base + '/rooms.php?checkIn=' + checkIn + '&checkOut=' + checkOut + '&guests=' + guests;
}

// Featured rooms scroll
function scrollFeaturedRooms(d) {
    const carousel = document.getElementById('featuredRoomsCarousel');
    if (carousel) carousel.scrollBy({ left: d, behavior: 'smooth' });
}

// Welcome modal
function showWelcomeModal() {
    const modal = document.getElementById('welcomeModal');
    if (modal && typeof bootstrap !== 'undefined') {
        const m = new bootstrap.Modal(modal, { backdrop: 'static', keyboard: false });
        m.show();
    }
}
function closeWelcomeModal() {
    const modal = document.getElementById('welcomeModal');
    if (modal && typeof bootstrap !== 'undefined') {
        const m = bootstrap.Modal.getInstance(modal);
        if (m) m.hide();
    }
}
function switchToRegister() {
    document.querySelector('.login-form-container').style.display = 'none';
    document.querySelector('.register-form-container').style.display = 'block';
}
function switchToLogin() {
    document.querySelector('.register-form-container').style.display = 'none';
    document.querySelector('.login-form-container').style.display = 'block';
}

// Date picker min values
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    const tomorrow = new Date(Date.now() + 86400000).toISOString().split('T')[0];
    const ci = document.getElementById('checkInDate'); if (ci) ci.min = today;
    const co = document.getElementById('checkOutDate'); if (co) co.min = tomorrow;
    // Show welcome modal on index after delay
    if (document.getElementById('welcomeModal')) {
        setTimeout(showWelcomeModal, 1500);
    }
});
