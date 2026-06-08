<?php

class CarritoModel
{
    protected $db;

    public function __construct()
    {
        $this->db = SPDO::singleton();
    }

    // Agregar producto al carrito (si existe suma cantidad)
    public function addToCart($userId, $productId, $quantity = 1)
    {
        $query = "INSERT INTO carrito (id_usuario, id_producto, cantidad, fecha_agregado)
                  VALUES (?, ?, ?, NOW())
                  ON DUPLICATE KEY UPDATE cantidad = cantidad + VALUES(cantidad)";

        $stmt = $this->db->prepare($query);
        return $stmt->execute([$userId, $productId, $quantity]);
    }

    // Agregar servicio al carrito (mismo idea que productos)
    public function addServicioToCart($userId, $servicioId, $quantity = 1)
    {
        $query = "INSERT INTO carrito (id_usuario, id_servicio, cantidad, fecha_agregado)
                  VALUES (?, ?, ?, NOW())
                  ON DUPLICATE KEY UPDATE cantidad = cantidad + VALUES(cantidad)";

        $stmt = $this->db->prepare($query);
        return $stmt->execute([$userId, $servicioId, $quantity]);
    }

    // Quitar producto del carrito
    public function removeFromCart($userId, $productId)
    {
        $query = "DELETE FROM carrito WHERE id_usuario = ? AND id_producto = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$userId, $productId]);
    }

    // Quitar servicio del carrito
    public function removeServicioFromCart($userId, $servicioId)
    {
        $query = "DELETE FROM carrito WHERE id_usuario = ? AND id_servicio = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$userId, $servicioId]);
    }

    // Devuelve los items del carrito (productos + servicios juntos)
    public function getCarritoItems($userId)
    {
        // Union para mezclar productos y servicios en una sola lista
        $query = "
            SELECT 'producto' AS tipo, c.id_producto, NULL AS id_servicio,
                   c.cantidad, p.nombre, p.precio, p.imagen, p.stock,
                   (c.cantidad * p.precio) AS subtotal, c.fecha_agregado
            FROM carrito c
            JOIN productos p ON c.id_producto = p.id_producto
            WHERE c.id_usuario = ? AND p.activo = 1 AND c.id_producto IS NOT NULL

            UNION ALL

            SELECT 'servicio' AS tipo, NULL AS id_producto, c.id_servicio,
                   c.cantidad, s.nombre, s.precio, NULL AS imagen, NULL AS stock,
                   (c.cantidad * s.precio) AS subtotal, c.fecha_agregado
            FROM carrito c
            JOIN servicios s ON c.id_servicio = s.id_servicio
            WHERE c.id_usuario = ? AND s.activo = 1 AND c.id_servicio IS NOT NULL

            ORDER BY fecha_agregado DESC
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Actualizar cantidad de un producto en el carrito
    public function updateQuantity($userId, $productId, $quantity)
    {
        if ($quantity <= 0) {
            return $this->removeFromCart($userId, $productId);
        }

        $query = "UPDATE carrito SET cantidad = ? WHERE id_usuario = ? AND id_producto = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$quantity, $userId, $productId]);
    }

    // Vaciar todo el carrito del usuario
    public function clearCart($userId)
    {
        $query = "DELETE FROM carrito WHERE id_usuario = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$userId]);
    }

    // Numero total de items en el carrito (suma cantidades)
    public function getCartCount($userId)
    {
        $query = "SELECT SUM(cantidad) as total FROM carrito WHERE id_usuario = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    // Total a pagar del carrito (productos + servicios)
    public function getCarritoTotal($userId)
    {
        $query = "
            SELECT
                (SELECT IFNULL(SUM(c.cantidad * p.precio), 0)
                 FROM carrito c
                 JOIN productos p ON c.id_producto = p.id_producto
                 WHERE c.id_usuario = ? AND p.activo = 1)
                +
                (SELECT IFNULL(SUM(c.cantidad * s.precio), 0)
                 FROM carrito c
                 JOIN servicios s ON c.id_servicio = s.id_servicio
                 WHERE c.id_usuario = ? AND s.activo = 1)
            AS total
        ";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId, $userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0.00;
    }

    // Verificar stock antes de agregar un producto (solo aplica a productos)
    public function checkStock($productId, $requestedQuantity)
    {
        $query = "SELECT stock FROM productos WHERE id_producto = ? AND activo = 1";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) return false;
        return $product['stock'] >= $requestedQuantity;
    }
}
?>
