<?php

class ServicioModel
{
    protected $db;

    private $id_servicio;
    private $id_categoria_servicio;
    private $nombre;
    private $descripcion;
    private $precio;
    private $duracion_min;
    private $activo;

    public function __construct()
    {
        $this->db = SPDO::singleton();
    }

    // ===== GETTERS & SETTERS =====

    public function getId()
    {
        return $this->id_servicio;
    }

    public function setId($id_servicio)
    {
        $this->id_servicio = $id_servicio;
    }

    public function getIdCategoriaServicio()
    {
        return $this->id_categoria_servicio;
    }

    public function setIdCategoriaServicio($id_categoria_servicio)
    {
        $this->id_categoria_servicio = $id_categoria_servicio;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }

    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
    }

    public function getPrecio()
    {
        return $this->precio;
    }

    public function setPrecio($precio)
    {
        $this->precio = $precio;
    }

    public function getDuracionMin()
    {
        return $this->duracion_min;
    }

    public function setDuracionMin($duracion_min)
    {
        $this->duracion_min = $duracion_min;
    }

    public function getActivo()
    {
        return $this->activo;
    }

    public function setActivo($activo)
    {
        $this->activo = $activo;
    }

    // ===== MÉTODOS DE ACCESO A DATOS =====

    public function getAll()
    {
        $consulta = $this->db->prepare("SELECT * FROM servicios");
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_CLASS, "ServicioModel");
    }

    public function getAllOrderbyCategoria()
    {
        $consulta = $this->db->prepare(
            "SELECT * FROM servicios ORDER BY id_categoria_servicio asc"
        );
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_CLASS, "ServicioModel");
    }

    public function getById($id_servicio)
    {
        $consulta = $this->db->prepare(
            "SELECT * FROM servicios WHERE id_servicio = ?"
        );
        $consulta->bindParam(1, $id_servicio);
        $consulta->execute();

        $consulta->setFetchMode(PDO::FETCH_CLASS, "ServicioModel");
        return $consulta->fetch();
    }

    public function getByIdCategoriaServicio($id_categoria_servicio)
    {
        $consulta = $this->db->prepare(
            "SELECT * FROM servicios WHERE id_categoria_servicio = ?"
        );
        $consulta->bindParam(1, $id_categoria_servicio);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_CLASS, "ServicioModel");
    }

// LEFT JOIN → muestra categorías aunque no tengan servicios
    public function getServiciosConCategoria()
{
    $sql = "
        SELECT 
            cs.id_categoria_servicio,
            cs.nombre AS categoria_nombre,
            s.id_servicio,
            s.nombre AS servicio_nombre,
            s.descripcion,
            s.precio,
            s.duracion_min,
            s.activo
        FROM categorias_servicios cs
        LEFT JOIN servicios s 
            ON cs.id_categoria_servicio = s.id_categoria_servicio
        ORDER BY cs.nombre, s.nombre
    ";

    $consulta = $this->db->prepare($sql);
    $consulta->execute();

    return $consulta->fetchAll(PDO::FETCH_ASSOC);
}


    public function save()
    {
        if (!isset($this->id_servicio)) {
            $consulta = $this->db->prepare(
                "INSERT INTO servicios 
                (id_categoria_servicio, nombre, descripcion, precio, duracion_min, activo)
                VALUES (?, ?, ?, ?, ?, ?)"
            );
            $consulta->execute([
                $this->id_categoria_servicio,
                $this->nombre,
                $this->descripcion,
                $this->precio,
                $this->duracion_min,
                $this->activo
            ]);
        } else {
            $consulta = $this->db->prepare(
                "UPDATE servicios SET
                    id_categoria_servicio = ?,
                    nombre = ?,
                    descripcion = ?,
                    precio = ?,
                    duracion_min = ?,
                    activo = ?
                 WHERE id_servicio = ?"
            );
            $consulta->execute([
                $this->id_categoria_servicio,
                $this->nombre,
                $this->descripcion,
                $this->precio,
                $this->duracion_min,
                $this->activo,
                $this->id_servicio
            ]);
        }
    }

    public function delete()
    {
        $consulta = $this->db->prepare(
            "DELETE FROM servicios WHERE id_servicio = ?"
        );
        $consulta->bindParam(1, $this->id_servicio);
        $consulta->execute();
    }

    // public function comprobarName($nombre)
    // {
    //     $consulta = $this->db->prepare(
    //         "SELECT 1 FROM servicios WHERE LOWER(TRIM(nombre)) = LOWER(TRIM(?))"
    //     );
    //     $consulta->bindParam(1, $nombre);
    //     $consulta->execute();

    //     return $consulta->fetch() !== false;
    // }

    public function comprobarName($nombre, $id_servicio = null)
    {
        if ($id_servicio === null) {
            $consulta = $this->db->prepare(
                "SELECT 1 FROM servicios WHERE LOWER(TRIM(nombre)) = LOWER(TRIM(?))"
            );
            $consulta->bindParam(1, $nombre);
        } else {
            $consulta = $this->db->prepare(
                "SELECT 1 FROM servicios WHERE LOWER(TRIM(nombre)) = LOWER(TRIM(?)) AND id_servicio != ?"
            );
            $consulta->bindParam(1, $nombre);
            $consulta->bindParam(2, $id_servicio);
        }
        $consulta->execute();

        return $consulta->fetch() !== false;
    }


}
