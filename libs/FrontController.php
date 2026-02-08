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
        $ctrl = $_GET['controlador'] ?? $_POST['controlador'] ?? 'App';
        $ctrl = trim(filter_var($ctrl, FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        return $ctrl . 'Controller';
    }

    private static function getActionName(): string
    {
        $action = $_GET['accion'] ?? $_POST['accion'] ?? 'home';
        return trim(filter_var($action, FILTER_SANITIZE_FULL_SPECIAL_CHARS));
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
