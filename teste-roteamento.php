<?php
/**
 * TESTE ESPECÍFICO DE ROTEAMENTO
 * Verifica se o problema está no roteamento ou na visualização
 */

// Simulate the routing process
$_GET['url'] = 'comercial/clientes/sesmt-exigencias/1';

echo "<!DOCTYPE html>";
echo "<html><head><title>Teste de Roteamento</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "</head><body>";

echo "<div class='container py-4'>";
echo "<h1>Teste de Roteamento SESMT</h1>";

// Step 1: Parse URL
function parseUrl() {
    if (isset($_GET['url'])) {
        return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
    }
    return [];
}

$url = parseUrl();
echo "<div class='card mt-3'>";
echo "<div class='card-header'>1. URL Parsing</div>";
echo "<div class='card-body'>";
echo "<strong>URL Original:</strong> " . ($_GET['url'] ?? 'N/A') . "<br>";
echo "<strong>URL Parsed:</strong> " . print_r($url, true);
echo "</div></div>";

// Step 2: Controller Detection
echo "<div class='card mt-3'>";
echo "<div class='card-header'>2. Controller Detection</div>";
echo "<div class='card-body'>";

$module = ucfirst($url[0] ?? '');
$controllerName = $module . 'Controller';
$controllerPath = 'app/Controllers/' . $controllerName . '.php';

echo "<strong>Módulo:</strong> $module<br>";
echo "<strong>Controller:</strong> $controllerName<br>";
echo "<strong>Caminho:</strong> $controllerPath<br>";
echo "<strong>Existe:</strong> " . (file_exists($controllerPath) ? '✅ SIM' : '❌ NÃO') . "<br>";

if (file_exists($controllerPath)) {
    echo "<strong>Tamanho:</strong> " . filesize($controllerPath) . " bytes<br>";
    echo "<strong>Modificado:</strong> " . date('d/m/Y H:i:s', filemtime($controllerPath)) . "<br>";
}
echo "</div></div>";

// Step 3: Method Detection
echo "<div class='card mt-3'>";
echo "<div class='card-header'>3. Method Detection</div>";
echo "<div class='card-body'>";

$action = $url[1] ?? 'index';
echo "<strong>Action Primary:</strong> $action<br>";

if ($action === 'clientes') {
    $subAction = $url[2] ?? null;
    $id = $url[3] ?? null;
    echo "<strong>Sub-Action:</strong> " . ($subAction ?? 'N/A') . "<br>";
    echo "<strong>ID:</strong> " . ($id ?? 'N/A') . "<br>";
    
    if ($subAction === 'sesmt-exigencias') {
        echo "<div class='alert alert-success'>";
        echo "✅ Rota SESMT detectada corretamente!";
        echo "</div>";
        
        // Test if the method exists in controller
        if (file_exists($controllerPath)) {
            $content = file_get_contents($controllerPath);
            if (strpos($content, 'function sesmtExigencias') !== false) {
                echo "<div class='alert alert-success'>";
                echo "✅ Método sesmtExigencias encontrado no controller!";
                echo "</div>";
            } else {
                echo "<div class='alert alert-danger'>";
                echo "❌ Método sesmtExigencias NÃO encontrado no controller!";
                echo "</div>";
            }
        }
    }
}
echo "</div></div>";

// Step 4: View Detection
echo "<div class='card mt-3'>";
echo "<div class='card-header'>4. View Detection</div>";
echo "<div class='card-body'>";

$viewPath = 'app/Views/comercial/clientes/sesmt-exigencias.php';
echo "<strong>View Path:</strong> $viewPath<br>";
echo "<strong>Existe:</strong> " . (file_exists($viewPath) ? '✅ SIM' : '❌ NÃO') . "<br>";

if (file_exists($viewPath)) {
    echo "<strong>Tamanho:</strong> " . filesize($viewPath) . " bytes<br>";
    echo "<strong>Modificado:</strong> " . date('d/m/Y H:i:s', filemtime($viewPath)) . "<br>";
}
echo "</div></div>";

// Step 5: Test Direct Access
echo "<div class='card mt-3'>";
echo "<div class='card-header'>5. Teste de Acesso Direto</div>";
echo "<div class='card-body'>";

echo "<div class='btn-group-vertical w-100'>";
echo "<a href='http://localhost:8080/Sistema/public/comercial/clientes' class='btn btn-primary mb-2'>";
echo "Testar: /comercial/clientes";
echo "</a>";
echo "<a href='http://localhost:8080/Sistema/public/comercial/clientes/sesmt-exigencias/1' class='btn btn-warning mb-2'>";
echo "Testar: /comercial/clientes/sesmt-exigencias/1";
echo "</a>";
echo "<a href='http://localhost:8080/Sistema/public/comercial/clientes/sesmt-exigencias/1?debug=1' class='btn btn-info mb-2'>";
echo "Testar: /comercial/clientes/sesmt-exigencias/1 (com debug)";
echo "</a>";
echo "</div>";
echo "</div></div>";

// Step 6: Environment Check
echo "<div class='card mt-3'>";
echo "<div class='card-header'>6. Ambiente</div>";
echo "<div class='card-body'>";
echo "<strong>PHP Version:</strong> " . phpversion() . "<br>";
echo "<strong>Working Directory:</strong> " . getcwd() . "<br>";
echo "<strong>Include Path:</strong> " . get_include_path() . "<br>";
echo "<strong>Current Time:</strong> " . date('Y-m-d H:i:s') . "<br>";

// Check for any error logs
$error_log = ini_get('error_log');
echo "<strong>Error Log:</strong> " . ($error_log ?: 'system default') . "<br>";

echo "</div></div>";

echo "</div>"; // container
echo "</body></html>";
?>