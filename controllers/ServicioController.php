<?php
require_once "libs/Auth.php";

class ServicioController
{
    protected $view;
    protected $auth;

    public function __construct()
    {
        $this->view = new View();
        $this->auth = new Auth();

        // Proteger todo el controlador: solo admin puede acceder
        $this->auth->requireAdmin();
    }

    // ---------------------
    // NUEVO SERVICIO
    // ---------------------
    public function nuevo()
    {
        require "models/ServicioModel.php";
        require "models/CategoriaServicioModel.php";
        $categorias = new CategoriaServicioModel();
        $lstCategorias = $categorias->getAll();
        $servicios = new ServicioModel();
        $lstServicios = $servicios->getAll();

        $errores = [];

        try {
            if (isset($_REQUEST["submit"])) {

                // Validaciones
                if (empty($_REQUEST["nombre"])) {
                    $errores["nombre"] = "* Nombre: debes indicar un nombre.";
                }
                if (empty($_REQUEST["descripcion"])) {
                    $errores["descripcion"] = "* Descripción: es obligatoria.";
                }
                if (empty($_REQUEST["precio"])) {
                    $errores["precio"] = "* Precio: es obligatorio.";
                }

                // Nombre duplicado
                if ($servicios->comprobarName(trim($_REQUEST["nombre"]))) {
                    $errores["nombre"] = "* Nombre ya existe en la base de datos.";
                }

                // Guardar si no hay errores
                if (empty($errores)) {
                    $servicios->setNombre($_REQUEST["nombre"]);
                    $servicios->setDescripcion($_REQUEST["descripcion"]);
                    $servicios->setPrecio($_REQUEST["precio"]);
                    $servicios->setActivo(isset($_REQUEST["activo"]) ? 1 : 0);
                    $servicios->setIdCategoriaServicio($_REQUEST["id_categoria_servicio"]);

                    $servicios->save();

                    header("Location: index.php?controlador=CategoriaServicio&accion=listarServiciosAdmin");
                    exit();
                }
            }

            $this->view->show("admin/servicioNuevoView.php", [
                "servicios" => $lstServicios,
                "categorias" => $lstCategorias,
                "errores" => $errores,
            ]);

        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    // ---------------------
    // EDITAR SERVICIO
    // ---------------------
    public function editar()
    {
        require "models/ServicioModel.php";
        $errores = [];

        $servicio = new ServicioModel();
        $servicioItem = $servicio->getById($_REQUEST["id_servicio"]);

        if ($servicioItem == null) {
            $this->view->show("errorView.php", ["error" => "No existe el servicio."]);
            return;
        }

        if (isset($_REQUEST["submit"])) {

            if (empty($_REQUEST["nombre"])) {
                $errores["nombre"] = "* Nombre obligatorio.";
            }
            if (empty($_REQUEST["descripcion"])) {
                $errores["descripcion"] = "* Descripción obligatoria.";
            }
            if (empty($_REQUEST["precio"])) {
                $errores["precio"] = "* Precio obligatorio.";
            }
            if (empty($_REQUEST["duracion"])) {
                $errores["duracion"] = "* Duración obligatoria.";
            }
            if (!isset($_REQUEST["id_categoria_servicio"]) || !is_numeric($_REQUEST["id_categoria_servicio"])) {
                $errores["id_categoria_servicio"] = "* Categoría inválida.";
            }

            // Nombre duplicado (excepto el actual)
            if ($servicio->comprobarName(trim($_REQUEST["nombre"]), $_REQUEST["id_servicio"])) {
                $errores["nombre"] = "* Nombre ya existe en la base de datos.";
            }

            if (empty($errores)) {

                $servicio->setId($_REQUEST["id_servicio"]);
                $servicio->setIdCategoriaServicio($_REQUEST["id_categoria_servicio"]);
                $servicio->setNombre($_REQUEST["nombre"]);
                $servicio->setDescripcion($_REQUEST["descripcion"]);
                $servicio->setPrecio($_REQUEST["precio"]);
                $servicio->setDuracionMin($_REQUEST["duracion"]);
                $servicio->setActivo(isset($_REQUEST["activo"]) ? 1 : 0);

                $servicio->save();

                header("Location: index.php?controlador=CategoriaServicio&accion=listarServiciosAdmin");
                exit();
            }
        }

        $this->view->show("admin/servicioEditarView.php", [
            "servicio" => $servicioItem,
            "errores" => $errores,
        ]);
    }

    // ---------------------
    // BORRAR SERVICIO
    // ---------------------
    public function borrar()
    {
        require_once "models/ServicioModel.php";

        $servicio = new ServicioModel();
        $servicioItem = $servicio->getById($_REQUEST["id_servicio"]);

        if ($servicioItem == null) {
            $this->view->show("errorView.php", ["error" => "No existe el servicio."]);
        } else {
            $servicioItem->delete();
            header("Location: index.php?controlador=CategoriaServicio&accion=listarServiciosAdmin");
            exit();
        }
    }
}