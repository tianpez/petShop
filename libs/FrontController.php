<?php

class FrontController
{
    public static function main()
    {
        // CARGA BASE DEL FRAMEWORK
        require_once 'libs/Config.php';
        require_once 'libs/SPDO.php';
        require_once 'libs/View.php';
        require_once 'setup.php';

        // Cargar sistema de autorización y helpers globales
        if (file_exists(__DIR__ . '/Authorization.php')) {
            require_once __DIR__ . '/Authorization.php';
        }

        // Obtener instancia de configuración
        $config = Config::singleton();

        // ==========================================================
        // 1. OBTENER CONTROLADOR Y ACCIÓN
        // ==========================================================
        $controllerName = self::getControllerName();
        $actionName     = self::getActionName();

        // ==========================================================
        // 2. RESOLVER RUTA DEL CONTROLADOR
        // ==========================================================
        $controllerPath = $config->get('controllersFolder') . $controllerName . '.php';

        if (!file_exists($controllerPath)) {
            self::error404("El controlador <b>$controllerName</b> no existe.");
        }

        require_once $controllerPath;

        // ==========================================================
        // 3. VALIDAR CONTROLADOR Y ACCIÓN
        // ==========================================================
        if (!class_exists($controllerName)) {
            self::error404("La clase controladora <b>$controllerName</b> no fue encontrada.");
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $actionName)) {
            self::error404("La acción <b>$actionName</b> no existe en <b>$controllerName</b>.");
        }

        // ==========================================================
        // 4. EJECUTAR
        // ==========================================================
        return $controller->$actionName();
    }

    // ==============================================================

    private static function getControllerName(): string
    {
        // Tomar el parámetro bruto y limitarlo a caracteres seguros
        $raw = $_GET['controlador'] ?? $_POST['controlador'] ?? 'App';
        $raw = trim((string)$raw);

        // Permitir solo letras, números y guión bajo. Eliminar cualquier otro carácter
        // para evitar paths con ../ u otros vectores de inclusión.
        $safe = preg_replace('/[^a-zA-Z0-9_]/', '', $raw);
        if ($safe === '') {
            $safe = 'App';
        }

        // Normalizar la primera letra en mayúscula para coincidir con la convención de clase
        $safe = ucfirst($safe);

        return $safe . 'Controller';
    }

    private static function getActionName(): string
    {
        // Tomar el parámetro bruto y limitarlo a caracteres seguros
        $raw = $_GET['accion'] ?? $_POST['accion'] ?? 'home';
        $raw = trim((string)$raw);

        // Permitir solo letters, numbers y guión bajo. Evitar caracteres especiales.
        $safe = preg_replace('/[^a-zA-Z0-9_]/', '', $raw);
        if ($safe === '') {
            $safe = 'home';
        }

        return $safe;
    }

    private static function error404(string $msg)
    {
        http_response_code(404);
        echo "<h1>Error 404</h1>";
        echo "<p>$msg</p>";
        exit;
    }
}

?>
