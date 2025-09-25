<?php
session_start();

// Debug temporário - remover em produção
if (isset($_GET['debug'])) {
    echo "<h3>Debug Info:</h3>";
    echo "<p>Request URI: " . ($_SERVER['REQUEST_URI'] ?? 'N/A') . "</p>";
    echo "<p>URL GET: " . ($_GET['url'] ?? 'N/A') . "</p>";
    echo "<p>Session: " . (empty($_SESSION) ? 'Empty' : 'Has data') . "</p>";
    echo "<hr>";
}

require_once '../app/Core/App.php';
require_once '../app/Core/Controller.php';
require_once '../app/Core/Database.php';
require_once '../app/Core/Auth.php';
require_once '../config/config.php';

// Autoload classes
spl_autoload_register(function($className) {
    $paths = [
        '../app/Controllers/',
        '../app/Models/',
        '../app/Core/',
        '../app/Middleware/'
    ];
    
    foreach($paths as $path) {
        $file = $path . $className . '.php';
        if(file_exists($file)) {
            require_once $file;
            break;
        }
    }
});

$app = new App();