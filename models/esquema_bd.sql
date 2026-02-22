-- =====================================================
-- BASE DE DATO- PETSHOP 2026
-- =====================================================

DROP DATABASE IF EXISTS petshopdb2026;
CREATE DATABASE petshopdb2026 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE petshopdb2026;

-- =====================================================
-- TABLA USUARIOS
-- =====================================================

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin','cliente') DEFAULT 'cliente',
    activo UNSIGNED INTEGER DEFAULT 1,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABLA CATEGORIAS
-- =====================================================

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    activo UNSIGNED INTEGER DEFAULT 1
);


CREATE TABLE categorias_productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT
);

-- =====================================================
-- TABLA CATEGORIAS SERVICIOS
-- =====================================================

CREATE TABLE categorias_servicios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    activo UNSIGNED INTEGER DEFAULT 1,
    descripcion TEXT
);

-- =====================================================
-- TABLA PRODUCTO
-- =====================================================

CREATE TABLE productos (
    producto_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    identificador VARCHAR(50) NOT NULL UNIQUE,
    categoria_id INT,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    activo UNSIGNED INTEGER DEFAULT 1,
    CONSTRAINT fk_producto_categoria FOREIGN KEY (categoria_id)
        REFERENCES categorias(id) ON DELETE SET NULL
);

-- =====================================================
-- TABLA PEDIDOS
-- =====================================================

CREATE TABLE pedidos (
    pedido_id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    total DECIMAL(10,2) DEFAULT 0,
    estado ENUM('pendiente','pagado','enviado','cancelado') DEFAULT 'pendiente',
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pedido_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id) ON DELETE CASCADE
);

-- =====================================================
-- TABLA PEDIDO_DETALLE
-- =====================================================

CREATE TABLE pedido_detalle (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_detalle_pedido FOREIGN KEY (pedido_id)
        REFERENCES pedidos(pedido_id) ON DELETE CASCADE,
    CONSTRAINT fk_detalle_producto FOREIGN KEY (producto_id)
        REFERENCES productos(producto_id) ON DELETE CASCADE
);

-- =====================================================
-- TABLA FAVORITOS
-- =====================================================

CREATE TABLE favoritos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    producto_id INT NOT NULL,
    fecha_agregado DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_favorito (usuario_id, producto_id),
    CONSTRAINT fk_favoritos_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id) ON DELETE CASCADE,
    CONSTRAINT fk_favoritos_producto FOREIGN KEY (producto_id)
        REFERENCES productos(producto_id) ON DELETE CASCADE
);

-- =====================================================
-- TABLA CARRITO
-- =====================================================

CREATE TABLE carrito (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    fecha_agregado DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_carrito (usuario_id, producto_id),
    CONSTRAINT fk_carrito_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id) ON DELETE CASCADE,
    CONSTRAINT fk_carrito_producto FOREIGN KEY (producto_id)
        REFERENCES productos(producto_id) ON DELETE CASCADE
);

-- =====================================================
-- TABLA VALORACIONES
-- =====================================================

CREATE TABLE valoraciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    producto_id INT NOT NULL,
    puntuacion INT NOT NULL CHECK (puntuacion BETWEEN 1 AND 5),
    comentario TEXT,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    activo UNSIGNED INTEGER DEFAULT 1,
    UNIQUE KEY unique_valoracion (usuario_id, producto_id),
    CONSTRAINT fk_valoracion_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id) ON DELETE CASCADE,
    CONSTRAINT fk_valoracion_producto FOREIGN KEY (producto_id)
        REFERENCES productos(producto_id) ON DELETE CASCADE
);

-- =====================================================
-- TABLA DIRECCIONES
-- =====================================================

CREATE TABLE direcciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    direccion VARCHAR(255) NOT NULL,
    ciudad VARCHAR(100) NOT NULL,
    provincia VARCHAR(100) NOT NULL,
    codigo_postal VARCHAR(10) NOT NULL,
    pais VARCHAR(100) DEFAULT 'España',
    CONSTRAINT fk_direccion_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id) ON DELETE CASCADE
);

-- =====================================================
-- TABLA HISTORIAL_STOCK
-- =====================================================

CREATE TABLE historial_stock (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    cantidad_anterior INT NOT NULL,
    cantidad_nueva INT NOT NULL,
    fecha_cambio DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_historial_producto FOREIGN KEY (producto_id)
        REFERENCES productos(producto_id) ON DELETE CASCADE
);

-- =====================================================
-- TRIGGERS
-- =====================================================

DELIMITER $$

CREATE TRIGGER after_stock_update
AFTER UPDATE ON productos
FOR EACH ROW
BEGIN
    IF NEW.stock <> OLD.stock THEN
        INSERT INTO historial_stock (producto_id, cantidad_anterior, cantidad_nueva)
        VALUES (NEW.producto_id, OLD.stock, NEW.stock);
    END IF;
