<?php
session_start();

echo "<h1>🔍 DIAGNÓSTICO DO BOTÃO EDITAR ORÇAMENTOS</h1>";

// Verificar se está logado
if (!isset($_SESSION['user_id'])) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
    echo "❌ <strong>NÃO LOGADO!</strong> Faça login primeiro.";
    echo "</div>";
    exit;
}

echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "✅ <strong>USUÁRIO LOGADO:</strong> " . $_SESSION['user_email'] . " (Role: " . ($_SESSION['user_role'] ?? 'N/A') . ")";
echo "</div>";

try {
    require_once '../config/config.php';
    require_once '../app/Core/Database.php';
    require_once '../app/Core/Controller.php';
    require_once '../app/Core/Auth.php';
    require_once '../app/Controllers/ComercialController.php';
    
    echo "<h2>🧪 TESTE 1: Verificar orçamentos no banco</h2>";
    
    $db = new Database();
    $orcamentos = $db->fetchAll("SELECT id, numero, status FROM comercial_orcamentos ORDER BY id");
    
    if ($orcamentos) {
        echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px;'>";
        echo "<strong>Orçamentos encontrados:</strong><br>";
        foreach ($orcamentos as $orc) {
            echo "- ID {$orc['id']}: {$orc['numero']} (Status: {$orc['status']})<br>";
        }
        echo "</div>";
    } else {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
        echo "❌ Nenhum orçamento encontrado no banco";
        echo "</div>";
    }
    
    echo "<h2>🧪 TESTE 2: Simular chamada do ComercialController</h2>";
    
    $controller = new ComercialController();
    
    echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<strong>🔄 Chamando: \$controller->orcamentos('edit', '2')</strong><br><br>";
    
    // Capturar saída
    ob_start();
    
    try {
        $controller->orcamentos('edit', '2');
        $output = ob_get_clean();
        
        if ($output) {
            echo "<strong>📤 Output capturado:</strong><br>";
            echo "<pre style='background: white; padding: 10px; border: 1px solid #ccc; max-height: 200px; overflow-y: auto;'>" . htmlspecialchars($output) . "</pre>";
        } else {
            echo "<strong>✅ Executado sem output (provavelmente redirecionou)</strong><br>";
        }
        
    } catch (Exception $e) {
        ob_end_clean();
        echo "<strong style='color: #d63384;'>❌ ERRO CAPTURADO:</strong><br>";
        echo "<div style='background: #ffe6e6; padding: 10px; border-radius: 3px;'>";
        echo htmlspecialchars($e->getMessage());
        echo "</div>";
    }
    
    echo "</div>";
    
    echo "<h2>🧪 TESTE 3: Verificar método orcamentosEdit diretamente</h2>";
    
    if (method_exists($controller, 'orcamentosEdit')) {
        echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<strong>🔄 Chamando: \$controller->orcamentosEdit('2')</strong><br><br>";
        
        ob_start();
        try {
            $controller->orcamentosEdit('2');
            $output = ob_get_clean();
            
            if ($output) {
                echo "<strong>📤 Output capturado:</strong><br>";
                echo "<pre style='background: white; padding: 10px; border: 1px solid #ccc; max-height: 200px; overflow-y: auto;'>" . htmlspecialchars($output) . "</pre>";
            } else {
                echo "<strong>✅ Executado sem output (provavelmente redirecionou)</strong><br>";
            }
            
        } catch (Exception $e) {
            ob_end_clean();
            echo "<strong style='color: #d63384;'>❌ ERRO:</strong> " . htmlspecialchars($e->getMessage());
        }
        
        echo "</div>";
    } else {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
        echo "❌ Método orcamentosEdit NÃO encontrado!";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
    echo "❌ <strong>ERRO GERAL:</strong> " . $e->getMessage();
    echo "</div>";
}

echo "<h2>🎯 LINKS PARA TESTE MANUAL:</h2>";
echo "<div style='background: #e7f3ff; padding: 15px; border-radius: 5px;'>";
echo "<p>Teste estes links manualmente:</p>";
echo "<ul>";
echo "<li><a href='/Sistema/public/comercial/orcamentos' target='_blank'>📋 Lista de Orçamentos</a></li>";
echo "<li><a href='/Sistema/public/comercial/orcamentos/show/1' target='_blank'>👁️ Visualizar Orçamento 1</a></li>";
echo "<li><a href='/Sistema/public/comercial/orcamentos/edit/1' target='_blank'>✏️ Editar Orçamento 1</a></li>";
echo "<li><a href='/Sistema/public/comercial/orcamentos/edit/2' target='_blank'>✏️ Editar Orçamento 2</a></li>";
echo "</ul>";
echo "</div>";

echo "<h2>📋 PRÓXIMOS PASSOS:</h2>";
echo "<ol>";
echo "<li>Execute este diagnóstico</li>";
echo "<li>Teste os links manuais acima</li>";
echo "<li>Me informe qual erro específico aparece</li>";
echo "<li>Vamos corrigir o problema exato</li>";
echo "</ol>";

?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
h1 { color: #2c3e50; }
h2 { color: #3498db; margin-top: 25px; }
ul li, ol li { margin: 5px 0; }
a { color: #007bff; text-decoration: none; }
a:hover { text-decoration: underline; }
pre { font-size: 12px; }
</style>