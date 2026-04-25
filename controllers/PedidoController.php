<?php

require_once "libs/Auth.php";

class PedidoController
{
    protected $view;

    // Pon aquí tus claves de Stripe (dashboard.stripe.com → Developers → API keys)
    private $stripeSecretKey = 'sk_test_51TQ2T13sh71hwsnoucWPK00LOWtKFtZWJpkxJ29MJN2MypAdpgeRGj7zpuNHbY9hePZ0R1wy9UdMxauMTIAdpK6q00dicO0Nnj';

    // URL base de tu app local
    private $baseUrl = 'http://localhost/petShop';

    function __construct()
    {
        $this->view = new View();

        if (!isset($_SESSION['usr_app'])) {
            header('Location: index.php?controlador=App&accion=login');
            exit;
        }
    }

    // ---------------------
    // PASO 1: Crear sesión en Stripe y redirigir
    // ---------------------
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

        // Construir la lista de productos para Stripe
        $lineItems = [];
        foreach ($items as $item) {
            $lineItems[] = [
                'price_data' => [
                    'currency'     => 'eur',
                    'product_data' => [
                        'name' => $item['nombre'],
                    ],
                    'unit_amount' => (int)($item['precio'] * 100), // Stripe usa céntimos
                ],
                'quantity' => $item['cantidad'],
            ];
        }

        // Crear la sesión de pago en Stripe
        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items'           => $lineItems,
            'mode'                 => 'payment',
            'success_url'          => $this->baseUrl . '/index.php?controlador=Pedido&accion=pagoExito&session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'           => $this->baseUrl . '/index.php?controlador=Pedido&accion=pagoCancelado',
        ]);

        // Redirigir al usuario a la página de Stripe
        header('Location: ' . $session->url);
        exit;
    }

    // ---------------------
    // PASO 2: Stripe redirige aquí si el pago fue bien
    // ---------------------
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

        // Verificar con Stripe que el pago realmente se completó
        $stripeSession = \Stripe\Checkout\Session::retrieve($sessionId);

        if ($stripeSession->payment_status !== 'paid') {
            $_SESSION['error'] = 'El pago no se completó correctamente.';
            header('Location: index.php?controlador=Carrito&accion=listar');
            exit;
        }

        $userId       = $_SESSION['usr_app']['usr_codigo'];
        $carritoModel = new CarritoModel();
        $pedidoModel  = new PedidoModel();

        $items = $carritoModel->getCarritoItems($userId);
        $total = $carritoModel->getCarritoTotal($userId);

        // Guardar el pedido en la base de datos
        $pedidoId = $pedidoModel->crearPedido($userId, $total);

        foreach ($items as $item) {
            $pedidoModel->agregarDetalle($pedidoId, $item['id_producto'], $item['cantidad'], $item['precio']);
            $pedidoModel->descontarStock($item['id_producto'], $item['cantidad']);
        }

        // Vaciar el carrito
        $carritoModel->clearCart($userId);

        $data['pedido_id'] = $pedidoId;
        $data['total']     = $total;
        $this->view->show('user/pagoExitoView.php', $data);
    }

    // ---------------------
    // PASO 3 (alternativo): Stripe redirige aquí si el usuario cancela
    // ---------------------
    public function pagoCancelado()
    {
        $this->view->show('user/pagoCanceladoView.php', []);
    }
}
?>
