<?php

require_once '_config.php';
require_once __DIR__ . '/../libs/Auth.php';



///GET PEDIDOS 
//obtenemos los pedidos de la base de datos y los devolvemos en formato JSON
// ============================================================================
///GET PEDIDOS con id_pedido getPedidos.php?id_pedido=1 o con id_usuario getPedidos.php?id_usuario=1
//ejemplo getPedidos.php?id_pedido=1 devuelve el pedido con id_pedido 1
// ============================================================================
Auth::checkAdminApi();

try {
    $id_pedido = $_GET['id_pedido'] ?? null;
    $id_usuario = $_GET['id_usuario'] ?? null;

    if ($id_pedido) {
        // Consulta preparada para un pedido específico
        $sql = "SELECT * FROM pedidos WHERE id_pedido = :id_pedido";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id_pedido', $id_pedido, PDO::PARAM_INT);
        $stmt->execute();
    } elseif ($id_usuario) {
        // Consulta preparada para pedidos de un usuario específico
        $sql = "SELECT * FROM pedidos WHERE id_usuario = :id_usuario ORDER BY fecha_pedido DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $stmt->execute();
    } else {
        // Consulta preparada para todos los pedidos
        $sql = "SELECT *  FROM pedidos order by fecha_pedido desc";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
    }

    // Obtener resultados en formato asociativo
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($result);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Error en la base de datos',
        'mensaje' => $e->getMessage()
    ]);
}
?>
