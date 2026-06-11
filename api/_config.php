<?php
// Conexión PDO para los endpoints de /api, usando la configuración central.
$app = require __DIR__ . '/../config/config.php';

$db_host = $app['db']['host'];
$db_port = $app['db']['port'];
$db_name = $app['db']['name'];
$db_user = $app['db']['user'];
$db_pass = $app['db']['pass'];
$charset = 'utf8mb4';

$dsn = "mysql:host=$db_host;port=$db_port;dbname=$db_name;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'DB connection failed', 'msg' => $e->getMessage()]);
    exit;
}
