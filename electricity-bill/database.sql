-- Smart Electricity Bill Management System
-- Import via phpMyAdmin or: mysql -u root -p < database.sql

CREATE DATABASE IF NOT EXISTS electricity_bill CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE electricity_bill;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  mobile VARCHAR(20) DEFAULT NULL,
  address TEXT,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bills (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  customer_name VARCHAR(100) NOT NULL,
  meter_number VARCHAR(50) NOT NULL,
  bill_month TINYINT NOT NULL,
  bill_year SMALLINT NOT NULL,
  previous_reading INT NOT NULL DEFAULT 0,
  current_reading INT NOT NULL DEFAULT 0,
  units_consumed INT NOT NULL DEFAULT 0,
  bill_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
  generated_date DATE NOT NULL,
  due_date DATE NOT NULL,
  payment_status ENUM('Paid','Unpaid') NOT NULL DEFAULT 'Unpaid',
  paid_date DATE DEFAULT NULL,
  bill_copy VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_user (user_id),
  INDEX idx_period (bill_year, bill_month)
) ENGINE=InnoDB;

-- Default admin: email = admin@bill.local  password = admin123
INSERT INTO users (full_name, email, mobile, password, role) VALUES
('Administrator', 'admin@bill.local', '9999999999',
 '$2y$10$ObGkXZtosFHE2HCjk65GYuMtBzX1HjghyuXoxoWh.LPlcE4rFM1ze', 'admin');
