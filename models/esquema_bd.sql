-- =====================================================
-- BASE DE DATOS - PETSHOP 2026
-- =====================================================

DROP DATABASE IF EXISTS petshopdb2026;
CREATE DATABASE petshopdb2026 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE petshopdb2026;

-- =====================================================
-- TABLA USUARIOS
-- =====================================================

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin','cliente') DEFAULT 'cliente',
    activo TINYINT DEFAULT 1,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABLA INFO_USUARIO
-- =====================================================

CREATE TABLE info_usuario (
    id_info INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    direccion VARCHAR(255) NOT NULL,
    ciudad VARCHAR(100) NOT NULL,
    provincia VARCHAR(100) NOT NULL,
    codigo_postal VARCHAR(10) NOT NULL,
    pais VARCHAR(100) DEFAULT 'España',
    UNIQUE (id_usuario),
    CONSTRAINT fk_info_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario) ON DELETE CASCADE
);

-- =====================================================
-- TABLA CATEGORIAS
-- =====================================================

CREATE TABLE categorias_especies (
    id_categoria_especie INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE categorias_productos (
    id_categoria_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT
);

-- =====================================================
-- TABLA CATEGORIAS SERVICIOS
-- =====================================================

CREATE TABLE categorias_servicios (
    id_categoria_servicio INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    activo TINYINT DEFAULT 1,
    descripcion TEXT
);

-- =====================================================
-- TABLA PRODUCTO
-- =====================================================

CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    marca VARCHAR(50) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    identificador VARCHAR(50) NOT NULL UNIQUE,
    id_categoria_producto INT,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    activo TINYINT DEFAULT 1,
    CONSTRAINT fk_producto_categoria FOREIGN KEY (id_categoria_producto)
        REFERENCES categorias_productos(id_categoria_producto) ON DELETE SET NULL
);

-- =====================================================
-- TABLA PEDIDOS
-- =====================================================

CREATE TABLE pedidos (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    total DECIMAL(10,2) DEFAULT 0,
    estado ENUM('pendiente','pagado','enviado','cancelado') DEFAULT 'pendiente',
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pedido_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario) ON DELETE CASCADE
);

-- =====================================================
-- TABLA PEDIDO_DETALLE
-- =====================================================

CREATE TABLE pedido_detalle (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT NOT NULL,
    id_producto INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_detalle_pedido FOREIGN KEY (id_pedido)
        REFERENCES pedidos(id_pedido) ON DELETE CASCADE,
    CONSTRAINT fk_detalle_producto FOREIGN KEY (id_producto)
        REFERENCES productos(id_producto) ON DELETE CASCADE
);

-- =====================================================
-- TABLA SERVICIOS
-- =====================================================

CREATE TABLE servicios (
    id_servicio INT AUTO_INCREMENT PRIMARY KEY,
    id_categoria_servicio INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    duracion_min INT DEFAULT 30,
    activo TINYINT(1) DEFAULT 1,
    CONSTRAINT fk_servicio_categoria
        FOREIGN KEY (id_categoria_servicio)
        REFERENCES categorias_servicios(id_categoria_servicio)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

CREATE TABLE reservas_servicios (
    id_reserva INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_mascota INT,
    id_servicio INT NOT NULL,
    fecha_inicio DATETIME NOT NULL,
    fecha_fin DATETIME,
    estado ENUM('pendiente','confirmada','completada','cancelada') DEFAULT 'pendiente',
    notas TEXT,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio) ON DELETE RESTRICT
);

-- =====================================================
-- TABLA FAVORITOS
-- =====================================================

CREATE TABLE favoritos (
    id_favorito INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_producto INT NOT NULL,
    fecha_agregado DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_favorito (id_usuario, id_producto),
    CONSTRAINT fk_favoritos_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    CONSTRAINT fk_favoritos_producto FOREIGN KEY (id_producto)
        REFERENCES productos(id_producto) ON DELETE CASCADE
);

-- =====================================================
-- TABLA CARRITO
-- =====================================================

CREATE TABLE carrito (
    id_carrito INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_producto INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    fecha_agregado DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_carrito (id_usuario, id_producto),
    CONSTRAINT fk_carrito_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    CONSTRAINT fk_carrito_producto FOREIGN KEY (id_producto)
        REFERENCES productos(id_producto) ON DELETE CASCADE
);

