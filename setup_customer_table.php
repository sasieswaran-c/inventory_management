<?php
defined('BASEPATH') or exit('No direct script access allowed');

$conn = new mysqli('localhost', 'root', '');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS inventory_management_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
$conn->query("USE inventory_management_db");

$conn->query("CREATE TABLE IF NOT EXISTS customer_details (
    customer_id INT(10) AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(50) NOT NULL,
    customer_number VARCHAR(10) NOT NULL,
    address VARCHAR(255) NOT NULL,
    pincode VARCHAR(8) NOT NULL,
    availability_type VARCHAR(20) NOT NULL DEFAULT 'Message',
    site_code VARCHAR(25) DEFAULT NULL,
    customer_created VARCHAR(40) NOT NULL,
    customer_deleted VARCHAR(30) DEFAULT 'Not_Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$conn->query("CREATE INDEX idx_customer_deleted ON customer_details(customer_deleted)");
$conn->query("CREATE INDEX idx_customer_availability ON customer_details(availability_type)");
$conn->query("ALTER TABLE customer_details ADD COLUMN IF NOT EXISTS site_code VARCHAR(25) DEFAULT NULL AFTER availability_type");
$conn->query("CREATE INDEX IF NOT EXISTS idx_customer_site_code ON customer_details(site_code)");

echo "customer_details table created successfully!<br>";
echo "<a href='/inventory_management/customer'>Go to Customer Management</a>";