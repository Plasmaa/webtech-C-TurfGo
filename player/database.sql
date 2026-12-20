-- Player part by JISAN AL BANNA
-- phpMyAdmin e import korte hobe

CREATE DATABASE IF NOT EXISTS turfgo_db; -- na thakle database banabe
USE turfgo_db;

-- players table
CREATE TABLE IF NOT EXISTS players (
    id INT AUTO_INCREMENT PRIMARY KEY, -- nije nije barbe
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE, -- ek email duibar hobe na
    phone VARCHAR(11) NOT NULL, -- VARCHAR, 01 er 0 jeno na hare
    password VARCHAR(255) NOT NULL, -- hash lomba tai 255
    sport VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP -- save er time ta auto bosbe, mone rakhte hobe
);

-- bookings table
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
