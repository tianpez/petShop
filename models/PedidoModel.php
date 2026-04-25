<?php

class PedidoModel
{
    protected $db;

    public function __construct()
    {
        $this->db = SPDO::singleton();
    }

    // Crea el pedido y devuelve el id generado
    public function crearPedido($userId, $total)
    {
        $query = "INSERT INTO pedidos (id_usuario, total, estado, fecha)
                  VALUES (?, ?, 'pagado', NOW())";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$userId, $total]);
        return $this->db->lastInsertId();
    }

    // Agrega una línea de detalle al pedido
    public function agregarDetalle($pedidoId, $productoId, $cantidad, $precioUnitario)
    {
        $subtotal = $cantidad * $precioUnitario;
        $query = "INSERT INTO pedido_detalle (id_pedido, id_producto, cantidad, precio_unitario, subtotal)
                  VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$pedidoId, $productoId, $cantidad, $precioUnitario, $subtotal]);
    }

    // Descuenta el stock de cada producto comprado
    public function descontarStock($productoId, $cantidad)
    {
        $query = "UPDATE productos SET stock = stock - ? WHERE id_producto = ?";
        $stmt = $this->db->prepare($query);
        $stmt->execute([$cantidad, $productoId]);
    }
}
?>
