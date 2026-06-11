<?php
/**
 * Configuración central de la aplicación.
 *
 * Los valores por defecto corresponden al entorno LOCAL (XAMPP). En
 * producción NO edites este archivo: sobreescribe los valores mediante
 *
 *   1) Variables de entorno (recomendado en hosting/VPS), p.ej. DB_HOST,
 *      DB_PASS, STRIPE_SECRET_KEY... Ver .env.example.
 *   2) Un archivo config/local.php (ignorado por git) que devuelva un
 *      array parcial. Útil para secretos en local. Ver config/local.example.php.
 *
 * El orden de prioridad es: local.php > variables de entorno > defaults.
 */

$config = [
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'petshopdb2026',
        'user' => 'root',
        'pass' => '',
    ],
    'stripe' => [
        // Nunca pongas la clave secreta aquí: usa env o config/local.php
        'secret_key' => '',
    ],
    'app' => [
        'base_url' => 'http://localhost/petShop',
    ],
];

// 1) Overrides desde variables de entorno (recomendado en producción)
$envMap = [
    'db.host'           => 'DB_HOST',
    'db.port'           => 'DB_PORT',
    'db.name'           => 'DB_NAME',
    'db.user'           => 'DB_USER',
    'db.pass'           => 'DB_PASS',
    'stripe.secret_key' => 'STRIPE_SECRET_KEY',
    'app.base_url'      => 'APP_BASE_URL',
];
foreach ($envMap as $path => $var) {
    $value = getenv($var);
    if ($value !== false && $value !== '') {
        [$group, $key] = explode('.', $path);
        $config[$group][$key] = $value;
    }
}

// 2) Overrides locales desde config/local.php (ignorado por git)
$localFile = __DIR__ . '/local.php';
if (is_file($localFile)) {
    $local = require $localFile;
    if (is_array($local)) {
        $config = array_replace_recursive($config, $local);
    }
}

return $config;
