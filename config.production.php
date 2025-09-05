<?php
/**
 * Configuración de Producción - Sistema de Gestión de Ventas v2.2
 * 
 * IMPORTANTE: Este archivo debe ser usado en producción
 * Cambiar config.php por config.production.php antes del despliegue
 */

// Configuración de sesión (DEBE ir ANTES de session_start())
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 1); // HTTPS habilitado para producción
}

// Configuración de base de datos - PRODUCCIÓN
define('DB_HOST', 'localhost');
define('DB_USER', 'tu_usuario_produccion');
define('DB_PASS', 'tu_password_produccion');
define('DB_NAME', 'sitio_produccion');

// Configuración de producción - Errores deshabilitados
error_reporting(0);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', 'logs/error.log');

// Configuración de zona horaria
date_default_timezone_set('America/Bogota');

// Constantes del proyecto
define('SITE_NAME', 'Sistema de Ventas');
define('SITE_VERSION', '2.2');
define('UPLOAD_MAX_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_FILE_TYPES', ['xlsx', 'xls', 'csv']);

// Configuraciones adicionales de seguridad
define('SESSION_TIMEOUT', 3600); // 1 hora
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutos

?>
