-- =====================================================
-- MIGRACIÓN: recuperación de contraseña + paso a bcrypt
-- Ejecutar solo si ya tienes la base de datos creada y NO
-- quieres volver a importar esquema_bd.sql desde cero.
-- =====================================================

USE petshopdb2026;

-- 1) Columnas para el token de recuperación
ALTER TABLE usuarios
    ADD COLUMN reset_token VARCHAR(64) DEFAULT NULL,
    ADD COLUMN reset_expira DATETIME DEFAULT NULL;

-- 2) Reescribir las contraseñas de los usuarios de prueba con bcrypt.
--    (Las contraseñas antiguas estaban en SHA-256 y ya no sirven.)
--    En claro: admiN, 123456, mariaPass, carlosPass
UPDATE usuarios SET password = '$2y$10$DNsnCbqOioIIFkw6ShETsOtEw0cEBfGdoK2CSOAVVocX9bzI.BR1W' WHERE email = 'admin@petshop.com';
UPDATE usuarios SET password = '$2y$10$5s0C3Ng4DOHiC6tdWuXhyOvZxWhFKUbC7AyVmFWV1MC80CVgMi4hy' WHERE email = 'sebastian@petshop.com';
UPDATE usuarios SET password = '$2y$10$xXrmRD5D0C28//NR7eVtDe03NJT9BGLGRs8ADI7ucflSB9SW3Qh7K' WHERE email = 'maria.garcia@example.com';
UPDATE usuarios SET password = '$2y$10$VbaIXtfiofGvSTq0PO2tNOFUQau1Qv6YhpRUMwNd/FNHX8K6mTJ4u' WHERE email = 'carlos.martinez@example.com';
