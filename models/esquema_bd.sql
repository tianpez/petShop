-- =========================
-- 1. USUARIOS
-- =========================


DROP TABLE IF EXISTS usuarios;
CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    direccion VARCHAR(255),
    rol ENUM('cliente','admin') DEFAULT 'cliente',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- =========================
-- 2. CATEGORÍAS DE ESPECIES (Nueva Tabla)
-- =========================

DROP TABLE IF EXISTS categorias_especies;
CREATE TABLE categorias_especies (
    id_especie INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT
);

-- =========================
-- 3. MASCOTAS (relación con categorias_especies)
-- =========================
CREATE TABLE mascotas (
    id_mascota INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_especie INT NOT NULL,   -- reemplaza el ENUM
    nombre VARCHAR(100) NOT NULL,
    raza VARCHAR(100),
    edad INT,
    peso DECIMAL(5,2),
    observaciones TEXT,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    FOREIGN KEY (id_especie) REFERENCES categorias_especies(id_especie) ON DELETE CASCADE
);

-- =========================
-- 4. CATEGORÍAS DE PRODUCTOS
-- =========================
CREATE TABLE categorias_productos (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT
);

-- =========================
-- 5. PRODUCTOS (1 producto → 1 especie)
-- =========================
CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    id_categoria INT,
    id_especie INT,  
    marca VARCHAR(150) NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    imagen VARCHAR(255),
    activo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (id_categoria) REFERENCES categorias_productos(id_categoria) ON DELETE SET NULL,
    FOREIGN KEY (id_especie) REFERENCES categorias_especies(id_especie) ON DELETE SET NULL
);

-- =========================
-- 6. PEDIDOS
-- =========================
CREATE TABLE pedidos (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    fecha_pedido DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('pendiente','pagado','enviado','entregado','cancelado') DEFAULT 'pendiente',
    total DECIMAL(10,2) NOT NULL DEFAULT 0,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
);

-- =========================
-- 7. DETALLE DE PEDIDOS
-- =========================
CREATE TABLE detalle_pedido (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT NOT NULL,
    id_producto INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido) ON DELETE CASCADE,
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto) ON DELETE RESTRICT
);

-- =========================
-- 8. PAGOS
-- =========================
CREATE TABLE pagos (
    id_pago INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT NOT NULL,
    metodo_pago ENUM('tarjeta','paypal','transferencia','efectivo') NOT NULL,
    monto DECIMAL(10,2) NOT NULL,
    fecha_pago DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado ENUM('pendiente','completado','fallido') DEFAULT 'pendiente',
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id_pedido) ON DELETE CASCADE
);

-- =========================
-- 9. CUPONES
-- =========================
CREATE TABLE cupones (
    id_cupon INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) NOT NULL UNIQUE,
    descripcion VARCHAR(255),
    descuento DECIMAL(5,2) NOT NULL,
    tipo ENUM('porcentaje','valor') DEFAULT 'porcentaje',
    fecha_inicio DATE,
    fecha_fin DATE,
    activo BOOLEAN DEFAULT TRUE
);

-- =========================
-- 10. CARRITO
-- =========================
CREATE TABLE carrito (
    id_carrito INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_producto INT NOT NULL,
    cantidad INT DEFAULT 1,
    fecha_agregado DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto) ON DELETE CASCADE
);

-- =========================
-- 11. CATEGORÍAS DE SERVICIOS
-- =========================


DROP TABLE IF EXISTS servicios,reservas_servicios,categorias_servicios;

CREATE TABLE categorias_servicios (
    id_categoria_servicio INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT
);

-- =========================
-- 12. SERVICIOS
-- =========================

CREATE TABLE servicios (
    id_servicio INT AUTO_INCREMENT PRIMARY KEY,
    id_categoria_servicio INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    duracion_min INT DEFAULT 30,
    activo BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (id_categoria_servicio)
        REFERENCES categorias_servicios(id_categoria_servicio)
        ON DELETE RESTRICT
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
    FOREIGN KEY (id_mascota) REFERENCES mascotas(id_mascota) ON DELETE SET NULL,
    FOREIGN KEY (id_servicio) REFERENCES servicios(id_servicio) ON DELETE RESTRICT
);


-- =========================
-- 14. VALORACIONES
-- =========================
CREATE TABLE valoraciones (
    id_valoracion INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    tipo ENUM('producto','servicio') NOT NULL,
    id_referencia INT NOT NULL,
    puntuacion INT CHECK (puntuacion BETWEEN 1 AND 5),
    comentario TEXT,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
);


CREATE TABLE favoritos (
    id_favorito INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NULL,
    id_producto INT NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE,
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto) ON DELETE CASCADE
);
-- ====================
-- INSERCCIONES
-- ====================

