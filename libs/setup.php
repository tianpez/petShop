<?php

// Se carga la instancia de configuración
$config = Config::singleton();

// Se definen rutas de carpetas
$config->set('controllersFolder', 'controllers/');
$config->set('modelsFolder', 'models/');
$config->set('viewsFolder', 'views/');

$config = Config::singleton();

$config->set('dbhost', '127.0.0.1:3306');
$config->set('dbname', 'petshopdb2026');
$config->set('dbuser', 'root');
$config->set('dbpass', '');

?>