<?php
// Teste direto do método orcamentosEdit
require_once '../config/config.php';
require_once '../app/Core/Database.php';
require_once '../app/Core/Auth.php';
require_once '../app/Core/Controller.php';
require_once '../app/Controllers/ComercialController.php';

echo "<h1>TESTE DIRETO - orcamentosEdit</h1>";

try {
    // Simular sessão autenticada
    session_start();
    $_SESSION['user_id'] = 1;
    $_SESSION['user_name'] = 'Admin Test';
    $_SESSION['user_email'] = 'admin@test.com';
    $_SESSION['user_profile_id'] = 1;
    
    echo "<h2>✅ Sessão simulada criada</h2>";
    
    // Verificar se o orçamento existe
    $db = new Database();
    $orcamento = $db->fetch("SELECT * FROM comercial_orcamentos WHERE id = 1");
    
    if ($orcamento) {
        echo "<h2>✅ Orçamento ID 1 encontrado</h2>";
        echo "<pre>";
        print_r($orcamento);
        echo "</pre>";
        
        // Tentar executar o método
        $controller = new ComercialController();
        
        echo "<h2>🔧 Executando orcamentosEdit(1)...</h2>";
        
        // Capturar saída
        ob_start();
        $controller->orcamentosEdit(1);
        $output = ob_get_clean();
        
        if (strlen($output) > 0) {
            echo "<h3>✅ Método executado com sucesso!</h3>";
            echo "<div style='max-height: 300px; overflow-y: auto; border: 1px solid #ccc; padding: 10px;'>";
            echo $output;
            echo "</div>";
        } else {
            echo "<h3>⚠️ Método executado mas sem saída (possível redirect)</h3>";
        }
        
    } else {
        echo "<h2>❌ Orçamento ID 1 não encontrado</h2>";
        
        // Criar um orçamento de teste
        echo "<h3>Criando orçamento de teste...</h3>";
        $db->query("INSERT INTO comercial_orcamentos (cliente_id, numero, titulo, valor_total, status) VALUES (1, 'ORC-TEST', 'Teste Edit', 1000.00, 'rascunho')");
        $testId = $db->lastInsertId();
        echo "✅ Orçamento criado com ID: " . $testId;
    }
    
} catch (Exception $e) {
    echo "<h2>❌ Erro: " . $e->getMessage() . "</h2>";
    echo "<pre>";
    echo $e->getTraceAsString();
    echo "</pre>";
}
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h1 { color: #2c3e50; }
h2 { color: #3498db; }
h3 { color: #27ae60; }
pre { background: #f8f9fa; padding: 10px; border-radius: 5px; }
</style>