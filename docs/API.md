# API REST – PetShop (v1)

Documentación de la API interna de PetShop. Todas las respuestas son en **JSON**
y los endpoints están organizados por recurso.

- **Versión:** v1
- **Base URL (local):** `http://localhost/petShop/api/`
- **Base URL (producción):** `https://TU-DOMINIO/api/`
- **Formato de respuesta:** JSON
- **Autenticación:** basada en sesión (cookie `PHPSESSID`). Primero se hace
  `login`, y la cookie de sesión se reutiliza en el resto de llamadas.

## Cómo probarla (Thunder Client)

1. En VS Code, abre **Thunder Client** → pestaña **Collections** → menú **⋯** → **Import**.
2. Selecciona el archivo [`docs/petshop.thunder-collection.json`](petshop.thunder-collection.json).
3. Ejecuta primero **Auth → Login** (con un usuario admin). Eso deja la cookie de sesión.
4. Ya puedes ejecutar el resto de peticiones (las del dashboard requieren admin).

Usuarios de prueba: `admin@petshop.com` / `admiN` (admin) y
`maria.garcia@example.com` / `mariaPass` (cliente).

## Códigos de estado usados

| Código | Significado |
|---|---|
| 200 | OK, devuelve los datos. |
| 401 | No autenticado o sin permisos (no eres admin). |
| 405 | Método HTTP no permitido. |
| 500 | Error interno / de base de datos. |

---

## Auth

### POST `/login.php`
Inicia sesión.

- **Body (JSON):** `{ "email": "...", "password": "..." }`
- **200:** `{ "ok": true, "rol": "admin" | "cliente" }`
- **401:** `{ "error": "Credenciales incorrectas" }`

---

## Carrito

### GET `/carrito.php`
Número de artículos del carrito del usuario logueado.

- **Auth:** sesión (cualquier rol).
- **200:** `{ "success": true, "count": 3 }`
- **401:** no autenticado · **405:** método no permitido

---

## Dashboard / Métricas (solo admin)

Todos estos endpoints son **GET**, requieren sesión de **administrador** y
devuelven JSON. Si no eres admin, responden **401**.

| Endpoint | Descripción | Parámetros |
|---|---|---|
| GET `/total_usuarios.php` | Número total de usuarios | — |
| GET `/usuarios_nuevos_30d.php` | Altas de los últimos 30 días | — |
| GET `/pedidos_estado.php` | Pedidos agrupados por estado | — |
| GET `/ingresos_12m.php` | Ingresos de los últimos 12 meses | — |
| GET `/reservas_proximas.php` | Próximas reservas de servicios | — |
| GET `/ventas_por_categoria.php` | Ventas por categoría de producto | — |
| GET `/top_productos.php` | Productos más vendidos | — |
| GET `/stock_bajo.php` | Productos bajo el umbral de stock | `t` (umbral, opcional, por defecto 10) |
| GET `/getUsers.php` | Listado / estadísticas de usuarios | — |
| GET `/getPedidos.php` | Listado de pedidos | `id_pedido` o `id_usuario` (opcionales) |

### Ejemplos
- `GET /stock_bajo.php?t=5` → productos con 5 unidades o menos.
- `GET /getPedidos.php?id_usuario=3` → pedidos del usuario 3.
- `GET /getPedidos.php` → todos los pedidos.

---

> Nota sobre la versión: la API se documenta y se considera estable como **v1**.
> Futuras versiones incompatibles vivirían bajo una ruta distinta (p. ej. `/api/v2/`)
> sin romper a los clientes que usen la v1.
