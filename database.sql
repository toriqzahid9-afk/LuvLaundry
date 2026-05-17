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
