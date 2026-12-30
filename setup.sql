-- VulnApp Database Setup
CREATE DATABASE IF NOT EXISTS vulnapp CHARACTER SET utf8mb4;
USE vulnapp;

-- Users table (intentionally vulnerable - plain text passwords)
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100),
  password VARCHAR(255),
  email VARCHAR(200),
  role VARCHAR(50) DEFAULT 'user',
  secret VARCHAR(255) DEFAULT 'mysecret',
  activated INT DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table (for SQLi practice)
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200),
  price DECIMAL(10,2),
  description TEXT,
  category VARCHAR(100),
  stock INT DEFAULT 100
);

-- Comments table (for Stored XSS)
CREATE TABLE IF NOT EXISTS comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  username VARCHAR(100),
  comment TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Blog posts (for Stored XSS, SQLi)
CREATE TABLE IF NOT EXISTS blog (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255),
  content TEXT,
  author VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders table (for Business Logic)
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  product_id INT,
  quantity INT,
  price DECIMAL(10,2),
  total DECIMAL(10,2),
  status VARCHAR(50) DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Messages (for IDOR)
CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  from_user INT,
  to_user INT,
  message TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Files uploaded
CREATE TABLE IF NOT EXISTS uploads (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  filename VARCHAR(255),
  original_name VARCHAR(255),
  uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SIEM logs
CREATE TABLE IF NOT EXISTS siem_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  level VARCHAR(20),
  event_type VARCHAR(100),
  message TEXT,
  ip VARCHAR(50),
  user_agent TEXT,
  username VARCHAR(100),
  payload TEXT,
  url VARCHAR(500)
);

-- Insert demo users
INSERT INTO users (username, password, email, role, secret) VALUES
('admin', 'admin123', 'admin@vulnapp.com', 'admin', 'admin_secret_flag{ADMIN_PWNED}'),
('john', 'password', 'john@vulnapp.com', 'user', 'flag{JOHN_SECRET}'),
('jane', 'jane123', 'jane@vulnapp.com', 'user', 'flag{JANE_SECRET}'),
('test', 'test', 'test@vulnapp.com', 'user', 'flag{TEST_SECRET}'),
('bee', 'bug', 'bee@vulnapp.com', 'user', 'flag{BEE_BUG_SECRET}'),
('guest', 'guest', 'guest@vulnapp.com', 'guest', 'flag{GUEST_SECRET}');

-- Insert products
INSERT INTO products (name, price, description, category) VALUES
('MacBook Pro', 89990.00, 'Apple MacBook Pro 14 inch M3', 'Electronics'),
('iPhone 15 Pro', 79999.00, 'Apple iPhone 15 Pro 256GB', 'Electronics'),
('AirPods Pro', 24999.00, 'Apple AirPods Pro 2nd Gen', 'Electronics'),
('Samsung TV', 45000.00, 'Samsung 55 inch 4K Smart TV', 'Electronics'),
('Security Camera', 5999.00, 'IP Security Camera 4MP', 'Security'),
('Laptop Stand', 1299.00, 'Adjustable Aluminum Laptop Stand', 'Accessories');

-- Insert blog posts
INSERT INTO blog (title, content, author) VALUES
('Welcome to VulnApp', 'This is a deliberately vulnerable web application for security testing.', 'admin'),
('Security Testing Guide', 'Learn how to test web applications for common vulnerabilities.', 'admin'),
('OWASP Top 10', 'The OWASP Top 10 is a standard awareness document for web application security.', 'john');

-- Insert messages
INSERT INTO messages (from_user, to_user, message) VALUES
(1, 2, 'Hey John, your account password needs to be changed.'),
(2, 1, 'Thanks admin, I will change it soon.'),
(1, 3, 'Jane, your secret key is: flag{JANE_PRIVATE_KEY_123}'),
(3, 1, 'Got it admin, keeping it safe!');
