<?php
require_once "libs/Auth.php";
class UsuarioController
{
  // Atributo con el motor de plantillas del microframework
  protected $view;

  // Constructor. Únicamente instancia un objeto View y lo asigna al atributo
  function __construct()
  {
    //Creamos una instancia de nuestro mini motor de plantillas
    $this->view = new View();
    // Comprobar si el usuario es admin
    Auth::checkAdmin();
  }

  public function listarUsuariosAdmin()
  {
    //Incluye el modelo que corresponde
    require "models/UsuarioModel.php";

    //Creamos una instancia de nuestro "modelo"
    $usuarios = new UsuarioModel();

    //Le pedimos al modelo todos los items
    $listado = $usuarios->getAll();

    $data["usuarios"] = $listado;

    $this->view->show("admin/usuarioListarView.php", $data);
  }

  // // Método del controlador para crear un nuevo item
  public function nuevo()
  {
    require "models/UsuarioModel.php";
    $usuario = new UsuarioModel();
  

    $errores = [];

    try {
      if (isset($_REQUEST["submit"])) {
        // Comprobamos si se ha recibido el nombre
        if (!isset($_REQUEST["nombre"]) || empty($_REQUEST["nombre"])) {
          $errores["nombre"] = "* Nombre: debes indicar un nombre.";
        }
        if (!isset($_REQUEST["apellido"]) || empty($_REQUEST["apellido"])) {
          $errores["apellido"] = "* Apellido: es obligatorio el apellido.";
        }
        if (
          !isset($_REQUEST["email"]) ||
          empty($_REQUEST["email"])
        ) {
          $errores["email"] =
            "* Email: es obligatorio el email.";
        }
        if (
          !isset($_REQUEST["password"]) ||
          empty($_REQUEST["password"])
        ) {
          $errores["password"] =
            "* Password: es obligatorio el password.";
        }
        if(!isset($_REQUEST["direccion"]) || empty($_REQUEST["direccion"])) {
          $errores["direccion"] = "* Direccion: es obligatorio el direccion.";
        }

        if(!isset($_REQUEST["ciudad"]) || empty($_REQUEST["ciudad"])) {
          $errores["ciudad"] = "* Ciudad: es obligatorio el ciudad.";
        }
        if(!isset($_REQUEST["codigo_postal"]) || empty($_REQUEST["codigo_postal"])) {
          $errores["codigo_postal"] = "* Codigo postal: es obligatorio el codigo postal.";
        }


        if(!isset($_REQUEST["telefono"]) || empty($_REQUEST["telefono"])) {
          $errores["telefono"] = "* Telefono: es obligatorio el telefono.";
        }
      
        if(!isset($_REQUEST["id_rol"]) || empty($_REQUEST["id_rol"])) {
          $errores["id_rol"] = "* Rol: es obligatorio el rol.";
        }

        if(!isset($_REQUEST["fecha"]) || !is_numeric($_REQUEST["fecha"])) {
          $errores["fecha"] = "* Fecha: error en el campo fecha o formato no valido.";
        }



   /// uso del metodo comprobarEmail para evitar que se inserte un email que ya existe en la base de datos
        if ($usuario->comprobarEmail(trim($_REQUEST["email"]))) {
          $errores["email"] =
            "* Email: ya existe ese email en la base de datos.";
        }
        // Si no hay errores actualizamos en la BD
        if (empty($errores)) {
          $usuario->setNombre($_REQUEST["nombre"]);
          $usuario->setEmail($_REQUEST["email"]);
          $usuario->setPassword($_REQUEST["password"]);
      
          $usuario->setDireccion($_REQUEST["direccion"]);
          $usuario->setCiudad($_REQUEST["ciudad"]);
          $usuario->setCodigoPostal($_REQUEST["codigo_postal"]);
              $usuario->setTelefono($_REQUEST["telefono"]);
          $usuario->setRol($_REQUEST["id_rol"]);
          $usuario->setFechaRegistro($_REQUEST["fecha"]);
          $usuario->save();
          // Finalmente llama al método listar para que devuelva vista con listado
          header("Location: index.php?controlador=CategoriaServicio&accion=listarServiciosAdmin");
          exit();
        }
      }

      // Si no recibe el item para añadir, devuelve la vista para añadir un nuevo item
      $this->view->show("admin/UsuarioNuevoView.php", [
        "errores" => $errores,
      ]);
    } catch (Exception $e) {
      echo "Error: " . $e->getMessage();
    }
  }

