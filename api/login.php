<?php

require_once __DIR__ . "/_config.php";
require_once __DIR__ . "/../libs/SPDO.php";
require_once __DIR__ . "/../models/UsuarioModel.php";
session_start();
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

$model = new UsuarioModel();
$usuario = $model->getByLogin($email);

if ($usuario && $model->autenticar($email, $password)) {
    $_SESSION['usr_app'] = [
        'usr_codigo' => $usuario->getIdUsuario(),
        'usr_email'  => $usuario->getEmail(),
        'usr_rol'    => $usuario->getRol(),
        'usr_nombre' => $usuario->getNombre()   // se usa en el saludo del navbar
    ];

    echo json_encode(["ok" => true, "rol" => $usuario->getRol()]);
} else {
    http_response_code(401);
    echo json_encode(["error" => "Credenciales incorrectas"]);
}
