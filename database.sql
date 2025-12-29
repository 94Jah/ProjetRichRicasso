-- Rich Ricasso SPA - database schema (Labo 3)
-- phpMyAdmin: import this file. It will create and use ricasso_db.

CREATE DATABASE IF NOT EXISTS ricasso_db
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE ricasso_db;

-- USERS
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS user_tokens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  token_hash CHAR(64) NOT NULL UNIQUE,
  expires_at DATETIME NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- PRODUCTS
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(140) NOT NULL,
  description TEXT NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  type ENUM('tie','shirt') NOT NULL,
  color_hex CHAR(7) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS product_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  url VARCHAR(255) NOT NULL,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- SIZES (many-to-many via inventory table)
CREATE TABLE IF NOT EXISTS sizes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  label VARCHAR(10) NOT NULL UNIQUE,
  sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS product_size_inventory (
  product_id INT NOT NULL,
  size_id INT NOT NULL,
  quantity INT NOT NULL DEFAULT 0,
  PRIMARY KEY (product_id, size_id),
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  FOREIGN KEY (size_id) REFERENCES sizes(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- NEWSLETTER (optional)
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ORDERS (bonus)
CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  total_amount DECIMAL(10,2) NOT NULL,
  currency VARCHAR(10) NOT NULL DEFAULT 'cad',
  status ENUM('pending','paid','cancelled') NOT NULL DEFAULT 'pending',
  stripe_session_id VARCHAR(255) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  size_id INT NOT NULL,
  quantity INT NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  line_total DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT,
  FOREIGN KEY (size_id) REFERENCES sizes(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed sizes: TU + 44..56 step 2
INSERT INTO sizes (label, sort_order) VALUES
('TU', 0),
('44', 44), ('46', 46), ('48', 48), ('50', 50), ('52', 52), ('54', 54), ('56', 56)
ON DUPLICATE KEY UPDATE sort_order = VALUES(sort_order);

-- Seed products (8)
INSERT INTO products (name, description, price, type, color_hex) VALUES
('Cravate Néon Soie', 'Cravate taille unique en soie, finition satinée.', 149.00, 'tie', '#ff71ce'),
('Cravate Aquarelle', 'Couleurs pastel pour une présence affirmée.', 129.00, 'tie', '#b967ff'),
('Chemise Lavande', 'Coupe italienne respirante. Idéale pour les vacances.', 299.00, 'shirt', '#b967ff'),
('Chemise Ciel', 'Soie légère, col italien.', 279.00, 'shirt', '#01cdfe'),
('Cravate Opaline', 'Teintes douces et éclat nacré pour une élégance subtile.', 159.00, 'tie', '#05ffa1'),
('Cravate Éclipse', 'Soie noire irisée, reflets violet profond pour un style nocturne.', 179.00, 'tie', '#3d0066'),
('Chemise Corail', 'Tissu fluide et respirant aux nuances corail pastel.', 289.00, 'shirt', '#ffb3b3'),
('Chemise Onyx', 'Coupe ajustée en soie sombre. Élégance absolue.', 319.00, 'shirt', '#120458');

-- Seed images (paths are relative to /public/)
INSERT INTO product_images (product_id, url) VALUES
(1, 'assets/img/cravate1.jpg'),
(1, 'assets/img/cravate1d.jpg'),
(2, 'assets/img/cravate2.jpg'),
(2, 'assets/img/cravate2d.jpg'),
(3, 'assets/img/chemise.jpg'),
(3, 'assets/img/chemise1d.jpg'),
(4, 'assets/img/chemise2.jpg'),
(4, 'assets/img/chemise2d.jpg'),
(5, 'assets/img/cravate3.jpg'),
(5, 'assets/img/cravate3d.jpg'),
(6, 'assets/img/cravate4.jpg'),
(6, 'assets/img/cravate4d.jpg'),
(7, 'assets/img/chemise3.jpg'),
(7, 'assets/img/chemise3d.jpg'),
(8, 'assets/img/chemise4.jpg'),
(8, 'assets/img/chemise4d.jpg');

-- Inventory (ties: TU only)
INSERT INTO product_size_inventory (product_id, size_id, quantity)
SELECT p.id, s.id, 50
FROM products p
JOIN sizes s ON s.label = 'TU'
WHERE p.type = 'tie'
ON DUPLICATE KEY UPDATE quantity = VALUES(quantity);

-- Inventory (shirts: 44..56)
INSERT INTO product_size_inventory (product_id, size_id, quantity)
SELECT p.id, s.id, 8
FROM products p
JOIN sizes s ON s.label IN ('44','46','48','50','52','54','56')
WHERE p.type = 'shirt'
ON DUPLICATE KEY UPDATE quantity = VALUES(quantity);
