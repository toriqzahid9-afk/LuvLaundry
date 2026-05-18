CREATE DATABASE IF NOT EXISTS laundry_db;
USE laundry_db;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(20) NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    service_name VARCHAR(100) NOT NULL,
    weight_qty VARCHAR(50) NOT NULL,
    total_price VARCHAR(50) NOT NULL,
    pickup_date DATE,
    pickup_time VARCHAR(50),
    address TEXT,
    status VARCHAR(20) DEFAULT 'DIJEMPUT',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin: username admin@id, password 130408 (hashed)
INSERT INTO users (username, password, role) VALUES ('admin@id', '$2y$10$zS1TvqmJlH/Zs32o5/Fmz.NERYUbg1IeiaJfPdoJJrCextMYfQw5m', 'admin')
ON DUPLICATE KEY UPDATE password = VALUES(password);
