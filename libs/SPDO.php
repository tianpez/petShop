<?php

class SPDO extends PDO
{
    private static $instance = null;

    public function __construct()
    {
        // Obtener config (singleton)
        $config = Config::singleton();

        // Validación básica para evitar errores silenciosos
        $dbhost = $config->get('dbhost');
        $dbname = $config->get('dbname');
        $dbuser = $config->get('dbuser');
        $dbpass = $config->get('dbpass');

        if (!$dbhost || !$dbname || !$dbuser) {
            throw new Exception("Error en configuración de base de datos. "
                . "Faltan parámetros (dbhost, dbname o dbuser).");
        }

        // Separar host y puerto si vienen juntos (ej: "127.0.0.1:3307")
        $host = $dbhost;
        $port = '';
        if (strpos($dbhost, ':') !== false) {
            [$host, $port] = explode(':', $dbhost, 2);
        }

        // Construcción del DSN
        $portPart = $port ? ";port={$port}" : '';
        $dsn = "mysql:host={$host}{$portPart};dbname={$dbname};charset=utf8mb4";

        // Opciones recomendadas para PDO
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Modo EXCEPTION
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch asociativo
            PDO::ATTR_PERSISTENT         => false,                  // No persistente
            PDO::ATTR_EMULATE_PREPARES   => false,                  // Prepared reales
        ];

        // Llamamos al constructor padre
        parent::__construct($dsn, $dbuser, $dbpass, $options);
    }

    public static function singleton()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
}

?>
