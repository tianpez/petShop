<?php

require_once '_config.php';
require_once __DIR__ . '/../libs/Auth.php';

Auth::checkAdminApi();

try {
    // Consulta preparada
    $sql = "SELECT estado, COUNT(*) AS cantidad FROM pedidos GROUP BY estado";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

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
