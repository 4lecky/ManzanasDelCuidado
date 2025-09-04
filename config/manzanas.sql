CREATE DATABASE IF NOT EXISTS manzanas;
USE manzanas;

CREATE TABLE IF NOT EXISTS municipios(
    codigo_municipio INT PRIMARY KEY,
    nombre_municipio VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS establecimientos_externos(
    codigo_establecimiento INT PRIMARY KEY,
    nombre_establecimiento VARCHAR(100) NOT NULL,
    responsable_establecimiento VARCHAR(100) NOT NULL,
    dirección_establecimiento VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS servicios (
    codigo_servicio INT PRIMARY KEY,
    tipo_servicio VARCHAR(50) NOT NULL,
    categoria_servicio VARCHAR(50) NOT NULL,
    nombre_servicio VARCHAR(100) NOT NULL,
    descripcion_servicio VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS manzanas(
    codigo_manzana INT PRIMARY KEY,
    nombre_manzana VARCHAR(50) NOT NULL,
    direccion_manzana VARCHAR(100) NOT NULL,
    servicios_id INT,
    establecimientosE_id INT,
    municipios_id INT,
    FOREIGN KEY (municipios_id) REFERENCES municipios(codigo_municipio),
    FOREIGN KEY (establecimientosE_id) REFERENCES establecimientos_externos(codigo_establecimiento),
    FOREIGN KEY (servicios_id) REFERENCES servicios(codigo_servicio)
);


CREATE TABLE IF NOT EXISTS ciudad (
    codigo_ciudad INT PRIMARY KEY,
    nombre_ciudad VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS cuidadoras (
    id_cuidadora INT PRIMARY KEY,
    nombre_cuidadora VARCHAR(100) NOT NULL,
    apellido_cuidadora VARCHAR(100) NOT NULL,
    telefono_cuidadora VARCHAR(15) NOT NULL,
    correo_cuidadora VARCHAR(100) NOT NULL,
    documento_cuidadora INT(20) NOT NULL,
    tipo_documento_cuidadora  ENUM('CC', 'TI', 'CE', 'NIT') NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    ciudad_id INT,
    manzanas_id INT,
    FOREIGN KEY (manzanas_id) REFERENCES manzanas(codigo_manzana),
    FOREIGN KEY (ciudad_id) REFERENCES ciudad(codigo_ciudad)
);