-- Create Database
CREATE DATABASE IF NOT EXISTS rural_electric_db;
USE rural_electric_db;

-- Users Table
CREATE TABLE users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    village VARCHAR(100),
    contact_no VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Electrification Requests Table
CREATE TABLE electrification_requests (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11),
    village_name VARCHAR(100) NOT NULL,
    household_count INT,
    distance_to_grid DECIMAL(10,2),
    status ENUM('pending', 'approved', 'rejected', 'completed') DEFAULT 'pending',
    request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Contact Messages
CREATE TABLE contact_messages (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Data
INSERT INTO users (name, email, password, village) VALUES 
('Admin', 'admin@ruralElectric.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin Village');

INSERT INTO electrification_requests (user_id, village_name, household_count, distance_to_grid, status) VALUES
(1, 'Green Valley', 150, 3.5, 'approved'),
(1, 'Sunrise Hills', 85, 5.2, 'pending');