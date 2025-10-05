-- Hotel Management System Database Schema for XAMPP
-- SQL schema for Hotel Cloud App

-- Users table (optional demo; we use session role selection, but keep for completeness)
CREATE TABLE IF NOT EXISTS users (
	id INT AUTO_INCREMENT PRIMARY KEY,
	name VARCHAR(100) NOT NULL,
	role ENUM('manager','analyst') NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Rooms
CREATE TABLE IF NOT EXISTS rooms (
	id INT AUTO_INCREMENT PRIMARY KEY,
	room_number VARCHAR(20) NOT NULL UNIQUE,
	type VARCHAR(50) NOT NULL,
	price_per_night DECIMAL(10,2) NOT NULL,
	status ENUM('available','reserved','occupied','maintenance') NOT NULL DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Reservations
CREATE TABLE IF NOT EXISTS reservations (
	id INT AUTO_INCREMENT PRIMARY KEY,
	room_id INT NOT NULL,
	user_id INT NULL,
	guest_name VARCHAR(120) NOT NULL,
	check_in DATE NOT NULL,
	check_out DATE NOT NULL,
	total_amount DECIMAL(10,2) NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
	FOREIGN KEY (room_id) REFERENCES rooms(id),
	FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Financial transactions (inputs=income, outputs=expenses)
CREATE TABLE IF NOT EXISTS financial_transactions (
	id INT AUTO_INCREMENT PRIMARY KEY,
	type ENUM('input','output') NOT NULL,
	amount DECIMAL(12,2) NOT NULL,
	description VARCHAR(255) NULL,
	occurred_at DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Customers (for analyst)
CREATE TABLE IF NOT EXISTS customers (
	id INT AUTO_INCREMENT PRIMARY KEY,
	full_name VARCHAR(160) NOT NULL,
	email VARCHAR(160) NULL,
	phone VARCHAR(40) NULL,
	service_request VARCHAR(255) NULL,
	preferred_system VARCHAR(80) NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Strategy plans
CREATE TABLE IF NOT EXISTS strategy_plans (
	id INT AUTO_INCREMENT PRIMARY KEY,
	title VARCHAR(160) NOT NULL,
	body TEXT NOT NULL,
	active TINYINT(1) DEFAULT 1,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


