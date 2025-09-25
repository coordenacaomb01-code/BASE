<?php
// Teste direto da URL problemática
session_start();

echo "<h1>🔍 TESTE DIRETO DA URL</h1>";
echo "<p>Simulando exatamente o que acontece quando acessa: <code>/comercial/orcamentos/edit/2</code></p>";

// Simular dados da URL
$_GET['url'] = 'comercial/orcamentos/edit/2';

echo "<h2>📋 Dados simulados:</h2>";
echo "<p><strong>\$_GET['url']:</strong> " . $_GET['url'] . "</p>";

// Simular sessão
$_SESSION['user_id'] = 1;
$_SESSION['user_profile'] = 1;

echo "<h2>🚀 Executando App.php...</h2>";

try {
    require_once '../app/Core/App.php';
    require_once '../app/Core/Controller.php';
    require_once '../app/Core/Database.php';
    require_once '../app/Core/Auth.php';
    require_once '../config/config.php';
    
    echo "<div style='background: #e7f3ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<strong>🔄 Iniciando roteamento...</strong><br>";
    
    // Capturar toda a saída
    ob_start();
    $app = new App();
    $output = ob_get_clean();
    
    if ($output) {
        echo "<strong>📤 Saída capturada:</strong><br>";
        echo "<pre style='background: #f8f9fa; padding: 10px; border-radius: 3px;'>" . htmlspecialchars($output) . "</pre>";
    } else {
        echo "<strong>✅ Executado com sucesso (provavelmente redirecionou)</strong>";
    }
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #ffe6e6; padding: 15px; border-radius: 5px; color: #d63384;'>";
    echo "<strong>❌ ERRO CAPTURADO:</strong><br>";
    echo htmlspecialchars($e->getMessage());
    echo "</div>";
}

echo "<h2>🧪 Análise detalhada da URL:</h2>";
$url_parts = explode('/', 'comercial/orcamentos/edit/2');
echo "<ul>";
foreach ($url_parts as $i => $part) {
    echo "<li><strong>Posição {$i}:</strong> '{$part}'</li>";
}
echo "</ul>";

echo "<h3>🎯 Como o App.php deve processar:</h3>";
echo "<ol>";
echo "<li><strong>url[0] = 'comercial'</strong> → Carregar ComercialController</li>";
echo "<li><strong>url[1] = 'orcamentos'</strong> → Método = 'orcamentos'</li>";
echo "<li><strong>url[2] = 'edit'</strong> → Parâmetro 1</li>";
echo "<li><strong>url[3] = '2'</strong> → Parâmetro 2</li>";
echo "<li><strong>Chamada final:</strong> <code>ComercialController->orcamentos('edit', '2')</code></li>";
echo "</ol>";

echo "<h2>🔧 Links de teste:</h2>";
echo "<ul>";
echo "<li><a href='/Sistema/public/comercial/orcamentos' target='_blank'>Listar Orçamentos (funciona)</a></li>";
echo "<li><a href='/Sistema/public/comercial/orcamentos/show/1' target='_blank'>Mostrar Orçamento 1</a></li>";
echo "<li><a href='/Sistema/public/comercial/orcamentos/edit/1' target='_blank'>❌ Editar Orçamento 1 (problema)</a></li>";
echo "</ul>";
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
h1 { color: #2c3e50; }
h2 { color: #3498db; }
h3 { color: #27ae60; }
code { background: #f4f4f4; padding: 2px 6px; border-radius: 3px; font-size: 14px; }
ul li, ol li { margin: 5px 0; }
</style>