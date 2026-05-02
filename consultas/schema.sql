-- ==============================
-- SISTEMA FLORES - BASE DE DATOS
-- ==============================
CREATE DATABASE IF NOT EXISTS sistema_flores;
USE sistema_flores;

-- ==============================
-- 1. ROLES
-- ==============================
CREATE TABLE roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    estado TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==============================
-- 2. USUARIOS
-- ==============================
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) UNIQUE,
    nombre VARCHAR(100),
    username VARCHAR(100) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    estado TINYINT DEFAULT 1,
    id_rol INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_rol) REFERENCES roles(id_rol)
);

-- ==============================
-- 3. CLIENTES
-- ==============================
CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    telefono VARCHAR(20),
    correo VARCHAR(100),
    estado TINYINT DEFAULT 1,
    id_usuario_creador INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario_creador) REFERENCES usuarios(id_usuario)
);

-- ==============================
-- 4. TIPOS DE ARREGLOS
-- ==============================
CREATE TABLE tipo_arreglos (
    id_tipo INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    descripcion TEXT,
    precio_base DECIMAL(10,2),
    estado TINYINT DEFAULT 1,
    id_usuario_creador INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario_creador) REFERENCES usuarios(id_usuario)
);

-- ==============================
-- 5. ESTADOS
-- ==============================
CREATE TABLE estados (
    id_estado INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50),
    codigo VARCHAR(10) UNIQUE,
    estado TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==============================
-- 6. ESTADO_SEGUIMIENTO
-- ==============================
CREATE TABLE estado_seguimiento (
    id_estado_seguimiento INT AUTO_INCREMENT PRIMARY KEY,
    id_seguimiento INT,
    id_estado INT,
    fecha_cambio DATETIME DEFAULT CURRENT_TIMESTAMP,
    observacion TEXT,
    id_usuario_cambio INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_seguimiento) REFERENCES seguimiento(id_seguimiento) ON DELETE CASCADE,
    FOREIGN KEY (id_estado) REFERENCES estados(id_estado),
    FOREIGN KEY (id_usuario_cambio) REFERENCES usuarios(id_usuario)
);

-- ==============================
-- 7. PEDIDOS
-- ==============================
CREATE TABLE pedidos (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT,
    fecha_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado VARCHAR(30),
    id_usuario_creador INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
    FOREIGN KEY (id_usuario_creador) REFERENCES usuarios(id_usuario)
);

-- ==============================
-- 8. DETALLE PEDIDO
-- ==============================
CREATE TABLE detalle_pedido (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT,
    id_tipo INT,
    cantidad INT,
    precio DECIMAL(10,2),
    subtotal DECIMAL(10,2),
    estado TINYINT DEFAULT 1,
    id_usuario_creador INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido) ON DELETE CASCADE,
    FOREIGN KEY (id_tipo) REFERENCES tipo_arreglos(id_tipo),
    FOREIGN KEY (id_usuario_creador) REFERENCES usuarios(id_usuario)
);

-- ==============================
-- 9. DIRECCIÓN DE ENTREGA
-- ==============================
CREATE TABLE direccion_entrega (
    id_direccion INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT,
    direccion TEXT,
    referencia TEXT,
    estado TINYINT DEFAULT 1,
    id_usuario_creador INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido),
    FOREIGN KEY (id_usuario_creador) REFERENCES usuarios(id_usuario)
);

-- ==============================
-- 10. SEGUIMIENTO
-- ==============================
CREATE TABLE seguimiento (
    id_seguimiento INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado VARCHAR(50),
    ubicacion VARCHAR(100),
    id_usuario_creador INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido),
    FOREIGN KEY (id_usuario_creador) REFERENCES usuarios(id_usuario)
);

-- ==============================
-- 11. VENTAS
-- ==============================
CREATE TABLE ventas (
    id_venta INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT,
    total DECIMAL(10,2),
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado TINYINT DEFAULT 1,
    id_usuario_creador INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido),
    FOREIGN KEY (id_usuario_creador) REFERENCES usuarios(id_usuario)
);

-- ==============================
-- 12. DETALLE VENTA
-- ==============================
CREATE TABLE detalle_venta (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_venta INT,
    id_tipo INT,
    cantidad INT,
    precio DECIMAL(10,2),
    subtotal DECIMAL(10,2),
    estado TINYINT DEFAULT 1,
    id_usuario_creador INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_venta) REFERENCES ventas(id_venta),
    FOREIGN KEY (id_tipo) REFERENCES tipo_arreglos(id_tipo),
    FOREIGN KEY (id_usuario_creador) REFERENCES usuarios(id_usuario)
);

