<?php

// Definir rutas en un arreglo estilo "Laravel básico"
$routes = [

    // Página principal
    '/' => [
        'controller' => 'AppController',
        'action' => 'home'
    ],

    //cabecera y pie de pagina
    // '/header' => 'views/common/header.php',
    // '/footer' => 'views/common/footer.php',

    ///cabecera y pie de pagina
    '/views/common/header' => 'views/common/header.php',
    '/views/common/footer' => 'views/common/footer.php',

  
    // Modelos
    '/models/ProductoAutoModel' => 'models/ProductoAutoModel.php',
    '/models/FavoritoModel' => 'models/FavoritoModel.php',
    '/models/CategoriaModel' => 'models/CategoriaModel.php',
   

    // Productos
    '/productos' => 'controllers/ProductoController.php',
    '/producto/agregar' => 'controllers/ProductoAgregarController.php',

    // Usuarios
    '/usuarios' => 'controllers/UsuarioController.php',



    // Contacto
    '/contacto' => 'controllers/ContactoController.php',

    //login
       '/login' => [
        'controller' => 'AppController',
        'action' => 'login'
    ],


    //Vistas
    '/views' => 'views/',
];

// Obtener la ruta solicitada
$request = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Quitar subcarpeta si el proyecto no está en la raíz (opcional)
$baseFolder = '/petShopdb2026'; // ← cámbialo si está en una carpeta diferente
if (strpos($request, $baseFolder) === 0) {
    $request = substr($request, strlen($baseFolder));
}

// Si la ruta está vacía, cargar inicio
if ($request === '') {
    $request = '/';
}

// Verificar si la ruta existe
if (array_key_exists($request, $routes)) {
    require __DIR__ . '/' . $routes[$request];
} else {
    http_response_code(404);
    echo "<h1>404 - Página no encontrada</h1>";
}