  // // Método que procesa la petición para editar un item
  // public function editar()
  // {
  //   require "models/ServicioModel.php";
  //   $errores = [];

  //   $servicio = new ServicioModel();
  //   // Recuperar el item con el código recibido
  //   $servicioItem = $servicio->getById($_REQUEST["id_servicio"]);


  //   // $data["servicio"] = $servicioItem;


  //   if ($servicioItem == null) {
  //     $this->view->show("errorView.php", ["error" => "No existe codigo"]);
  //   }

  //   // Si se ha pulsado el botón de actualizar
  //   if (isset($_REQUEST["submit"])) {
  //     // Comprobamos si se ha recibido el nombre
  //     if (!isset($_REQUEST["nombre"]) || empty($_REQUEST["nombre"])) {
  //       $errores["nombre"] = "* Nombre: es obligatorio el nombre.";
  //     }
  //     if (!isset($_REQUEST["descripcion"]) || empty($_REQUEST["descripcion"])) {
  //       $errores["descripcion"] ="* Descripcion: es obligatorio la descripcion.";
  //     }
  //     if (!isset($_REQUEST["precio"]) || empty($_REQUEST["precio"])) {
  //       $errores["precio"] = "* Precio: es obligatorio el precio.";
  //     }

  //     if (!isset($_REQUEST["duracion"]) || empty($_REQUEST["duracion"])) 
  //       {
  //       $errores["duracion"] = "* Duracion: es obligatorio la duracion.";
  //         $errores["duracion"] = "* Duracion: debe ser un numero mayor o igual a 30 y un multiplo de 30.";
  //     }

  //     if(!isset($_REQUEST["id_categoria_servicio"]) && (!is_numeric($_REQUEST["id_categoria_servicio"]))) 
  //       {
  //         $errores["id_categoria_servicio"] = "* No existe id de categoria servicio.";
  //     }

  //      //si existe un nombre en la base de datos igual no lo dejamos insertar de nuevo
  //       //usar el metodo comprobarName y trim para evitar espacios asi como mayusculas y minusculas
  //       if ($servicio->comprobarName(trim($_REQUEST["nombre"]), $_REQUEST["id_servicio"])) 
  //       {
  //         $errores["nombre"] =
  //           "* Nombre: ya existe ese nombre en la base de datos.";
  //       }
  //     // Si no hay errores actualizamos en la BD
  //     if (empty($errores)) {



  //       $servicio->setId($_REQUEST["id_servicio"]);
  //       $servicio->setIdCategoriaServicio($_REQUEST["id_categoria_servicio"]);
  //       $servicio->setNombre($_REQUEST["nombre"]);
  //       $servicio->setDescripcion($_REQUEST["descripcion"]);
  //       $servicio->setPrecio($_REQUEST["precio"]);
  //       $servicio->setDuracionMin($_REQUEST["duracion"]);
  //       $servicio->setActivo(
  //         isset($_REQUEST["activo"]) ? 1 : 0
  //       );
  //       $servicio->save();
      
  //       // Reenvía a la aplicación a la lista de items
  //       header("Location: index.php?controlador=CategoriaServicio&accion=listarServiciosAdmin");

  //       exit();
  //     }
  //   }

  //   // Si no se ha pulsado el botón de actualizar se carga la vista para editar el item
  //   $this->view->show("admin/servicioEditarView.php", [
  //     "servicio" => $servicioItem,
  //     "errores" => $errores,
  //   ]);
  // }

  // // Método para borrar un item
  // public function borrar()
  // {
  //   // Comprobamos si el usuario está autenticado
  //   // include_once('views/common/autentificacion.php');

  //   //Incluye el modelo que corresponde
  //   require_once "models/ServicioModel.php";

  //   //Creamos una instancia de nuestro "modelo"
  //   $categorias = new ServicioModel();

  //   // Recupera el item con el código recibido por GET o por POST
  //   $categoriaItem = $categorias->getById($_REQUEST["id_servicio"]);
  //   if ($categoriaItem == null) {
  //     $this->view->show("errorView.php", ["error" => "No existe codigo"]);
  //   } else {
  //     // Si existe lo elimina de la base de datos y vuelve al inicio de la aplicación
  //     $categoriaItem->delete();
  //     header("Location: index.php?controlador=CategoriaServicio&accion=listarServiciosAdmin");
  //     exit();
  //   }
  // }
}


