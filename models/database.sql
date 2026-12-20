-- TurfGo - Public, Auth & Feedback Tables
-- Developed by Shaikh Zarif Shahriar

CREATE DATABASE IF NOT EXISTS turfgo_db;
USE turfgo_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(11) NOT NULL,
    address VARCHAR(255) NOT NULL,
    sport VARCHAR(30) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'player',
    team_name VARCHAR(60) DEFAULT '',
    team_size VARCHAR(30) DEFAULT '',
    promo_code VARCHAR(30) DEFAULT '',
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS feedbacks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100) NOT NULL DEFAULT 'Guest',
    rating VARCHAR(30) NOT NULL,
    comment VARCHAR(300) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
