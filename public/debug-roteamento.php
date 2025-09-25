<?php
echo "<h1>🔍 DEBUG DO ROTEAMENTO</h1>";
echo "<p>Este arquivo vai testar se o roteamento está funcionando corretamente</p>";

// URL que deveria funcionar: /comercial/orcamentos/edit/2
echo "<h2>📋 URLs para testar:</h2>";
echo "<ul>";
echo "<li><a href='/Sistema/public/comercial/orcamentos' target='_blank'>Listar Orçamentos</a></li>";
echo "<li><a href='/Sistema/public/comercial/orcamentos/show/1' target='_blank'>Mostrar Orçamento 1</a></li>";
echo "<li><a href='/Sistema/public/comercial/orcamentos/edit/1' target='_blank'>Editar Orçamento 1</a> ⬅️ PROBLEMA</li>";
echo "<li><a href='/Sistema/public/comercial/orcamentos/create' target='_blank'>Criar Orçamento</a></li>";
echo "</ul>";

echo "<h2>🧪 Teste manual do Controller:</h2>";

// Simular o que acontece quando chama a URL
try {
    require_once '../config/config.php';
    require_once '../app/Core/Controller.php';
    require_once '../app/Core/Database.php';
    require_once '../app/Core/Auth.php';
    require_once '../app/Controllers/ComercialController.php';
    
    // Simular sessão de usuário logado
    session_start();
    $_SESSION['user_id'] = 1;
    $_SESSION['user_profile'] = 1;
    
    echo "<h3>✅ Arquivos carregados com sucesso</h3>";
    
    // Testar se o controller pode ser instanciado
    $controller = new ComercialController();
    echo "<h3>✅ ComercialController instanciado</h3>";
    
    // Testar se o método orcamentos existe
    if (method_exists($controller, 'orcamentos')) {
        echo "<h3>✅ Método 'orcamentos' encontrado</h3>";
        
        // Testar chamada do método com parâmetros
        echo "<h3>🚀 Testando: orcamentos('edit', '1')</h3>";
        echo "<div style='background: #f8f9fa; padding: 15px; border: 1px solid #ddd; border-radius: 5px;'>";
        echo "<strong>Resultado:</strong><br>";
        
        // Capturar output
        ob_start();
        try {
            $controller->orcamentos('edit', '1');
        } catch (Exception $e) {
            echo "<span style='color: red;'>❌ ERRO: " . $e->getMessage() . "</span>";
        }
        $output = ob_get_clean();
        
        if ($output) {
            echo "<pre>" . htmlspecialchars($output) . "</pre>";
        } else {
            echo "✅ Método executado sem erros (redirecionou)";
        }
        echo "</div>";
        
    } else {
        echo "<h3>❌ Método 'orcamentos' NÃO encontrado</h3>";
    }
    
} catch (Exception $e) {
    echo "<h3 style='color: red;'>❌ ERRO: " . $e->getMessage() . "</h3>";
}

echo "<h2>🔧 Análise do problema:</h2>";
echo "<p>Se o teste acima falhar, o problema está no roteamento interno do método orcamentos().</p>";
echo "<p>Se o teste passar, o problema está no sistema de roteamento principal (App.php).</p>";

echo "<h3>📝 Como funciona o roteamento:</h3>";
echo "<ol>";
echo "<li><code>/comercial/orcamentos/edit/1</code></li>";
echo "<li>App.php chama: <code>ComercialController->orcamentos('edit', '1')</code></li>";
echo "<li>O método orcamentos() faz switch/case na ação 'edit'</li>";
echo "<li>Chama: <code>orcamentosEdit('1')</code></li>";
echo "</ol>";

?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
h1 { color: #2c3e50; }
h2 { color: #3498db; }
h3 { color: #27ae60; }
ul li { margin: 5px 0; }
ol li { margin: 8px 0; }
code { background: #f4f4f4; padding: 2px 4px; border-radius: 3px; }
</style>