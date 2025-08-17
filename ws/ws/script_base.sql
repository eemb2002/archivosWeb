CREATE DATABASE tienda;

USE tienda;

CREATE TABLE articulos (
    codigo INT AUTO_INCREMENT PRIMARY KEY,
    descripcion VARCHAR(255) NOT NULL,
    precio DECIMAL(10, 2) NOT NULL
);
