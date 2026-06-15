<?php
/**
 * Configuración de la aplicación.
 *
 * Detecta automáticamente si la web se está ejecutando en LOCAL (XAMPP) o en
 * PRODUCCIÓN (el dominio real) y devuelve los datos correctos. Así basta con
 * hacer "git pull": funciona en los dos sitios sin pasos manuales.
 *
 * Proyecto académico (TFG): los datos van dentro del repositorio a propósito,
 * para mantenerlo sencillo. La clave de Stripe es de PRUEBA (sk_test_...).
 */

// Compatibilidad: en hostings con PHP 7.x no existe str_starts_with (PHP 8.0+).
// Definimos un equivalente solo si hace falta, para que el resto del código no cambie.
if (!function_exists('str_starts_with')) {
    function str_starts_with($haystack, $needle) {
        return strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}

// ¿Estamos en local? (localhost / 127.0.0.1, o por consola)
$host = $_SERVER['HTTP_HOST'] ?? 'cli';
$esLocal = $host === 'cli'
    || str_starts_with($host, 'localhost')
    || str_starts_with($host, '127.0.0.1');

if ($esLocal) {
    // ---------- ENTORNO LOCAL (XAMPP) ----------
    return [
        'db' => [
            'host' => '127.0.0.1',
            'port' => '3306',
            'name' => 'petshopdb2026',
            'user' => 'root',
            'pass' => '',
        ],
        'stripe' => [
            'secret_key' => 'sk_test_51TQ2T13sh71hwsnoucWPK00LOWtKFtZWJpkxJ29MJN2MypAdpgeRGj7zpuNHbY9hePZ0R1wy9UdMxauMTIAdpK6q00dicO0Nnj',
        ],
        'app' => [
            'base_url' => 'http://localhost/petShop',
        ],
    ];
}

// ---------- ENTORNO PRODUCCIÓN (hosting) ----------
// TODO: rellenar cuando contratéis el alojamiento. Estos valores os los da
// el panel del proveedor (usuario y contraseña de la base de datos) y vuestro
// dominio. Hasta entonces, en producción no conectará (en local funciona ya).
return [
    'db' => [
        'host' => 'localhost',          // normalmente "localhost" en el hosting
        'port' => '3306',
        'name' => 'NOMBRE_BD_HOSTING',
        'user' => 'USUARIO_BD_HOSTING',
        'pass' => 'PASSWORD_BD_HOSTING',
    ],
    'stripe' => [
        // Para cobros reales, cambiar por la clave sk_live_... de Stripe
        'secret_key' => 'sk_test_51TQ2T13sh71hwsnoucWPK00LOWtKFtZWJpkxJ29MJN2MypAdpgeRGj7zpuNHbY9hePZ0R1wy9UdMxauMTIAdpK6q00dicO0Nnj',
    ],
    'app' => [
        'base_url' => 'https://TU-DOMINIO.com',
    ],
];
