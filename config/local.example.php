<?php
/**
 * Plantilla de configuración LOCAL.
 *
 * Copia este archivo como config/local.php y rellena tus valores. El archivo
 * config/local.php está ignorado por git, así que tus secretos no se suben
 * al repositorio. Solo necesitas incluir las claves que quieras sobreescribir.
 */

return [
    'db' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'petshopdb2026',
        'user' => 'root',
        'pass' => '',
    ],
    'stripe' => [
        // Clave de prueba de tu cuenta Stripe (Developers -> API keys)
        'secret_key' => 'sk_test_...',
    ],
    'app' => [
        'base_url' => 'http://localhost/petShop',
    ],
];
