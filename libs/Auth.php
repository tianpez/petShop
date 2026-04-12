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
        return $this->role() === 'user';
    }

    /* ============================================================
       LOGIN: Guarda datos en sesión
    ============================================================ */
    public function login(array $usuario)
    {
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
}