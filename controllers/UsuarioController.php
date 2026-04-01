<?php
require_once "libs/Auth.php";

class UsuarioController
{
  protected $view;

  function __construct()
  {
    $this->view = new View();
    Auth::checkAdmin();
  }

  // ---------------------
  // LISTAR USUARIOS (ADMIN)
  // ---------------------
  public function listarUsuariosAdmin()
  {
    require_once "models/UsuarioModel.php";

    $usuarios = new UsuarioModel();
    $listado = $usuarios->getAll();

    $data["usuarios"] = $listado;

    $this->view->show("admin/usuarioListarView.php", $data);
  }

  // ---------------------
  // NUEVO USUARIO
  // ---------------------
  public function nuevo()
  {
    require "models/UsuarioModel.php";
    $usuario = new UsuarioModel();

    $errores = [];

    try {
      if (isset($_REQUEST["submit"])) {

        // Validaciones obligatorias para todos
        if (!isset($_REQUEST["nombre"]) || empty($_REQUEST["nombre"])) {
          $errores["nombre"] = "* Nombre: debes indicar un nombre.";
        }
        if (!isset($_REQUEST["apellido"]) || empty($_REQUEST["apellido"])) {
          $errores["apellido"] = "* Apellido: es obligatorio el apellido.";
        }
        if (!isset($_REQUEST["email"]) || empty($_REQUEST["email"])) {
          $errores["email"] = "* Email: es obligatorio el email.";
        }
        if (!isset($_REQUEST["password"]) || empty($_REQUEST["password"])) {
          $errores["password"] = "* Password: es obligatorio el password.";
        }
        if (!isset($_REQUEST["id_rol"]) || empty($_REQUEST["id_rol"])) {
          $errores["id_rol"] = "* Rol: es obligatorio el rol.";
        }

        // Validaciones de domicilio solo para clientes
        if (isset($_REQUEST["id_rol"]) && $_REQUEST["id_rol"] == "cliente") {
          if (!isset($_REQUEST["telefono"]) || empty($_REQUEST["telefono"])) {
            $errores["telefono"] = "* Teléfono: es obligatorio para clientes.";
          }
          if (!isset($_REQUEST["direccion"]) || empty($_REQUEST["direccion"])) {
            $errores["direccion"] = "* Dirección: es obligatorio para clientes.";
          }
          if (!isset($_REQUEST["ciudad"]) || empty($_REQUEST["ciudad"])) {
            $errores["ciudad"] = "* Ciudad: es obligatorio para clientes.";
          }
          if (!isset($_REQUEST["provincia"]) || empty($_REQUEST["provincia"])) {
            $errores["provincia"] = "* Provincia: es obligatorio para clientes.";
          }
          if (!isset($_REQUEST["codigo_postal"]) || empty($_REQUEST["codigo_postal"])) {
            $errores["codigo_postal"] = "* Código postal: es obligatorio para clientes.";
          }
        }

        // Comprobar email duplicado
        if ($usuario->comprobarEmail(trim($_REQUEST["email"]))) {
          $errores["email"] = "* Email: ya existe ese email en la base de datos.";
        }

        // Si no hay errores, guardamos
        if (empty($errores)) {
          $usuario->setNombre($_REQUEST["nombre"]);
          $usuario->setApellido($_REQUEST["apellido"]);
          $usuario->setEmail($_REQUEST["email"]);
          $usuario->setPassword($_REQUEST["password"]);
          $usuario->setTelefono($_REQUEST["telefono"] ?? null);
          $usuario->setDireccion($_REQUEST["direccion"] ?? null);
          $usuario->setCiudad($_REQUEST["ciudad"] ?? null);
          $usuario->setProvincia($_REQUEST["provincia"] ?? null);
          $usuario->setCodigoPostal($_REQUEST["codigo_postal"] ?? null);
          $usuario->setPais($_REQUEST["pais"] ?? "España");
          $usuario->setRol($_REQUEST["id_rol"]);

          $usuario->save();

          header("Location: index.php?controlador=Usuario&accion=listarUsuariosAdmin");
          exit();
        }
      }

      $this->view->show("admin/usuarioNuevoView.php", [
        "errores" => $errores,
      ]);
    } catch (Exception $e) {
      echo "Error: " . $e->getMessage();
    }
  }

