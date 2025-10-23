-- Crear base de datos
DROP DATABASE IF EXISTS sistema_peluqueria;
CREATE DATABASE sistema_peluqueria CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE sistema_peluqueria;

-- Tabla de usuarios
DROP TABLE IF EXISTS usuarios;
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin','cajera','estilista','manicura') DEFAULT 'cajera'
);

-- Usuario administrador inicial
INSERT INTO usuarios (nombre, usuario, password, rol)
VALUES ('Administrador', 'admin', 'admin123', 'admin');

-- Tabla de clientes
DROP TABLE IF EXISTS clientes;
CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    email VARCHAR(100),
    estilista_asignado INT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de estilistas
DROP TABLE IF EXISTS estilistas;
CREATE TABLE estilistas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    especialidad VARCHAR(100)
);

-- Tabla de turnos
DROP TABLE IF EXISTS turnos;
CREATE TABLE turnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    estilista_id INT NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    estado ENUM('pendiente','realizado','cancelado') DEFAULT 'pendiente',
    FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    FOREIGN KEY (estilista_id) REFERENCES estilistas(id)
);

-- Tabla de caja
DROP TABLE IF EXISTS caja;
CREATE TABLE caja (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fecha DATE NOT NULL,
    monto DECIMAL(10,2) NOT NULL,
    metodo_pago ENUM('efectivo','tarjeta','billetera') DEFAULT 'efectivo',
    observacion TEXT
);

-- Tabla de stock
DROP TABLE IF EXISTS stock;
CREATE TABLE stock (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto VARCHAR(100) NOT NULL,
    cantidad INT NOT NULL,
    minimo INT DEFAULT 0,
    precio DECIMAL(10,2) DEFAULT 0
);