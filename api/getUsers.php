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

// ============================================================================
// OBTENCIÓN DE ESTADÍSTICAS
// ============================================================================

try {
    // Configurar PDO para lanzar excepciones en caso de error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Consulta SQL optimizada con estadísticas completas
    $sql = "SELECT 
                COUNT(*) AS total_usuarios,
                COUNT(CASE WHEN activo = 1 THEN 1 END) AS usuarios_activos,
                COUNT(CASE WHEN activo = 0 THEN 1 END) AS usuarios_inactivos
            FROM usuarios";
    
    // Preparar y ejecutar la consulta
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Preparar respuesta con conversión de tipos apropiada
    $resultado = [
        'total_usuarios' => (int)$stats['total_usuarios'],
        'usuarios_activos' => (int)($stats['usuarios_activos'] ?? 0),
        'usuarios_inactivos' => (int)($stats['usuarios_inactivos'] ?? 0),
        'ultima_actualizacion' => date('Y-m-d H:i:s')
    ];
    
    // Enviar respuesta exitosa
    sendSuccess($resultado);
    
} catch (PDOException $e) {
    // Registrar error de base de datos sin exponer detalles sensibles
    logError('Error de base de datos en estadísticas de usuarios', [
        'error_code' => $e->getCode(),
        'sql_state' => $e->errorInfo[0] ?? null,
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    
    sendError('Error interno del servidor', 500);
    
} catch (Exception $e) {
    // Capturar cualquier otro error inesperado
    logError('Error inesperado en estadísticas de usuarios', [
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    
    sendError('Error interno del servidor', 500);
}

// ============================================================================
// FIN DEL ARCHIVO
// ============================================================================