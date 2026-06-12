<?php

require_once '_config.php';
require_once __DIR__ . '/../libs/Auth.php';
Auth::checkAdminApi();
try {
//     // Umbral mínimo de stock (por defecto 10)
//     Si no se indica nada → el umbral será 10

//     Si se indica → el umbral será el valor enviado
//     Llamada con parámetro
// api_stock_bajo.php?t=5
    
    // Umbral mínimo de stock: por defecto 10, o el que llegue por ?t=
    $threshold = isset($_GET['t']) ? (int) $_GET['t'] : 10;

    $sql = "
        SELECT
            id_producto,
            nombre,
            marca,
            identificador,
            stock
        FROM productos
        WHERE stock <= :threshold
        ORDER BY stock ASC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':threshold', $threshold, PDO::PARAM_INT);
    $stmt->execute();

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Error al obtener productos con bajo stock',
        'detalle' => $e->getMessage()
    ]);
}
