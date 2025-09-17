-- Create database (run this first)
CREATE DATABASE IF NOT EXISTS user_registration CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the database
USE user_registration;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(30) NOT NULL,
    last_name VARCHAR(30) NOT NULL,
    dob DATE NOT NULL,
    gender ENUM('male', 'female', 'other') NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active TINYINT(1) DEFAULT 1,
    
    INDEX idx_email (email),
    INDEX idx_created_at (created_at),
    INDEX idx_name (first_name, last_name)
);

-- Optional: Create a login attempts table for security
CREATE TABLE IF NOT EXISTS login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    attempt_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    success TINYINT(1) DEFAULT 0,
    
    INDEX idx_email_time (email, attempt_time),
    INDEX idx_ip_time (ip_address, attempt_time)
);

-- Sample data (optional - for testing)
INSERT INTO users (first_name, last_name, dob, gender, email, password) VALUES
('John', 'Doe', '1990-05-15', 'male', 'john.doe@example.com', '$2y$10$example_hashed_password'),
('Jane', 'Smith', '1992-08-22', 'female', 'jane.smith@example.com', '$2y$10$example_hashed_password');

-- Show table structure
DESCRIBE users;