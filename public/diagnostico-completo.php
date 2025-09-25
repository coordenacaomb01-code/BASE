<?php
// DIAGNÓSTICO COMPLETO DA URL PROBLEMÁTICA
session_start();

echo "<h1>🔍 DIAGNÓSTICO COMPLETO</h1>";
echo "<p>URL problemática: <code>/comercial/orcamentos/edit/2</code></p>";

// Simular sessão de admin
$_SESSION['user_id'] = 1;
$_SESSION['user_profile'] = 1;

echo "<h2>🧪 TESTE 1: Verificar se arquivos existem</h2>";

$files = [
    '../app/Core/App.php',
    '../app/Core/Controller.php', 
    '../app/Controllers/ComercialController.php',
    '../config/config.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "✅ {$file}<br>";
    } else {
        echo "❌ {$file} - NÃO ENCONTRADO<br>";
    }
}

echo "<h2>🧪 TESTE 2: Carregar classes manualmente</h2>";

try {
    require_once '../config/config.php';
    echo "✅ config.php carregado<br>";
    
    require_once '../app/Core/Controller.php';
    echo "✅ Controller.php carregado<br>";
    
    require_once '../app/Core/Database.php';
    echo "✅ Database.php carregado<br>";
    
    require_once '../app/Core/Auth.php';
    echo "✅ Auth.php carregado<br>";
    
    require_once '../app/Controllers/ComercialController.php';
    echo "✅ ComercialController.php carregado<br>";
    
} catch (Exception $e) {
    echo "❌ ERRO ao carregar: " . $e->getMessage() . "<br>";
}

echo "<h2>🧪 TESTE 3: Instanciar ComercialController</h2>";

try {
    $controller = new ComercialController();
    echo "✅ ComercialController instanciado com sucesso<br>";
    
    // Verificar se métodos existem
    $methods = ['orcamentos', 'orcamentosEdit'];
    foreach ($methods as $method) {
        if (method_exists($controller, $method)) {
            echo "✅ Método {$method} existe<br>";
        } else {
            echo "❌ Método {$method} NÃO existe<br>";
        }
    }
    
} catch (Exception $e) {
    echo "❌ ERRO ao instanciar: " . $e->getMessage() . "<br>";
}

echo "<h2>🧪 TESTE 4: Chamar método orcamentos diretamente</h2>";

try {
    echo "<div style='background: #f8f9fa; padding: 15px; border: 1px solid #ddd; border-radius: 5px; margin: 10px 0;'>";
    echo "<strong>Chamando: \$controller->orcamentos('edit', '2')</strong><br><br>";
    
    // Capturar headers e output
    ob_start();
    
    $headers_before = headers_list();
    $controller->orcamentos('edit', '2');
    $headers_after = headers_list();
    
    $output = ob_get_clean();
    
    echo "<strong>📤 OUTPUT:</strong><br>";
    if ($output) {
        echo "<pre style='background: white; padding: 10px; border: 1px solid #ccc;'>" . htmlspecialchars($output) . "</pre>";
    } else {
        echo "<em>Nenhum output (normal para redirecionamentos)</em><br>";
    }
    
    echo "<br><strong>📋 HEADERS ENVIADOS:</strong><br>";
    $new_headers = array_diff($headers_after, $headers_before);
    if ($new_headers) {
        foreach ($new_headers as $header) {
            echo "- " . htmlspecialchars($header) . "<br>";
        }
    } else {
        echo "<em>Nenhum header novo enviado</em><br>";
    }
    
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #ffe6e6; padding: 15px; border-radius: 5px;'>";
    echo "❌ ERRO: " . htmlspecialchars($e->getMessage()) . "<br>";
    echo "<strong>Stack trace:</strong><br>";
    echo "<pre style='font-size: 12px;'>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    echo "</div>";
}

echo "<h2>🧪 TESTE 5: Verificar banco de dados</h2>";

try {
    $db = new Database();
    $orcamento = $db->fetch("SELECT * FROM comercial_orcamentos WHERE id = 2");
    
    if ($orcamento) {
        echo "✅ Orçamento ID 2 encontrado no banco:<br>";
        echo "<pre>" . print_r($orcamento, true) . "</pre>";
    } else {
        echo "❌ Orçamento ID 2 NÃO encontrado no banco<br>";
        
        // Listar orçamentos disponíveis
        $all = $db->fetchAll("SELECT id, numero FROM comercial_orcamentos ORDER BY id");
        echo "<strong>Orçamentos disponíveis:</strong><br>";
        foreach ($all as $orc) {
            echo "- ID {$orc['id']}: {$orc['numero']}<br>";
        }
    }
    
} catch (Exception $e) {
    echo "❌ ERRO no banco: " . $e->getMessage() . "<br>";
}

echo "<h2>🔧 SOLUÇÃO TEMPORÁRIA</h2>";
echo "<p>Enquanto identificamos o problema, use estes links diretos:</p>";

try {
    $db = new Database();
    $orcamentos = $db->fetchAll("SELECT id, numero FROM comercial_orcamentos ORDER BY id");
    
    foreach ($orcamentos as $orc) {
        $directUrl = "http://localhost:8080/Sistema/public/index.php?url=comercial/orcamentos/edit/{$orc['id']}";
        echo "<p>";
        echo "<strong>Orçamento {$orc['id']} ({$orc['numero']}):</strong> ";
        echo "<a href='{$directUrl}' target='_blank' style='background: #007bff; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px;'>";
        echo "EDITAR DIRETO";
        echo "</a>";
        echo "</p>";
    }
} catch (Exception $e) {
    echo "<p>Erro ao gerar links: " . $e->getMessage() . "</p>";
}

?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
h1 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
h2 { color: #3498db; margin-top: 30px; }
code { background: #f4f4f4; padding: 2px 6px; border-radius: 3px; }
pre { background: #f8f9fa; padding: 10px; border-radius: 5px; overflow-x: auto; }
</style>