<?php
/**
 * TESTE DIRETO DO CONTROLLER COMERCIAL
 * Teste para verificar se o controller está funcionando corretamente
 */

// Simular ambiente
session_start();
$_SESSION['user_id'] = 1; // Simular usuário logado

// Include necessários
require_once 'config/config.php';
require_once 'app/Core/Database.php';
require_once 'app/Core/Controller.php';
require_once 'app/Models/Comercial/SesmtDocumento.php';

// Autoload
spl_autoload_register(function($className) {
    $paths = [
        'app/Controllers/',
        'app/Models/',
        'app/Models/Comercial/',
        'app/Core/'
    ];
    
    foreach($paths as $path) {
        $file = $path . $className . '.php';
        if(file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

echo "<!DOCTYPE html>";
echo "<html><head><title>Teste Controller Direto</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "</head><body>";

echo "<div class='container py-4'>";
echo "<h1>Teste Direto - Controller Comercial</h1>";

try {
    echo "<div class='alert alert-info'>Carregando controller...</div>";
    
    // Carregar controller
    require_once 'app/Controllers/ComercialController.php';
    $controller = new ComercialController();
    
    echo "<div class='alert alert-success'>✅ Controller carregado com sucesso!</div>";
    
    // Verificar métodos
    $methods = get_class_methods($controller);
    echo "<div class='card mt-3'>";
    echo "<div class='card-header'>Métodos Disponíveis no Controller</div>";
    echo "<div class='card-body'>";
    
    $important_methods = ['clientes', 'sesmtExigencias', 'index', 'create', 'store', 'edit', 'update', 'delete'];
    
    foreach ($important_methods as $method) {
        if (in_array($method, $methods)) {
            echo "<span class='badge bg-success me-2 mb-2'>✅ $method</span>";
        } else {
            echo "<span class='badge bg-danger me-2 mb-2'>❌ $method</span>";
        }
    }
    echo "</div></div>";
    
    // Testar SesmtDocumento model
    echo "<div class='card mt-3'>";
    echo "<div class='card-header'>Teste do Model SesmtDocumento</div>";
    echo "<div class='card-body'>";
    
    try {
        $sesmtModel = new SesmtDocumento();
        echo "<div class='alert alert-success'>✅ Model SesmtDocumento carregado!</div>";
        
        // Testar método getTiposDocumentos
        $tipos = $sesmtModel->getTiposDocumentos();
        echo "<strong>Tipos de documentos encontrados:</strong> " . count($tipos) . "<br>";
        
        foreach ($tipos as $tipo) {
            echo "<span class='badge bg-info me-1 mb-1'>{$tipo['nome']}</span>";
        }
        
    } catch (Exception $e) {
        echo "<div class='alert alert-danger'>❌ Erro no model: " . $e->getMessage() . "</div>";
    }
    
    echo "</div></div>";
    
    // Testar chamada direta do método sesmtExigencias
    echo "<div class='card mt-3'>";
    echo "<div class='card-header'>Teste do Método sesmtExigencias</div>";
    echo "<div class='card-body'>";
    
    try {
        echo "<div class='alert alert-warning'>Tentando executar sesmtExigencias(1)...</div>";
        
        // Capturar output
        ob_start();
        $controller->sesmtExigencias(1);
        $output = ob_get_clean();
        
        if (!empty($output)) {
            echo "<div class='alert alert-success'>✅ Método executado! Output capturado.</div>";
            echo "<details><summary>Ver Output</summary><pre>" . htmlspecialchars($output) . "</pre></details>";
        } else {
            echo "<div class='alert alert-info'>⚠️ Método executado, mas sem output direto (provavelmente usando view).</div>";
        }
        
    } catch (Exception $e) {
        echo "<div class='alert alert-danger'>❌ Erro no método: " . $e->getMessage() . "</div>";
    }
    
    echo "</div></div>";
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>❌ Erro fatal: " . $e->getMessage() . "</div>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

echo "</div>";
echo "</body></html>";
?>