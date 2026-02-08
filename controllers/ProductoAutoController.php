<?php
require_once "libs/Auth.php";
// Controlador para el modelo ProductoModel (puede haber más controladores en la aplicación)
// Un controlador no tiene porque estar asociado a un objeto del modelo
class ProductoAutoController {
    // Atributo con el motor de plantillas del microframework
    protected $view;

    // Constructor. Únicamente instancia un objeto View y lo asigna al atributo
    function __construct() {
        //Creamos una instancia de nuestro mini motor de plantillas
        $this->view = new View();
        // Comprobar si el usuario es admin
        Auth::checkAdmin();
    }

    // Método del controlador para listar los items almacenados
    public function listar() {
        //Incluye el modelo que corresponde
        require 'models/ProductoAutoModel.php';
        //Creamos una instancia de nuestro "modelo"
        $productos = new ProductoAutoModel();
        //Le pedimos al modelo todos los items
        $listado = $productos->getAll();
        //Pasamos a la vista toda la información que se desea representar
        $data['productos'] = $listado;
        $this->view->show("admin/productoAutoListarView.php", $data);
        
    }


    //realizar nueva funcion listar para ser utilizada con javascript mediante fetch
    public function listarFetch() {
        require 'models/ProductoAutoModel.php';
        $productos = new ProductoAutoModel();
        $listado = $productos->getAll();
        header('Content-Type: application/json');
        echo json_encode($listado);
    }

    // Método del controlador para crear un nuevo item
    public function nuevo() {
        require 'models/ProductoAutoModel.php';
        require 'models/CategoriaModel.php';
        $productos = new ProductoAutoModel();
        $categorias = new CategoriaModel();
        $listadoCategorias = $categorias->getAll();

        $errores = array();

        // Si recibe por GET o POST el objeto y lo guarda en la BG
        if (isset($_REQUEST['submit'])) {
            // Comprobamos si se ha recibido el nombre
            if (!isset($_REQUEST['nombre']) || empty($_REQUEST['nombre']))
                $errores['nombre'] = "* Nombre: debes indicar un nombre.";
            if (!isset($_REQUEST['id_categoria']) || empty($_REQUEST['id_categoria']))
                $errores['categoria'] = "* Categoria: es obligatorio la categoria.";
            if (!isset($_REQUEST['marca']) || empty($_REQUEST['marca']))
                $errores['marca'] = "* Marca: es obligatorio la marca.";
            if (!isset($_REQUEST['descripcion']) || empty($_REQUEST['descripcion']))
                $errores['descripcion'] = "* Descripcion: es obligatorio la descripcion.";
            if (!isset($_REQUEST['precio']) || empty($_REQUEST['precio']))
                $errores['precio'] = "* Precio: es obligatorio el precio.";
            if (!isset($_REQUEST['stock']) || empty($_REQUEST['stock']))
                $errores['stock'] = "* Stock: es obligatorio el stock.";
            if (!isset($_REQUEST['imagen']) || empty($_REQUEST['imagen']))
                $errores['imagen'] = "* Imagen: es obligatorio la imagen.";


            // Si no hay errores actualizamos en la BD
            if (empty($errores)) {
                $productos->setNombre($_REQUEST['nombre']);
                $productos->setIdCategoria($_REQUEST['id_categoria']);
                $productos->setMarca($_REQUEST['marca']);
                $productos->setDescripcion($_REQUEST['descripcion']);
                $productos->setPrecio($_REQUEST['precio']);
                $productos->setStock($_REQUEST['stock']);
                $productos->setImagen($_REQUEST['imagen']);
                $productos->setActivo(1); // Por defecto se crea activo
                $productos->save();

                // Finalmente llama al método listar para que devuelva vista con listado
                header("Location: index.php?controlador=ProductoAuto&accion=listar");
                exit;
            }
        }

        // Si no recibe el item para añadir, devuelve la vista para añadir un nuevo item
        $this->view->show("admin/productoAutoNuevoView.php", array('producto' => $producto,'categorias' => $listadoCategorias,'errores' => $errores, ));



    }

