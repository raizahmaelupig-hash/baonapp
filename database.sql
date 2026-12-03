CREATE DATABASE IF NOT EXISTS milktea_shop;
USE milktea_shop;

-- Admin accounts
CREATE TABLE admins (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(60)  UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Drinks for sale
CREATE TABLE products (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(120)  NOT NULL,
    category VARCHAR(60)   NOT NULL,
    price    DECIMAL(10,2) NOT NULL,
    stock    INT           NOT NULL DEFAULT 0
);

-- Completed sales
CREATE TABLE orders (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(120)  NOT NULL,
    order_date    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    total         DECIMAL(10,2) NOT NULL,
    amount_paid   DECIMAL(10,2) NOT NULL,
    change_amount DECIMAL(10,2) NOT NULL
);

-- Line items of each order
CREATE TABLE order_items (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    order_id     INT           NOT NULL,
    product_id   INT           NULL,
    product_name VARCHAR(120)  NOT NULL,
    quantity     INT           NOT NULL,
    unit_price   DECIMAL(10,2) NOT NULL,
    subtotal     DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Sample products
INSERT INTO products (name, category, price, stock) VALUES
    ('Classic Milk Tea', 'Milk Tea', 89,  30),
    ('Wintermelon',      'Milk Tea', 99,  25),
    ('Matcha Latte',     'Matcha',   119, 20),
    ('Taro Milk Tea',    'Milk Tea', 105, 25);
