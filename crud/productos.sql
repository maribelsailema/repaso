CREATE DATABASE IF NOT EXISTS ejemplo_app;
USE ejemplo_app;

-- Usuarios SIN hash
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(50) NOT NULL
);

-- Usuario de prueba
INSERT INTO usuarios (usuario, password) VALUES
('admin', '1234');

-- Tabla de productos
CREATE TABLE productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) UNIQUE,
  descripcion VARCHAR(100),
  cantidad INT,
  precio DECIMAL(10,2)
);