# Inventory Management System - Customer Management CRUD Module

A complete Customer Management CRUD application built with PHP, MySQL, and CodeIgniter 3.

## Project Structure

```
inventory_management/
├── index.php
├── .htaccess
├── database_setup.sql
├── README.md
├── application/
│   ├── config/
│   │   ├── config.php
│   │   ├── database.php
│   │   └── routes.php
│   ├── controllers/
│   │   ├── Welcome.php
│   │   ├── Site_code_controller.php
│   │   └── User_controller.php
│   ├── models/
│   │   ├── Site_code_modal.php
│   │   └── User_modal.php
│   └── views/
│       ├── layout/
│       │   ├── header.php
│       │   ├── footer.php
│       │   └── sidebar.php
│       ├── site_code_view.php
│       ├── user_view.php
│       └── dashboard.php
└── system/  (CodeIgniter 3 core - download separately)
```

## Prerequisites

- XAMPP (Apache, MySQL, PHP 7.4+)
- CodeIgniter 3.x framework

## Installation

### 1. Install CodeIgniter 3

Download CodeIgniter 3 from https://codeigniter.com/download and extract the `system/` folder into:
```
c:\xampp\htdocs\inventory_management\system\
```

### 2. Create the Database

Open phpMyAdmin (http://localhost/phpmyadmin) and run the SQL from `database_setup.sql`:

```sql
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
```

### 3. Configure Database

Edit `application/config/database.php` if your MySQL credentials differ:
- hostname: localhost
- username: root
- password: (empty by default in XAMPP)
- database: inventory_management_db

### 4. Access the Application

Open your browser and navigate to:
```
http://localhost/inventory_management/
```

## Features

### Site Code Management
- Add, Edit, Delete, View site codes via Bootstrap modals
- Dropdown for Site Code Role: Admin / Superadmin
- Only one Superadmin allowed (enforced server-side)
- Table filtering and searching
- Soft delete (site_code_deleted field)

### User Management
- Add, Edit, Delete, View users via Bootstrap modals
- Site Code dropdown (only available and non-deleted codes)
- Auto-fetch Site Code Role when Site Code is selected
- Password hashing using PHP's `password_hash()`
- Table filtering and searching
- Soft delete (user_deleted field)

### Common Layout
- Responsive header with navbar
- Vertical sidebar navigation
- Dashboard with summary cards
- Bootstrap 5 responsive design

### Security
- No JavaScript `alert()` - all messages via Bootstrap modals
- Passwords hashed with `password_hash()` (not MD5)
- CSRF protection ready
- Input validation via CodeIgniter form validation

## File Reference

| File | Purpose |
|------|---------|
| `site_code_controller.php` | Site Code CRUD controller |
| `site_code_modal.php` | Site Code model |
| `site_code_view.php` | Site Code views with modals |
| `user_controller.php` | User CRUD controller |
| `user_modal.php` | User model |
| `user_view.php` | User views with modals |
| `database_setup.sql` | Database schema |

## Routes

| URL | Controller | Action |
|-----|-----------|--------|
| / | Welcome | index (Dashboard) |
| /site_code | Site_code_controller | index |
| /site_code/add | Site_code_controller | add |
| /site_code/edit/{id} | Site_code_controller | edit |
| /site_code/delete/{id} | Site_code_controller | delete |
| /site_code/view/{id} | Site_code_controller | view |
| /user | User_controller | index |
| /user/add | User_controller | add |
| /user/edit/{id} | User_controller | edit |
| /user/delete/{id} | User_controller | delete |
| /user/view/{id} | User_controller | view |
| /user/get_site_code_role/{code} | User_controller | get_site_code_role |