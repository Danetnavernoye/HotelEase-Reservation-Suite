# HotelEase Reservation Suite (PHP)

A simple hotel reservation website built with PHP, HTML, and CSS. Runs on XAMPP/Apache.

## Setup

1. **Start XAMPP** – Apache and MySQL must be running.

2. **Create database** – Visit in browser:
   ```
   http://localhost/HotelEase%20Reservation%20Suite/database/setup.php
   ```
   This creates the database and default admin account.

3. **Admin login** – Default: `admin` / `admin123`
   - Admin: `http://localhost/HotelEase%20Reservation%20Suite/admin/`

4. **Homepage** – `http://localhost/HotelEase%20Reservation%20Suite/`

## Project Structure

```
├── index.php          Home
├── rooms.php          Our Rooms
├── book.php           Book Now
├── confirmation.php   Booking Confirmation
├── about.php          About
├── contact.php        Contact
├── config/
│   └── config.php     Database & helpers
├── includes/
│   ├── header.php
│   └── footer.php
├── admin/
│   ├── index.php      Admin login
│   ├── dashboard.php  Room management
│   ├── logout.php
│   └── rooms/         Create, Edit, Delete
├── api/
│   └── auth.php       Login/Register API
├── assets/
│   ├── css/style.css
│   ├── js/main.js
│   ├── photos/
│   └── videos/
└── database/
    ├── schema.sql
    └── setup.php      Run once to create DB
```

## Database Config

Edit `config/config.php` if needed:
- `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`

## Sublime Text

Open the project folder in Sublime Text. All files are plain PHP, HTML, and CSS.
