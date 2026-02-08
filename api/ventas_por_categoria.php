<?php

require_once '_config.php';
require_once __DIR__ . '/../libs/Auth.php';
Auth::checkAdminApi();

try {
    $sql = "SELECT COALESCE(cp.nombre, 'Sin categoría') AS categoria,
                   SUM(dp.cantidad * dp.precio_unitario) AS ventas
            FROM detalle_pedido dp
            JOIN productos p ON dp.id_producto = p.id_producto
            LEFT JOIN categorias_productos cp ON p.id_categoria = cp.id_categoria
            GROUP BY cp.id_categoria, cp.nombre
            ORDER BY ventas DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error en la base de datos', 'mensaje' => $e->getMessage()]);
}
?>
