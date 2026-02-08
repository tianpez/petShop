<?php

require_once '_config.php';
require_once __DIR__ . '/../libs/Auth.php';
Auth::checkAdminApi();

try {
    $sql = "SELECT DATE(fecha_registro) AS dia, COUNT(*) AS nuevos
            FROM usuarios
            WHERE fecha_registro >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            GROUP BY DATE(fecha_registro)
            ORDER BY dia";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error en la base de datos', 'mensaje' => $e->getMessage()]);
}
?>
