<?php
/**
 * API ENDPOINT: CONTADOR DEL CARRITO
 * Devuelve cuántos artículos tiene el carrito del usuario logueado.
 * Es autónomo: usa el $pdo de _config.php.
 */
require_once __DIR__ . '/_config.php';
session_start();

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

// Verificar autenticación de usuario
if (!isset($_SESSION['usr_app'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Usuario no autenticado']);
    exit;
}

// Solo GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

try {
    $userId = $_SESSION['usr_app']['usr_codigo'];

    $stmt = $pdo->prepare("SELECT SUM(cantidad) AS total FROM carrito WHERE id_usuario = ?");
    $stmt->execute([$userId]);
    $fila = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'count'   => (int) ($fila['total'] ?? 0)
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error interno del servidor']);
}
