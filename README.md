#  PetShop 2026 – Database Design

![MySQL](https://img.shields.io/badge/MySQL-8.0+-blue)
![Status](https://img.shields.io/badge/status-academic--project-green)
![License](https://img.shields.io/badge/license-educational-lightgrey)

Base de datos relacional desarrollada en MySQL para la gestión integral de una tienda de productos y servicios para mascotas.

Incluye:

- Gestión de usuarios
- Información adicional de usuario
- Catálogo de productos
- Categorías de productos y especies
- Servicios y reservas
- Carrito de compra
- Favoritos
- Valoraciones
- Pedidos y detalle de pedidos
- Auditoría automática de stock

---

# 📌 Descripción del Proyecto

**PetShop 2026** es un modelo relacional diseñado bajo principios de:

- Integridad referencial estricta
- Normalización (3FN)
- Separación de responsabilidades
- Control de duplicidades con restricciones UNIQUE
- Auditoría mediante triggers
- Uso adecuado de claves foráneas (CASCADE / RESTRICT / SET NULL)

El sistema soporta tanto venta de productos físicos como reserva de servicios.

---

#  Arquitectura de la Base de Datos

##  Gestión de Usuarios

### `usuarios`
Contiene la información principal de acceso al sistema.

- id (PK)
- nombre
- apellido
- email (UNIQUE)
- password
- rol (admin / cliente)
- activo
- fecha_registro

### `info_usuario`
Datos adicionales del usuario.

- id (PK)
- usuario_id (FK → usuarios.id)
- telefono
- direccion
- ciudad
- provincia
- codigo_postal
- pais

Relación:
usuarios (1) —— (1) info_usuario

---

##  Catálogo de Productos

### `categorias_especies`
Clasificación por especie (Perros, Gatos, etc.)

### `categorias_productos`
Categorías comerciales (Alimentación, Juguetes, Higiene…)

### `productos`
Productos disponibles en la tienda.

- id (PK)
- nombre
- descripcion
- precio
- stock
- sku (identificador único comercial)
- categoria_id (FK)
- especie_id (FK)
- activo
- fecha_creacion

Relación:
categorias_productos (1) —— (N) productos  
categorias_especies (1) —— (N) productos  

---

##  Sistema de Compra

### `carrito`
Productos añadidos temporalmente por el usuario.

### `pedidos`
Cabecera del pedido.

- id
- usuario_id (FK)
- fecha
- total
- estado

### `pedido_detalle`
Líneas individuales del pedido.

- pedido_id (FK)
- producto_id (FK)
- cantidad
- precio_unitario

Relaciones:
usuarios (1) —— (N) pedidos  
pedidos (1) —— (N) pedido_detalle  
productos (1) —— (N) pedido_detalle  

---

##  Funcionalidades Sociales

### `favoritos`
Permite que un usuario marque productos favoritos.

Restricción:
UNIQUE(usuario_id, producto_id)

### `valoraciones`
Sistema de puntuación y comentario de productos.

- puntuacion (CHECK 1–5)
- comentario
- fecha

Restricción:
UNIQUE(usuario_id, producto_id)

---

##  Servicios

### `categorias_servicios`
Clasificación de servicios (Veterinario, Peluquería, etc.)

### `servicios`
Servicios disponibles.

- id
- nombre
- descripcion
- precio
- categoria_servicio_id (FK)
- activo

### `reservas_servicios`
Reservas realizadas por los usuarios.

Relaciones:
categorias_servicios (1) —— (N) servicios  
usuarios (1) —— (N) reservas_servicios  
servicios (1) —— (N) reservas_servicios  

---

##  Control de Stock

### `historial_stock`
Registro automático de modificaciones de stock.

Incluye:
- producto_id
- stock_anterior
- stock_nuevo
- fecha_cambio

Trigger implementado:

AFTER UPDATE ON productos

Registra automáticamente cualquier modificación en el stock.

---

#  Restricciones Implementadas

- UNIQUE en email de usuarios
- UNIQUE en favoritos
- UNIQUE en valoraciones
- CHECK en puntuación (1 a 5)
- Claves foráneas con:
  - ON DELETE CASCADE
  - ON DELETE RESTRICT
  - ON DELETE SET NULL
- Trigger de auditoría de stock

---

# 🚀 Instalación (local / XAMPP)

## Requisitos

- PHP 8.0+ con extensiones `pdo_mysql` y `mbstring`
- MySQL 8.0+ (o MariaDB)
- Composer
- phpMyAdmin o cliente MySQL

## Pasos

1. Importar la base de datos ejecutando `models/esquema_bd.sql` (crea la base
   `petshopdb2026`, las tablas y los datos de prueba) y, a continuación,
   `models/migracion_carrito_servicios.sql`.
2. Instalar dependencias de PHP:

   ```bash
   composer install
   ```

3. ¡Listo! No hay que configurar nada más: `config/config.php` ya trae los
   datos de XAMPP por defecto. Con hacer `git pull` la web funciona en local.

---

# 🌐 Despliegue en producción

La configuración está en `config/config.php`, que **detecta automáticamente**
si la web corre en local (`localhost`) o en el dominio real y usa los datos
correspondientes. No hay variables de entorno ni archivos extra que crear.

Pasos al desplegar:

1. Subir el código y ejecutar `composer install --no-dev` en el servidor.
2. Importar el esquema SQL en la base de datos del proveedor.
3. En `config/config.php`, rellenar el bloque de **producción** con los datos
   del hosting (nombre de BD, usuario, contraseña y vuestro dominio).
4. Para cobros reales, cambiar la clave de Stripe `sk_test_...` por `sk_live_...`.

---

# 📊 Modelo Relacional Simplificado

usuarios  
 ├── info_usuario  
 ├── pedidos  
 │     └── pedido_detalle  
 ├── carrito  
 ├── favoritos  
 ├── valoraciones  
 └── reservas_servicios  

categorias_productos  
 └── productos  
       └── historial_stock  

categorias_especies  
 └── productos  

categorias_servicios  
 └── servicios  
       └── reservas_servicios  

---

#  Datos de Prueba Incluidos

- Usuarios admin y cliente
- Productos con categorías y especies
- Servicios configurados
- Pedidos con detalle
- Reservas
- Carrito activo
- Favoritos y valoraciones
- Información extendida de usuario

---

#  Buenas Prácticas Aplicadas

✔ Diseño normalizado  
✔ Integridad referencial estricta  
✔ Separación de información sensible  
✔ Índices UNIQUE para evitar duplicidades  
✔ Auditoría automática con trigger  
✔ Uso consistente de claves primarias autoincrementales  

---

#  Posibles Mejoras Futuras

- Tabla `mascotas`
- Tabla `pagos`
- Sistema de facturación
- Soft delete lógico
- Índices adicionales para optimización
- API REST con autenticación JWT
- Panel de administración

---

# 👨‍💻 Autor

Sebastián López
Andrés Pestana  
FP Grado Superior DAW  
2026  

---

# 📄 Licencia

Este proyecto se publica bajo la licencia **Creative Commons
Reconocimiento-CompartirIgual 4.0 Internacional (CC BY-SA 4.0)**.
Ver el archivo [LICENSE](LICENSE).

Las atribuciones de los recursos externos utilizados (librerías, iconos,
tipografías e imágenes) están en [CREDITS.md](CREDITS.md).
