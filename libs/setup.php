<?php

// Se carga la instancia de configuración
$config = Config::singleton();

// Se definen rutas de carpetas
$config->set('controllersFolder', 'controllers/');
$config->set('modelsFolder', 'models/');
$config->set('viewsFolder', 'views/');

// Configuración central (BD, Stripe, URL base) desde config/config.php
$app = require __DIR__ . '/../config/config.php';

// SPDO espera "host:puerto" y separa internamente
$config->set('dbhost', $app['db']['host'] . ':' . $app['db']['port']);
$config->set('dbname', $app['db']['name']);
$config->set('dbuser', $app['db']['user']);
$config->set('dbpass', $app['db']['pass']);

// Parámetros de pago / aplicación
$config->set('stripeSecretKey', $app['stripe']['secret_key']);
$config->set('appBaseUrl', $app['app']['base_url']);

?>
