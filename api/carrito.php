<?php
/**
 * API ENDPOINT: GESTIÓN DEL CARRITO DE COMPRAS
 */

// Verificar autenticación de usuario
if (!isset($_SESSION['usr_app'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Usuario no autenticado']);
    exit;
}

$userId = $_SESSION['usr_app']['usr_codigo'];

require_once '../models/CarritoModel.php';
$carritoModel = new CarritoModel();

// Headers de seguridad
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// Solo GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

try {
    $count = $carritoModel->getCartCount($userId);

    echo json_encode([
        'success' => true,
        'count' => $count
    ]);

} catch (Exception $e) {
    error_log('Error en API carrito: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error interno del servidor']);
}
?>