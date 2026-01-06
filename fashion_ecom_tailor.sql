-- fashion_ecom_tailor.sql
CREATE DATABASE IF NOT EXISTS fashion_shop;
USE fashion_shop;

-- admins (demo, password stored as MD5 for local demo: admin123 -> md5 = 0192023a7bbd73250516f069df18b500)
CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO admins (username,password) VALUES ('admin','0192023a7bbd73250516f069df18b500');

-- categories
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  parent_id INT DEFAULT NULL
);

-- sample categories
INSERT INTO categories (name,parent_id) VALUES
('Topwear',NULL),
('Formal Shirts',1),
('Casual Shirts',1),
('Party Shirts',1),
('Polos',1),
('T-Shirts',1),
('Linen Shirt',1),
('Bottomwear',NULL),
('Formal Trousers',8),
('Casual Trousers',8),
('Jeans',8),
('Cargo Pants',8),
('Chinos',8),
('Stretchable Pants',8),
('Summer Linen Pants',8),
('Suits & Blazers',NULL),
('Suits',16),
('Blazers',16),
('Wedding Suits',16),
('Party Blazers',16),
('Waistcoats',16);

-- products
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  sku VARCHAR(100) DEFAULT NULL,
  category_id INT,
  price DECIMAL(10,2) DEFAULT 0,
  description TEXT,
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- sample product
INSERT INTO products (name,sku,category_id,price,description,image) VALUES
('Classic Formal Shirt','SKU-FS-001',2,899.00,'Elegant formal shirt in cotton blend.','assets/images/shirt1.jpg'),
('Casual Linen Shirt','SKU-LS-002',7,799.00,'Breathable linen shirt perfect for summer.','assets/images/shirt2.jpg');

-- customers
CREATE TABLE IF NOT EXISTS customers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150),
  phone VARCHAR(50),
  email VARCHAR(150),
  address TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- stitchers
CREATE TABLE IF NOT EXISTS stitchers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150),
  phone VARCHAR(50)
);

-- orders
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT,
  product_id INT,
  sku VARCHAR(100),
  stitching_visit ENUM('yes','no') DEFAULT 'no',
  preferred_datetime VARCHAR(100),
  status VARCHAR(50) DEFAULT 'pending-measurement',
  admin_notes TEXT,
  whatsapp_confirmed TINYINT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- measurements
CREATE TABLE IF NOT EXISTS measurements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT,
  chest VARCHAR(50),
  waist VARCHAR(50),
  hip VARCHAR(50),
  shoulder VARCHAR(50),
  sleeve VARCHAR(50),
  inseam VARCHAR(50),
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- sample stitcher
INSERT INTO stitchers (name,phone) VALUES ('Ramesh','9876543210');

