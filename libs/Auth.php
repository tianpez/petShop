<?php
class Auth
{
    // Para páginas web (admin panel)
    public static function checkAdmin()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();

        if (!isset($_SESSION['usr_app']) || $_SESSION['usr_app']['usr_rol'] !== 'admin') {
            header("Location: index.php?controlador=App&accion=login");
            exit();
        }
    }

    // Para APIs (devuelve JSON)
    public static function checkAdminApi()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        header('Content-Type: application/json');

        if (!isset($_SESSION['usr_app']) || $_SESSION['usr_app']['usr_rol'] !== 'admin') {
            http_response_code(401); // No autorizado
            echo json_encode([
                'error' => 'Acceso denegado',
                'mensaje' => 'Debes iniciar sesión como administrador para acceder a esta API.'
            ]);
            exit();
        }
    }
}
?>
