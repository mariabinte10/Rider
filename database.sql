CREATE DATABASE IF NOT EXISTS delivery_db;
USE delivery_db;

DROP TABLE IF EXISTS deliveries;
DROP TABLE IF EXISTS deliverymen;

CREATE TABLE deliverymen (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL
);

CREATE TABLE deliveries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    deliveryman_id INT NOT NULL,
    order_code VARCHAR(20) NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_phone VARCHAR(20) NOT NULL,
    delivery_address VARCHAR(255) NOT NULL,
    items VARCHAR(100) NOT NULL,
    dropoff_time VARCHAR(20) NOT NULL DEFAULT '11:58 AM',
    status VARCHAR(20) NOT NULL DEFAULT 'Shipping',
    otp_code INT DEFAULT NULL,
    delivered_at DATETIME DEFAULT NULL,
    FOREIGN KEY (deliveryman_id) REFERENCES deliverymen(id)
);

INSERT INTO deliverymen (id, name, phone) VALUES
(1, 'Shihab Rider', '+880 1711-000231');

INSERT INTO deliveries (deliveryman_id, order_code, customer_name, customer_phone, delivery_address, items, dropoff_time, status, delivered_at) VALUES
(1, 'ORD-10475', 'Maria Binte Haque', '+880 1712-334455', 'House 14, Rd 6, Dhanmondi, Dhaka', '3 medicines', '11:58 AM', 'Shipping', NULL),
(1, 'ORD-10476', 'Ma''ariz Bin Bashar', '+880 1822-445566', 'Flat 4B, Green Road, Dhaka', '2 medicines', '11:58 AM', 'Shipping', NULL),
(1, 'ORD-14643', 'Shihab Hasan', '+880 1644-667788', 'Flat 4B, Green Road, Dhaka', '2 medicines', '7:05 AM', 'Delivered', '2026-08-24 07:05:00');
