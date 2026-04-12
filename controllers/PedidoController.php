<?php
require_once "libs/Auth.php";
class PedidoController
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

  // Método que procesa la petición para mostrar el listado de los items en admin
  public function listarPedidosAdmin()
  {
    require_once "models/PedidoModel.php";
    $pedido = new PedidoModel();
    $lstPedidos = $pedido->getAll();
    $data["lstPedidos"] = $lstPedidos;
    $this->view->show("admin/pedidoListarView.php", $data);
   
  }
  // Método del controlador para crear un nuevo item
  public function nuevo()
  {
    require "models/PedidoModel.php";
    $pedidos = new PedidoModel();
    $lstPedidos = $pedidos->getAll();

    $errores = [];

    try {
      if (isset($_REQUEST["submit"])) {
        if (!isset($_REQUEST["id_usuario"]) || empty(trim($_REQUEST["id_usuario"]))) {
          $errores["id_usuario"] = "* Usuario: debes indicar un usuario.";
        }
        if (!isset($_REQUEST["total"]) || empty(trim($_REQUEST["total"]))) {
          $errores["total"] = "* Total: es obligatorio el total.";
        }
        if (!isset($_REQUEST["estado"]) || empty(trim($_REQUEST["estado"]))) {
          $errores["estado"] = "* Estado: es obligatorio el estado.";
        }
        if (!isset($_REQUEST["fecha"]) || empty(trim($_REQUEST["fecha"]))) {
          $errores["fecha"] = "* Fecha: es obligatorio la fecha.";
        } 
        // Si no hay errores actualizamos en la BD
        if (empty($errores)) {
          $pedidos->setIdUsuario($_REQUEST["id_usuario"]);
          $pedidos->setTotal($_REQUEST["total"]);
          $pedidos->setEstado($_REQUEST["estado"]);
          $pedidos->setFecha($_REQUEST["fecha"]);     
          $pedidos->save();
          // Finalmente llama al método listar para que devuelva vista con listado
          header("Location: index.php?controlador=Pedido&accion=listar");
          exit();
        }
      }
      // Cargar vista del formulario
      $this->view->show("admin/pedidoNuevoView.php", [
        "lstPedidos" => $lstPedidos,
        "errores" => $errores,
      ]);
    } catch (Exception $e) {
      echo "Error: " . $e->getMessage();
    }
  }



  // Método que procesa la petición para editar un item
  public function editar()
  {
    require_once "models/PedidoModel.php";
    $errores = [];
    $pedidos = new PedidoModel();
    $pedidoItem = $pedidos->getById($_REQUEST["id_pedido"]);
    // Si se ha pulsado el botón de actualizar se procesa el formulario
    if (isset($_REQUEST["submit"])) { 
      
      if (!isset($_REQUEST["id_usuario"]) || empty(trim($_REQUEST["id_usuario"]))) {
        $errores["id_usuario"] = "* Usuario: debes indicar un usuario.";
      }
      if (!isset($_REQUEST["total"]) || empty(trim($_REQUEST["total"]))) {
        $errores["total"] = "* Total: es obligatorio el total.";
      }
      if (!isset($_REQUEST["estado"]) || empty(trim($_REQUEST["estado"]))) {
        $errores["estado"] = "* Estado: es obligatorio el estado.";
      }
      if (!isset($_REQUEST["fecha"]) || empty(trim($_REQUEST["fecha"]))) {
        $errores["fecha"] = "* Fecha: es obligatorio la fecha.";
      } 
      
      // Si no hay errores actualizamos en la BD
      if (empty($errores)) {
        $pedidoItem->setIdUsuario($_REQUEST["id_usuario"]);
        $pedidoItem->setTotal($_REQUEST["total"]);
        $pedidoItem->setEstado($_REQUEST["estado"]);
        $pedidoItem->setFecha($_REQUEST["fecha"]);     
        $pedidoItem->save();
        // Finalmente llama al método listar para que devuelva vista con listado
        header("Location: index.php?controlador=Pedido&accion=listar");
        exit();
      }
    }

    // Cargar vista del formulario
    $this->view->show("admin/pedidoEditarView.php", [
      "pedido" => $pedidoItem,
      "errores" => $errores,
    ]);
  }




  // Método para borrar un item
  public function borrar()
  {
    require_once "models/PedidoModel.php";
    $pedido = new PedidoModel();
    $pedidoItem = $pedido->getById($_REQUEST["id_pedido"]);
    if ($pedidoItem == null) {
      $this->view->show("errorView.php", ["error" => "No existe el pedido solicitado."]);
      return;
    }
    $pedidoItem->delete();
    header("Location: index.php?controlador=Pedido&accion=listar");
    exit();
}
}

