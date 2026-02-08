<?php

class View {

    public function __construct() {}

    public function show($name, $vars = array()) {

        // Obtener configuración
        $config = Config::singleton();

        // Ruta a la vista
        $path = $config->get('viewsFolder') . $name;

        if (!file_exists($path)) {
            trigger_error("La plantilla '$path' no existe.", E_USER_ERROR);
            return false;
        }

        // Pasar variables a la vista
        if (is_array($vars)) {
            foreach ($vars as $key => $value) {
                $$key = $value;
            }
        }

        // Cargar plantilla
        include($path);
    }
}

?>
