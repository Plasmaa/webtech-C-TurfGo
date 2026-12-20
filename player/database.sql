-- Player part by JISAN AL BANNA
-- TurfGo player part database
-- Import this file in phpMyAdmin

CREATE DATABASE IF NOT EXISTS turfgo_db;
USE turfgo_db;

-- table 1: player registration info
CREATE TABLE IF NOT EXISTS players (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(11) NOT NULL,
    password VARCHAR(255) NOT NULL,
    sport VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- table 2: turf booking info
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    turf VARCHAR(50) NOT NULL,
    booking_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    players INT NOT NULL,
    team VARCHAR(100) NOT NULL,
    payment VARCHAR(10) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
