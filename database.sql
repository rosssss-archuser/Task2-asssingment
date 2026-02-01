-- Create Database
CREATE DATABASE IF NOT EXISTS inventory_system;
USE inventory_system;

-- Create Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(64) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    category_id INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Insert Default Admin User (password: admin123)
-- Password is SHA256 hashed
INSERT INTO users (username, password) VALUES 
('admin', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9');

-- Insert Sample Categories
INSERT INTO categories (category_name) VALUES 
('Electronics'),
('Clothing'),
('Food & Beverages'),
('Books'),
('Sports & Outdoors'),
('Home & Kitchen'),
('Toys & Games'),
('Beauty & Personal Care');

-- Insert Sample Products
INSERT INTO products (name, category_id, price, quantity) VALUES 
('Laptop Dell XPS 15', 1, 1299.99, 15),
('iPhone 14 Pro', 1, 999.99, 25),
('Samsung 4K TV 55"', 1, 699.99, 8),
('Wireless Headphones', 1, 149.99, 45),
('Gaming Mouse', 1, 59.99, 60),

('Men T-Shirt Cotton', 2, 19.99, 100),
('Women Jeans', 2, 49.99, 75),
('Winter Jacket', 2, 89.99, 30),
('Running Shoes', 2, 79.99, 50),
('Baseball Cap', 2, 14.99, 120),

('Organic Coffee Beans', 3, 12.99, 200),
('Green Tea Box', 3, 8.99, 150),
('Dark Chocolate Bar', 3, 4.99, 300),
('Almond Milk', 3, 3.99, 80),
('Protein Powder', 3, 39.99, 40),

('The Great Gatsby', 4, 14.99, 35),
('1984 by George Orwell', 4, 12.99, 42),
('Harry Potter Set', 4, 89.99, 18),
('Think and Grow Rich', 4, 16.99, 28),
('Atomic Habits', 4, 18.99, 55),

('Yoga Mat', 5, 24.99, 65),
('Dumbbells Set 20kg', 5, 79.99, 22),
('Tennis Racket', 5, 119.99, 15),
('Camping Tent 4-Person', 5, 199.99, 8),
('Bicycle Helmet', 5, 44.99, 38),

('Blender 1000W', 6, 89.99, 25),
('Non-Stick Cookware Set', 6, 129.99, 18),
('Coffee Maker', 6, 79.99, 32),
('Vacuum Cleaner', 6, 149.99, 12),
('Air Fryer', 6, 99.99, 28),

('LEGO Star Wars Set', 7, 149.99, 20),
('Remote Control Car', 7, 49.99, 45),
('Board Game Monopoly', 7, 24.99, 60),
('Puzzle 1000 Pieces', 7, 19.99, 35),
('Action Figure Set', 7, 34.99, 50),

('Face Cream SPF 50', 8, 29.99, 70),
('Shampoo & Conditioner', 8, 18.99, 95),
('Electric Toothbrush', 8, 79.99, 24),
('Perfume 100ml', 8, 69.99, 32),
('Makeup Brush Set', 8, 39.99, 48);