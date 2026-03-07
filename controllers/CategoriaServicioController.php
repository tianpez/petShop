<?php
require_once "libs/Auth.php";

class CategoriaServicioController
{
  protected $view;

  function __construct()
  {
    $this->view = new View();
  }

  public function listarServiciosAdmin()
  {
    Auth::checkAdmin();

    require_once "models/CategoriaServicioModel.php";
    require_once "models/ServicioModel.php";

    $categoriaModel = new CategoriaServicioModel();
    $servicioModel = new ServicioModel();

    $categorias = $categoriaModel->getAll();
    $servicios = $servicioModel->getAll();

    // Agrupar servicios por categoría
    $serviciosAgrupados = [];
    foreach ($servicios as $servicio) {
      $idCategoria = $servicio->getIdCategoriaServicio();
      if (!isset($serviciosAgrupados[$idCategoria])) {
        $serviciosAgrupados[$idCategoria] = [];
      }
      $serviciosAgrupados[$idCategoria][] = $servicio;
    }

    $this->view->show("admin/categoriaServicioListarView.php", [
      "categoriaServicios" => $categorias,
      "servicios" => $servicios,
      "serviciosAgrupados" => $serviciosAgrupados,
    ]);
  }

  public function listarServiciosUsuario()
  {
    require_once "models/CategoriaServicioModel.php";
    require_once "models/ServicioModel.php";

    $categoriaServicios = new CategoriaServicioModel();
    $servicioslistado = new ServicioModel();

    $this->view->show("user/categoriaServicioListarView.php", [
      "categoriaServicios" => $categoriaServicios->getAll(),
      "servicios" => $servicioslistado->getAllOrderbyCategoria(),
    ]);
  }

  // Método del controlador para crear una nueva categoría de servicio
  public function nuevo()
  {
    require_once "models/CategoriaServicioModel.php";
    $categoriaServicios = new CategoriaServicioModel();
    $listadoCategoriaServicios = $categoriaServicios->getAll();
    $errores = [];

    try {
      if (isset($_REQUEST["submit"])) {

        if (!isset($_REQUEST["nombre"]) || empty(trim($_REQUEST["nombre"]))) {
          $errores["nombre"] = "* Nombre: debes indicar un nombre.";
        }

        if (!isset($_REQUEST["descripcion"]) || empty(trim($_REQUEST["descripcion"]))) {
          $errores["descripcion"] = "* Descripción: es obligatoria.";
        }

        // Comprobar duplicados (sin importar mayúsculas, minúsculas o espacios)
        if ($categoriaServicios->comprobarName(trim($_REQUEST["nombre"]))) {
          $errores["nombre"] = "* Nombre: ya existe ese nombre en la base de datos.";
        }

        if (empty($errores)) {
          $categoriaServicios->setNombre(trim($_REQUEST["nombre"]));
          $categoriaServicios->setDescripcion(trim($_REQUEST["descripcion"]));
          $categoriaServicios->save();

          header("Location: index.php?controlador=CategoriaServicio&accion=listarServiciosAdmin");
          exit();
        }
      }

      // Cargar vista del formulario
      $this->view->show("admin/categoriaServicioNuevoView.php", [
        "categoriaServicios" => $listadoCategoriaServicios,
        "errores" => $errores,
      ]);
    } catch (Exception $e) {
      echo "Error: " . $e->getMessage();
    }
  }

  // Método que procesa la petición para editar una categoría
  public function editar()
  {
    require_once "models/CategoriaServicioModel.php";
    require_once "models/ServicioModel.php";
    $errores = [];

    $categoriaServicios = new CategoriaServicioModel();
    $categoriaServicioItem = $categoriaServicios->getById($_REQUEST["id_categoria_servicio"]);
    $servicios = (new ServicioModel())->getByIdCategoriaServicio($_REQUEST["id_categoria_servicio"]);

    if ($categoriaServicioItem == null) {
      $this->view->show("errorView.php", ["error" => "No existe la categoría solicitada."]);
      return;
    }

    if (isset($_REQUEST["submit"])) {

      if (!isset($_REQUEST["nombre"]) || empty(trim($_REQUEST["nombre"]))) {
        $errores["nombre"] = "* Nombre: es obligatorio.";
      }

      if (!isset($_REQUEST["descripcion"]) || empty(trim($_REQUEST["descripcion"]))) {
        $errores["descripcion"] = "* Descripción: es obligatoria.";
      }

      // Evitar duplicados al editar (excepto si es el mismo registro)
      if (
        $categoriaServicios->comprobarName(trim($_REQUEST["nombre"])) &&
        strtolower(trim($_REQUEST["nombre"])) !== strtolower(trim($categoriaServicioItem->getNombre()))
      ) {
        $errores["nombre"] = "* Nombre: ya existe otra categoría con ese nombre.";
      }

      if (empty($errores)) {
        $categoriaServicios->setId($_REQUEST["id_categoria_servicio"]);
        $categoriaServicios->setNombre(trim($_REQUEST["nombre"]));
        $categoriaServicios->setDescripcion(trim($_REQUEST["descripcion"]));
        $categoriaServicios->save();

        header("Location: index.php?controlador=CategoriaServicio&accion=listarServiciosAdmin");
        exit();
      }
    }

    $this->view->show("admin/categoriaServicioEditarView.php", [
      "categoria" => $categoriaServicioItem,
      "errores" => $errores,
      "servicios" => $servicios,
    ]);
  }

  // Método para borrar una categoría
  public function borrar()
  {
    require_once "models/CategoriaServicioModel.php";

    $categorias = new CategoriaServicioModel();
    $categoriaItem = $categorias->getById($_REQUEST["id_categoria_servicio"]);

    if ($categoriaItem == null) {
      $this->view->show("errorView.php", ["error" => "No existe la categoría solicitada."]);
    } else {
      $categoriaItem->delete();
      header("Location: index.php?controlador=CategoriaServicio&accion=listarServiciosAdmin");
      exit();
    }
  }
}
