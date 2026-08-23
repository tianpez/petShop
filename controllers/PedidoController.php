<?php

require_once "libs/Auth.php";

class PedidoController
{
    protected $view;
    protected $auth;

    // Clave de Stripe y URL base: se cargan desde la configuración central
    // (config/config.php → variables de entorno o config/local.php).
    private $stripeSecretKey;
    private $baseUrl;

    public function __construct()
    {
        $this->view = new View();
        $this->auth = new Auth();

        $config = Config::singleton();
        $this->stripeSecretKey = $config->get('stripeSecretKey');
        $this->baseUrl = $config->get('appBaseUrl');

        // Cualquier usuario logueado puede acceder (checkout, pagoExito, pagoCancelado)
        if (!isset($_SESSION['usr_app'])) {
            header('Location: index.php?controlador=App&accion=login');
            exit;
        }
    }

    // ===== MÉTODOS DE ADMIN =====

    public function listarAdmin()
    {
        $this->auth->requireAdmin();
        require_once "models/PedidoModel.php";
        $pedido = new PedidoModel();
        $data["lstPedidos"] = $pedido->getAll();
        $this->view->show("admin/pedidoListarView.php", $data);
    }

    public function listarPedidosAdmin()
    {
        $this->listarAdmin();
    }

    public function listarPedidosUsuario()
    {
        $this->auth->requireLogin();
        require_once "models/PedidoModel.php";

        $pedidoModel = new PedidoModel();
        $userId = $_SESSION['usr_app']['usr_codigo'];

        $data["lstPedidos"] = $pedidoModel->getbyUsuario($userId);
        $this->view->show("user/pedidoListarView.php", $data);
    }

    public function nuevo()
    {
        $this->auth->requireAdmin();
        require "models/PedidoModel.php";
        $pedidos = new PedidoModel();
        $errores = [];

        try {
            if (isset($_REQUEST["submit"])) {
                if (empty(trim($_REQUEST["id_usuario"] ?? ''))) $errores["id_usuario"] = "* Usuario obligatorio.";
                if (empty(trim($_REQUEST["total"]      ?? ''))) $errores["total"]      = "* Total obligatorio.";
                if (empty(trim($_REQUEST["estado"]     ?? ''))) $errores["estado"]     = "* Estado obligatorio.";
                if (empty(trim($_REQUEST["fecha"]      ?? ''))) $errores["fecha"]      = "* Fecha obligatoria.";

                if (empty($errores)) {
                    $pedidos->setIdUsuario($_REQUEST["id_usuario"]);
                    $pedidos->setTotal($_REQUEST["total"]);
                    $pedidos->setEstado($_REQUEST["estado"]);
                    $pedidos->setFecha($_REQUEST["fecha"]);
                    $pedidos->save();
                    header("Location: index.php?controlador=Pedido&accion=listarPedidosAdmin");
                    exit();
                }
            }
            $this->view->show("admin/pedidoNuevoView.php", ["errores" => $errores]);
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    public function editar()
    {
        $this->auth->requireAdmin();
        require_once "models/PedidoModel.php";
        $pedidos    = new PedidoModel();
        $pedidoItem = $pedidos->getById($_REQUEST["id_pedido"]);
        $errores    = [];

        if (isset($_REQUEST["submit"])) {
            if (empty(trim($_REQUEST["id_usuario"] ?? ''))) $errores["id_usuario"] = "* Usuario obligatorio.";
            if (empty(trim($_REQUEST["total"]      ?? ''))) $errores["total"]      = "* Total obligatorio.";
            if (empty(trim($_REQUEST["estado"]     ?? ''))) $errores["estado"]     = "* Estado obligatorio.";
            if (empty(trim($_REQUEST["fecha"]      ?? ''))) $errores["fecha"]      = "* Fecha obligatoria.";

            if (empty($errores)) {
                $pedidoItem->setIdUsuario($_REQUEST["id_usuario"]);
                $pedidoItem->setTotal($_REQUEST["total"]);
                $pedidoItem->setEstado($_REQUEST["estado"]);
                $pedidoItem->setFecha($_REQUEST["fecha"]);
                $pedidoItem->save();
                header("Location: index.php?controlador=Pedido&accion=listarPedidosAdmin");
                exit();
            }
        }

        $this->view->show("admin/pedidoEditarView.php", ["pedido" => $pedidoItem, "errores" => $errores]);
    }

    public function borrar()
    {
        $this->auth->requireAdmin();
        require_once "models/PedidoModel.php";
        $pedido     = new PedidoModel();
        $pedidoItem = $pedido->getById($_REQUEST["id_pedido"]);

        if ($pedidoItem == null) {
            $this->view->show("errorView.php", ["error" => "No existe el pedido solicitado."]);
            return;
        }

        $pedidoItem->delete();
        header("Location: index.php?controlador=Pedido&accion=listarPedidosAdmin");
        exit();
    }

    public function pedidoDetalle()
    {
        $this->auth->requireLogin();
        require_once "models/PedidoModel.php";
        require_once "models/ProductoAutoModel.php";

        $pedidoModel = new PedidoModel();
        $idPedido = $_GET['id_pedido'] ?? $_POST['id_pedido'] ?? null;
        $pedidoItem = $pedidoModel->getById($idPedido);

        if ($pedidoItem == null) {
            $this->view->show("errorView.php", ["error" => "No existe el pedido solicitado."]);
            return;
        }

        if (!$this->auth->isAdmin() && (int) $pedidoItem->getIdUsuario() !== (int) ($_SESSION['usr_app']['usr_codigo'] ?? 0)) {
            header('Location: index.php?controlador=App&accion=homeUser');
            exit;
        }

        $detalle = $pedidoModel->getDetalleByPedido($pedidoItem->getId());
        $productos = [];
        $productoModel = new ProductoAutoModel();
        foreach ($productoModel->getAll() as $producto) {
            $productos[$producto->getCodigo()] = $producto;
        }

        $this->view->show("admin/pedidoDetalleView.php", [
            "pedido" => $pedidoItem,
            "pedidoItem" => $pedidoItem,
            "detalle" => $detalle,
            "productos" => $productos
        ]);
    }

    public function cambiarEstado()
    {
        $this->auth->requireAdmin();

        $idPedido = $_GET['id_pedido'] ?? null;
        $nuevoEstado = strtolower(trim((string) ($_GET['nuevo_estado'] ?? '')));

        if (!$idPedido) {
            header('Location: index.php?controlador=Pedido&accion=listarPedidosAdmin');
            exit;
        }

        $pedidoModel = new PedidoModel();
        $pedido = $pedidoModel->getById($idPedido);

        if (!$pedido) {
            $this->view->show("errorView.php", ["error" => "No existe el pedido solicitado."]);
            return;
        }

        $transiciones = [
            'pendiente' => ['pagado', 'enviado', 'cancelado'],
            'pagado' => ['enviado', 'cancelado'],
            'enviado' => ['cancelado'],
            'cancelado' => []
        ];

        $estadoActual = strtolower((string) $pedido->getEstado());
        if (!isset($transiciones[$estadoActual]) || !in_array($nuevoEstado, $transiciones[$estadoActual], true)) {
            $_SESSION['error'] = 'No es posible cambiar el estado del pedido a la opción seleccionada.';
            header('Location: index.php?controlador=Pedido&accion=pedidoDetalle&id_pedido=' . $idPedido);
            exit;
        }

        $pedido->setEstado($nuevoEstado);
        $pedido->save();

        header('Location: index.php?controlador=Pedido&accion=pedidoDetalle&id_pedido=' . $idPedido);
        exit;
    }

    // ===== MÉTODOS DE STRIPE =====

    public function checkout()
    {
        require_once 'models/CarritoModel.php';
        require_once __DIR__ . '/../vendor/autoload.php';

        $userId       = $_SESSION['usr_app']['usr_codigo'];
        $carritoModel = new CarritoModel();
        $items        = $carritoModel->getCarritoItems($userId);

        if (empty($items)) {
            header('Location: index.php?controlador=Carrito&accion=listar');
            exit;
        }

        \Stripe\Stripe::setApiKey($this->stripeSecretKey);

        $lineItems = [];
        foreach ($items as $item) {
            $lineItems[] = [
                'price_data' => [
                    'currency'     => 'eur',
                    'product_data' => ['name' => $item['nombre']],
                    'unit_amount'  => (int)($item['precio'] * 100),
                ],
                'quantity' => $item['cantidad'],
            ];
        }

        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items'           => $lineItems,
            'mode'                 => 'payment',
            'success_url'          => $this->baseUrl . '/index.php?controlador=Pedido&accion=pagoExito&session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'           => $this->baseUrl . '/index.php?controlador=Pedido&accion=pagoCancelado',
        ]);

        header('Location: ' . $session->url);
        exit;
    }

