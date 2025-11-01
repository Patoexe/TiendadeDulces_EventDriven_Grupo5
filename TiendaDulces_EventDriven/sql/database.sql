-- /sql/database.sql
CREATE DATABASE IF NOT EXISTS tienda_dulces CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tienda_dulces;

DROP TABLE IF EXISTS dulces;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS marcas;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(120) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  descripcion TEXT NULL,
  color VARCHAR(10) NULL,
  icono VARCHAR(50) NULL
);

CREATE TABLE marcas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL
);

CREATE TABLE dulces (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL,
  precio DECIMAL(10,2) NOT NULL DEFAULT 0,
  categoria_id INT NULL,
  marca_id INT NULL,
  imagen_url VARCHAR(500) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL,
  FOREIGN KEY (marca_id) REFERENCES marcas(id) ON DELETE SET NULL
);

-- Catálogos demo
INSERT INTO categorias (nombre, descripcion, color, icono) VALUES
('Chocolates','Dulces de cacao','#8B4513','bi-cup-hot'),
('Caramelos','Duros y blandos','#FF6B6B','bi-heart'),
('Gomas','Gomitas','#4ECDC4','bi-circle');

INSERT INTO marcas (nombre) VALUES ('MaryJesus'),('DulceVida'),('SweetCo');


-- Tabla de clientes
CREATE TABLE clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombres VARCHAR(120) NOT NULL,
  apellidos VARCHAR(120) NOT NULL,
  email VARCHAR(150) UNIQUE NULL,
  telefono VARCHAR(40) NULL,
  direccion VARCHAR(255) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Clientes demo
INSERT INTO clientes (nombres, apellidos, email, telefono, direccion) VALUES
('Ana', 'Pérez', 'ana@example.com', '099111111', 'Ambato'),
('Luis', 'García', 'luis@example.com', '099222222', 'Riobamba');


-- Credenciales de cliente
DROP TABLE IF EXISTS clientes_cred;
CREATE TABLE clientes_cred (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT NOT NULL,
  email VARCHAR(150) UNIQUE NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
);


-- Pedidos del cliente
DROP TABLE IF EXISTS pedido_items;
DROP TABLE IF EXISTS pedidos;

CREATE TABLE pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT NOT NULL,
  total DECIMAL(10,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
);

CREATE TABLE pedido_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  dulce_id INT NULL,
  nombre VARCHAR(160) NOT NULL,
  precio DECIMAL(10,2) NOT NULL,
  cantidad INT NOT NULL DEFAULT 1,
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE
);


-- ======================================================
-- Enforce a single admin user in `users` table
-- Block inserts if there is already one row
-- ======================================================
DROP TRIGGER IF EXISTS limit_one_admin;
DELIMITER //
CREATE TRIGGER limit_one_admin
BEFORE INSERT ON users
FOR EACH ROW
BEGIN
  DECLARE cnt INT;
  SELECT COUNT(*) INTO cnt FROM users;
  IF cnt >= 1 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Solo se permite un administrador en la tabla users';
  END IF;
END//
DELIMITER ;
