CREATE DATABASE IF NOT EXISTS secure_store
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE secure_store;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL
);

INSERT INTO products (name, price)
VALUES
    ('Laptop', 899.99),
    ('Keyboard', 49.99),
    ('Wireless Mouse', 29.99),
    ('Monitor', 199.99),
    ('USB-C Hub', 39.99),
    ('Webcam', 79.99);
