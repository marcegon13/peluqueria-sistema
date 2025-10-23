-- Base de datos para el sistema de turnos de peluquería
CREATE DATABASE IF NOT EXISTS Turnos;
USE Turnos;

-- Tabla para almacenar los turnos
CREATE TABLE IF NOT EXISTS turnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    servicio VARCHAR(100) NOT NULL
);