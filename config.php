<?php
/**
 * Archivo de configuración del proyecto Pokédex
 * 
 * Define constantes y configuraciones utilizadas en toda la aplicación
 */

// Constantes de la aplicación
define('APP_NAME', 'Pokédex Web');
define('APP_VERSION', '1.0.0');
define('API_BASE_URL', 'https://pokeapi.co/api/v2');

// Configuración de depuración
define('DEBUG', true);

// Configuración de paginación
define('DEFAULT_LIMIT', 20);
define('MAX_LIMIT', 100);

// Configuración de caché (por si se quiere implementar en el futuro)
define('CACHE_TTL', 3600); // 1 hora en segundos

// Configuración de seguridad
define('ALLOWED_ORIGINS', ['*']); // En producción, restringir a dominios específicos

// Directorios
define('API_DIR', __DIR__ . '/api');
define('SRC_DIR', __DIR__ . '/src');
define('CSS_DIR', __DIR__ . '/css');
define('JS_DIR', __DIR__ . '/js');

// Configuración de errores
if (DEBUG) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(E_ALL);
}

// Función para registrar logs
function log_message($message, $level = 'INFO') {
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] [$level] $message" . PHP_EOL;
    error_log($log_message, 3, __DIR__ . '/logs/app.log');
}

// Crear directorio de logs si no existe
if (!file_exists(__DIR__ . '/logs')) {
    mkdir(__DIR__ . '/logs', 0755, true);
}