-- =====================================================
-- TABLA VALORACIONES
-- =====================================================

CREATE TABLE valoraciones (
    id_valoracion INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_producto INT NOT NULL,
    puntuacion INT NOT NULL CHECK (puntuacion BETWEEN 1 AND 5),
    comentario TEXT,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_valoracion (id_usuario, id_producto),
    CONSTRAINT fk_valoracion_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    CONSTRAINT fk_valoracion_producto FOREIGN KEY (id_producto)
        REFERENCES productos(id_producto) ON DELETE CASCADE
);

-- =====================================================
-- TABLA DIRECCIONES
-- =====================================================

-- =====================================================
-- TABLA HISTORIAL_STOCK
-- =====================================================

CREATE TABLE historial_stock (
    id_historial INT AUTO_INCREMENT PRIMARY KEY,
    id_producto INT NOT NULL,
    cantidad_anterior INT NOT NULL,
    cantidad_nueva INT NOT NULL,
    fecha_cambio DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_historial_producto FOREIGN KEY (id_producto)
        REFERENCES productos(id_producto) ON DELETE CASCADE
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
        INSERT INTO historial_stock (id_producto, cantidad_anterior, cantidad_nueva)
        VALUES (NEW.id_producto, OLD.stock, NEW.stock);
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

INSERT INTO categorias_especies (nombre) VALUES
('Perros'),
('Gatos'),
('Aves'),
('Roedores'),
('Reptiles'),
('Peces'),
('Accesorios');

INSERT INTO usuarios (nombre, apellido, email, password, rol, activo) VALUES
('Admin', 'Petshop', 'admin@petshop.com', SHA2('admiN', 256), 'admin', 1),
('Sebastian', 'Lopez', 'sebastian@petshop.com', SHA2('123456', 256), 'admin', 1),
('Maria', 'Garcia', 'maria.garcia@example.com', SHA2('mariaPass', 256), 'cliente', 1),
('Carlos', 'Martinez', 'carlos.martinez@example.com', SHA2('carlosPass', 256), 'cliente', 1);

INSERT INTO categorias_productos (nombre, descripcion) VALUES
('Alimentos', 'Productos alimenticios para mascotas.'),
('Juguetes', 'Juguetes para el entretenimiento de las mascotas.'),
('Aves', 'Productos para aves.'),
('Higiene', 'Productos de higiene y cuidado.'),
('Accesorios', 'Accesorios variados para mascotas.'),
('Peces', 'Productos para peces y acuarios.'),
('General', 'Productos generales para mascotas.');

INSERT INTO productos (nombre, marca, descripcion, precio, stock, identificador, id_categoria_producto, activo) VALUES
('Pienso Premium Perro 10kg', 'Petfree', 'Alimento premium para perros adultos.', 49.99, 50, 'DOG-001', 1, 1),
('Juguete Mordedor Resistente', 'MascotPlay', 'Mordedor de alta resistencia.', 9.99, 100, 'DOG-002', 2, 1),
('Arena para Gato 5kg', 'MuyOn', 'Arena absorbente y sin olor.', 12.50, 80, 'CAT-001', 4, 1),
('Rascador para Gato', 'Miau', 'Rascador con plataforma superior.', 39.99, 30, 'CAT-002', 5, 1),
('Jaula para Pájaros', 'Eureka', 'Jaula amplia con accesorios incluidos.', 59.90, 20, 'BIRD-001', 3, 1),
('Pecera Acuario 100L', 'AquaLife', 'Acuario de 100 litros con filtro incluido.', 89.99, 15, 'FISH-001', 6, 1),
('Comedero Automático para Mascotas', 'PetFeeder', 'Comedero programable para mascotas.', 29.99, 40, 'ACC-001', 7, 1);

INSERT INTO categorias_servicios (nombre, activo, descripcion) VALUES
('Peluquería', 1, 'Servicios de peluquería para mascotas.'),
('Veterinaria', 1, 'Servicios veterinarios para el cuidado de las mascotas.'),
('Adiestramiento', 1, 'Servicios de adiestramiento para mascotas.'),
('Guardería', 1, 'Servicios de guardería para mascotas.');

INSERT INTO servicios (id_categoria_servicio, nombre, descripcion, precio, duracion_min, activo) VALUES
(2, 'Consulta General', 'Revisión médica básica', 30.00, 30, 1),
(1, 'Corte de Pelo', 'Corte y estilizado', 45.00, 60, 1),
(4, 'Guardería Diurna', 'Cuidado durante el día', 20.00, 480, 1),
(3, 'Clase de Obediencia', 'Entrenamiento básico', 25.00, 60, 1),
(2, 'Transporte Local', 'Traslado dentro de la ciudad', 15.00, 30, 1),
(2, 'Vacunación', 'Vacunas esenciales para mascotas', 50.00, 45, 1),
(1, 'Baño Completo', 'Baño con productos especiales', 35.00, 45, 1),
(4, 'Guardería Nocturna', 'Cuidado durante la noche', 40.00, 720, 1),
(3, 'Entrenamiento Avanzado', 'Técnicas avanzadas de adiestramiento', 40.00, 90, 1),
(2, 'Desparasitación', 'Tratamiento antiparasitario', 25.00, 30, 1),
(2, 'Chequeo Dental', 'Limpieza y revisión dental', 60.00, 60, 1);

INSERT INTO reservas_servicios (id_usuario, id_mascota, id_servicio, fecha_inicio, fecha_fin, estado, notas) VALUES
(1, NULL, 1, '2025-12-20 10:00:00', '2025-12-20 10:30:00', 'pendiente', 'Primera reserva de prueba'),
(2, NULL, 2, '2025-12-21 11:00:00', '2025-12-21 12:00:00', 'confirmada', 'Corte de pelo para mascota'),
(3, NULL, 3, '2025-12-22 09:30:00', '2025-12-22 17:30:00', 'completada', 'Guardería diurna'),
(4, NULL, 4, '2025-12-23 14:00:00', '2025-12-23 15:00:00', 'pendiente', 'Clase de obediencia básica'),
(1, NULL, 5, '2025-12-24 08:00:00', '2025-12-24 08:30:00', 'cancelada', 'Transporte local'),
(2, NULL, 6, '2025-12-25 10:00:00', '2025-12-25 10:45:00', 'pendiente', 'Vacunación anual'),
(1, NULL, 7, '2025-12-26 09:00:00', '2025-12-26 09:45:00', 'confirmada', 'Baño completo'),
(2, NULL, 8, '2025-12-27 20:00:00', '2025-12-28 08:00:00', 'pendiente', 'Guardería nocturna'),
(3, NULL, 9, '2025-12-28 15:00:00', '2025-12-28 16:30:00', 'confirmada', 'Entrenamiento avanzado'),
(4, NULL, 10, '2025-12-29 10:00:00', '2025-12-29 10:30:00', 'pendiente', 'Desparasitación');

INSERT INTO pedidos (id_pedido, id_usuario, total, estado, fecha) VALUES
(1, 2, 69.97, 'pendiente', '2025-12-01 09:00:00'),
(2, 1, 132.48, 'pendiente', '2025-12-01 10:00:00'),
(3, 2, 12.50, 'pagado', '2025-12-02 14:30:00'),
(4, 3, 39.99, 'enviado', '2025-12-03 09:15:00'),
(5, 4, 59.90, 'cancelado', '2025-12-04 16:45:00');

INSERT INTO pedido_detalle (id_pedido, id_producto, cantidad, precio_unitario, subtotal) VALUES
(1, 1, 1, 49.99, 49.99),
(1, 2, 2, 9.99, 19.98),
(2, 3, 1, 12.50, 12.50),
(2, 6, 1, 89.99, 89.99),
(2, 7, 1, 29.99, 29.99),
(3, 3, 1, 12.50, 12.50),
(4, 4, 1, 39.99, 39.99),
(5, 5, 1, 59.90, 59.90);

INSERT INTO favoritos (id_usuario, id_producto) VALUES
(2, 1),
(2, 2),
(2, 3),
(3, 1),
(3, 2);

INSERT INTO carrito (id_usuario, id_producto, cantidad) VALUES
(2, 4, 1);

INSERT INTO info_usuario (id_usuario, telefono, direccion, ciudad, provincia, codigo_postal, pais) VALUES
(2, '667885451', 'Calle Mayor 12', 'Murcia', 'Murcia', '30001', 'España'),
(3, '687654321', 'Avenida Central 45', 'Madrid', 'Madrid', '28001', 'España'),
(4, '656789123', 'Calle del Sol 8', 'Barcelona', 'Barcelona', '08001', 'España');