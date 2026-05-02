-- Crear base de datos
CREATE DATABASE IF NOT EXISTS sistema_flores;
USE sistema_flores;

-- Tabla: roles
CREATE TABLE IF NOT EXISTS roles (
    id_rol INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(50) NOT NULL,
    estado INT DEFAULT 1
);

-- Tabla: usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT PRIMARY KEY AUTO_INCREMENT,
    codigo VARCHAR(50) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    clave VARCHAR(255) NOT NULL,
    id_rol INT NOT NULL,
    estado INT DEFAULT 1,
    FOREIGN KEY (id_rol) REFERENCES roles(id_rol)
);

-- Tabla: clientes
CREATE TABLE IF NOT EXISTS clientes (
    id_cliente INT PRIMARY KEY AUTO_INCREMENT,
    codigo VARCHAR(50) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100),
    email VARCHAR(100),
    telefono VARCHAR(20),
    estado INT DEFAULT 1
);

-- Tabla: tipo_arreglos
CREATE TABLE IF NOT EXISTS tipo_arreglos (
    id_tipo_arreglo INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) DEFAULT 0,
    estado INT DEFAULT 1
);

-- Tabla: pedidos
CREATE TABLE IF NOT EXISTS pedidos (
    id_pedido INT PRIMARY KEY AUTO_INCREMENT,
    codigo VARCHAR(50) UNIQUE NOT NULL,
    id_cliente INT NOT NULL,
    id_tipo_arreglo INT NOT NULL,
    cantidad INT DEFAULT 1,
    fecha_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_entrega DATE,
    estado VARCHAR(50) DEFAULT 'pendiente',
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
    FOREIGN KEY (id_tipo_arreglo) REFERENCES tipo_arreglos(id_tipo_arreglo)
);

-- Tabla: ventas
CREATE TABLE IF NOT EXISTS ventas (
    id_venta INT PRIMARY KEY AUTO_INCREMENT,
    codigo VARCHAR(50) UNIQUE NOT NULL,
    id_pedido INT NOT NULL,
    id_usuario INT NOT NULL,
    total DECIMAL(10, 2) DEFAULT 0,
    fecha_venta DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado INT DEFAULT 1,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

-- Tabla: direccion
CREATE TABLE IF NOT EXISTS direccion (
    id_direccion INT PRIMARY KEY AUTO_INCREMENT,
    id_cliente INT NOT NULL,
    calle VARCHAR(100),
    numero VARCHAR(20),
    ciudad VARCHAR(50),
    estado_provincia VARCHAR(50),
    codigo_postal VARCHAR(20),
    es_principal INT DEFAULT 0,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente)
);

-- Tabla: seguimiento
CREATE TABLE IF NOT EXISTS seguimiento (
    id_seguimiento INT PRIMARY KEY AUTO_INCREMENT,
    id_pedido INT NOT NULL,
    estado VARCHAR(50),
    fecha_actualizacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    observaciones TEXT,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido)
);

-- Insertar roles por defecto
INSERT IGNORE INTO roles (id_rol, nombre, estado) VALUES 
(1, 'Admin', 1),
(2, 'Vendedor', 1),
(3, 'Operario', 1);

-- Insertar usuario de prueba
-- Usuario: karla360, Contraseña: admin
INSERT IGNORE INTO usuarios (codigo, nombre, username, clave, id_rol, estado) VALUES 
('ADMIN001', 'Karla Flores', 'karla360', '$2y$10$Zp/VxvQT3ZEzI9YkRXuZAOv2iYVmkXvCdHBF6OlM3DZvKnRTT5Lm2', 1, 1);
