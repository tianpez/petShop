<?php

class Auth
{
    public function __construct()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    /* ============================================================
       ¿Está autenticado?
    ============================================================ */
    public function isAuthenticated(): bool
    {
        return isset($_SESSION['usr_app']);
    }

    /* ============================================================
       Obtener datos del usuario
    ============================================================ */
    public function user(): ?array
    {
        return $_SESSION['usr_app'] ?? null;
    }

    /* ============================================================
       Obtener rol del usuario
    ============================================================ */
    public function role(): ?string
    {
        return $_SESSION['usr_app']['usr_rol'] ?? null;
    }

    /* ============================================================
       ¿Es admin?
    ============================================================ */
    public function isAdmin(): bool
    {
        return $this->role() === 'admin';
    }

    /* ============================================================
       ¿Es usuario normal?
    ============================================================ */
    public function isUser(): bool
    {
        return $this->role() === 'cliente';
    }

    /* ============================================================
       LOGIN: Guarda datos en sesión
    ============================================================ */
    public function login(array $usuario)
    {
        // Cambiamos el id de sesión al entrar para evitar el robo de sesión
        // (session fixation): el atacante ya no conoce el nuevo id.
        session_regenerate_id(true);

        $_SESSION['usr_app'] = [
            'usr_codigo' => $usuario['id'],
            'usr_email'  => $usuario['email'],
            'usr_rol'    => $usuario['rol'],
            'usr_name'   => $usuario['name'] ?? ''
        ];
    }

    /* ============================================================
       LOGOUT
    ============================================================ */
    public function logout()
    {
        $_SESSION = [];
        session_destroy();
    }

    /* ============================================================
       Proteger rutas web
    ============================================================ */
    public function requireLogin()
    {
        if (!$this->isAuthenticated()) {
            header("Location: index.php?controlador=App&accion=login");
            exit();
        }
    }

    public function requireAdmin()
    {
        if (!$this->isAdmin()) {
            header("Location: index.php?controlador=App&accion=login");
            exit();
        }
    }

    /* ============================================================
       Proteger rutas API (JSON)
    ============================================================ */
    public function requireAdminApi()
    {
        header('Content-Type: application/json');

        if (!$this->isAdmin()) {
            http_response_code(401);
            echo json_encode([
                'error'   => 'Acceso denegado',
                'mensaje' => 'Debes iniciar sesión como administrador para acceder a esta API.'
            ]);
            exit();
        }
    }

    /* ============================================================
       Igual que requireAdminApi pero estático, para usarlo
       directamente desde los endpoints de /api sin crear el objeto:
       Auth::checkAdminApi();
    ============================================================ */
    public static function checkAdminApi()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        header('Content-Type: application/json');

        $rol = $_SESSION['usr_app']['usr_rol'] ?? null;
        if ($rol !== 'admin') {
            http_response_code(401);
            echo json_encode([
                'error'   => 'Acceso denegado',
                'mensaje' => 'Debes iniciar sesión como administrador para acceder a esta API.'
            ]);
            exit();
        }
    }
}