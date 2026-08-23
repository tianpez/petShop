<?php

require_once '_config.php';
require_once __DIR__ . '/../libs/Auth.php';

Auth::checkAdminApi();
///?realizar consulta que obtiene a partid del id_servicio el nombre del servicio de la tabla servicios
// "
//         SELECT 
//             rs.id_servicio,
//             s.nombre AS nombre_servicio,
//             rs.estado,
//             COUNT(*) AS cantidad
//         FROM reservas_servicios rs
//         JOIN servicios s ON rs.id_servicio = s.id_servicio
//         WHERE rs.fecha_reserva 
//             BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 30 DAY)
//         GROUP BY rs.id_servicio, s.nombre, rs.estado
//         ORDER BY rs.estado
//     ";


try {
    $sql = "
        SELECT 
            rs.id_servicio, rs.fecha_inicio,
            s.nombre AS nombre_servicio,
            rs.estado,
            COUNT(*) AS cantidad
        FROM reservas_servicios rs
        JOIN servicios s ON rs.id_servicio = s.id_servicio
        WHERE rs.fecha_inicio
            BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 30 DAY)
        GROUP BY rs.id_servicio, s.nombre, rs.estado, rs.fecha_inicio
        ORDER BY rs.fecha_inicio
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Error al obtener estadísticas de reservas',
        'detalle' => $e->getMessage(),
        'sql' => $sql
    ]);
}
