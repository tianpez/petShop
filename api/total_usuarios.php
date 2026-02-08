<?php

require_once '_config.php';
require_once __DIR__ . '/../libs/Auth.php';

Auth::checkAdminApi();

try {
    $sql = "SELECT COUNT(*) AS total_usuarios FROM usuarios";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error en la base de datos', 'mensaje' => $e->getMessage()]);
}
?>
