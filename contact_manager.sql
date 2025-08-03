-- Create database
CREATE DATABASE IF NOT EXISTS contact_manager;
USE contact_manager;

-- Create contacts table
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100)
);
