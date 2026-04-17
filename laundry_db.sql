-- Database: laundry_db
CREATE DATABASE IF NOT EXISTS laundry_db;
USE laundry_db;

-- 1. Table Users (Staff: Admin/Kasir)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'kasir') DEFAULT 'kasir',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Table Customers
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Table Services
CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price_per_kg DECIMAL(10, 2) NOT NULL,
    description TEXT
);

-- 4. Table Orders
CREATE TABLE orders (
    id VARCHAR(50) PRIMARY KEY, -- Using LX-XXXX formatted ID
    customer_id INT NOT NULL,
    user_id INT,
    service_id INT NOT NULL,
    weight DECIMAL(5, 2) NOT NULL,
    total_price DECIMAL(12, 2) NOT NULL,
    status ENUM('Pending', 'Processing', 'Completed', 'Picked Up') DEFAULT 'Pending',
    payment_status ENUM('Paid', 'Unpaid') DEFAULT 'Unpaid',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_customer FOREIGN KEY (customer_id) REFERENCES customers(id),
    CONSTRAINT fk_user FOREIGN KEY (user_id) REFERENCES users(id),
    CONSTRAINT fk_service FOREIGN KEY (service_id) REFERENCES services(id)
);

-- Seed Initial Data
INSERT INTO users (username, password, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'); -- password: password

INSERT INTO services (name, price_per_kg, description) VALUES 
('Dry Wash', 7000, 'Clean and dry wash, ready to wear.'),
('Full Wash (Ironing)', 10000, 'Wash, dry, and professional ironing.'),
('Ironing Only', 5000, 'Professional ironing services only.'),
('Bedcover Wash', 25000, 'Clean wash for bedcovers or large blankets.');