INSERT INTO usuarios (nombre, email, password, telefono, direccion, rol)
VALUES
('Carlos Martínez', 'carlos.martinez@example.com', SHA2('password123', 512), '612345678', 'Calle Sol 45, Madrid', 'cliente'),

('Laura Gómez', 'laura.gomez@example.com', SHA2('laura2024', 512), '698112233', 'Av. Libertad 20, Barcelona', 'cliente'),

('Javier López', 'javier.lopez@example.com', SHA2('adminsecure', 512), '622987654', 'C/ Mayor 10, Valencia', 'admin'),

('María Rodríguez', 'maria.rodriguez@example.com', SHA2('mariaPass', 512), '645556677', 'Paseo del Río 12, Sevilla', 'cliente'),

('Ana Torres', 'ana.torres@example.com', SHA2('ana789', 512), '699441122', 'C/ Luna 77, Bilbao', 'cliente'),
('Sebastian Lopez', 'lopez_1705@hotmail.com', SHA2('123456', 512), '600112233', '', 'admin');


INSERT INTO categorias_especies (nombre, descripcion) VALUES
('Perros', 'Especie canina'),
('Gatos', 'Especie felina'),
('Aves', 'Aves domésticas'),
('Peces', 'Peces de acuario'),
('Reptiles', 'Reptiles domésticos'),
('Roedores', 'Hamsters, conejos, cobayas, etc.');


INSERT INTO categorias_productos (nombre, descripcion) VALUES
('Alimentos', 'Comida para mascotas'),
('Accesorios', 'Productos y accesorios'),
('Salud', 'Productos de higiene y salud'),
('Juguetes', 'Juguetes para mascotas'),
('Camas', 'Camas y casitas'),
('Acuarios', 'Artículos para acuarios');


INSERT INTO categorias_servicios (nombre, descripcion) VALUES
('Veterinaria', 'Servicios médicos'),
('Peluquería', 'Baño y corte'),
('Guardería', 'Cuidado por horas'),
('Entrenamiento', 'Clases de adiestramiento'),
('Transporte', 'Movilidad para mascotas');

INSERT INTO mascotas (id_usuario, id_especie, nombre, raza, edad, peso, observaciones) VALUES
(1, 1, 'Firulais', 'Labrador', 3, 25.00, 'Muy activo y juguetón'),
(2, 2, 'Misu', 'Siames', 2, 4.50, 'Le gusta dormir mucho'),
(3, 1, 'Buddy', 'Beagle', 4, 20.00, 'Buen olfato y amigable'),
(4, 2, 'Luna', 'Persa', 1, 3.80, 'Tranquila y cariñosa'),
(5, 4, 'Nemo', 'Betta', 1, 0.10, 'Vive en acuario pequeño'),
(6, 1, 'Rocky', 'Bulldog', 5, 28.00, 'Fuerte y protector'),
(1, 1, 'Coco', 'Caniche', 2, 8.50, 'Amistoso y juguetón'),
(2, 2, 'Gatita', 'Maine Coon', 3, 5.50, 'Curiosa y activa'),
(3, 1, 'Max', 'Pastor Alemán', 6, 32.00, 'Inteligente y obediente'),
(4, 2, 'Bella', 'Sphynx', 2, 3.20, 'Le gusta el calor y descansar');


INSERT INTO servicios (id_categoria_servicio, nombre, descripcion, precio, duracion_min, activo) VALUES
(1, 'Consulta General', 'Revisión médica básica', 30.00, 30, TRUE),
(2, 'Corte de Pelo', 'Corte y estilizado', 45.00, 60, TRUE),
(3, 'Guardería Diurna', 'Cuidado durante el día', 20.00, 480, TRUE),
(4, 'Clase de Obediencia', 'Entrenamiento básico', 25.00, 60, TRUE),
(5, 'Transporte Local', 'Traslado dentro de la ciudad', 15.00, 30, TRUE),
(1, 'Vacunación', 'Vacunas esenciales para mascotas', 50.00, 45, TRUE),
(2, 'Baño Completo', 'Baño con productos especiales', 35.00, 45, TRUE),
(3, 'Guardería Nocturna', 'Cuidado durante la noche', 40.00, 720, TRUE),
(4, 'Entrenamiento Avanzado', 'Técnicas avanzadas de adiestramiento', 40.00, 90, TRUE),
(1, 'Desparasitación', 'Tratamiento antiparasitario', 25.00, 30, TRUE),
(1, 'Chequeo Dental', 'Limpieza y revisión dental', 60.00, 60, TRUE);

