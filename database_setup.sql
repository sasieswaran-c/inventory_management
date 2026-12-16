-- Database: inventory_management_db
-- Create database and tables for Inventory Management System

CREATE DATABASE IF NOT EXISTS inventory_management_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE inventory_management_db;

-- Table: site_code_details
CREATE TABLE IF NOT EXISTS site_code_details (
    site_code_id INT(10) AUTO_INCREMENT PRIMARY KEY,
    site_code VARCHAR(25) NOT NULL,
    site_code_roll VARCHAR(25) NOT NULL,
    site_code_available VARCHAR(25) DEFAULT 'Available',
    sitecode_created VARCHAR(40) NOT NULL,
    site_code_deleted VARCHAR(30) DEFAULT 'Not_Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: users
CREATE TABLE IF NOT EXISTS users (
    user_id INT(10) AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(255) NOT NULL,
    user_password VARCHAR(255) NOT NULL,
    user_Passcoard VARCHAR(255) NOT NULL,
    site_code VARCHAR(25) DEFAULT NULL,
    site_code_roll VARCHAR(25) DEFAULT NULL,
    user_created VARCHAR(40) NOT NULL,
    user_deleted VARCHAR(30) DEFAULT 'Not_Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Indexes for better performance
CREATE INDEX idx_site_code_deleted ON site_code_details(site_code_deleted);
CREATE INDEX idx_site_code_available ON site_code_details(site_code_available);
CREATE INDEX idx_site_code_roll ON site_code_details(site_code_roll);
CREATE INDEX idx_user_deleted ON users(user_deleted);

-- Sample data (optional - uncomment to insert)
-- INSERT INTO site_code_details (site_code, site_code_roll, site_code_available, sitecode_created, site_code_deleted) 
-- VALUES ('SC001', 'Superadmin', 'Available', NOW(), 'Not_Deleted'),
--        ('SC002', 'Admin', 'Available', NOW(), 'Not_Deleted'),
--        ('SC003', 'Admin', 'Not_Available', NOW(), 'Not_Deleted');