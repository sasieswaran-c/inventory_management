<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Database setup script - run once to create tables
$conn = new mysqli('localhost', 'root', '');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Create database
$conn->query("CREATE DATABASE IF NOT EXISTS inventory_management_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
$conn->query("USE inventory_management_db");

// Create tables
$conn->query("CREATE TABLE IF NOT EXISTS site_code_details (
    site_code_id INT(10) AUTO_INCREMENT PRIMARY KEY,
    site_code VARCHAR(25) NOT NULL,
    site_code_roll VARCHAR(25) NOT NULL,
    site_code_available VARCHAR(25) DEFAULT 'Available',
    sitecode_created VARCHAR(40) NOT NULL,
    site_code_deleted VARCHAR(30) DEFAULT 'Not_Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$conn->query("CREATE TABLE IF NOT EXISTS users (
    user_id INT(10) AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(255) NOT NULL,
    user_password VARCHAR(255) NOT NULL,
    user_Passcoard VARCHAR(255) NOT NULL,
    site_code VARCHAR(25) DEFAULT NULL,
    site_code_roll VARCHAR(25) DEFAULT NULL,
    user_created VARCHAR(40) NOT NULL,
    user_deleted VARCHAR(30) DEFAULT 'Not_Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

echo "Database and tables created successfully!<br>";
echo "Now insert a test user:<br>";

// Insert a test user (password: admin123)
$hashed = password_hash('admin123', PASSWORD_DEFAULT);
$created = date('d-m-Y h:i:s');
$conn->query("INSERT INTO users (user_name, user_password, user_Passcoard, site_code, site_code_roll, user_created, user_deleted) 
    VALUES ('admin', 'admin123', '$hashed', 'SC001', 'Superadmin', '$created', 'Not_Deleted')");

echo "Test user inserted: username='admin', password='admin123'<br>";
echo "<a href='/inventory_management/login'>Go to Login</a>";