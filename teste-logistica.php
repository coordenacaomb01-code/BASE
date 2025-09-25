<?php
// Teste simples do módulo de logística
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/app/Core/Database.php';
require_once __DIR__ . '/app/Models/Logistica/MaterialLogistica.php';

try {
    echo "<h1>Teste do Módulo de Logística</h1>";
    
    // Testar conexão com banco
    $db = new Database();
    echo "<p>✅ Conexão com banco de dados OK</p>";
    
    // Testar se as tabelas existem
    $tables = [
        'logistica_locais',
        'logistica_categorias', 
        'logistica_materiais',
        'logistica_estoques',
        'logistica_movimentacoes',
        'logistica_ferramentas',
        'logistica_ferramentas_historico',
        'logistica_veiculos',
        'logistica_deslocamentos',
        'logistica_manutencoes'
    ];
    
    foreach ($tables as $table) {
        $result = $db->query("SHOW TABLES LIKE '$table'")->fetch();
        if ($result) {
            echo "<p>✅ Tabela $table existe</p>";
        } else {
            echo "<p>❌ Tabela $table não encontrada</p>";
        }
    }
    
    // Testar se o model funciona
    $materialModel = new MaterialLogistica();
    echo "<p>✅ Model MaterialLogistica carregado</p>";
    
    // Testar método do model
    $proximoCodigo = $materialModel->getProximoCodigo();
    echo "<p>✅ Próximo código de material: $proximoCodigo</p>";
    
    echo "<h2>Teste concluído!</h2>";
    echo "<p><a href='http://localhost:8080/Sistema/public/index.php?url=logistica/dashboard'>Acessar Dashboard de Logística</a></p>";
    
} catch (Exception $e) {
    echo "<p>❌ Erro: " . $e->getMessage() . "</p>";
}
?>