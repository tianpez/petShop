<?php

// Clase del modelo para trabajar con objetos Producto que se almacenan en BD en la tabla ITEMS
class CategoriaModel
{
    // Conexión a la BD
    protected $db;

    // Atributos del objeto Categoria que coinciden con los campos de la tabla CategoriaS
    private $id_categoria_producto;
    private $nombre;
    private $descripcion;

    public function getIdCategoria()
    {
        return $this->id_categoria_producto;
    }

    public function setIdCategoria($id_categoria_producto)
    {
        $this->id_categoria_producto = $id_categoria_producto;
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

    public function __construct()
    {
        // Traemos la única instancia de PDO
        $this->db = SPDO::singleton();
    }

    public function getAll()
    {
        // realizamos la consulta de todos las
        $consulta = $this->db->prepare("SELECT * FROM CATEGORIAS_PRODUCTOS");
        $consulta->execute();

        // OJO!! El fetchAll() funcionará correctamente siempre que el nombre
        // de los atributos de la clase coincida con los campos de la tabla
        $resultado = $consulta->fetchAll(PDO::FETCH_CLASS, "CategoriaModel");

        // devolvemos la colección para que la vista la presente.
        return $resultado;
    }

    // Método que devuelve (si existe en BD) un objeto CategoriaModel con un id determinado
    public function getById($id_categoria_producto)
    {
        $gsent = $this->db->prepare(
            "SELECT * FROM CATEGORIAS_PRODUCTOS WHERE id_categoria_producto = ?"
        );
        $gsent->bindParam(1, $id_categoria_producto);
        $gsent->execute();

        $gsent->setFetchMode(PDO::FETCH_CLASS, "CategoriaModel");
        $resultado = $gsent->fetch();

        return $resultado;
    }

    public function save()
    {
        if (!isset($this->id_categoria_producto)) {
            $consulta = $this->db->prepare(
                "INSERT INTO CATEGORIAS_PRODUCTOS (nombre, descripcion) VALUES (?, ?)"
            );
            $consulta->bindParam(1, $this->nombre);
            $consulta->bindParam(2, $this->descripcion);

            $consulta->execute();
        } else {
            $consulta = $this->db->prepare(
                "UPDATE CATEGORIAS_PRODUCTOS SET nombre=?, descripcion=? WHERE id_categoria_producto=?"
            );
            $consulta->bindParam(1, $this->nombre);
            $consulta->bindParam(2, $this->descripcion);
            $consulta->bindParam(3, $this->id_categoria_producto);

            $consulta->execute();
        }
    }

    public function delete()
    {
        $consulta = $this->db->prepare(
            "DELETE FROM CATEGORIAS_PRODUCTOS WHERE id_categoria_producto = ?"
        );
        $consulta->bindParam(1, $this->id_categoria_producto);
        $consulta->execute();
    }

    public function comprobarName($nombre)
    {
        $gsent = $this->db->prepare(
            "SELECT * FROM CATEGORIAS_PRODUCTOS WHERE nombre COLLATE utf8mb4_general_ci = ?"
        );
        $gsent->bindParam(1, $nombre);
        $gsent->execute();

        $gsent->setFetchMode(PDO::FETCH_CLASS, "CategoriaModel");
        $resultado = $gsent->fetch();

        // /convertir resultado en minusculas y sin espacios.

        return $resultado;
    }
}
