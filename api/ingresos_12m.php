<?php



require_once '_config.php';
require_once __DIR__ . '/../libs/Auth.php';
//// Obtener ingresos mensuales de los últimos 12 meses
// Respuesta: [{ "year_month": "2023-07", "ingresos": 12345.67 },
// se detectaron errores en la consulta o conexión a la base de datos
// por ello se intenta capturar la excepción y devolver un mensaje de error en formato JSON.
// La clave "year_month" representa el año y mes en formato "YYYY-MM"
// la clave $sql contiene la consulta SQL que agrupa los ingresos por mes en formato comentado
// y la suma total de los ingresos en ese mes.

    Auth::checkAdminApi();

try {

    $sql = "
        SELECT 
            DATE_FORMAT(fecha_pedido, '%Y-%m') AS `year_month`,
            SUM(total) AS ingresos
        FROM pedidos
        WHERE fecha_pedido >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
        GROUP BY `year_month`
        ORDER BY `year_month`
    ";

    $stmt = $pdo->query($sql);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($data, JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {

    echo json_encode([
        "error" => true,
        "message" => $e->getMessage()
    ]);
}
