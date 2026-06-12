<?php
// Endpoint de login para la API. Es autónomo: usa el $pdo de _config.php
// (igual que el resto de endpoints) y comprueba la contraseña con bcrypt.
require_once __DIR__ . "/_config.php";
session_start();
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
$stmt->execute([$email]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if ($usuario && password_verify($password, $usuario['password'])) {
    $_SESSION['usr_app'] = [
        'usr_codigo' => $usuario['id_usuario'],
        'usr_email'  => $usuario['email'],
        'usr_rol'    => $usuario['rol'],
        'usr_nombre' => $usuario['nombre']   // se usa en el saludo del navbar
    ];

    echo json_encode(["ok" => true, "rol" => $usuario['rol']]);
} else {
    http_response_code(401);
    echo json_encode(["error" => "Credenciales incorrectas"]);
}
