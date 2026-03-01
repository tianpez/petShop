<?php

require_once '_config.php';
require_once __DIR__ . '/../libs/Auth.php';
Auth::checkAdminApi();

try {
    $sql = "SELECT p.id_producto, p.nombre, p.marca, SUM(dp.cantidad) AS total_vendido
            FROM pedido_detalle dp
            JOIN productos p ON dp.id_producto = p.id_producto
            GROUP BY p.id_producto, p.nombre, p.marca
            ORDER BY total_vendido DESC
            LIMIT 10";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error en la base de datos', 'mensaje' => $e->getMessage()]);
}
?>
