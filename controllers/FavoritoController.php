<?php
// Controlador para el modelo ProductoModel (puede haber más controladores en la aplicación)
// Un controlador no tiene porque estar asociado a un objeto del modelo
require_once "libs/Auth.php";
class FavoritoController
{
    // Atributo con el motor de plantillas del microframework
   protected $view;
    protected $auth;

    public function __construct()
    {
        $this->view = new View();
        $this->auth = new Auth();   // Instanciamos Auth
        // No requerimos admin globalmente — los favoritos son por usuario
    }
    // Método del controlador para listar los items almacenados
    public function listar()
    {
        // Mantener compatibilidad: listar todos (admin)
        require 'models/FavoritoModel.php';
        $favoritos = new FavoritoModel();
        $listadoFavo = $favoritos->getAll();
        $data['favoritos'] = $listadoFavo;
        $this->view->show("favoritoListarView.php", $data);
    }

    // Listar favoritos del usuario logueado
    public function listarFavoritos()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        if (!isset($_SESSION['usr_app'])) {
            header('Location: index.php?controlador=App&accion=login');
            exit;
        }

        require 'models/FavoritoModel.php';
        $favorito = new FavoritoModel();
        $userId = $_SESSION['usr_app']['usr_codigo'];
        $lista = $favorito->getByUser($userId);

        $this->view->show("user/favoritosListarView.php", ["favoritos" => $lista]);
    }


    public function AgregarFavorito()
    {
        require 'models/FavoritoModel.php';
        header('Content-Type: application/json');

        // Obtener user desde sesión (más seguro que confiar en cliente)
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        $userId = $_SESSION['usr_app']['usr_codigo'] ?? null;

        $data = json_decode(file_get_contents('php://input'), true);
        $id_producto = $data['id_producto'] ?? $_POST['id_producto'] ?? null;

        if (!$userId) {
            echo json_encode(['success' => false, 'message' => 'Debes iniciar sesión para añadir favoritos.']);
            return;
        }
        if (!$id_producto) {
            echo json_encode(['success' => false, 'message' => 'ID de producto no proporcionado.']);
            return;
        }

        $favorito = new FavoritoModel();

        // Comprobar duplicado
        if ($favorito->existeFavorito($userId, $id_producto)) {
            echo json_encode(['success' => false, 'message' => 'El producto ya está en tus favoritos.']);
            return;
        }

        $favorito->setIdUsuario($userId);
        $favorito->setIdProducto($id_producto);
        $favorito->setFecha(date('Y-m-d H:i:s'));

        try {
            $favorito->save();
            echo json_encode(['success' => true, 'message' => 'Favorito añadido']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error al guardar favorito.']);
        }
    }

public function gregarFavorito(){

        // Deprecated / placeholder — use AgregarFavorito which returns JSON and uses session user
        header('Content-Type: application/json');
        echo json_encode([
            "success" => false,
            "message" => "Use AgregarFavorito"
        ]);
    }
    
    public function eliminarFavorito()
    {
        // Eliminar favorito (puede venir por AJAX o por GET)
        require 'models/FavoritoModel.php';
        if (isset($_REQUEST['id_favorito'])) {
            $id_fav = $_REQUEST['id_favorito'];
            $favorito = new FavoritoModel();
            $favorito->setIdFavorito($id_fav);
            $favorito->delete();
            header("Location: index.php?controlador=Favorito&accion=listarFavoritos");
            exit;
        }

        // AJAX JSON delete endpoint
        $data = json_decode(file_get_contents('php://input'), true);
        if ($data && isset($data['id_favorito'])) {
            header('Content-Type: application/json');
            if (session_status() !== PHP_SESSION_ACTIVE) session_start();
            $userId = $_SESSION['usr_app']['usr_codigo'] ?? null;
            if (!$userId) {
                echo json_encode(['success' => false, 'message' => 'Debes iniciar sesión']);
                return;
            }
            $id_fav = $data['id_favorito'];
            $dbFav = new FavoritoModel();
            $ownerId = $dbFav->getOwnerByFavoritoId($id_fav);
            if (!$ownerId) {
                echo json_encode(['success' => false, 'message' => 'Favorito no encontrado']);
                return;
            }
            if ($ownerId != $userId) {
                echo json_encode(['success' => false, 'message' => 'No autorizado']);
                return;
            }

            $dbFav->setIdFavorito($id_fav);
            $dbFav->delete();
            echo json_encode(['success' => true, 'message' => 'Favorito eliminado']);
            return;
        }

        $this->view->show("errorView.php", array('error' => 'ID de favorito no proporcionado'));
    }

    public function borrar()
    {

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
