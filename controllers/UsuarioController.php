<?php
require_once "libs/Auth.php";

class UsuarioController
{
    protected $view;
    protected $auth;

    public function __construct()
    {
        $this->view = new View();
        $this->auth = new Auth();

        // Cualquier usuario logueado puede entrar (el admin check va en cada método de admin)
        if (!isset($_SESSION['usr_app'])) {
            header('Location: index.php?controlador=App&accion=login');
            exit;
        }
    }

    // ---------------------
    // PERFIL DEL USUARIO LOGUEADO
    // ---------------------
    public function perfilUsuario()
    {
        require_once "models/UsuarioModel.php";
        $usuarioModel = new UsuarioModel();
        $usuario = $usuarioModel->getById($_SESSION['usr_app']['usr_codigo']);
        $this->view->show("user/usuarioPerfilView.php", ["usuario" => $usuario]);
    }

    // ---------------------
    // LISTAR USUARIOS (ADMIN)
    // ---------------------
    public function listarUsuariosAdmin()
    {
        $this->auth->requireAdmin();
        require_once "models/UsuarioModel.php";

        $usuarios = new UsuarioModel();
        $listado = $usuarios->getAll();
        // Leer parámetros de ordenación
        $order = $_GET['order'] ?? null;
        $dir = $_GET['dir'] ?? null;

        if ($order) {
            $listado = $usuarios->getAllSorted($order, $dir);
        } else {
            //Le pedimos al modelo todos los items
            $listado = $usuarios->getAll();
        }



        $data["usuarios"] = $listado;
        $data['order'] = $order;
        $data['dir'] = $dir;

        $this->view->show("admin/usuarioListarView.php", $data);
    }

    // ---------------------
    // NUEVO USUARIO
    // ---------------------
    public function nuevo()
    {
        $this->auth->requireAdmin();
        require "models/UsuarioModel.php";
        $usuario = new UsuarioModel();

        $errores = [];

        try {
            if (isset($_REQUEST["submit"])) {

                // Validaciones obligatorias
                if (empty($_REQUEST["nombre"])) {
                    $errores["nombre"] = "* Nombre: debes indicar un nombre.";
                }
                if (empty($_REQUEST["apellido"])) {
                    $errores["apellido"] = "* Apellido: es obligatorio el apellido.";
                }
                if (empty($_REQUEST["email"])) {
                    $errores["email"] = "* Email: es obligatorio el email.";
                }
                if (empty($_REQUEST["password"])) {
                    $errores["password"] = "* Password: es obligatorio el password.";
                }
                if (empty($_REQUEST["id_rol"])) {
                    $errores["id_rol"] = "* Rol: es obligatorio el rol.";
                }

                // Validaciones extra para clientes
                if ($_REQUEST["id_rol"] === "cliente") {
                    if (empty($_REQUEST["telefono"])) $errores["telefono"] = "* Teléfono obligatorio.";
                    if (empty($_REQUEST["direccion"])) $errores["direccion"] = "* Dirección obligatoria.";
                    if (empty($_REQUEST["ciudad"])) $errores["ciudad"] = "* Ciudad obligatoria.";
                    if (empty($_REQUEST["provincia"])) $errores["provincia"] = "* Provincia obligatoria.";
                    if (empty($_REQUEST["codigo_postal"])) $errores["codigo_postal"] = "* Código postal obligatorio.";
                }

                // Email duplicado
                if ($usuario->comprobarEmail(trim($_REQUEST["email"]))) {
                    $errores["email"] = "* Email ya existe en la base de datos.";
                }

                // Guardar si no hay errores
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
        $this->auth->requireAdmin();
        require "models/UsuarioModel.php";
        $errores = [];

        $usuario = new UsuarioModel();
        $usuarioItem = $usuario->getById($_REQUEST["id_usuario"]);

        if ($usuarioItem == null) {
            $this->view->show("errorView.php", ["error" => "No existe el usuario."]);
            return;
        }

        if (isset($_REQUEST["submit"])) {

            // Validaciones
            if (empty($_REQUEST["nombre"])) $errores["nombre"] = "* Nombre obligatorio.";
            if (empty($_REQUEST["apellido"])) $errores["apellido"] = "* Apellido obligatorio.";
            if (empty($_REQUEST["email"])) $errores["email"] = "* Email obligatorio.";
            if (empty($_REQUEST["id_rol"])) $errores["id_rol"] = "* Rol obligatorio.";

            // Validaciones extra para clientes
            if ($_REQUEST["id_rol"] === "cliente") {
                if (empty($_REQUEST["telefono"])) $errores["telefono"] = "* Teléfono obligatorio.";
                if (empty($_REQUEST["direccion"])) $errores["direccion"] = "* Dirección obligatoria.";
                if (empty($_REQUEST["ciudad"])) $errores["ciudad"] = "* Ciudad obligatoria.";
                if (empty($_REQUEST["provincia"])) $errores["provincia"] = "* Provincia obligatoria.";
                if (empty($_REQUEST["codigo_postal"])) $errores["codigo_postal"] = "* Código postal obligatorio.";
            }

            if (empty($errores)) {

                $usuarioItem->setNombre($_REQUEST["nombre"]);
                $usuarioItem->setApellido($_REQUEST["apellido"]);
                $usuarioItem->setEmail($_REQUEST["email"]);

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
        $this->auth->requireAdmin();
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
