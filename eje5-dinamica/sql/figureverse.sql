
CREATE DATABASE IF NOT EXISTS figureverse
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE figureverse;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS envio;
DROP TABLE IF EXISTS pago;
DROP TABLE IF EXISTS detalle_pedido;
DROP TABLE IF EXISTS pedido;
DROP TABLE IF EXISTS detalle_carrito;
DROP TABLE IF EXISTS carrito;
DROP TABLE IF EXISTS direccion;
DROP TABLE IF EXISTS inventario;
DROP TABLE IF EXISTS producto;
DROP TABLE IF EXISTS categoria;
DROP TABLE IF EXISTS franquicia;
DROP TABLE IF EXISTS linea;
DROP TABLE IF EXISTS marca;
DROP TABLE IF EXISTS usuario;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE marca (
    id_marca INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE linea (
    id_linea INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT NULL,
    id_marca INT UNSIGNED NOT NULL,
    CONSTRAINT fk_linea_marca
        FOREIGN KEY (id_marca) REFERENCES marca(id_marca)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE franquicia (
    id_franquicia INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE categoria (
    id_categoria INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE producto (
    id_producto INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    personaje VARCHAR(100) NULL,
    descripcion TEXT NULL,
    escala VARCHAR(20) NULL,
    precio DECIMAL(10,2) NOT NULL,
    imagen VARCHAR(255) NULL,
    estado ENUM('Disponible','Agotado','Preventa','Proximamente') NOT NULL DEFAULT 'Disponible',
    destacado BOOLEAN NOT NULL DEFAULT FALSE,
    fecha_lanzamiento DATE NULL,
    id_linea INT UNSIGNED NOT NULL,
    id_franquicia INT UNSIGNED NOT NULL,
    id_categoria INT UNSIGNED NOT NULL,
    CONSTRAINT fk_producto_linea FOREIGN KEY (id_linea) REFERENCES linea(id_linea)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_producto_franquicia FOREIGN KEY (id_franquicia) REFERENCES franquicia(id_franquicia)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_producto_categoria FOREIGN KEY (id_categoria) REFERENCES categoria(id_categoria)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_producto_precio CHECK (precio >= 0)
) ENGINE=InnoDB;

CREATE TABLE inventario (
    id_inventario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_producto INT UNSIGNED NOT NULL UNIQUE,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    stock_minimo INT UNSIGNED NOT NULL DEFAULT 1,
    fecha_actualizacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_inventario_producto FOREIGN KEY (id_producto) REFERENCES producto(id_producto)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE usuario (
    id_usuario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(150) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(20) NULL,
    rol ENUM('cliente','administrador') NOT NULL DEFAULT 'cliente',
    fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB;

CREATE TABLE direccion (
    id_direccion INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT UNSIGNED NOT NULL,
    calle VARCHAR(150) NOT NULL,
    numero VARCHAR(20) NOT NULL,
    colonia VARCHAR(100) NOT NULL,
    ciudad VARCHAR(100) NOT NULL,
    estado VARCHAR(100) NOT NULL,
    codigo_postal VARCHAR(10) NOT NULL,
    referencias TEXT NULL,
    CONSTRAINT fk_direccion_usuario FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE carrito (
    id_carrito INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT UNSIGNED NOT NULL,
    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('Activo','Convertido','Abandonado') NOT NULL DEFAULT 'Activo',
    CONSTRAINT fk_carrito_usuario FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE detalle_carrito (
    id_detalle_carrito INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_carrito INT UNSIGNED NOT NULL,
    id_producto INT UNSIGNED NOT NULL,
    cantidad INT UNSIGNED NOT NULL DEFAULT 1,
    precio_unitario DECIMAL(10,2) NOT NULL,
    UNIQUE KEY uq_carrito_producto (id_carrito,id_producto),
    CONSTRAINT fk_detalle_carrito_carrito FOREIGN KEY (id_carrito) REFERENCES carrito(id_carrito)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_detalle_carrito_producto FOREIGN KEY (id_producto) REFERENCES producto(id_producto)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_detalle_carrito_cantidad CHECK (cantidad > 0),
    CONSTRAINT chk_detalle_carrito_precio CHECK (precio_unitario >= 0)
) ENGINE=InnoDB;

CREATE TABLE pedido (
    id_pedido INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT UNSIGNED NOT NULL,
    id_direccion INT UNSIGNED NOT NULL,
    fecha_pedido DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL,
    estado ENUM('Pendiente','Pagado','Preparando','Enviado','Entregado','Cancelado') NOT NULL DEFAULT 'Pendiente',
    CONSTRAINT fk_pedido_usuario FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_pedido_direccion FOREIGN KEY (id_direccion) REFERENCES direccion(id_direccion)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_pedido_total CHECK (total >= 0)
) ENGINE=InnoDB;

CREATE TABLE detalle_pedido (
    id_detalle_pedido INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT UNSIGNED NOT NULL,
    id_producto INT UNSIGNED NOT NULL,
    cantidad INT UNSIGNED NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_detalle_pedido_pedido FOREIGN KEY (id_pedido) REFERENCES pedido(id_pedido)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_detalle_pedido_producto FOREIGN KEY (id_producto) REFERENCES producto(id_producto)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_detalle_pedido_cantidad CHECK (cantidad > 0)
) ENGINE=InnoDB;

CREATE TABLE pago (
    id_pago INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT UNSIGNED NOT NULL UNIQUE,
    metodo_pago VARCHAR(50) NOT NULL,
    monto DECIMAL(10,2) NOT NULL,
    fecha_pago DATETIME NULL,
    estado_pago ENUM('Pendiente','Aprobado','Rechazado','Reembolsado') NOT NULL DEFAULT 'Pendiente',
    referencia VARCHAR(100) NULL,
    CONSTRAINT fk_pago_pedido FOREIGN KEY (id_pedido) REFERENCES pedido(id_pedido)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE envio (
    id_envio INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT UNSIGNED NOT NULL UNIQUE,
    empresa_envio VARCHAR(100) NULL,
    numero_guia VARCHAR(100) NULL,
    fecha_envio DATETIME NULL,
    fecha_entrega_estimada DATE NULL,
    fecha_entrega DATETIME NULL,
    estado_envio ENUM('Pendiente','Preparando','Enviado','En_transito','Entregado','Cancelado') NOT NULL DEFAULT 'Pendiente',
    CONSTRAINT fk_envio_pedido FOREIGN KEY (id_pedido) REFERENCES pedido(id_pedido)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO marca (nombre, descripcion) VALUES
('Bandai', 'Fabricante japonés de figuras y model kits.'),
('Medicom Toy', 'Fabricante de la línea MAFEX.'),
('NECA', 'Figuras coleccionables de cine y cultura pop.');

INSERT INTO linea (nombre, descripcion, id_marca) VALUES
('S.H.Figuarts', 'Figuras articuladas de colección.', 1),
('Gunpla', 'Model kits de Gundam.', 1),
('MAFEX', 'Figuras articuladas premium.', 2),
('Ultimate', 'Línea de figuras detalladas.', 3);

INSERT INTO franquicia (nombre, descripcion) VALUES
('Dragon Ball', 'Franquicia de anime y manga.'),
('Gundam', 'Franquicia mecha.'),
('Marvel', 'Universo de superhéroes.'),
('Evangelion', 'Franquicia de anime mecha.');

INSERT INTO categoria (nombre, descripcion) VALUES
('Figuras de Acción','Figuras articuladas.'),
('Model Kits','Kits para ensamblar.'),
('Estatuas','Piezas de exhibición.'),
('Accesorios','Complementos y accesorios.');

INSERT INTO producto
(nombre, personaje, descripcion, escala, precio, imagen, estado, destacado, fecha_lanzamiento, id_linea, id_franquicia, id_categoria)
VALUES
('Figura Goku Super Saiyajin','Goku','Figura articulada de colección.', '1/12',1299.00,NULL,'Disponible',1,'2026-07-01',1,1,1),
('Model Kit RX-78-2 Gundam','RX-78-2','Model kit para ensamblar.', '1/144',899.00,NULL,'Disponible',1,'2026-06-15',2,2,2),
('Figura Spider-Man','Spider-Man','Figura articulada premium.', '1/12',1499.00,NULL,'Disponible',1,'2026-05-20',3,3,1),
('Model Kit EVA-01','EVA-01','Model kit de Evangelion.', '1/144',1199.00,NULL,'Preventa',0,'2026-08-20',2,4,2);

INSERT INTO inventario (id_producto,stock,stock_minimo) VALUES
(1,8,2),(2,15,3),(3,6,2),(4,5,2);


-- Índices adicionales para consultas frecuentes
CREATE INDEX idx_producto_estado ON producto(estado);
CREATE INDEX idx_producto_destacado ON producto(destacado);
CREATE INDEX idx_producto_nombre ON producto(nombre);
CREATE INDEX idx_usuario_rol ON usuario(rol);

-- Usuario administrador de demostración.
-- La contraseña real se genera desde scripts/crear_admin.php al instalar el proyecto.
