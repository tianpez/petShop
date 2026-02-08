<?php

class Autentificacion
{
    public function autenticar()
    {
        // Iniciar sesión solo si no está iniciada
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Comprobar si existe la variable de sesión
        if (!isset($_SESSION['usr_app'])) {
            // No autenticado → retorno falso
            return false;
        }

        // Retornar datos del usuario autenticado
        return $_SESSION['usr_app'];
    }
}