    // Método que procesa la petición para editar un item
    public function editar() {

        require 'models/ProductoAutoModel.php';
        require 'models/CategoriaModel.php';
        $productos = new ProductoAutoModel();
        $categorias = new CategoriaModel();
        $listadoCategorias = $categorias->getAll();

        // Recuperar el item con el código recibido
        $producto = $productos->getById($_REQUEST['codigo']);

        if ($producto == null) {
            $this->view->show("errorView.php", array('error' => 'No existe codigo'));
        }

        $errores = array();

        // Si se ha pulsado el botón de actualizar
        if (isset($_REQUEST['submit'])) {

            // Comprobamos si se ha recibido el nombre
            if (!isset($_REQUEST['nombre']) || empty($_REQUEST['nombre']))
                $errores['nombre'] = "* Nombre: es obligatorio el nombre.";
            if (!isset($_REQUEST['id_categoria']) || empty($_REQUEST['id_categoria']))
                $errores['categoria'] = "* Categoria: es obligatorio la categoria.";
            if (!isset($_REQUEST['marca']) || empty($_REQUEST['marca']))
                $errores['marca'] = "* Marca: es obligatorio la marca.";
            if (!isset($_REQUEST['descripcion']) || empty($_REQUEST['descripcion']))
                $errores['descripcion'] = "* Descripcion: es obligatorio la descripcion.";
            if (!isset($_REQUEST['precio']) || empty($_REQUEST['precio']))
                $errores['precio'] = "* Precio: es obligatorio el precio.";
            if (!isset($_REQUEST['stock']) || empty($_REQUEST['stock']))
                $errores['stock'] = "* Stock: es obligatorio el stock.";
            if (!isset($_REQUEST['imagen']) || empty($_REQUEST['imagen']))
                $errores['imagen'] = "* Imagen: es obligatorio la imagen.";



            // Si no hay errores actualizamos en la BD
            if (empty($errores)) {
                // Cambia el valor del item y lo guarda en BD
                $producto->setNombre($_REQUEST['nombre']);
                $producto->setIdCategoria($_REQUEST['id_categoria']);
                $producto->setMarca($_REQUEST['marca']);
                $producto->setDescripcion($_REQUEST['descripcion']);
                $producto->setPrecio($_REQUEST['precio']);
                $producto->setStock($_REQUEST['stock']);
                $producto->setImagen($_REQUEST['imagen']);
                $producto->save();

                // Reenvía a la aplicación a la lista de items
                header("Location: index.php?controlador=ProductoAuto&accion=listar");
               
                exit;
            }
        }

        // Si no se ha pulsado el botón de actualizar se carga la vista para editar el item
        $this->view->show("admin/productoAutoEditarView.php", array('producto' => $producto, 'categorias' => $listadoCategorias, 'errores' => $errores));



    }

    // Método para borrar un item 
    public function borrar() {
        // Comprobamos si el usuario está autenticado
        // include_once('views/common/autentificacion.php');

        //Incluye el modelo que corresponde
        require_once 'models/ProductoAutoModel.php';

        //Creamos una instancia de nuestro "modelo"
        $productos = new ProductoAutoModel();

        // Recupera el item con el código recibido por GET o por POST
        $producto = $productos->getById($_REQUEST['codigo']);
        if ($producto == null) {
            $this->view->show("errorView.php", array('error' => 'No existe codigo'));
        } else {
            // Si existe lo elimina de la base de datos y vuelve al inicio de la aplicación
            $producto->delete();
            header("Location: index.php?controlador=ProductoAuto&accion=listar");
            exit;
        }
    }

    public function actualizar() {
       
        require 'models/ProductoAutoModel.php';
        $productos = new ProductoAutoModel();
        $listado = $productos->getAll();
 var_dump($_REQUEST[$codigo]); // Para depuración, muestra los datos recibidos
        foreach ($listado as $item) {
            $codigo = $item->getCodigo();
            $activo = isset($_REQUEST[$codigo]) ? 1 : 0;
        
            $item->setActivo($activo);
            $item->save();
        }

        var_dump($_REQUEST[$codigo]); // Para depuración, muestra los datos recibidos

        header("Location: index.php?controlador=ProductoAuto&accion=listar");
        exit;
    }



}
?>