END$$

DELIMITER ;

-- =====================================================
-- INSERTS BASE
-- =====================================================
-- =====================================================
-- =====================================================
-- =====================================================
-- =====================================================

INSERT INTO categorias (nombre) VALUES
('Perros'),
('Gatos'),
('Aves'),
('Roedores'),
('Reptiles'),
('Peces'),
('Accesorios');

INSERT INTO usuarios (nombre, email, password, rol, activo) VALUES 
('Admin Petshop', 'admin@petshop.com', SHA2('admiN', 256), 'admin', TRUE), 
('Sebastian Lopez', 'sebastian@petshop.com', SHA2('123456', 256), 'admin', TRUE),
('Maria Garcia', 'maria.garcia@example.com', SHA2('mariaPass', 256), 'cliente', TRUE),
('Carlos Martinez', 'carlos.martinez@example,com', SHA2('carlosPass', 256), 'cliente', TRUE);

INSERT INTO productos (nombre, descripcion, precio, stock, identificador, categoria_id,activo) VALUES
('Pienso Premium Perro 10kg', 'Alimento premium para perros adultos.', 49.99, 50, 'DOG-001', 1, TRUE),
('Juguete Mordedor Resistente', 'Mordedor de alta resistencia.', 9.99, 100, 'DOG-002', 1, TRUE),
('Arena para Gato 5kg', 'Arena absorbente y sin olor.', 12.50, 80, 'CAT-001', 2, TRUE),
('Rascador para Gato', 'Rascador con plataforma superior.', 39.99, 30, 'CAT-002', 2, TRUE),
('Jaula para Pájaros', 'Jaula amplia con accesorios incluidos.', 59.90, 20, 'BIRD-001', 3, TRUE),
('Pecera Acuario 100L', 'Acuario de 100 litros con filtro incluido.', 89.99, 15, 'FISH-001', 6, TRUE),
('Comedero Automático para Mascotas', 'Comedero programable para mascotas.', 29.99, 40, 'ACC-001', 7, TRUE);
INSERT INTO categorias_productos (nombre, descripcion) VALUES
('Alimentos', 'Productos alimenticios para mascotas.'),
('Juguetes', 'Juguetes para el entretenimiento de las mascotas.'),
('Higiene', 'Productos de higiene y cuidado.'),
('Accesorios', 'Accesorios variados para mascotas.');
INSERT INTO categorias_servicios (nombre, activo, descripcion) VALUES
('Peluquería', TRUE, 'Servicios de peluquería para mascotas.'),
('Veterinaria', TRUE, 'Servicios veterinarios para el cuidado de las mascotas.'),
('Adiestramiento', TRUE, 'Servicios de adiestramiento para mascotas.'),
('Guardería', TRUE, 'Servicios de guardería para mascotas.');

INSERT INTO pedidos (pedido_id,usuario_id, total, estado, fecha) VALUES 
(2, 1, 125.20, 'pendiente','2025-12-01 10:00:00'),
(3, 2, 12.50, 'pagado', '2025-12-02 14:30:00'),
(4, 3, 39.99, 'enviado', '2025-12-03 09:15:00'),
(5, 4, 59.90, 'cancelado', '2025-12-04 16:45:00');


INSERT INTO pedido_detalle (pedido_id, producto_id, cantidad, precio_unitario, subtotal) VALUES
(1, 1, 1, 49.99, 49.99),
(1, 2, 2, 9.99, 19.98),
(2, 3, 1, 12.50, 12.50),
(3, 4, 1, 39.99, 39.99),
(4, 5, 1, 59.90, 59.90),
(1, 2, 2, 9.99, 19.98);



INSERT INTO favoritos (usuario_id, producto_id) VALUES
(2, 1),
(2, 2),
(2, 3),
(3, 1),
(3, 4),
(4, 5);
(2, 3),
(3, 4);


INSERT INTO carrito (usuario_id, producto_id, cantidad) VALUES
(2, 4, 1);

INSERT INTO valoraciones (usuario_id, producto_id, puntuacion, comentario) VALUES
(2, 1, 5, 'Excelente calidad, totalmente recomendado.');

INSERT INTO direcciones (usuario_id, direccion, ciudad, provincia, codigo_postal) VALUES
(2, 'Calle Mayor 12', 'Murcia', 'Murcia', '30001'),
(3, 'Avenida Central 45', 'Madrid', 'Madrid', '28001'),
(4, 'Calle del Sol 8', 'Barcelona', 'Barcelona', '08001'),
(5, 'Calle Luna 20', 'Valencia', 'Valencia', '46001');







