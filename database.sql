-- Create the database
CREATE DATABASE IF NOT EXISTS school_management;
USE school_management;

-- Table 1: Admin table (for login)
CREATE TABLE admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Insert default admin user
INSERT INTO admin (username, password) VALUES ('admin', 'admin');

-- Table 2: Login attempts table (for security blocking)
CREATE TABLE login_attempts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    attempt_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    failed_attempts INT DEFAULT 1
);

-- Table 3: Students table (for student registration)
CREATE TABLE students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    registration_number VARCHAR(20) NOT NULL UNIQUE,
    age INT NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(10) NOT NULL,
    course VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
