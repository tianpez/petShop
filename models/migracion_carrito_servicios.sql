-- Ejecutar en phpMyAdmin sobre la BD petshopdb2026
-- Permite que el carrito guarde tambien servicios, no solo productos

USE petshopdb2026;

-- 1. Borrar la FK del producto
ALTER TABLE carrito DROP FOREIGN KEY fk_carrito_producto;

-- 1b. Antes de borrar el unique key, creamos un indice normal sobre id_usuario
-- para que la FK fk_carrito_usuario siga teniendo un indice valido
ALTER TABLE carrito ADD INDEX idx_carrito_usuario (id_usuario);

-- 1c. Ahora si podemos borrar el unique key antiguo
ALTER TABLE carrito DROP INDEX unique_carrito;

-- 2. id_producto pasa a ser opcional (puede ser NULL si es un servicio)
ALTER TABLE carrito MODIFY id_producto INT NULL;

-- 3. Nueva columna id_servicio (opcional tambien)
ALTER TABLE carrito ADD id_servicio INT NULL AFTER id_producto;

-- 4. Volvemos a poner la FK a productos y la nueva a servicios
ALTER TABLE carrito
    ADD CONSTRAINT fk_carrito_producto FOREIGN KEY (id_producto)
    REFERENCES productos(id_producto) ON DELETE CASCADE;

ALTER TABLE carrito
    ADD CONSTRAINT fk_carrito_servicio FOREIGN KEY (id_servicio)
    REFERENCES servicios(id_servicio) ON DELETE CASCADE;

-- 5. Dos unique keys, uno por tipo, para evitar duplicados
ALTER TABLE carrito ADD UNIQUE KEY unique_carrito_prod (id_usuario, id_producto);
ALTER TABLE carrito ADD UNIQUE KEY unique_carrito_serv (id_usuario, id_servicio);
