-- ======================================
-- Create Database
-- ======================================
CREATE DATABASE IF NOT EXISTS flight_management;
USE flight_management;

-- ======================================
-- Users Table
-- ======================================
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user'
);

-- Insert sample admin and user
INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@example.com', '$2y$10$N9qo8uLOickgx2ZMRZo5e.7p5zJkzE1R5Kq5jF1.8f.qKnY5j8ZpW', 'admin'), -- password: admin123
('Test User', 'user@example.com', '$2y$10$N9qo8uLOickgx2ZMRZo5e.7p5zJkzE1R5Kq5jF1.8f.qKnY5j8ZpW', 'user'); -- password: admin123

-- ======================================
-- Flights Table
-- ======================================
DROP TABLE IF EXISTS flights;
CREATE TABLE flights (
    id INT AUTO_INCREMENT PRIMARY KEY,
    flight_number VARCHAR(50) NOT NULL,
    source VARCHAR(100) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    departure_time DATETIME NOT NULL,
    arrival_time DATETIME NOT NULL,
    price DECIMAL(10,2) NOT NULL
);

-- Insert sample flights
INSERT INTO flights (flight_number, source, destination, departure_time, arrival_time, price) VALUES
('AI101', 'Delhi', 'Mumbai', '2025-10-01 08:00:00', '2025-10-01 10:00:00', 2500.00),
('AI202', 'Mumbai', 'Chennai', '2025-10-02 14:30:00', '2025-10-02 16:45:00', 2800.00),
('AI303', 'Bangalore', 'Delhi', '2025-10-03 18:00:00', '2025-10-03 21:00:00', 3200.00),
('AI404', 'Kolkata', 'Goa', '2025-10-04 09:15:00', '2025-10-04 12:00:00', 4800.00);

-- ======================================
-- Bookings Table
-- ======================================
DROP TABLE IF EXISTS bookings;
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    flight_id INT NOT NULL,
    seat_number VARCHAR(10),
    passenger_name VARCHAR(100) NOT NULL DEFAULT 'N/A',
    passenger_age INT NOT NULL DEFAULT 0,
    passenger_gender ENUM('Male', 'Female', 'Other') NOT NULL DEFAULT 'Other',
    payment_method VARCHAR(50) NOT NULL DEFAULT 'Cash',
    pnr VARCHAR(20) NOT NULL DEFAULT 'N/A',
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (flight_id) REFERENCES flights(id) ON DELETE CASCADE
);

-- Insert sample booking
INSERT INTO bookings (user_id, flight_id, seat_number, passenger_name, passenger_age, passenger_gender, payment_method, pnr)
VALUES
(2, 1, 'A1', 'John Doe', 30, 'Male', 'UPI', 'PNR12345');
