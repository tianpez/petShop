<?php
// Controlador para el modelo ProductoModel (puede haber más controladores en la aplicación)
// Un controlador no tiene porque estar asociado a un objeto del modelo
require_once "libs/Auth.php";
class FavoritoController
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
        require 'models/FavoritoModel.php';


        //Creamos una instancia de nuestro "modelo"
        $favoritos = new FavoritoModel();

        //Le pedimos al modelo todos los items
        $listadoFavo = $favoritos->getAll();
        $data['favoritos'] = $listadoFavo;

        $this->view->show("favoritoListarView.php", $data);
    }


    public function AgregarFavorito()
    {
        require 'models/FavoritoModel.php';
        header('Content-Type: application/json');
        $favorito = new FavoritoModel();


        $_REQUEST['id_producto'] = $jsonData['id_producto'];
        $_REQUEST['id_usuario'] = $jsonData['id_usuario'];

        //Comprobar que favorito no existe ya para el usuario y producto
        if ($favorito->existeFavorito($_REQUEST['id_usuario'], $_REQUEST['id_producto'])) {
            $this->view->show("errorView.php", array('error' => 'El producto ya está en favoritos'));
            return;
        }

        if (isset($_REQUEST['id_producto']) && isset($_REQUEST['id_usuario'])) {
            $favorito->setIdProducto($_REQUEST['id_producto']);
            $favorito->setIdUsuario($_REQUEST['id_usuario']);

            $favorito->save();

            // header("Location: index.php?controlador=Favorito&accion=listar");
            exit;
        } else {
            $this->view->show("errorView.php", array('error' => 'Datos incompletos'));
        }
    }

public function gregarFavorito(){

        header('Content-Type: application/json');

        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data) {
            echo json_encode([
                "success" => false,
                "message" => "JSON inválido"
            ]);
            return;
        }

        $id_producto = $data["id_producto"] ?? null;
        $id_usuario = $data["id_usuario"] ?? null;

        if (!$id_producto || !$id_usuario) {
            echo json_encode([
                "success" => false,
                "message" => "Faltan datos"
            ]);
            return;
        }

        // AQUÍ GUARDAS EN BD...
        echo json_encode([
            "success" => true,
            "message" => "Favorito agregado"
        ]);
    }
    
    public function eliminarFavorito()
    {

        require 'models/FavoritoModel.php';
        $favorito = new FavoritoModel();
        if (isset($_REQUEST['id_favorito'])) {
            $favorito->setIdFavorito($_REQUEST['id_favorito']);
            $favorito->delete();
            header("Location: index.php?controlador=Favoritos&accion=listar");
            exit;
        } else {
            $this->view->show("errorView.php", array('error' => 'ID de favorito no proporcionado'));
        }
        // Lógica para eliminar un favorito de la base de datos
    }

    public function borrar()
    {
        // Comprobamos si el usuario está autenticado
        // include_once('views/common/autentificacion.php');

        //Incluye el modelo que corresponde
        require_once 'models/CategoriaModel.php';

        //Creamos una instancia de nuestro "modelo"
        $categorias = new CategoriaModel();

        // Recupera el item con el código recibido por GET o por POST
        $categoriaItem = $categorias->getById($_REQUEST['id_categoria']);
        if ($categoriaItem == null) {
            $this->view->show("errorView.php", array('error' => 'No existe codigo'));
        } else {
            // Si existe lo elimina de la base de datos y vuelve al inicio de la aplicación
            $categoriaItem->delete();
            header("Location: index.php?controlador=Categoria&accion=listar");
            exit;
        }
    }
}
