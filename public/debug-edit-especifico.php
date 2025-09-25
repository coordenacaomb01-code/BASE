<?php
session_start();

echo "<h1>🔍 DIAGNÓSTICO ESPECÍFICO DO EDITAR</h1>";

// Simular sessão de admin se não estiver logado
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['user_email'] = 'admin@sistema.com';
    $_SESSION['user_role'] = 'admin';
    echo "<div style='background: #fff3cd; color: #856404; padding: 15px; border-radius: 5px;'>";
    echo "⚠️ Simulando sessão de admin para teste";
    echo "</div>";
}

echo "<h2>🧪 TESTE 1: Conectar no banco e buscar orçamento ID 2</h2>";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=sistema;charset=utf8", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "✅ Conexão com banco estabelecida";
    echo "</div>";
    
    // Buscar o orçamento
    $stmt = $pdo->prepare("
        SELECT o.*, c.nome as cliente_nome 
        FROM comercial_orcamentos o 
        LEFT JOIN comercial_clientes c ON o.cliente_id = c.id 
        WHERE o.id = ?
    ");
    $stmt->execute([2]);
    $orcamento = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($orcamento) {
        echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "✅ <strong>ORÇAMENTO ENCONTRADO:</strong><br>";
        echo "ID: " . $orcamento['id'] . "<br>";
        echo "Número: " . $orcamento['numero'] . "<br>";
        echo "Cliente: " . ($orcamento['cliente_nome'] ?? 'N/A') . "<br>";
        echo "Status: " . $orcamento['status'] . "<br>";
        echo "</div>";
    } else {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
        echo "❌ ORÇAMENTO ID 2 NÃO ENCONTRADO!";
        echo "</div>";
        
        // Listar orçamentos disponíveis
        $stmt = $pdo->query("SELECT id, numero FROM comercial_orcamentos ORDER BY id");
        $todos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<h3>📋 Orçamentos disponíveis:</h3>";
        foreach ($todos as $orc) {
            echo "<p>ID {$orc['id']}: {$orc['numero']}</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
    echo "❌ <strong>ERRO NA CONSULTA:</strong> " . $e->getMessage();
    echo "</div>";
}

echo "<h2>🧪 TESTE 2: Verificar se view existe</h2>";

$viewPath = '../app/Views/comercial/orcamentos/edit.php';
if (file_exists($viewPath)) {
    echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px;'>";
    echo "✅ View encontrada: " . $viewPath;
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
    echo "❌ View NÃO encontrada: " . $viewPath;
    echo "</div>";
}

echo "<h2>🧪 TESTE 3: Simular chamada do método completo</h2>";

try {
    require_once '../config/config.php';
    require_once '../app/Core/Controller.php';
    require_once '../app/Core/Database.php';
    require_once '../app/Core/Auth.php';
    require_once '../app/Controllers/ComercialController.php';
    
    // Crear instância do controller
    $controller = new ComercialController();
    
    echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<strong>🔄 Chamando orcamentosEdit(2) com capture de erros...</strong><br><br>";
    
    // Capturar todas as saídas e erros
    ob_start();
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    
    try {
        $reflection = new ReflectionMethod($controller, 'orcamentosEdit');
        $reflection->invoke($controller, 2);
        
        $output = ob_get_clean();
        
        if ($output) {
            echo "<strong>📤 Output capturado:</strong><br>";
            echo "<div style='background: white; padding: 10px; border: 1px solid #ccc; max-height: 300px; overflow-y: auto;'>";
            echo "<pre>" . htmlspecialchars($output) . "</pre>";
            echo "</div>";
        } else {
            echo "<strong>✅ Método executado - provavelmente chamou uma view</strong><br>";
        }
        
    } catch (Exception $e) {
        ob_end_clean();
        echo "<strong style='color: #d63384;'>❌ ERRO NO MÉTODO:</strong><br>";
        echo "<div style='background: #ffe6e6; padding: 10px; border-radius: 3px;'>";
        echo htmlspecialchars($e->getMessage()) . "<br><br>";
        echo "<strong>Stack trace:</strong><br>";
        echo "<pre style='font-size: 11px;'>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
        echo "</div>";
    }
    
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
    echo "❌ <strong>ERRO GERAL:</strong> " . $e->getMessage();
    echo "</div>";
}

echo "<h2>🎯 SOLUÇÃO TEMPORÁRIA</h2>";
echo "<p>Se o orçamento existe mas não carrega, vamos criar um link direto:</p>";

if (isset($orcamento)) {
    echo "<div style='background: #e7f3ff; padding: 15px; border-radius: 5px;'>";
    echo "<p><strong>Acesso direto à view de edição:</strong></p>";
    echo "<a href='/Sistema/public/debug-edit-direto.php?id=2' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>";
    echo "🔧 ABRIR EDIÇÃO DIRETA";
    echo "</a>";
    echo "</div>";
}

?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
h1 { color: #2c3e50; }
h2 { color: #3498db; margin-top: 25px; }
h3 { color: #27ae60; }
</style>