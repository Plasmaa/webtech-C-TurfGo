-- TurfGo - Admin Portal Tables (turfs, swimming_pools)

CREATE DATABASE IF NOT EXISTS turfgo_db;
USE turfgo_db;

CREATE TABLE IF NOT EXISTS turfs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(120) NOT NULL,
    price INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS swimming_pools (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(120) NOT NULL,
    pool_type VARCHAR(30) NOT NULL,
    price INT NOT NULL,
    capacity INT NOT NULL,
    open_time VARCHAR(10) NOT NULL,
    close_time VARCHAR(10) NOT NULL,
    lifeguard VARCHAR(20) NOT NULL DEFAULT 'yes',
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO turfs (name, location, price, status) VALUES
('Green Field', 'Mirpur, Dhaka', 1200, 'active'),
('Victory Turf', 'Banani, Dhaka', 1000, 'active'),
('Play Arena', 'Uttara, Dhaka', 1500, 'active'),
('Goal Point', 'Dhanmondi, Dhaka', 800, 'inactive');

INSERT INTO swimming_pools (name, location, pool_type, price, capacity, open_time, close_time, lifeguard, status) VALUES
('Aqua Blue Pool', 'Gulshan, Dhaka', 'indoor', 500, 25, '06:00', '22:00', 'yes', 'active'),
('Splash Arena', 'Banani, Dhaka', 'outdoor', 450, 30, '06:00', '21:00', 'yes', 'active'),
('Olympic Wave Pool', 'Uttara, Dhaka', 'olympic', 700, 40, '06:00', '22:00', 'yes', 'active'),
('Kids Splash Zone', 'Dhanmondi, Dhaka', 'kids', 300, 15, '08:00', '19:00', 'request', 'inactive');
