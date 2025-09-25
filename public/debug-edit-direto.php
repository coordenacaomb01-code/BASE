<?php
session_start();

echo "<h1>🔧 EDITAR ORÇAMENTO - VERSÃO DEBUG</h1>";

// Simular sessão de admin se não estiver logado
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['user_email'] = 'admin@sistema.com';
    $_SESSION['user_role'] = 'admin';
}

$id = $_GET['id'] ?? 2;

echo "<div style='background: #e7f3ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "🎯 <strong>Tentando editar orçamento ID: {$id}</strong>";
echo "</div>";

try {
    require_once '../config/config.php';
    
    echo "<h2>📊 PASSO 1: Conectar no banco</h2>";
    
    $pdo = new PDO("mysql:host=localhost;dbname=sistema;charset=utf8", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Conectado ao banco<br>";
    
    echo "<h2>📋 PASSO 2: Buscar orçamento</h2>";
    
    // Buscar o orçamento
    $stmt = $pdo->prepare("
        SELECT o.*, c.nome as cliente_nome 
        FROM comercial_orcamentos o 
        LEFT JOIN comercial_clientes c ON o.cliente_id = c.id 
        WHERE o.id = ?
    ");
    $stmt->execute([$id]);
    $orcamento = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$orcamento) {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
        echo "❌ <strong>ORÇAMENTO NÃO ENCONTRADO!</strong>";
        echo "</div>";
        
        // Mostrar orçamentos disponíveis
        $stmt = $pdo->query("SELECT id, numero FROM comercial_orcamentos ORDER BY id");
        $todos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<h3>📂 Orçamentos disponíveis:</h3>";
        foreach ($todos as $orc) {
            $editUrl = "debug-edit-direto.php?id=" . $orc['id'];
            echo "<p>ID {$orc['id']}: {$orc['numero']} ";
            echo "<a href='{$editUrl}' style='background: #28a745; color: white; padding: 3px 8px; text-decoration: none; border-radius: 3px; margin-left: 10px;'>EDITAR</a>";
            echo "</p>";
        }
        exit;
    }
    
    echo "✅ Orçamento encontrado: " . $orcamento['numero'] . "<br>";
    
    echo "<h2>👥 PASSO 3: Buscar clientes</h2>";
    
    // Buscar clientes para o select
    $stmt = $pdo->query("SELECT id, nome FROM comercial_clientes WHERE status = 'ativo' ORDER BY nome");
    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "✅ " . count($clientes) . " clientes encontrados<br>";
    
    echo "<h2>📦 PASSO 4: Buscar itens do orçamento</h2>";
    
    // Buscar itens do orçamento
    $stmt = $pdo->prepare("
        SELECT * FROM comercial_orcamento_itens 
        WHERE orcamento_id = ?
        ORDER BY id
    ");
    $stmt->execute([$id]);
    $itens = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "✅ " . count($itens) . " itens encontrados<br>";
    
    echo "<h2>🎨 PASSO 5: Carregar view de edição</h2>";
    
    // Preparar dados
    $data = [
        'orcamento' => $orcamento,
        'clientes' => $clientes,
        'itens' => $itens,
        'page_title' => 'Editar Orçamento: ' . $orcamento['numero'],
        'module' => 'comercial'
    ];
    
    // Verificar se view existe
    $viewPath = '../app/Views/comercial/orcamentos/edit.php';
    if (!file_exists($viewPath)) {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
        echo "❌ <strong>VIEW NÃO ENCONTRADA:</strong> {$viewPath}";
        echo "</div>";
        exit;
    }
    
    echo "✅ View encontrada: {$viewPath}<br>";
    
    echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "🎉 <strong>TODOS OS PASSOS OK!</strong> Carregando view de edição...";
    echo "</div>";
    
    // Incluir o layout principal
    echo "<div style='border: 2px solid #007bff; padding: 20px; margin: 20px 0; background: white;'>";
    echo "<h3 style='color: #007bff; margin-top: 0;'>📝 FORMULÁRIO DE EDIÇÃO:</h3>";
    
    // Incluir view diretamente
    include $viewPath;
    
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "❌ <strong>ERRO CAPTURADO:</strong><br>";
    echo htmlspecialchars($e->getMessage()) . "<br><br>";
    echo "<strong>Arquivo:</strong> " . $e->getFile() . "<br>";
    echo "<strong>Linha:</strong> " . $e->getLine() . "<br><br>";
    echo "<details><summary><strong>Stack Trace:</strong></summary>";
    echo "<pre style='font-size: 11px; margin: 10px 0;'>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    echo "</details>";
    echo "</div>";
}

?>

<style>
body { 
    font-family: Arial, sans-serif; 
    margin: 20px; 
    line-height: 1.6; 
    background: #f8f9fa;
}
h1 { color: #2c3e50; }
h2 { color: #3498db; margin-top: 25px; }
h3 { color: #27ae60; }
details summary { 
    cursor: pointer; 
    font-weight: bold; 
    margin: 10px 0; 
}
</style>