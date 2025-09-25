<?php

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'sistema_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application Configuration
define('APP_NAME', 'Sistema de Gestão');
define('APP_URL', 'http://localhost:8080/Sistema');
define('APP_VERSION', '1.0.0');

// Security
define('SESSION_TIMEOUT', 3600); // 1 hour
define('PASSWORD_MIN_LENGTH', 8);

// Default Admin User
define('DEFAULT_ADMIN_EMAIL', 'admin@sistema.com');
define('DEFAULT_ADMIN_PASSWORD', 'admin123');

// Error Reporting (change to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('America/Sao_Paulo');

/*
 * INSTRUÇÕES PARA PRODUÇÃO:
 * 1. Altere as configurações do banco de dados
 * 2. Mude APP_URL para sua URL de produção
 * 3. Defina error_reporting(0) e display_errors para 0
 * 4. Altere as credenciais do admin padrão
 * 5. Use HTTPS em produção
 */