DROP DATABASE IF EXISTS sistema_flores;
CREATE DATABASE sistema_flores;
USE sistema_flores;

-- ============================================
-- ROLES
-- ============================================
CREATE TABLE roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    estado TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- USUARIOS
-- ============================================
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    estado TINYINT DEFAULT 1,
    id_rol INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (id_rol) REFERENCES roles(id_rol)
    ON DELETE SET NULL
    ON UPDATE CASCADE
);

-- ============================================
-- CLIENTES
-- ============================================
CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    correo VARCHAR(100),
    estado TINYINT DEFAULT 1,
    id_usuario_creador INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_usuario_creador) REFERENCES usuarios(id_usuario)
    ON DELETE SET NULL
    ON UPDATE CASCADE
);

-- ============================================
-- TIPOS DE ARREGLOS
-- ============================================
CREATE TABLE tipo_arreglos (
    id_tipo INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio_base DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    estado TINYINT DEFAULT 1,
    id_usuario_creador INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_usuario_creador) REFERENCES usuarios(id_usuario)
    ON DELETE SET NULL
    ON UPDATE CASCADE
);

-- ============================================
-- ESTADOS
-- ============================================
CREATE TABLE estados (
    id_estado INT AUTO_INCREMENT PRIMARY KEY,
    codigo CHAR(1) NOT NULL UNIQUE,
    nombre VARCHAR(50) NOT NULL,
    descripcion VARCHAR(100),
    estado TINYINT DEFAULT 1
);

-- ============================================
-- PEDIDOS
-- ============================================
CREATE TABLE pedidos (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_estado INT NOT NULL DEFAULT 1,
    fecha_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_usuario_creador INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,

    FOREIGN KEY (id_estado) REFERENCES estados(id_estado)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,

    FOREIGN KEY (id_usuario_creador) REFERENCES usuarios(id_usuario)
    ON DELETE SET NULL
    ON UPDATE CASCADE
);

-- ============================================
-- DIRECCION ENTREGA
-- ============================================
CREATE TABLE direccion_entrega (
    id_direccion INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT NOT NULL,
    direccion TEXT NOT NULL,
    referencia TEXT,
    estado TINYINT DEFAULT 1,
    id_usuario_creador INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

    FOREIGN KEY (id_usuario_creador) REFERENCES usuarios(id_usuario)
    ON DELETE SET NULL
    ON UPDATE CASCADE
);

-- ============================================
-- SEGUIMIENTO
-- ============================================
CREATE TABLE seguimiento (
    id_seguimiento INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT NOT NULL,
    id_estado INT NOT NULL DEFAULT 1,
    ubicacion VARCHAR(100),
    id_usuario_creador INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

    FOREIGN KEY (id_estado) REFERENCES estados(id_estado)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,

    FOREIGN KEY (id_usuario_creador) REFERENCES usuarios(id_usuario)
    ON DELETE SET NULL
    ON UPDATE CASCADE
);

-- ============================================
-- VENTAS
-- ============================================
CREATE TABLE ventas (
    id_venta INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    metodo_pago ENUM('efectivo','transferencia','tarjeta') NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado TINYINT DEFAULT 1,
    id_usuario_creador INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,

    FOREIGN KEY (id_usuario_creador) REFERENCES usuarios(id_usuario)
    ON DELETE SET NULL
    ON UPDATE CASCADE
);

-- ============================================
-- DETALLE VENTA
-- ============================================
CREATE TABLE detalle_venta (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_venta INT NOT NULL,
    id_tipo INT NOT NULL,
    cantidad INT NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    estado TINYINT DEFAULT 1,
    id_usuario_creador INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_venta) REFERENCES ventas(id_venta)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

    FOREIGN KEY (id_tipo) REFERENCES tipo_arreglos(id_tipo)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,

    FOREIGN KEY (id_usuario_creador) REFERENCES usuarios(id_usuario)
    ON DELETE SET NULL
    ON UPDATE CASCADE
);

-- ============================================
-- LOGS
-- ============================================
CREATE TABLE logs (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NULL,
    accion VARCHAR(255),
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
    ON DELETE SET NULL
    ON UPDATE CASCADE
);

-- ============================================
-- INSERTS
-- ============================================

INSERT INTO roles (nombre) VALUES
('Administrador'),
('Vendedor'),
('Repartidor');

INSERT INTO estados (codigo, nombre, descripcion) VALUES
('P', 'Pendiente', 'Pedido recibido'),
('R', 'Preparando', 'En preparación'),
('T', 'Transitado', 'En camino'),
('E', 'Entregado', 'Pedido entregado'),
('C', 'Cancelado', 'Pedido cancelado');

INSERT INTO usuarios (codigo, nombre, username, clave, id_rol) VALUES
('USR001', 'Karla Garcia', 'kgarcia', '123456', 1),
('USR002', 'Luis Perez', 'lperez', '123456', 2),
('USR003', 'Ana Lopez', 'alopez', '123456', 3);

INSERT INTO clientes (nombre, telefono, correo, id_usuario_creador) VALUES
('Carlos Mendoza', '55112233', 'carlos@gmail.com', 1),
('Maria Lopez', '55223344', 'maria@gmail.com', 2),
('Jose Ramirez', '55334455', 'jose@gmail.com', 1);

INSERT INTO tipo_arreglos (nombre, descripcion, precio_base, stock, id_usuario_creador) VALUES
('Ramo de Rosas', '12 rosas rojas premium', 150.00, 20, 1),
('Caja Floral', 'Flores mixtas decoradas', 200.00, 10, 2),
('Arreglo Elegante', 'Evento especial', 350.00, 8, 1);

INSERT INTO pedidos (id_cliente, id_estado, id_usuario_creador) VALUES
(1,1,2),
(2,2,2),
(3,4,2);

INSERT INTO direccion_entrega (id_pedido, direccion, referencia, id_usuario_creador) VALUES
(1,'Zona 10','Casa blanca',2),
(2,'Mixco','Frente al parque',2),
(3,'Villa Nueva','Residenciales',2);

INSERT INTO seguimiento (id_pedido, id_estado, ubicacion, id_usuario_creador) VALUES
(1,2,'Bodega central',3),
(2,3,'Ruta Mixco',3),
(3,4,'Ruta Villa Nueva',3);

INSERT INTO ventas (id_pedido, total, metodo_pago, id_usuario_creador) VALUES
(1,150.00,'efectivo',2),
(2,200.00,'transferencia',2),
(3,350.00,'tarjeta',2);

INSERT INTO detalle_venta (id_venta, id_tipo, cantidad, precio, id_usuario_creador) VALUES
(1,1,1,150.00,2),
(2,2,1,200.00,2),
(3,3,1,350.00,2);

INSERT INTO logs (id_usuario, accion) VALUES
(1,'Creo catalogo'),
(2,'Registro pedido'),
(3,'Actualizo seguimiento');