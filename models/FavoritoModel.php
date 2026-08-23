<?php

// Clase del modelo para trabajar con objetos Producto que se almacenan en BD en la tabla ITEMS
class FavoritoModel
{
    // Conexión a la BD
    protected $db;

    // Atributos del objeto Categoria que coinciden con los campos de la tabla CategoriaS
    private $id_favorito;
    private $id_usuario;
    private $id_producto;
    private $fecha;

    public function __construct()
    {
        // Traemos la única instancia de PDO
        $this->db = SPDO::singleton();
    }

    public function getIdFavorito()
    {
        return $this->id_favorito;
    }

    public function setIdFavorito($id_favorito)
    {
        $this->id_favorito = $id_favorito;
    }

    public function getIdUsuario()
    {
        return $this->id_usuario;
    }

    public function setIdUsuario($id_usuario)
    {
        $this->id_usuario = $id_usuario;
    }

    public function getIdProducto()
    {
        return $this->id_producto;
    }

    public function setIdProducto($id_producto)
    {
        $this->id_producto = $id_producto;
    }

    public function getFecha()
    {
        return $this->fecha;
    }

    public function setFecha($fecha)
    {
        $this->fecha = $fecha;
    }





    public function getAll()
    {
        //realizamos la consulta de todos los favoritos (no recomendado en prod si es grande)
        $consulta = $this->db->prepare('SELECT * FROM FAVORITOS');
        $consulta->execute();

        $resultado = $consulta->fetchAll(PDO::FETCH_CLASS, "FavoritoModel");

        return $resultado;
    }

    // Obtener favoritos de un usuario con información del producto
    public function getByUser($id_usuario)
    {
        $sql = "SELECT f.id_favorito, f.fecha_agregado, p.* FROM FAVORITOS f JOIN productos p ON f.id_producto = p.id_producto WHERE f.id_usuario = ? ORDER BY f.fecha_agregado DESC";
        $consulta = $this->db->prepare($sql);
        $consulta->bindParam(1, $id_usuario);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Devuelve el id_usuario propietario de un favorito
    public function getOwnerByFavoritoId($id_favorito)
    {
        $consulta = $this->db->prepare('SELECT id_usuario FROM FAVORITOS WHERE id_favorito = ?');
        $consulta->bindParam(1, $id_favorito);
        $consulta->execute();
        $row = $consulta->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['id_usuario'] : null;
    }


    // Método que devuelve (si existe en BD) un objeto ProductoModel con un código determinado
    // public function getById($id_categoria)
    // {
    //     $gsent = $this->db->prepare('SELECT * FROM CATEGORIAS_PRODUCTOS WHERE id_categoria = ?');
    //     $gsent->bindParam(1, $id_categoria);
    //     $gsent->execute();

    //     $gsent->setFetchMode(PDO::FETCH_CLASS, "CategoriaModel");
    //     $resultado = $gsent->fetch();

    //     return $resultado;
    // }


    public function existeFavorito($id_usuario, $id_producto)
    {
        $consulta = $this->db->prepare('SELECT COUNT(*) as count FROM FAVORITOS WHERE id_usuario = ? AND id_producto = ?');
        $consulta->bindParam(1, $id_usuario);
        $consulta->bindParam(2, $id_producto);
        $consulta->execute();
        $resultado = $consulta->fetch(PDO::FETCH_ASSOC);

        return $resultado['count'] > 0;
    }


    public function save()
    {
        // Comprobar si se trata de una inserción o de una actualización
        // Verificar que el producto no esté ya en favoritos del mismo usuario
        //Inserción
        $consulta = $this->db->prepare('INSERT INTO FAVORITOS (id_usuario, id_producto, fecha) VALUES (?, ?, ?)');
        $consulta->bindParam(1, $this->id_usuario);
        $consulta->bindParam(2, $this->id_producto);
        $consulta->bindParam(3, $this->fecha);
        $consulta->execute();
    }

    public function update()
    {

        if ($this->id_favorito != null && $this->id_favorito != '') {
            //Actualización
            $consulta = $this->db->prepare('UPDATE FAVORITOS SET id_usuario = ?, id_producto = ?, fecha = ? WHERE id_favorito = ?');
            $consulta->bindParam(1, $this->id_usuario);
            $consulta->bindParam(2, $this->id_producto);
            $consulta->bindParam(3, $this->fecha);
            $consulta->bindParam(4, $this->id_favorito);
            $consulta->execute();
        }
    }



    public function delete()
    {
        $consulta = $this->db->prepare('DELETE FROM FAVORITOS WHERE id_favorito = ?');
        $consulta->bindParam(1, $this->id_favorito);
        $consulta->execute();
    }
}
