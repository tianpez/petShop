<?php

class Authorization
{
    // Roles hierarchy (optional). Lower index => more privileges
    private static $roles = ['guest', 'user', 'empleado', 'admin'];

    // Devuelve el rol del usuario actual (guest si no hay sesión)
    public static function getUserRole(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            @session_start();
        }

        if (isset($_SESSION['usr_app']) && isset($_SESSION['usr_app']['usr_rol'])) {
            $raw = (string) $_SESSION['usr_app']['usr_rol'];
            // Normalizar roles existentes a la convención: admin, empleado, user, guest
            $lower = strtolower($raw);
            if ($lower === 'cliente' || $lower === 'user') return 'user';
            if ($lower === 'empleado' || $lower === 'employee' || $lower === 'staff') return 'empleado';
            if ($lower === 'admin' || $lower === 'administrator') return 'admin';
            // Si el valor ya coincide, devolverlo
            return $lower;
        }

        return 'guest';
    }

    // Comprueba si el usuario tiene alguno de los roles pasados
    public static function hasRole(array $allowedRoles): bool
    {
        $userRole = self::getUserRole();
        // Normalizar
        foreach ($allowedRoles as $r) {
            if (!is_string($r)) continue;
            if (trim($r) === $userRole) return true;
        }
        return false;
    }

    // Requiere que el usuario tenga alguno de los roles; si no, redirige o lanza 403
    public static function requireRole(array $allowedRoles)
    {
        if (self::hasRole($allowedRoles)) return true;

        // Si no tiene permisos, actuar según si hay usuario logueado o no
        if (self::getUserRole() === 'guest') {
            // No autenticado: redirigir a login si existe
            // Intentar localizar ruta de login: /index.php?controlador=App&accion=login
            $loginUrl = 'index.php?controlador=App&accion=login';
            if (!headers_sent()) {
                header('Location: ' . $loginUrl);
            }
            http_response_code(302);
            exit;
        } else {
            // Autenticado pero sin permisos: mostrar 403
            http_response_code(403);
            echo '<h1>403 - Acceso denegado</h1>';
            echo '<p>No tienes permisos para ver este recurso.</p>';
            exit;
        }
    }

    // Requiere que el usuario esté logueado (cualquier rol salvo guest)
    public static function requireLogin()
    {
        $role = self::getUserRole();
        if ($role === 'guest') {
            self::requireRole([]); // will redirect to login
        }
        return true;
    }

    // Utility para comparar jerarquía: comprueba si el usuario tiene al menos el rol mínimo
    public static function atLeast(string $minRole): bool
    {
        $userRole = self::getUserRole();
        $idxUser = array_search($userRole, self::$roles, true);
        $idxMin = array_search($minRole, self::$roles, true);
        if ($idxUser === false || $idxMin === false) return false;
        return $idxUser >= $idxMin;
    }
}
