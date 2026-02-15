-- HotelEase Reservation Suite - MySQL Schema
-- Run this in phpMyAdmin or: mysql -u root -p < database/schema.sql

CREATE DATABASE IF NOT EXISTS hotelease_db;
USE hotelease_db;

-- Users (for welcome modal login/register)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Admin users (simple admin login)
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Rooms
CREATE TABLE IF NOT EXISTS rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    room_type VARCHAR(50) DEFAULT 'Standard',
    description TEXT,
    capacity INT DEFAULT 2,
    price_per_night DECIMAL(10,2) NOT NULL,
    features VARCHAR(500) DEFAULT '',
    image_url VARCHAR(500) DEFAULT '',
    is_available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bookings
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_id INT NOT NULL,
    check_in_date DATE NOT NULL,
    check_out_date DATE NOT NULL,
    adults INT DEFAULT 1,
    children INT DEFAULT 0,
    guest_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    coupon_code VARCHAR(50) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE
);

-- Facilities
CREATE TABLE IF NOT EXISTS facilities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    icon VARCHAR(100) NOT NULL,
    description TEXT
);

-- Testimonials
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    review TEXT NOT NULL,
    rating INT DEFAULT 5,
    image_url VARCHAR(500) DEFAULT ''
);

-- Team Members
CREATE TABLE IF NOT EXISTS team_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    role VARCHAR(100) NOT NULL,
    image_url VARCHAR(500) DEFAULT '',
    social_links VARCHAR(500) DEFAULT ''
);

-- Admin is created by database/setup.php (run once)

-- Insert sample facilities
INSERT INTO facilities (name, icon, description) VALUES
('Free WiFi', 'fa-wifi', 'High-speed internet in all rooms and common areas'),
('Swimming Pool', 'fa-swimming-pool', 'Seasonal outdoor pool with loungers'),
('Restaurant', 'fa-utensils', 'On-site restaurant with room service'),
('Fitness Center', 'fa-dumbbell', '24/7 gym with modern equipment')
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- Insert sample testimonials
INSERT INTO testimonials (name, review, rating, image_url) VALUES
('John Doe', 'Amazing stay! The room was spotless and the staff was incredibly helpful. Will definitely return.', 5, 'https://i.pravatar.cc/150?img=1'),
('Jane Smith', 'Beautiful hotel with stunning views. The breakfast was delicious. Highly recommend!', 5, 'https://i.pravatar.cc/150?img=5'),
('Mike Johnson', 'Great value for money. Clean rooms, friendly service. Perfect for business travelers.', 4, 'https://i.pravatar.cc/150?img=3')
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- Insert sample team members
INSERT INTO team_members (name, role, image_url, social_links) VALUES
('Sarah Williams', 'General Manager', 'https://i.pravatar.cc/150?img=47', '1'),
('David Brown', 'Front Desk Manager', 'https://i.pravatar.cc/150?img=33', '1'),
('Emily Davis', 'Guest Relations', 'https://i.pravatar.cc/150?img=32', '1')
ON DUPLICATE KEY UPDATE name=VALUES(name);
