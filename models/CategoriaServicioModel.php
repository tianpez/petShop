<?php

// Clase del modelo para trabajar con objetos Producto que se almacenan en BD en la tabla ITEMS
class CategoriaServicioModel
{
  // Conexión a la BD
  protected $db;

  // Atributos del objeto Categoria que coinciden con los campos de la tabla CategoriaS

  private $id_categoria_servicio;
  private $nombre;
  private $descripcion;


  public function __construct()
  {
    //Traemos la única instancia de PDO
    $this->db = SPDO::singleton();
  }

  public function getId()
  {
    return $this->id_categoria_servicio;
  }

  public function setId($id_categoria_servicio)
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




  public function getAll()
  {
    //realizamos la consulta de todos las
    $consulta = $this->db->prepare("SELECT * FROM CATEGORIAS_SERVICIOS ORDER BY id_categoria_servicio ASC");
    $consulta->execute();

    // OJO!! El fetchAll() funcionará correctamente siempre que el nombre
    // de los atributos de la clase coincida con los campos de la tabla
    $resultado = $consulta->fetchAll(PDO::FETCH_CLASS, "CategoriaServicioModel");

    //devolvemos la colección para que la vista la presente.
    return $resultado;
  }

  // Método que devuelve (si existe en BD) un objeto ProductoModel con un código determinado
  public function getById($id_servicio_categoria)
  {
    $gsent = $this->db->prepare(
      "SELECT * FROM CATEGORIAS_SERVICIOS WHERE id_categoria_servicio = ?"
    );
    $gsent->bindParam(1, $id_servicio_categoria);
    $gsent->execute();

    $gsent->setFetchMode(PDO::FETCH_CLASS, "CategoriaServicioModel");
    $resultado = $gsent->fetch();

    return $resultado;
  }

  public function save()
  {
    if (!isset($this->id_categoria_servicio)) {
      $consulta = $this->db->prepare(
        "INSERT INTO CATEGORIAS_SERVICIOS (nombre, descripcion) VALUES (?, ?)"
      );
      $consulta->bindParam(1, $this->nombre);
      $consulta->bindParam(2, $this->descripcion);

      $consulta->execute();
    } else {
      $consulta = $this->db->prepare(
        "UPDATE CATEGORIAS_SERVICIOS SET nombre=?, descripcion=? WHERE id_categoria_servicio=?"
      );
      $consulta->bindParam(1, $this->nombre);
      $consulta->bindParam(2, $this->descripcion);
      $consulta->bindParam(3, $this->id_categoria_servicio);

      $consulta->execute();
    }
  }

  public function delete()
  {
    $consulta = $this->db->prepare(
      "DELETE FROM CATEGORIAS_SERVICIOS WHERE id_categoria_servicio = ?"
    );
    $consulta->bindParam(1, $this->id_categoria_servicio);
    $consulta->execute();
  }
  public function comprobarName($nombre)
  {
    $gsent = $this->db->prepare(
      "SELECT * FROM CATEGORIAS_SERVICIOS WHERE LOWER(TRIM(nombre)) = LOWER(TRIM(?)) COLLATE utf8mb4_general_ci"
    );
    $gsent->bindParam(1, $nombre);
    $gsent->execute();

    $gsent->setFetchMode(PDO::FETCH_CLASS, "CategoriaServicioModel");
    $resultado = $gsent->fetch();

    if ($resultado) {
      return true;
    } else {
      return false;
    }
  }
  
}
