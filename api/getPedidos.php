<?php
/**
 * ============================================================================
 * API ENDPOINT: ESTADÍSTICAS DE USUARIOS
 * ============================================================================
 * 
 * Descripción: Retorna estadísticas completas sobre usuarios del sistema
 * Método: GET
 * Autenticación: Requiere permisos de administrador
 * Respuesta: JSON
 * 
 * Ejemplo de uso:
 *   GET /api/get_usuarios_stats.php
 * 
 * Respuesta exitosa (200):
 *   {
 *     "success": true,
 *     "data": {
 *       "total_usuarios": 150,
 *       "usuarios_activos": 145,
 *       "usuarios_inactivos": 5,
 *       "ultima_actualizacion": "2024-02-05 14:30:00"
 *     },
 *     "timestamp": "2024-02-05T14:30:00+00:00"
 *   }
 * 
 * Códigos de respuesta:
 *   200 - Éxito
 *   401 - No autorizado
 *   405 - Método no permitido
 *   500 - Error interno del servidor
 * 
 * ============================================================================
 */

// ============================================================================
// CONFIGURACIÓN DE HEADERS DE SEGURIDAD
// ============================================================================

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// ============================================================================
// VALIDACIÓN DE MÉTODO HTTP
// ============================================================================

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Método no permitido',
        'allowed_methods' => ['GET']
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ============================================================================
// IMPORTAR DEPENDENCIAS
// ============================================================================

require_once '_config.php';
require_once __DIR__ . '/../libs/Auth.php';

// ============================================================================
// FUNCIONES AUXILIARES
// ============================================================================

/**
 * Registra errores de forma segura sin exponer detalles al cliente
 * 
 * @param string $mensaje Mensaje descriptivo del error
 * @param array $contexto Información adicional de contexto (opcional)
 * @return void
 */
function logError($mensaje, $contexto = []) {
    $logMessage = date('[Y-m-d H:i:s] ') . $mensaje;
    
    if (!empty($contexto)) {
        $logMessage .= ' | Contexto: ' . json_encode($contexto, JSON_UNESCAPED_UNICODE);
    }
    
    error_log($logMessage);
}

/**
 * Envía una respuesta JSON de éxito
 * 
 * @param array $data Datos a retornar en la respuesta
 * @return void
 */
function sendSuccess($data) {
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'data' => $data,
        'timestamp' => date('c') // Formato ISO 8601
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

/**
 * Envía una respuesta JSON de error
 * 
 * @param string $message Mensaje de error para el cliente
 * @param int $code Código de estado HTTP (default: 500)
 * @return void
 */
function sendError($message, $code = 500) {
    http_response_code($code);
    echo json_encode([
        'success' => false,
        'error' => $message
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

// ============================================================================
// VERIFICACIÓN DE AUTENTICACIÓN
// ============================================================================

try {
    Auth::checkAdminApi();
} catch (Exception $e) {
    // Registrar intento de acceso no autorizado con contexto
    logError('Intento de acceso no autorizado', [
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    
    sendError('No autorizado', 401);
}
