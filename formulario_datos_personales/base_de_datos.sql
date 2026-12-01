CREATE DATABASE IF NOT EXISTS registro_personas
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE registro_personas;

CREATE TABLE IF NOT EXISTS datos_personales (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  primer_nombre VARCHAR(50) NOT NULL,
  segundo_nombre VARCHAR(50) NULL,
  primer_apellido VARCHAR(50) NOT NULL,
  segundo_apellido VARCHAR(50) NULL,
  email VARCHAR(100) NOT NULL,
  telefono VARCHAR(20) NOT NULL,
  direccion VARCHAR(150) NOT NULL,
  ciudad VARCHAR(50) NOT NULL,
  fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
