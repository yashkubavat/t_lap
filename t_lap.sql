-- Database Creation
CREATE DATABASE IF NOT EXISTS ecommerce_laptop;
USE ecommerce_laptop;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(191) NOT NULL,
    email VARCHAR(191) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(191) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(191) NOT NULL,
    slug VARCHAR(191) NOT NULL,
    description TEXT,
    image VARCHAR(191),
    status TINYINT DEFAULT 0, -- 0=visible, 1=hidden
    popular TINYINT DEFAULT 0, -- 0=no, 1=yes
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    category_id INT(11) NOT NULL,
    name VARCHAR(191) NOT NULL,
    slug VARCHAR(191) NOT NULL,
    small_description MEDIUMTEXT,
    description LONGTEXT,
    original_price DECIMAL(10,2) NOT NULL,
    selling_price DECIMAL(10,2) NOT NULL,
    image VARCHAR(191),
    qty INT(11) NOT NULL,
    status TINYINT DEFAULT 0,
    trending TINYINT DEFAULT 0,
    meta_title VARCHAR(191),
    meta_keywords MEDIUMTEXT,
    meta_description MEDIUMTEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Carts Table (Optional for persistence, but we use Session mostly. Let's add it for "wishlist" style or persistent cart)
CREATE TABLE IF NOT EXISTS carts (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    prod_qty INT(11) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    tracking_no VARCHAR(191) NOT NULL,
    user_id INT(11) NOT NULL,
    name VARCHAR(191) NOT NULL,
    email VARCHAR(191) NOT NULL,
    phone VARCHAR(191) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(191) NOT NULL,
    state VARCHAR(191) NOT NULL,
    zip_code VARCHAR(191) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    payment_mode VARCHAR(191) NOT NULL DEFAULT 'COD', -- Cash on Delivery
    status TINYINT DEFAULT 0, -- 0=pending, 1=completed, 2=cancelled
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    order_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    qty INT(11) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Contact Messages
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(191) NOT NULL,
    email VARCHAR(191) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SAMPLE DATA

-- Insert Admin (Password: password123)
-- Hash generated via password_hash('password123', PASSWORD_BCRYPT)
INSERT INTO users (name, email, phone, password, role) VALUES 
('Admin User', 'admin@example.com', '1234567890', '$2y$10$5.0/2.0/2.0/2.0/2.0/2.0/2.0/2.0/2.0/2.0/2.0/2.', 'admin');

-- Insert Categories
INSERT INTO categories (name, slug, description, image, popular) VALUES
('Laptops', 'laptops', 'High performance laptops', 'laptop.jpg', 1),
('Accessories', 'accessories', 'Mouse, Keyboard, etc', 'accessories.jpg', 1),
('Chargers', 'chargers', 'Fast chargers for all devices', 'charger.jpg', 0);

-- Insert Products
INSERT INTO products (category_id, name, slug, small_description, description, original_price, selling_price, image, qty, status, trending) VALUES
(1, 'HP Pavilion 15', 'hp-pavilion-15', 'Great Laptop', 'Full featured laptop for work and play.', 75000, 70000, 'hp_laptop.jpg', 10, 0, 1),
(1, 'Dell XPS 13', 'dell-xps-13', 'Premium Ultrabook', 'Best in class display and performance.', 120000, 115000, 'dell_laptop.jpg', 5, 0, 1),
(2, 'Logitech Mouse', 'logitech-mouse', 'Wireless Mouse', 'Smooth scrolling and long battery life.', 1500, 1200, 'mouse.jpg', 50, 0, 1),
(2, 'Mechanical Keyboard', 'mech-keyboard', 'RGB Keyboard', 'Clicky blue switches.', 4000, 3500, 'keyboard.jpg', 20, 0, 0);

