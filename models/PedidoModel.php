<?php

class PedidoModel
{
    protected $db;
    private $id_pedido;
    private $id_usuario;
    private $total;
    private $estado;
    private $fecha;

    public function __construct()
    {
        $this->db = SPDO::singleton();
    }

    // ===== GETTERS & SETTERS =====
    public function getId()
    {
        return $this->id_pedido;
    }
    public function getIdUsuario()
    {
        return $this->id_usuario;
    }
    public function getTotal()
    {
        return $this->total;
    }
    public function getEstado()
    {
        return $this->estado;
    }
    public function getFecha()
    {
        return $this->fecha;
    }

    public function setIdPedido($id_pedido)
    {
        $this->id_pedido  = $id_pedido;
    }
    public function setIdUsuario($id_usuario)
    {
        $this->id_usuario = $id_usuario;
    }
    public function setTotal($total)
    {
        $this->total      = $total;
    }
    public function setEstado($estado)
    {
        $this->estado     = $estado;
    }
    public function setFecha($fecha)
    {
        $this->fecha      = $fecha;
    }

    // ===== MÉTODOS DE ACCESO A DATOS (admin) =====

    public function getById($id_pedido)
    {
        $consulta = $this->db->prepare("SELECT * FROM pedidos WHERE id_pedido = ?");
        $consulta->bindParam(1, $id_pedido, PDO::PARAM_INT);
        $consulta->execute();
        return $consulta->fetchObject("PedidoModel");
    }

    public function getAll()
    {
        $consulta = $this->db->prepare("SELECT * FROM pedidos ORDER BY fecha DESC, id_pedido DESC");
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_CLASS, "PedidoModel");
    }

    public function getbyUsuario($id_usuario)
    {
        $consulta = $this->db->prepare("SELECT * FROM pedidos WHERE id_usuario = ? ORDER BY fecha DESC, id_pedido DESC");
        $consulta->bindParam(1, $id_usuario, PDO::PARAM_INT);
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_CLASS, "PedidoModel");
    }

    public function getNombreUsuario($id_usuario)
    {
        $consulta = $this->db->prepare("SELECT nombre, apellido FROM usuarios WHERE id_usuario = ?");
        $consulta->bindParam(1, $id_usuario, PDO::PARAM_INT);
        $consulta->execute();
        $resultado = $consulta->fetch(PDO::FETCH_ASSOC);
        return $resultado ? $resultado['nombre'] . ' ' . $resultado['apellido'] : 'Usuario eliminado';
    }

    //dar todo el detalle de un pedido por si id de pedido
    public function getDetalleByPedido($id_pedido)
    {
        $consulta = $this->db->prepare("SELECT * FROM pedido_detalle WHERE id_pedido = ? ORDER BY id");
        $consulta->bindParam(1, $id_pedido, PDO::PARAM_INT);
        $consulta->execute();
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function save()
    {
        if (empty($this->id_pedido)) {
            $consulta = $this->db->prepare(
                "INSERT INTO pedidos (id_usuario, total, estado, fecha) VALUES (?, ?, ?, ?)"
            );
            $consulta->execute([
                $this->id_usuario,
                $this->total,
                $this->estado,
                $this->fecha ?? date('Y-m-d H:i:s')
            ]);
            $this->id_pedido = (int) $this->db->lastInsertId();
            return $this->id_pedido;
        }

        $consulta = $this->db->prepare(
            "UPDATE pedidos SET id_usuario = ?, total = ?, estado = ?, fecha = ? WHERE id_pedido = ?"
        );
        $consulta->execute([
            $this->id_usuario,
            $this->total,
            $this->estado,
            $this->fecha,
            $this->id_pedido
        ]);

        return $this->id_pedido;
    }

    public function updateEstado($nuevoEstado)
    {
        if (empty($this->id_pedido)) {
            return false;
        }

        $estadoValido = ['pendiente', 'pagado', 'enviado', 'cancelado'];
        $nuevoEstado = strtolower(trim((string) $nuevoEstado));
        if (!in_array($nuevoEstado, $estadoValido, true)) {
            return false;
        }

        $consulta = $this->db->prepare("UPDATE pedidos SET estado = ? WHERE id_pedido = ?");
        $consulta->execute([$nuevoEstado, $this->id_pedido]);
        $this->estado = $nuevoEstado;
        return true;
    }

    public function delete()
    {
        $consulta = $this->db->prepare("DELETE FROM pedidos WHERE id_pedido = ?");
        $consulta->bindParam(1, $this->id_pedido);
        $consulta->execute();
    }

    // ===== MÉTODOS PARA STRIPE =====

    // Crea el pedido y devuelve el id generado
    public function crearPedido($userId, $total)
    {
        $query = "INSERT INTO pedidos (id_usuario, total, estado, fecha) VALUES (?, ?, 'pagado', NOW())";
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