-- insertar en reservas_servicios algunas reservas de ejemplo:
INSERT INTO reservas_servicios (id_usuario, id_mascota, id_servicio, fecha_inicio, fecha_fin, estado, notas) VALUES
(1, 1, 1, '2025-12-20 10:00:00', '2025-12-20 10:30:00', 'pendiente', 'Primera reserva de prueba'),
(2, 2, 2, '2025-12-21 11:00:00', '2025-12-21 12:00:00', 'confirmada', 'Corte de pelo para mascota'),
(3, 3, 3, '2025-12-22 09:30:00', '2025-12-22 17:30:00', 'completada', 'Guardería diurna'),
(4, 4, 4, '2025-12-23 14:00:00', '2025-12-23 15:00:00', 'pendiente', 'Clase de obediencia básica'),
(5, 5, 5, '2025-12-24 08:00:00', '2025-12-24 08:30:00', 'cancelada', 'Transporte local'),
(6, 6, 6, '2025-12-25 10:00:00', '2025-12-25 10:45:00', 'pendiente', 'Vacunación anual'),
(1, 1, 7, '2025-12-26 09:00:00', '2025-12-26 09:45:00', 'confirmada', 'Baño completo'),
(2, 2, 8, '2025-12-27 20:00:00', '2025-12-28 08:00:00', 'pendiente', 'Guardería nocturna'),
(3, 3, 9, '2025-12-28 15:00:00', '2025-12-28 16:30:00', 'confirmada', 'Entrenamiento avanzado'),
(4, 4, 10, '2025-12-29 10:00:00', '2025-12-29 10:30:00', 'pendiente', 'Desparasitación');








INSERT INTO productos (id_categoria, id_especie, marca, nombre, descripcion, precio, stock, imagen, activo) VALUES
-- PERROS (1)
(1, 1, 'DogChow', 'Dog Chow Adulto', 'Alimento para perro adulto', 25.90, 50, 'dogchow1.jpg', TRUE),
(4, 1, 'Kong', 'Kong Classic', 'Juguete resistente para perros', 14.50, 30, 'kong.jpg', TRUE),
(2, 1, 'PetPro', 'Correa Nylon', 'Correa reforzada 1.5m', 9.99, 40, 'correa.jpg', TRUE),
(3, 1, 'Frontline', 'Frontline Plus', 'Antipulgas para perros', 29.50, 25, 'frontline.jpg', TRUE),
(5, 1, 'SleepDog', 'Cama XL Perro', 'Cama acolchada grande', 45.90, 20, 'cama_dog.jpg', TRUE),

-- GATOS (2)
(1, 2, 'CatChow', 'Cat Chow Adulto', 'Alimento para gato adulto', 21.40, 60, 'catchow.jpg', TRUE),
(4, 2, 'CatFun', 'Rascador Torre', 'Rascador para gatos', 34.99, 15, 'rascador.jpg', TRUE),
(3, 2, 'GatoClean', 'Arena Aglomerante', 'Arena sanitaria premium', 12.90, 80, 'arena.jpg', TRUE),
(2, 2, 'FelixCo', 'Collar Gato', 'Collar con campana', 5.50, 70, 'collar_gato.jpg', TRUE),
(5, 2, 'CatSleep', 'Cama Cueva', 'Cama tipo cueva', 27.90, 25, 'cama_cueva.jpg', TRUE),

-- AVES (3)
(1, 3, 'BirdyMix', 'Mix Canarios', 'Alimento para canarios', 8.90, 50, 'birdmix.jpg', TRUE),
(2, 3, 'AviCo', 'Jaula Mediana', 'Jaula para aves pequeñas', 45.00, 10, 'jaula.jpg', TRUE),
(4, 3, 'BirdPlay', 'Columpio Ave', 'Juguete columpio para aves', 6.50, 30, 'columpio.jpg', TRUE),
(3, 3, 'CleanBird', 'Desinfectante jaulas', 'Limpiador de jaulas', 7.40, 25, 'limpiador_jaula.jpg', TRUE),
(2, 3, 'AviHome', 'Nido Algodón', 'Nido confortable', 4.90, 40, 'nido.jpg', TRUE),
(5, 3, 'BirdBath', 'Bañera Aves', 'Bañera para aves pequeñas', 9.99, 20, 'banera.jpg', TRUE),
(2, 3, 'AviToys', 'Juguete Madera', 'Juguete de madera para aves', 5.20, 35, 'juguete_madera.jpg', TRUE),

