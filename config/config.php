<?php

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'sistema');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application Configuration
define('APP_NAME', 'Sistema de Gestão');

// Dynamic URL configuration
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost:8080';

// Se estiver usando virtual host sistema.local, use URL simples
// Senão, use o caminho completo
if (strpos($host, 'sistema.local') !== false) {
    $basePath = '';
} else {
    $basePath = '/Sistema/public';
}

define('APP_URL', $protocol . '://' . $host . $basePath);

define('APP_VERSION', '1.0.0');

// Security
define('SESSION_TIMEOUT', 3600); // 1 hour
define('PASSWORD_MIN_LENGTH', 8);

// Default Admin User
define('DEFAULT_ADMIN_EMAIL', 'admin@sistema.com');
define('DEFAULT_ADMIN_PASSWORD', 'admin123');

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('America/Sao_Paulo');