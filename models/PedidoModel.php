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


    public function setIdUsuario($id_usuario)
    {
        $this->id_usuario = $id_usuario;
    }

    public function setTotal($total)
    {
        $this->total = $total;
    }

    public function setEstado($estado)
    {
        $this->estado = $estado;
    }

    public function setFecha($fecha)
    {
        $this->fecha = $fecha;
    }

  

    public function setIdPedido($id_pedido)
    {
        $this->id_pedido = $id_pedido;
    }


    // ===== MÉTODOS DE ACCESO A DATOS =====

public function getById($id_pedido)
    {
        $consulta = $this->db->prepare("SELECT * FROM pedidos WHERE id_pedido = ?");
        $consulta->bindParam(1, $id_pedido);
        $consulta->execute();

        return $consulta->fetchObject("PedidoModel");
    }



    public function getAll()
    {
        $consulta = $this->db->prepare("SELECT * FROM pedidos");
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_CLASS, "PedidoModel");
    }

    public function getbyUsuario($id_usuario)
    {
        $consulta = $this->db->prepare("SELECT * FROM pedidos WHERE id_usuario = ?");
        $consulta->bindParam(1, $id_usuario);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_CLASS, "PedidoModel");
    }


    public function save()
    {
        if (!isset($this->id_pedido)) {
            $consulta = $this->db->prepare(
                "INSERT INTO pedidos 
                (id_usuario, total, estado, fecha)
                VALUES (?, ?, ?, ?)"
            );
            $consulta->execute([
                $this->id_usuario,
                $this->total,
                $this->estado,
                $this->fecha
            ]);
        } else {
            $consulta = $this->db->prepare(
                "UPDATE pedidos SET
                    id_usuario = ?,
                    total = ?,
                    estado = ?,
                    fecha = ?
                 WHERE id_pedido = ?"
            );
            $consulta->execute([
                $this->id_usuario,
                $this->total,
                $this->estado,
                $this->fecha,
                $this->id_pedido
            ]);
        }
    }

    public function delete()
    {
        $consulta = $this->db->prepare(
            "DELETE FROM pedidos WHERE id_pedido = ?"
        );
        $consulta->bindParam(1, $this->id_pedido);
        $consulta->execute();
    }



}
