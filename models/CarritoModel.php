<?php

class CarritoModel
{
    protected $db;

    public function __construct()
    {
        $this->db = SPDO::singleton();
    }

    /**
     * Agregar producto al carrito
     * Si ya existe, incrementa la cantidad
     */
    public function addToCart($userId, $productId, $quantity = 1)
    {
        $query = "INSERT INTO carrito (id_usuario, id_producto, cantidad, fecha_agregado)
                  VALUES (?, ?, ?, NOW())
                  ON DUPLICATE KEY UPDATE cantidad = cantidad + VALUES(cantidad)";

        $stmt = $this->db->prepare($query);
        return $stmt->execute([$userId, $productId, $quantity]);
    }

    /**
     * Remover producto del carrito
     */
    public function removeFromCart($userId, $productId)
    {
        $query = "DELETE FROM carrito WHERE id_usuario = ? AND id_producto = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$userId, $productId]);
    }

    /**
     * Obtener items del carrito con detalles del producto
     */
    public function getCarritoItems($userId)
    {
        $query = "SELECT c.cantidad, p.id_producto, p.nombre, p.precio, p.imagen, p.stock,
                         (c.cantidad * p.precio) as subtotal
                  FROM carrito c
                  JOIN productos p ON c.id_producto = p.id_producto
                  WHERE c.id_usuario = ? AND p.activo = 1
                  ORDER BY c.fecha_agregado DESC";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Actualizar cantidad de un producto en el carrito
     */
    public function updateQuantity($userId, $productId, $quantity)
    {
        if ($quantity <= 0) {
            return $this->removeFromCart($userId, $productId);
        }

        $query = "UPDATE carrito SET cantidad = ? WHERE id_usuario = ? AND id_producto = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$quantity, $userId, $productId]);
    }

    /**
     * Vaciar carrito completo
     */
    public function clearCart($userId)
    {
        $query = "DELETE FROM carrito WHERE id_usuario = ?";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([$userId]);
    }

    /**
     * Obtener cantidad total de items en el carrito
     */
    public function getCartCount($userId)
    {
        $query = "SELECT SUM(cantidad) as total FROM carrito WHERE id_usuario = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    /**
     * Obtener total del carrito
     */
    public function getCarritoTotal($userId)
    {
        $query = "SELECT SUM(c.cantidad * p.precio) as total
                  FROM carrito c
                  JOIN productos p ON c.id_producto = p.id_producto
                  WHERE c.id_usuario = ? AND p.activo = 1";

        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0.00;
    }

    /**
     * Verificar stock disponible antes de agregar
     */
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