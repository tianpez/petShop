<?php
/**
 * Punto único de entrada de la aplicación
 * FRONT CONTROLLER
 * 
 * Todas las peticiones pasan por este archivo.
 */

// -----------------------------------------------
// 🔧 Mostrar errores 
// -----------------------------------------------
/*
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
*/
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: text/html; charset=UTF-8');
// -----------------------------------------------
// 📌 Cargar FrontController
// -----------------------------------------------
require_once __DIR__ . '/libs/FrontController.php';

// -----------------------------------------------
// 🚀 Ejecutar aplicación
// -----------------------------------------------
FrontController::main();

?>
