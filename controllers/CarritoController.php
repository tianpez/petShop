<?php
require_once "libs/Auth.php";

class CarritoController
{
    protected $view;

    function __construct()
    {
        $this->view = new View();
        // Verificar que el usuario esté logueado
        if (!isset($_SESSION['usr_app'])) {
            //mensaje debe estar logeado para acceder al carrito con alerta
        
            header('Location: index.php?controlador=App&accion=login');
            exit;
        }
    }

    // ---------------------
    // LISTAR CARRITO
    // ---------------------
    public function listar()
    {
        require_once "models/CarritoModel.php";

        $carritoModel = new CarritoModel();
        $userId = $_SESSION['usr_app']['usr_codigo'];

        $items = $carritoModel->getCarritoItems($userId);
        $total = $carritoModel->getCarritoTotal($userId);

        $data["items"] = $items;
        $data["total"] = $total;

        $this->view->show("user/carritoListarView.php", $data);
    }

    // ---------------------
    // AGREGAR PRODUCTO
    // ---------------------
    public function agregar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('HTTP/1.1 405 Method Not Allowed');
            //si np hay usuario mensaje debe estar logeado para agregar al carrito
            exit;
        }

        $userId = $_SESSION['usr_app']['usr_codigo'];
        $productId = $_POST['id_producto'] ?? null;
        $quantity = $_POST['cantidad'] ?? 1;

        if (!$productId || !is_numeric($productId) || !is_numeric($quantity) || $quantity < 1) {
            $_SESSION['error'] = 'Datos inválidos para agregar al carrito';
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }

        require_once "models/CarritoModel.php";
        $carritoModel = new CarritoModel();

        // Verificar stock
        if (!$carritoModel->checkStock($productId, $quantity)) {
            $_SESSION['error'] = 'Stock insuficiente';
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }

        if ($carritoModel->addToCart($userId, $productId, $quantity)) {
            $_SESSION['carrito_toast'] = 'Producto agregado al carrito';
        } else {
            $_SESSION['error'] = 'Error al agregar al carrito';
        }

        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    // ---------------------
    // AGREGAR SERVICIO
    // ---------------------
    public function agregarServicio()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('HTTP/1.1 405 Method Not Allowed');
            exit;
        }

        $userId = $_SESSION['usr_app']['usr_codigo'];
        $servicioId = $_POST['id_servicio'] ?? null;
        $quantity = $_POST['cantidad'] ?? 1;

        if (!$servicioId || !is_numeric($servicioId) || !is_numeric($quantity) || $quantity < 1) {
            $_SESSION['error'] = 'Datos inválidos para agregar el servicio';
            header('Location: ' . $_SERVER['HTTP_REFERER']);
            exit;
        }

        require_once "models/CarritoModel.php";
        $carritoModel = new CarritoModel();

        // Los servicios no tienen stock, asi que no hace falta comprobarlo
        if ($carritoModel->addServicioToCart($userId, $servicioId, $quantity)) {
            $_SESSION['carrito_toast'] = 'Servicio agregado al carrito';
        } else {
            $_SESSION['error'] = 'Error al agregar al carrito';
        }

        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }

    // ---------------------
    // QUITAR SERVICIO
    // ---------------------
    public function quitarServicio()
    {
        $userId = $_SESSION['usr_app']['usr_codigo'];
        $servicioId = $_GET['id_servicio'] ?? null;

        if (!$servicioId || !is_numeric($servicioId)) {
            $_SESSION['error'] = 'Servicio inválido';
            header('Location: index.php?controlador=Carrito&accion=listar');
            exit;
        }

        require_once "models/CarritoModel.php";
        $carritoModel = new CarritoModel();

        if ($carritoModel->removeServicioFromCart($userId, $servicioId)) {
            $_SESSION['success'] = 'Servicio eliminado del carrito';
        } else {
            $_SESSION['error'] = 'Error al eliminar del carrito';
        }

        header('Location: index.php?controlador=Carrito&accion=listar');
        exit;
    }

    // ---------------------
    // QUITAR PRODUCTO
    // ---------------------
    public function quitar()
    {
        $userId = $_SESSION['usr_app']['usr_codigo'];
        $productId = $_GET['id_producto'] ?? null;

        if (!$productId || !is_numeric($productId)) {
            $_SESSION['error'] = 'Producto inválido';
            header('Location: index.php?controlador=Carrito&accion=listar');
            exit;
        }

        require_once "models/CarritoModel.php";
        $carritoModel = new CarritoModel();

        if ($carritoModel->removeFromCart($userId, $productId)) {
            $_SESSION['success'] = 'Producto removido del carrito';
        } else {
            $_SESSION['error'] = 'Error al eliminar del carrito';
        }

        header('Location: index.php?controlador=Carrito&accion=listar');
        exit;
    }

    // ---------------------
    // ACTUALIZAR CANTIDAD
    // ---------------------
    public function actualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('HTTP/1.1 405 Method Not Allowed');
            exit;
        }

        $userId = $_SESSION['usr_app']['usr_codigo'];
        $productId = $_POST['id_producto'] ?? null;
        $quantity = $_POST['cantidad'] ?? null;

        if (!$productId || !is_numeric($productId) || !is_numeric($quantity)) {
            $_SESSION['error'] = 'Datos inválidos';
            header('Location: index.php?controlador=Carrito&accion=listar');
            exit;
        }

        require_once "models/CarritoModel.php";
        $carritoModel = new CarritoModel();

        // Verificar stock
        if (!$carritoModel->checkStock($productId, $quantity)) {
            $_SESSION['error'] = 'Stock insuficiente para la cantidad solicitada';
            header('Location: index.php?controlador=Carrito&accion=listar');
            exit;
        }

        if ($carritoModel->updateQuantity($userId, $productId, $quantity)) {
            $_SESSION['success'] = 'Cantidad actualizada';
        } else {
            $_SESSION['error'] = 'Error al actualizar cantidad';
        }

        header('Location: index.php?controlador=Carrito&accion=listar');
        exit;
    }

    // ---------------------
    // VACIAR CARRITO
    // ---------------------
    public function vaciar()
    {
        $userId = $_SESSION['usr_app']['usr_codigo'];

        require_once "models/CarritoModel.php";
        $carritoModel = new CarritoModel();

        if ($carritoModel->clearCart($userId)) {
            $_SESSION['success'] = 'Carrito vaciado';
        } else {
            $_SESSION['error'] = 'Error al vaciar carrito';
        }

        header('Location: index.php?controlador=Carrito&accion=listar');
        exit;
    }
}