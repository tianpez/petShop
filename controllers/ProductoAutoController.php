<?php
require_once "libs/Auth.php";
// Controlador para el modelo ProductoModel (puede haber más controladores en la aplicación)
// Un controlador no tiene porque estar asociado a un objeto del modelo
class ProductoAutoController
{
    // Atributo con el motor de plantillas del microframework
    protected $view;
    protected $auth;

    public function __construct()
    {
        $this->view = new View();
        $this->auth = new Auth();   // Instanciamos Auth

        // Solo proteger algunas acciones, no todas
        $accion = $_GET['accion'] ?? '';

        if ($accion !== 'listarFiltroBusqueda') {
            $this->auth->requireAdmin();
        }
    }


    // Método del controlador para listar los items almacenados
    public function listar()
    {
        //Incluye el modelo que corresponde
        require_once 'models/ProductoAutoModel.php';
        //Creamos una instancia de nuestro "modelo"
        $productos = new ProductoAutoModel();

        // Leer parámetros de ordenación
        $order = $_GET['order'] ?? null;
        $dir = $_GET['dir'] ?? null;

        if ($order) {
            $listado = $productos->getAllSorted($order, $dir);
        } else {
            //Le pedimos al modelo todos los items
            $listado = $productos->getAll();
        }

        //Pasamos a la vista toda la información que se desea representar
        $data['productos'] = $listado;
        // Pasar info de orden actual para destacar en la vista
        $data['order'] = $order;
        $data['dir'] = $dir;

        $this->view->show("admin/productoAutoListarView.php", $data);
    }


    //realizar nueva funcion listar para ser utilizada con javascript mediante fetch
    // public function listarFetch() {
    //     require 'models/ProductoAutoModel.php';
    //     $productos = new ProductoAutoModel();
    //     $listado = $productos->getAll();
    //     header('Content-Type: application/json');
    //     echo json_encode($listado);
    // }

    // Método del controlador para crear un nuevo item
    public function nuevo()
    {
        require 'models/ProductoAutoModel.php';
        require 'models/CategoriaModel.php';

        $productos = new ProductoAutoModel();
        $categorias = new CategoriaModel();
        $listadoCategorias = $categorias->getAll();

        $errores = [];

        if (isset($_POST['submit'])) {

            if (empty($_POST['nombre']))        $errores['nombre'] = "* Nombre obligatorio.";
            if (empty($_POST['id_categoria']))  $errores['categoria'] = "* Categoría obligatoria.";
            if (empty($_POST['marca']))         $errores['marca'] = "* Marca obligatoria.";
            if (empty($_POST['descripcion']))   $errores['descripcion'] = "* Descripción obligatoria.";
            if (empty($_POST['precio']))        $errores['precio'] = "* Precio obligatorio.";
            if (empty($_POST['stock']))         $errores['stock'] = "* Stock obligatorio.";

            // Subida de imagen
            $rutaImagen = $this->upLoadImg('imagen');
            if ($rutaImagen === '') {
                $errores['imagen'] = "* Debes subir una imagen.";
            }

            if (empty($errores)) {

                $productos->setNombre($_POST['nombre']);
                $productos->setIdCategoria($_POST['id_categoria']);
                $productos->setMarca($_POST['marca']);
                $productos->setDescripcion($_POST['descripcion']);
                $productos->setPrecio($_POST['precio']);
                $productos->setStock($_POST['stock']);
                $productos->setImagen($rutaImagen);
                $productos->setActivo(1);

                $productos->save();

                header("Location: index.php?controlador=ProductoAuto&accion=listar");
                exit;
            }
        }

        $this->view->show("admin/productoAutoNuevoView.php", [
            'categorias' => $listadoCategorias,
            'errores' => $errores
        ]);
    }


    // Método que procesa la petición para editar un item
    public function editar()
    {
        require 'models/ProductoAutoModel.php';
        require 'models/CategoriaModel.php';

        $productos = new ProductoAutoModel();
        $categorias = new CategoriaModel();
        $listadoCategorias = $categorias->getAll();

        $producto = $productos->getById($_REQUEST['codigo']);

        if (!$producto) {
            $this->view->show("errorView.php", ['error' => 'No existe código']);
            return;
        }

        $errores = [];

        if (isset($_POST['submit'])) {

            if (empty($_POST['nombre']))        $errores['nombre'] = "* Nombre obligatorio.";
            if (empty($_POST['id_categoria']))  $errores['categoria'] = "* Categoría obligatoria.";
            if (empty($_POST['marca']))         $errores['marca'] = "* Marca obligatoria.";
            if (empty($_POST['descripcion']))   $errores['descripcion'] = "* Descripción obligatoria.";
            if (empty($_POST['precio']))        $errores['precio'] = "* Precio obligatorio.";
            if (empty($_POST['stock']))         $errores['stock'] = "* Stock obligatorio.";

            // Subida de nueva imagen (opcional)
            $nuevaImagen = $this->upLoadImg('imagen');

            if (empty($errores)) {

                // Si subió nueva imagen → borrar la anterior
                if ($nuevaImagen !== '') {
                    if ($producto->getImagen() !== '' && file_exists($producto->getImagen())) {
                        unlink($producto->getImagen());
                    }
                    $producto->setImagen($nuevaImagen);
                }

                $producto->setNombre($_POST['nombre']);
                $producto->setIdCategoria($_POST['id_categoria']);
                $producto->setMarca($_POST['marca']);
                $producto->setDescripcion($_POST['descripcion']);
                $producto->setPrecio($_POST['precio']);
                $producto->setStock($_POST['stock']);

                $producto->save();

                header("Location: index.php?controlador=ProductoAuto&accion=listar");
                exit;
            }
        }

        $this->view->show("admin/productoAutoEditarView.php", [
            'producto' => $producto,
            'categorias' => $listadoCategorias,
            'errores' => $errores
        ]);
    }

    // Método para borrar un item 
    public function borrar()
    {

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

    public function actualizar()
    {

        require 'models/ProductoAutoModel.php';
        $productos = new ProductoAutoModel();
        $listado = $productos->getAll();
        // Para depuración, muestra los datos recibidos
        foreach ($listado as $item) {
            $codigo = $item->getCodigo();
            $activo = isset($_REQUEST[$codigo]) ? 1 : 0;

            $item->setActivo($activo);
            $item->save();
        }



        header("Location: index.php?controlador=ProductoAuto&accion=listar");
        exit;
    }

    public function upLoadImg($inputName = 'imagen')
    {
        if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) {
            return '';
        }

        $carpeta = 'uploads/productos/';

        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0777, true);
        }

        $extension = pathinfo($_FILES[$inputName]['name'], PATHINFO_EXTENSION);
        $nombreArchivo = time() . '_' . uniqid() . '.' . $extension;

        $rutaFinal = $carpeta . $nombreArchivo;

        move_uploaded_file($_FILES[$inputName]['tmp_name'], $rutaFinal);

        return $rutaFinal;
    }
}
