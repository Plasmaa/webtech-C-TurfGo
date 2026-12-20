-- TurfGo - Manager Portal Tables (slots, checkins)

CREATE DATABASE IF NOT EXISTS turfgo_db;
USE turfgo_db;

CREATE TABLE IF NOT EXISTS slots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    turf_name VARCHAR(100) NOT NULL,
    slot_date DATE NOT NULL,
    slot_hours VARCHAR(30) NOT NULL,
    slot_window VARCHAR(40) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'available',
    remarks VARCHAR(150) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS checkins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(30) NOT NULL,
    player_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    turf_name VARCHAR(100) NOT NULL,
    match_date DATE NOT NULL,
    time_slot VARCHAR(40) NOT NULL,
    amount INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO slots (turf_name, slot_date, slot_hours, slot_window, status, remarks) VALUES
('Green Field', '2026-10-26', '06:00 - 07:00', '6:00 AM - 7:00 AM', 'available', ''),
('Green Field', '2026-10-26', '09:00 - 10:00', '9:00 AM - 10:00 AM', 'blocked', 'Ground Watering & Maintenance'),
('Green Field', '2026-10-26', '18:00 - 19:00', '6:00 PM - 7:00 PM', 'booked', 'Rifat Hasan (BKG98214)'),
('Victory Turf', '2026-10-26', '19:00 - 20:00', '7:00 PM - 8:00 PM', 'available', ''),
('Play Arena', '2026-10-26', '20:00 - 21:00', '8:00 PM - 9:00 PM', 'available', '');

INSERT INTO checkins (booking_code, player_name, phone, email, turf_name, match_date, time_slot, amount, status) VALUES
('BKG98214', 'Rifat Hasan', '01722222222', 'rifat@example.com', 'Green Field', '2026-10-26', '6:00 PM - 7:00 PM', 1200, 'confirmed'),
('BKG54109', 'Arif Rahman', '01766666666', 'arif@example.com', 'Green Field', '2026-10-27', '5:00 PM - 6:00 PM', 1200, 'confirmed'),
('BKG65190', 'Saif Karim', '01744444444', 'saif@example.com', 'Play Arena', '2026-10-27', '8:00 PM - 9:00 PM', 1500, 'pending'),
('BKG87231', 'Tanvir Ahmed', '01733333333', 'tanvir@example.com', 'Victory Turf', '2026-10-26', '7:00 PM - 8:00 PM', 1000, 'completed'),
('BKG43012', 'Mahmudul Hasan', '01755555555', 'mahmud@example.com', 'Play Arena', '2026-10-25', '9:00 PM - 10:00 PM', 1500, 'cancelled');