    public function pagoExito()
    {
        require_once 'models/CarritoModel.php';
        require_once 'models/PedidoModel.php';
        require_once __DIR__ . '/../vendor/autoload.php';

        $sessionId = $_GET['session_id'] ?? null;

        if (!$sessionId) {
            header('Location: index.php?controlador=Carrito&accion=listar');
            exit;
        }

        \Stripe\Stripe::setApiKey($this->stripeSecretKey);
        $stripeSession = \Stripe\Checkout\Session::retrieve($sessionId);

        if ($stripeSession->payment_status !== 'paid') {
            $_SESSION['error'] = 'El pago no se completó correctamente.';
            header('Location: index.php?controlador=Carrito&accion=listar');
            exit;
        }

        $userId       = $_SESSION['usr_app']['usr_codigo'];
        $carritoModel = new CarritoModel();
        $pedidoModel  = new PedidoModel();

        $items    = $carritoModel->getCarritoItems($userId);
        $total    = $carritoModel->getCarritoTotal($userId);
        $pedidoId = $pedidoModel->crearPedido($userId, $total);

        foreach ($items as $item) {
            // Los servicios no se guardan en pedido_detalle ni descuentan stock
            if ($item['tipo'] === 'servicio') {
                continue;
            }
            $pedidoModel->agregarDetalle($pedidoId, $item['id_producto'], $item['cantidad'], $item['precio']);
            $pedidoModel->descontarStock($item['id_producto'], $item['cantidad']);
        }

        $carritoModel->clearCart($userId);

        $data['pedido_id'] = $pedidoId;
        $data['total']     = $total;
        $this->view->show('user/pagoExitoView.php', $data);
    }

    public function pagoCancelado()
    {
        $this->view->show('user/pagoCanceladoView.php', []);
    }
}
