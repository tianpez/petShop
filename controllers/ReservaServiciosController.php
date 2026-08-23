<?php
require_once "libs/Auth.php";
class ReservaServiciosController
{
  // Atributo con el motor de plantillas del microframework
  protected $view;
  protected $auth;

  public function __construct()
  {
    $this->view = new View();
    $this->auth = new Auth();   // Instanciamos Auth

    // Proteger todo el controlador: solo admin puede entrar
    $this->auth->requireAdmin();
  }


  public function listar()
  {
    //Incluye el modelo que corresponde
    require "models/ReservaServiciosModel.php";

    //Creamos una instancia de nuestro "modelo"
    $reservas_servicios = new ReservaServiciosModel();

    //Le pedimos al modelo todos los items
    $listado = $reservas_servicios->getAll();

    $data["reservas_servicios"] = $listado;

    $this->view->show("admin/reservaListarView.php", $data);
  }


  public function listarByDateAdmin()
  {
    //Incluye el modelo que corresponde
    require "models/ReservaServiciosModel.php";

    //Creamos una instancia de nuestro "modelo"
    $reservas_servicios = new ReservaServiciosModel();
    $fecha = $_GET["fecha"] ?? date("Y-m-d");

    //Le pedimos al modelo todos los items por fecha
    $listado = $reservas_servicios->getAllOrderbyDate($fecha);

    $data["reservas_servicios"] = $listado;

    $this->view->show("admin/reservaListarView.php", $data);
  }

  // Método del controlador para crear un nuevo item
  public function nuevo()
  {
    require "models/ReservaServiciosModel.php";
    $reservas_servicios = new ReservaServiciosModel();
    $lstReservas = $reservas_servicios->getAll();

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
        if (
          !isset($_REQUEST["precio"]) ||
          empty($_REQUEST["precio"])
        ) {
          $errores["precio"] =
            "* Precio: es obligatorio el precio.";
        }



        //si existe un nombre en la base de datos igual no lo dejamos insertar de nuevo
        //usar el metodo comprobarName y trim para evitar espacios asi como mayusculas y minusculas
        if ($servicios->comprobarName(trim($_REQUEST["nombre"]))) {
          $errores["nombre"] =
            "* Nombre: ya existe ese nombre en la base de datos.";
        }
        // Si no hay errores actualizamos en la BD
        if (empty($errores)) {
          $servicios->setNombre($_REQUEST["nombre"]);
          $servicios->setDescripcion($_REQUEST["descripcion"]);
          $servicios->setPrecio($_REQUEST["precio"]);
          $servicios->setActivo(
            isset($_REQUEST["activo"]) ? 1 : 0
          );
          $servicios->setIdCategoriaServicio(
            $_REQUEST["id_categoria_servicio"]
          );

          $servicios->save();
          // Finalmente llama al método listar para que devuelva vista con listado
          header("Location: index.php?controlador=CategoriaServicio&accion=listarServiciosAdmin");
          exit();
        }
      }

      // Si no recibe el item para añadir, devuelve la vista para añadir un nuevo item
      $this->view->show("admin/reservaNuevoView.php", [
        "reservas" => $lstReservas,
        "errores" => $errores,
      ]);
    } catch (Exception $e) {
      echo "Error: " . $e->getMessage();
    }
  }

  // Método que procesa la petición para editar un item
  public function editar()
  {
    require "models/ServicioModel.php";
    $errores = [];

    $servicio = new ServicioModel();
    // Recuperar el item con el código recibido
    $servicioItem = $servicio->getById($_REQUEST["id_servicio"]);


    // $data["servicio"] = $servicioItem;


    if ($servicioItem == null) {
      $this->view->show("errorView.php", ["error" => "No existe codigo"]);
    }

    // Si se ha pulsado el botón de actualizar
    if (isset($_REQUEST["submit"])) {
      // Comprobamos si se ha recibido el nombre
      if (!isset($_REQUEST["nombre"]) || empty($_REQUEST["nombre"])) {
        $errores["nombre"] = "* Nombre: es obligatorio el nombre.";
      }
      if (!isset($_REQUEST["descripcion"]) || empty($_REQUEST["descripcion"])) {
        $errores["descripcion"] = "* Descripcion: es obligatorio la descripcion.";
      }
      if (!isset($_REQUEST["precio"]) || empty($_REQUEST["precio"])) {
        $errores["precio"] = "* Precio: es obligatorio el precio.";
      }

      if (!isset($_REQUEST["duracion"]) || empty($_REQUEST["duracion"])) {
        $errores["duracion"] = "* Duracion: es obligatorio la duracion.";
        $errores["duracion"] = "* Duracion: debe ser un numero mayor o igual a 30 y un multiplo de 30.";
      }

      if (!isset($_REQUEST["id_categoria_servicio"]) && (!is_numeric($_REQUEST["id_categoria_servicio"]))) {
        $errores["id_categoria_servicio"] = "* No existe id de categoria servicio.";
      }

      //si existe un nombre en la base de datos igual no lo dejamos insertar de nuevo
      //usar el metodo comprobarName y trim para evitar espacios asi como mayusculas y minusculas
      if ($servicio->comprobarName(trim($_REQUEST["nombre"]), $_REQUEST["id_servicio"])) {
        $errores["nombre"] =
          "* Nombre: ya existe ese nombre en la base de datos.";
      }
      // Si no hay errores actualizamos en la BD
      if (empty($errores)) {



        $servicio->setId($_REQUEST["id_servicio"]);
        $servicio->setIdCategoriaServicio($_REQUEST["id_categoria_servicio"]);
        $servicio->setNombre($_REQUEST["nombre"]);
        $servicio->setDescripcion($_REQUEST["descripcion"]);
        $servicio->setPrecio($_REQUEST["precio"]);
        $servicio->setDuracionMin($_REQUEST["duracion"]);
        $servicio->setActivo(
          isset($_REQUEST["activo"]) ? 1 : 0
        );
        $servicio->save();

        // Reenvía a la aplicación a la lista de items
        header("Location: index.php?controlador=CategoriaServicio&accion=listarServiciosAdmin");

        exit();
      }
    }

    // Si no se ha pulsado el botón de actualizar se carga la vista para editar el item
    $this->view->show("admin/servicioEditarView.php", [
      "servicio" => $servicioItem,
      "errores" => $errores,
    ]);
  }

  // Método para borrar un item
  public function borrar()
  {

    //Incluye el modelo que corresponde
    require_once "models/ServicioModel.php";

    //Creamos una instancia de nuestro "modelo"
    $categorias = new ServicioModel();

    // Recupera el item con el código recibido por GET o por POST
    $categoriaItem = $categorias->getById($_REQUEST["id_servicio"]);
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