  // ---------------------
  // EDITAR USUARIO
  // ---------------------
  public function editar()
  {
    require "models/UsuarioModel.php";
    $errores = [];

    $usuario = new UsuarioModel();
    $usuarioItem = $usuario->getById($_REQUEST["id_usuario"]);

    if ($usuarioItem == null) {
      $this->view->show("errorView.php", ["error" => "No existe el usuario."]);
      return;
    }

    if (isset($_REQUEST["submit"])) {

      // Validaciones obligatorias para todos
      if (!isset($_REQUEST["nombre"]) || empty($_REQUEST["nombre"])) {
        $errores["nombre"] = "* Nombre: debes indicar un nombre.";
      }
      if (!isset($_REQUEST["apellido"]) || empty($_REQUEST["apellido"])) {
        $errores["apellido"] = "* Apellido: es obligatorio el apellido.";
      }
      if (!isset($_REQUEST["email"]) || empty($_REQUEST["email"])) {
        $errores["email"] = "* Email: es obligatorio el email.";
      }
      if (!isset($_REQUEST["id_rol"]) || empty($_REQUEST["id_rol"])) {
        $errores["id_rol"] = "* Rol: es obligatorio el rol.";
      }

      // Validaciones de domicilio solo para clientes
      if (isset($_REQUEST["id_rol"]) && $_REQUEST["id_rol"] == "cliente") {
        if (!isset($_REQUEST["telefono"]) || empty($_REQUEST["telefono"])) {
          $errores["telefono"] = "* Teléfono: es obligatorio para clientes.";
        }
        if (!isset($_REQUEST["direccion"]) || empty($_REQUEST["direccion"])) {
          $errores["direccion"] = "* Dirección: es obligatorio para clientes.";
        }
        if (!isset($_REQUEST["ciudad"]) || empty($_REQUEST["ciudad"])) {
          $errores["ciudad"] = "* Ciudad: es obligatorio para clientes.";
        }
        if (!isset($_REQUEST["provincia"]) || empty($_REQUEST["provincia"])) {
          $errores["provincia"] = "* Provincia: es obligatorio para clientes.";
        }
        if (!isset($_REQUEST["codigo_postal"]) || empty($_REQUEST["codigo_postal"])) {
          $errores["codigo_postal"] = "* Código postal: es obligatorio para clientes.";
        }
      }

      // Si no hay errores, guardamos
      if (empty($errores)) {
        $usuarioItem->setNombre($_REQUEST["nombre"]);
        $usuarioItem->setApellido($_REQUEST["apellido"]);
        $usuarioItem->setEmail($_REQUEST["email"]);

        // Solo actualizar password si se ha enviado uno nuevo
        if (!empty($_REQUEST["password"])) {
          $usuarioItem->setPassword($_REQUEST["password"]);
        }

        $usuarioItem->setTelefono($_REQUEST["telefono"] ?? null);
        $usuarioItem->setDireccion($_REQUEST["direccion"] ?? null);
        $usuarioItem->setCiudad($_REQUEST["ciudad"] ?? null);
        $usuarioItem->setProvincia($_REQUEST["provincia"] ?? null);
        $usuarioItem->setCodigoPostal($_REQUEST["codigo_postal"] ?? null);
        $usuarioItem->setPais($_REQUEST["pais"] ?? "España");
        $usuarioItem->setRol($_REQUEST["id_rol"]);
        $usuarioItem->setActivo(isset($_REQUEST["activo"]) ? 1 : 0);

        $usuarioItem->save();

        header("Location: index.php?controlador=Usuario&accion=listarUsuariosAdmin");
        exit();
      }
    }

    $this->view->show("admin/usuarioEditarView.php", [
      "usuario" => $usuarioItem,
      "errores" => $errores,
    ]);
  }

  // ---------------------
  // BORRAR USUARIO
  // ---------------------
  public function borrar()
  {
    require_once "models/UsuarioModel.php";

    $usuario = new UsuarioModel();
    $usuarioItem = $usuario->getById($_REQUEST["id_usuario"]);

    if ($usuarioItem == null) {
      $this->view->show("errorView.php", ["error" => "No existe el usuario."]);
    } else {
      $usuarioItem->delete();
      header("Location: index.php?controlador=Usuario&accion=listarUsuariosAdmin");
      exit();
    }
  }
}