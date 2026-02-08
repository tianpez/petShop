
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

    require "models/CategoriaServicioModel.php";
    require "models/ServicioModel.php";


    $categoriaModel = new CategoriaServicioModel();
    $servicioModel = new ServicioModel();

    $categorias = $categoriaModel->getAll();
    $servicios = $servicioModel->getAll();
    $data["categoriaServicios"] = $categorias;
    $data["servicios"] = $servicios;
    //realizar operacion para agrupar los servicios por categoria
    $serviciosAgrupados = [];
    foreach ($servicios as $servicio) {
      $idCategoria = $servicio->getIdCategoriaServicio();
      if (!isset($serviciosAgrupados[$idCategoria])) {
        $serviciosAgrupados[$idCategoria] = [];
      }
      $serviciosAgrupados[$idCategoria][] = $servicio;
    }
    $data["serviciosAgrupados"] = $serviciosAgrupados;
    
    $this->view->show("admin/categoriaServicioListarView.php", [
      "categoriaServicios" => $categorias,
      "servicios" => $servicios,
      "serviciosAgrupados" => $serviciosAgrupados,
    ]);
  }

  public function listarServiciosUsuario()
  {
    require "models/CategoriaServicioModel.php";
    require "models/ServicioModel.php";
    $categoriaServicios = new CategoriaServicioModel();
    $servicioslistado = new ServicioModel();

    $data["categoriaServicios"] = $categoriaServicios->getAll();
    $data["servicios"] = $servicioslistado->getAllOrderbyCategoria();
    $this->view->show("user/categoriaServicioListarView.php", $data);
  }

  // Método del controlador para crear un nuevo item
  public function nuevo()
  {
    require "models/CategoriaServicioModel.php";
    $categoriaServicios = new CategoriaServicioModel();
    $listadoCategoriaServicios = $categoriaServicios->getAll();
    $errores = [];

    try {
      if (isset($_REQUEST["submit"])) {
        // Comprobamos si se ha recibido el nombre
        if (!isset($_REQUEST["nombre"]) || empty($_REQUEST["nombre"])) {
          $errores["nombre"] = "* Nombre: debes indicar un nombre.";
        }
        if (
          !isset($_REQUEST["descripcion"]) ||
          empty($_REQUEST["descripcion"])
        ) {
          $errores["descripcion"] =
            "* Descripcion: es obligatorio la descripcion.";
        }

        //si existe un nombre en la base de datos igual no lo dejamos insertar de nuevo
        //usar el metodo comprobarName y trim para evitar espacios asi como mayusculas y minusculas
        if ($listadoCategoriaServicios->comprobarName(trim($_REQUEST["nombre"]))) {
          $errores["nombre"] =
            "* Nombre: ya existe ese nombre en la base de datos.";
        }

        if (empty($errores)) {
          $listadoCategoriaServicios->setNombre($_REQUEST["nombre"]);
          $listadoCategoriaServicios->setDescripcion($_REQUEST["descripcion"]);

          $listadoCategoriaServicios->save();

          // Finalmente llama al método listar para que devuelva vista con listado
          header("Location: index.php?controlador=CategoriaServicio&accion=listarServiciosAdmin");
          exit();
        }
      }

      // Si no recibe el item para añadir, devuelve la vista para añadir un nuevo item
      $this->view->show("/admin/categoriaServicioNuevoView.php", [
        "categoriaServicios" => $listadoCategoriaServicios,
        "errores" => $errores,
      ]);
    } catch (Exception $e) {
      echo "Error: " . $e->getMessage();
    }
  }

  // Método que procesa la petición para editar un item
  public function editar()
  {
    require "models/CategoriaServicioModel.php";
    $errores = [];

    $categoriaServicios = new CategoriaServicioModel();
    // Recuperar el item con el código recibido
    $categoriaServicioItem = $categoriaServicios->getById($_REQUEST["id_categoria_servicio"]);

    if ($categoriaServicioItem == null) {
      $this->view->show("errorView.php", ["error" => "No existe codigo"]);
    }

    // Si se ha pulsado el botón de actualizar
    if (isset($_REQUEST["submit"])) {
      // Comprobamos si se ha recibido el nombre
      if (!isset($_REQUEST["nombre"]) || empty($_REQUEST["nombre"])) {
        $errores["nombre"] = "* Nombre: es obligatorio el nombre.";
      }
      if (!isset($_REQUEST["descripcion"]) || empty($_REQUEST["descripcion"])) {
        $errores["descripcion"] =
          "* Descripcion: es obligatorio la descripcion.";
      }
      // Si no hay errores actualizamos en la BD
      if (empty($errores)) {
        // Cambia el valor del item y lo guarda en BD
        $categoriaServicios->setId($_REQUEST["id_categoria_servicio"]);
        $categoriaServicios->setNombre($_REQUEST["nombre"]);
        $categoriaServicios->setDescripcion($_REQUEST["descripcion"]);
        $categoriaServicios->save();

        // Reenvía a la aplicación a la lista de items
        header("Location: index.php?controlador=CategoriaServicio&accion=listarServiciosAdmin");

        exit();
      }
    }

    // Si no se ha pulsado el botón de actualizar se carga la vista para editar el item
    $this->view->show("admin/categoriaServicioEditarView.php", [
      "categoria" => $categoriaServicioItem,
      "errores" => $errores,
    ]);
  }

  // Método para borrar un item
  public function borrar()
  {
    // Comprobamos si el usuario está autenticado
    // include_once('views/common/autentificacion.php');

    //Incluye el modelo que corresponde
    require_once "models/CategoriaModel.php";

    //Creamos una instancia de nuestro "modelo"
    $categorias = new CategoriaServicioModel();

    // Recupera el item con el código recibido por GET o por POST
    $categoriaItem = $categorias->getById($_REQUEST["id_categoria_servicio"]);
    if ($categoriaItem == null) {
      $this->view->show("errorView.php", ["error" => "No existe codigo"]);
    } else {
      // Si existe lo elimina de la base de datos y vuelve al inicio de la aplicación
      $categoriaItem->delete();
      header("Location: index.php?controlador=CategoriaServicio&accion=listarServiciosAdmin");
      exit();
    }
  }


}
