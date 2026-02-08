<?php
require_once "libs/Auth.php";
// Controlador para el modelo ProductoModel (puede haber más controladores en la aplicación)
// Un controlador no tiene porque estar asociado a un objeto del modelo
class CategoriaController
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

  // Método del controlador para listar los items almacenados
  public function listar()
  {
    //Incluye el modelo que corresponde
    require "models/CategoriaModel.php";

    //Creamos una instancia de nuestro "modelo"
    $categorias = new CategoriaModel();

    //Le pedimos al modelo todos los items
    $listado = $categorias->getAll();

    $data["categorias"] = $listado;

    $this->view->show("admin/categoriaListarView.php", $data);
  }

  // Método del controlador para crear un nuevo item
  public function nuevo()
  {
    require "models/CategoriaModel.php";
    $categorias = new CategoriaModel();
    $listadoCategorias = $categorias->getAll();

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
        if ($categorias->comprobarName(trim($_REQUEST["nombre"]))) {
          $errores["nombre"] =
            "* Nombre: ya existe ese nombre en la base de datos.";
        }

        ///COMPROBACIONES///
        echo "Datos recibidos en controller:";

        ////////////////

        // Si no hay errores actualizamos en la BD
        if (empty($errores)) {
          $categorias->setNombre($_REQUEST["nombre"]);
          $categorias->setDescripcion($_REQUEST["descripcion"]);

          $categorias->save();

          // Finalmente llama al método listar para que devuelva vista con listado
          header("Location: index.php?controlador=Categoria&accion=listar");
          exit();
        }
      }

      // Si no recibe el item para añadir, devuelve la vista para añadir un nuevo item
      $this->view->show("admin/categoriaNuevoView.php", [
        "categorias" => $listadoCategorias,
        "errores" => $errores,
      ]);
    } catch (Exception $e) {
      echo "Error: " . $e->getMessage();
    }
  }

  // Método que procesa la petición para editar un item
  public function editar()
  {
    require "models/CategoriaModel.php";
    $errores = [];

    $categorias = new CategoriaModel();
    // Recuperar el item con el código recibido
    $categoriaItem = $categorias->getById($_REQUEST["id_categoria"]);


    if ($categoriaItem == null) {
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
        $categorias->setIdCategoria($_REQUEST["id_categoria"]);
        $categorias->setNombre($_REQUEST["nombre"]);
        $categorias->setDescripcion($_REQUEST["descripcion"]);
        $categorias->save();

        // Reenvía a la aplicación a la lista de items
        header("Location: index.php?controlador=Categoria&accion=listar");

        exit();
      }
    }

    // Si no se ha pulsado el botón de actualizar se carga la vista para editar el item
    $this->view->show("admin/categoriaEditarView.php", [
      "categoria" => $categoriaItem,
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
    $categorias = new CategoriaModel();

    // Recupera el item con el código recibido por GET o por POST
    $categoriaItem = $categorias->getById($_REQUEST["id_categoria"]);
    if ($categoriaItem == null) {
      $this->view->show("errorView.php", ["error" => "No existe codigo"]);
    } else {
      // Si existe lo elimina de la base de datos y vuelve al inicio de la aplicación
      $categoriaItem->delete();
      header("Location: index.php?controlador=Categoria&accion=listar");
      exit();
    }
  }

  public function listarPorCategoria()
  {
    //Incluye el modelo que corresponde
    require "models/CategoriaModel.php";
    require "models/ProductoAutoModel.php";
    //Creamos una instancia de nuestro "modelo"
    $categoria = new CategoriaModel();
    $producto = new ProductoAutoModel();
    //Le pedimos al modelo todos los items
    $categoriaItem = $categoria->getById($_REQUEST["id_categoria"]);
    $listadoProductos = $producto->getByCategoria($_REQUEST["id_categoria"]);
    $this->view->show("admin/productoAutoListarView.php", [
      "categoria" => $categoriaItem,
      "productos" => $listadoProductos,
    ]);
  }
}
