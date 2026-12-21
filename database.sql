CREATE DATABASE IF NOT EXISTS ecommerce CHARACTER SET utf8mb4;
USE ecommerce;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  address TEXT NOT NULL,
  status ENUM('Placed','Shipped','Delivered','Cancelled') NOT NULL DEFAULT 'Placed',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);
CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT,
  name VARCHAR(150) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  qty INT NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Admin login: admin@shop.com / admin123
INSERT INTO users (name,email,password,role) VALUES ('Admin','admin@shop.com','$2y$10$WDIlB5OgjctfJcCYuj1xi.Gv83sPsFCa4UTuuw3ejSKA.5fCUEa3O','admin');

INSERT INTO products (name,description,price,stock,image) VALUES
('Wireless Headphones','Bluetooth, 20h battery',1999,25,'https://picsum.photos/seed/headphones/400/300'),
('Smart Watch','Heart-rate & sleep tracking',3499,15,'https://picsum.photos/seed/watch/400/300'),
('Backpack','Water-resistant, 25L',1299,40,'https://picsum.photos/seed/bag/400/300'),
('Mechanical Keyboard','RGB, blue switches',2799,10,'https://picsum.photos/seed/keyboard/400/300'),
('Desk Lamp','LED, adjustable brightness',799,30,'https://picsum.photos/seed/lamp/400/300'),
('Water Bottle','Steel, 1 litre',499,60,'https://picsum.photos/seed/bottle/400/300');
