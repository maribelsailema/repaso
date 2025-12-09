-- Crear base de datos
CREATE DATABASE IF NOT EXISTS banco_demo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE banco_demo;

-- Tabla de usuarios (cajeros del sistema)
CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(100) NOT NULL UNIQUE,
  contrasena VARCHAR(255) NOT NULL
);

-- Tabla de clientes
CREATE TABLE IF NOT EXISTS clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cedula VARCHAR(20) NOT NULL UNIQUE,
  nombre VARCHAR(200) NOT NULL
);

-- Tabla de cuentas
CREATE TABLE IF NOT EXISTS cuentas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_cliente INT NOT NULL,
  numero_cuenta VARCHAR(50) NOT NULL UNIQUE,
  saldo DECIMAL(15,2) NOT NULL DEFAULT 0.00,
  FOREIGN KEY (id_cliente) REFERENCES clientes(id) ON DELETE CASCADE
);

-- Tabla de transacciones
CREATE TABLE IF NOT EXISTS transacciones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_cuenta INT NOT NULL,
  tipo ENUM('deposito','retiro') NOT NULL,
  monto DECIMAL(15,2) NOT NULL,
  fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_cuenta) REFERENCES cuentas(id) ON DELETE CASCADE
);

-- Usuario inicial del sistema
INSERT INTO usuarios (usuario, contrasena) VALUES ('cajero', '1234');
