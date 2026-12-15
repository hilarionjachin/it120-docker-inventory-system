CREATE DATABASE IF NOT EXISTS inventory_db;
USE inventory_db;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    unit_price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO products (sku, name, category, quantity, unit_price) VALUES
('PRD-001', 'Wireless Mouse', 'Peripherals', 25, 450.00),
('PRD-002', 'Mechanical Keyboard', 'Peripherals', 12, 1850.00),
('PRD-003', 'USB-C Hub', 'Accessories', 8, 650.00);
