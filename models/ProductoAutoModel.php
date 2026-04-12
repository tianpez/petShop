<?php

// Clase del modelo para trabajar con objetos Producto que se almacenan en BD en la tabla ITEMS
class ProductoAutoModel
{
    // Conexión a la BD
    protected $db;

    // Atributos del objeto Producto que coinciden con los campos de la tabla ProductoS
    private $id_producto;
    private $id_categoria_producto;
    private $nombre;
    private $marca;
    private $descripcion;
    private $precio;
    private $stock;
    private $identificador;
    private $imagen;
    private $activo;

    public function __construct()
    {
        //Traemos la única instancia de PDO
        $this->db = SPDO::singleton();
    }

    // Getters
    public function getCodigo()
    {
        return $this->id_producto;
    }

    public function getIdCategoria()
    {
        return $this->id_categoria_producto;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getIdentificador()
    {
        return $this->identificador;
    }

    public function setIdentificador($identificador)
    {
        $this->identificador = $identificador;
        return $this;
    }

    public function getMarca()
    {
        return $this->marca;
    }

    public function setMarca($marca)
    {
        $this->marca = $marca;
        return $this;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }

    public function getPrecio()
    {
        return $this->precio;
    }

    public function getStock()
    {
        return $this->stock;
    }

    public function getImagen()
    {
        return $this->imagen;
    }

    public function getActivo()
    {
        return $this->activo;
    }

    // Setters
    public function setCodigo($id_producto)
    {
        $this->id_producto = $id_producto;
        return $this;
    }

    public function setIdCategoria($id_categoria_producto)
    {
        $this->id_categoria_producto = $id_categoria_producto;
        return $this;
    }

    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;
        return $this;
    }

    public function setPrecio($precio)
    {
        $this->precio = $precio;
        return $this;
    }

    public function setStock($stock)
    {
        $this->stock = $stock;
        return $this;
    }

    public function setImagen($imagen)
    {
        $this->imagen = $imagen;
        return $this;
    }

    public function setActivo($activo)
    {
        $this->activo = $activo;
        return $this;
    }

    // Constructor que utiliza el patrón Singleton para tener una única instancia de la conexión a BD

    // Getters y Setters

    // Método para obtener todos los registros de la tabla ProductoS
    // Devuelve un array de objetos de la clase ProductoModel
    public function getAll()
    {
        //realizamos la consulta de todos los Productos
        $consulta = $this->db->prepare("SELECT * FROM productos");
        $consulta->execute();

        // OJO!! El fetchAll() funcionará correctamente siempre que el nombre
        // de los atributos de la clase coincida con los campos de la tabla
        $resultado = $consulta->fetchAll(PDO::FETCH_CLASS, "ProductoAutoModel");

        //devolvemos la colección para que la vista la presente.
        return $resultado;
    }

    // Método que devuelve (si existe en BD) un objeto ProductoModel con un código determinado
    public function getById($id_producto)
    {
        $gsent = $this->db->prepare(
            "SELECT * FROM productos WHERE id_producto = ?"
        );
        $gsent->bindParam(1, $id_producto);
        $gsent->execute();

        $gsent->setFetchMode(PDO::FETCH_CLASS, "ProductoAutoModel");
        $resultado = $gsent->fetch();

        return $resultado;
    }

    // Método que almacena en BD un objeto ProductoModel
    // Si tiene ya código actualiza el registro y si no tiene lo inserta
    public function save()
    {
        if (!isset($this->id_producto)) {
            $consulta = $this->db->prepare(
                "INSERT INTO productos(nombre, id_categoria_producto, marca, descripcion, precio, stock, activo) VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            $consulta->bindParam(1, $this->nombre);
            $consulta->bindParam(2, $this->id_categoria_producto);
            $consulta->bindParam(3, $this->marca);
            $consulta->bindParam(4, $this->descripcion);
            $consulta->bindParam(5, $this->precio);
            $consulta->bindParam(6, $this->stock);
            // $consulta->bindParam(7, $this->identificador);
            // $consulta->bindParam(7, $this->imagen);
            // Por defecto, al crear un nuevo producto, lo marcamos como activo (1)
            $this->activo = 1;
            $consulta->bindParam(7, $this->activo);

            $consulta->execute();
        } else {
            $consulta = $this->db->prepare(
                "UPDATE productos SET nombre=?, id_categoria_producto=?, marca=?, descripcion=?, precio=?, stock=?, identificador=?, activo=? WHERE id_producto=?"
            );
            $consulta->bindParam(1, $this->nombre);
            $consulta->bindParam(2, $this->id_categoria_producto);
            $consulta->bindParam(3, $this->marca);
            $consulta->bindParam(4, $this->descripcion);
            $consulta->bindParam(5, $this->precio);
            $consulta->bindParam(6, $this->stock);
            $consulta->bindParam(7, $this->identificador);
            // $consulta->bindParam(7, $this->imagen);
            $consulta->bindParam(8, $this->activo);
            $consulta->bindParam(9, $this->id_producto);

            $consulta->execute();
        }
    }

    // Método que elimina el ProductoModel de la BD
    public function delete()
    {
        $consulta = $this->db->prepare("DELETE FROM productos WHERE id_producto=?");
        $consulta->bindParam(1, $this->id_producto);
        $consulta->execute();
    }

    public function getCategoriaNombre()
    {
        $consulta = $this->db->prepare(
            "SELECT nombre FROM categorias_productos  WHERE id_categoria_producto = ?"
        );
        $consulta->bindParam(1, $this->id_categoria_producto);
        $consulta->execute();

        $resultado = $consulta->fetch(PDO::FETCH_ASSOC);

        return $resultado ? $resultado["nombre"] : null;
    }
    // funcion para actualizar el campo activo de un producto (0 inactivo, 1 activo) desde la lista de productos
    public function updateActivo($id_producto, $activo)
    {
        try {
            $consulta = $this->db->prepare(
                "UPDATE productos SET activo = ? WHERE id_producto = ?"
            );
            $consulta->bindValue(1, (int) $activo, PDO::PARAM_INT);
            $consulta->bindValue(2, (int) $id_producto, PDO::PARAM_INT);
            return $consulta->execute();
        } catch (PDOException $e) {
            // opcional: registrar el error en logs
            return false;
        }
    }

    public function getByCategoria($id_categoria_producto)
    {
        $gsent = $this->db->prepare(
            "SELECT * FROM productos WHERE id_categoria_producto = ?"
        );
        $gsent->bindParam(1, $id_categoria_producto);
        $gsent->execute();

        $resultado = $gsent->fetchAll(PDO::FETCH_CLASS, "ProductoAutoModel");

        return $resultado;
    }
}