-- ==============================
-- 13. LOGS DEL SISTEMA
-- ==============================
CREATE TABLE logs (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT,
    accion VARCHAR(255),
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

-- ==============================
-- DATOS DE INICIALIZACIÓN
-- ==============================
INSERT IGNORE INTO roles (id_rol, nombre, estado) VALUES 
(1, 'Admin', 1),
(2, 'Vendedor', 1),
(3, 'Operario', 1);

INSERT IGNORE INTO estados (nombre, codigo, estado) VALUES 
('Pendiente', 'P', 1),
('En proceso', 'EP', 1),
('En tránsito', 'ET', 1),
('Entregado', 'E', 1),
('Cancelado', 'C', 1);

INSERT IGNORE INTO usuarios (codigo, nombre, username, clave, id_rol, estado) VALUES 
('ADMIN001', 'Karla Flores', 'karla360', '$2y$10$Zp/VxvQT3ZEzI9YkRXuZAOv2iYVmkXvCdHBF6OlM3DZvKnRTT5Lm2', 1, 1);
  id_usuario INT,
  fecha_venta DATE,
  total DECIMAL(10,2),
  estado VARCHAR(50) DEFAULT 'completada',
  notas TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
  FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

-- ==========================================
-- TABLA: detalle_ventas
-- ==========================================
CREATE TABLE IF NOT EXISTS detalle_ventas (
  id_detalle INT AUTO_INCREMENT PRIMARY KEY,
  id_venta INT,
  id_tipo INT,
  cantidad INT,
  precio_unitario DECIMAL(10,2),
  subtotal DECIMAL(10,2),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_venta) REFERENCES ventas(id_venta) ON DELETE CASCADE,
  FOREIGN KEY (id_tipo) REFERENCES tipo_arreglos(id_tipo)
);

-- ==========================================
-- TABLA: direcciones
-- ==========================================
CREATE TABLE IF NOT EXISTS direcciones (
  id_direccion INT AUTO_INCREMENT PRIMARY KEY,
  id_cliente INT,
  tipo VARCHAR(50),
  direccion TEXT,
  ciudad VARCHAR(50),
  estado VARCHAR(50),
  codigo_postal VARCHAR(10),
  por_defecto TINYINT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente) ON DELETE CASCADE
);

-- ==========================================
-- TABLA: seguimiento
-- ==========================================
CREATE TABLE IF NOT EXISTS seguimiento (
  id_seguimiento INT AUTO_INCREMENT PRIMARY KEY,
  id_pedido INT,
  estado VARCHAR(50),
  descripcion TEXT,
  fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido) ON DELETE CASCADE
);

-- ==========================================
-- INSERTAR DATOS DE PRUEBA
-- ==========================================

-- Roles
INSERT INTO roles (nombre, descripcion) VALUES 
('Administrador', 'Control total del sistema'),
('Vendedor', 'Gestión de ventas y pedidos'),
('Cliente', 'Usuario cliente');

-- Usuario de prueba (username: admin, password: 123456)
INSERT INTO usuarios (codigo, nombre, username, clave, email, telefono, id_rol, estado) VALUES 
('ADM001', 'Administrador', 'admin', '$2y$10$YIjlrPnoJ5ZbVJVD8p1H.eYkZWGe4D3lT5X5Z8q8q8q8q8q8q8q8q', 'admin@sistemasflores.com', '1234567890', 1, 1),
('VEND001', 'Juan Vendedor', 'juan', '$2y$10$YIjlrPnoJ5ZbVJVD8p1H.eYkZWGe4D3lT5X5Z8q8q8q8q8q8q8q8q', 'juan@sistemasflores.com', '0987654321', 2, 1);

-- Clientes de prueba
INSERT INTO clientes (nombre, email, telefono, ciudad, estado, activo) VALUES 
('Cliente Test 1', 'cliente1@email.com', '1111111111', 'Ciudad 1', 'Activo', 1),
('Cliente Test 2', 'cliente2@email.com', '2222222222', 'Ciudad 2', 'Activo', 1);

-- Tipos de arreglos
INSERT INTO tipo_arreglos (nombre, descripcion, precio, activo) VALUES 
('Arreglo Rosa', 'Arreglo floral con rosas', 50.00, 1),
('Arreglo Girasol', 'Arreglo floral con girasoles', 40.00, 1),
('Arreglo Mixto', 'Arreglo con flores variadas', 60.00, 1);