-- PECES (4)
(1, 4, 'AquaLife', 'Comida Tropical', 'Alimento para peces tropicales', 5.90, 80, 'tropical_food.jpg', TRUE),
(6, 4, 'AquaPro', 'Filtro Interno', 'Filtro para acuario pequeño', 24.90, 20, 'filtro.jpg', TRUE),
(6, 4, 'AquaLight', 'Luz LED Acuario', 'Iluminación LED acuarios', 18.50, 30, 'led.jpg', TRUE),
(6, 4, 'AquaHeat', 'Calentador 100W', 'Calentador de acuario', 22.90, 15, 'heater.jpg', TRUE),
(2, 4, 'RockTank', 'Decoración Rocas', 'Rocas artificiales para acuario', 12.99, 25, 'rock.jpg', TRUE),

-- REPTILES (5)
(1, 5, 'ReptiFood', 'Comida Iguanas', 'Alimento para iguanas', 11.90, 35, 'iguana_food.jpg', TRUE),
(2, 5, 'ReptiHome', 'Terrario Mini', 'Terrario para reptiles pequeños', 55.00, 5, 'terrario.jpg', TRUE),
(3, 5, 'ReptiSafe', 'Suplemento Calcio', 'Calcio para reptiles', 9.40, 20, 'calcio.jpg', TRUE),
(6, 5, 'ReptiHeat', 'Lámpara Calor', 'Lámpara térmica para reptiles', 19.90, 12, 'lampara_calor.jpg', TRUE),
(2, 5, 'ReptiRock', 'Cueva Reptil', 'Cueva para reptiles', 14.50, 18, 'cueva.jpg', TRUE),

-- ROEDORES (6)
(1, 6, 'Hammy', 'Mix Hamster', 'Alimento para hámster', 6.90, 60, 'hamster_food.jpg', TRUE),
(2, 6, 'Rodentia', 'Jaula Roedor', 'Jaula mediana para roedor', 39.90, 10, 'jaula_roedor.jpg', TRUE),
(4, 6, 'RodentPlay', 'Rueda Silenciosa', 'Rueda silenciosa para hámster', 14.20, 25, 'rueda.jpg', TRUE),
(5, 6, 'CozyRodent', 'Cama Algodón', 'Cama suave para roedores', 8.90, 40, 'cama_roedor.jpg', TRUE),
(3, 6, 'RodentCare', 'Vitaminas Roedor', 'Vitaminas esenciales', 9.90, 20, 'vitaminas.jpg', TRUE);

-- Insertar en pedidos algunos pedidos de ejemplo:
INSERT INTO pedidos (id_usuario, fecha_pedido, estado, total) VALUES
(1, '2025-01-10 10:30:00', 'pagado', 85.80),
(2, '2025-02-15 12:00:00', 'enviado', 45.90),
(3, '2025-03-05 18:20:00', 'entregado', 120.40),
(4, '2025-04-22 09:10:00', 'pagado', 67.30),
(5, '2025-05-01 20:45:00', 'cancelado', 25.90),
(1, '2025-06-10 14:30:00', 'entregado', 98.50),
(2, '2025-07-08 16:00:00', 'pagado', 52.00),
(3, '2025-08-12 11:15:00', 'pendiente', 34.50),
(4, '2025-09-30 13:50:00', 'enviado', 75.20),
(5, '2025-10-25 17:05:00', 'entregado', 60.00),
(1, '2025-11-18 19:30:00', 'pagado', 42.70),
(2, '2025-12-05 08:40:00', 'pendiente', 29.90);


-- Insertar en detalle_pedido los productos asociados a cada pedido:
INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio_unitario) VALUES
(1, 1, 2, 25.90),
(1, 2, 1, 14.50),
(2, 5, 1, 45.90),
(3, 6, 2, 21.40),
(3, 7, 1, 34.99),
(4, 10, 2, 12.90),
(6, 3, 3, 9.99),
(6, 4, 1, 29.50),
(7, 11, 4, 8.90),
(7, 12, 1, 45.00),
(8, 15, 1, 5.90),
(8, 16, 1, 24.90),
(9, 20, 2, 14.50),
(10, 21, 1, 6.90),
(10, 22, 1, 39.90),
(11, 25, 2, 14.20),
(11, 26, 1, 8.90),
(12, 30, 1, 9.90),
(12, 31, 1, 19.90);

-- insertar en PAGOS los pagos correspondientes a cada pedido:
INSERT INTO pagos (id_pedido, metodo_pago, monto, estado) VALUES
(1, 'tarjeta', 85.80, 'completado'),
(2, 'paypal', 45.90, 'completado'),
(3, 'tarjeta', 120.40, 'completado'),
(4, 'transferencia', 67.30, 'completado'),
(6, 'tarjeta', 98.50, 'completado'),
(7, 'efectivo', 52.00, 'completado'),
(9, 'paypal', 75.20, 'completado'),
(10, 'tarjeta', 60.00, 'completado'),
(11, 'transferencia', 42.70, 'completado'),
(12, 'efectivo', 29.90, 'pendiente');

