-- Database creation script for Edu-Stream
CREATE DATABASE IF NOT EXISTS edu_stream;
USE edu_stream;

CREATE TABLE IF NOT EXISTS resources (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') NOT NULL DEFAULT 'student'
);

-- Sample Data
INSERT INTO resources (title, author, category, price) VALUES 
('Introduction to Algorithms', 'Thomas H. Cormen', 'Book', 1200.00),
('Physics Lab Manual', 'Dr. S. K. Gupta', 'Lab Manual', 250.00),
('Operating Systems Notes', 'Handwritten', 'Notes', 100.00),
('The C Programming Language', 'Kernighan & Ritchie', 'Book', 500.00);

-- Sample Users
INSERT INTO users (username, password, role) VALUES 
('admin', 'admin123', 'admin'),
('student', 'password123', 'student');
