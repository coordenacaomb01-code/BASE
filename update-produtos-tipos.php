<?php
/**
 * Script para atualizar produtos com tipos variados
 * para testar as estatísticas do dashboard
 */

echo "=== ATUALIZANDO PRODUTOS COM TIPOS VARIADOS ===\n";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=sistema;charset=utf8", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Conectado ao banco de dados\n\n";
    
    // Definir alguns produtos como serviços
    $produtos_servico = [
        ['codigo' => 'SRV001', 'nome' => 'Instalação de CFTV', 'descricao' => 'Serviço de instalação completa de sistema CFTV', 'categoria' => 'Serviços', 'tipo' => 'servico', 'preco_venda' => 350.00],
        ['codigo' => 'SRV002', 'nome' => 'Manutenção Preventiva', 'descricao' => 'Serviço de manutenção preventiva mensal', 'categoria' => 'Serviços', 'tipo' => 'servico', 'preco_venda' => 120.00],
        ['codigo' => 'SRV003', 'nome' => 'Configuração de Alarme', 'descricao' => 'Configuração e programação de central de alarme', 'categoria' => 'Serviços', 'tipo' => 'servico', 'preco_venda' => 80.00]
    ];
    
    // Inserir serviços
    $stmt = $pdo->prepare("INSERT IGNORE INTO comercial_produtos (codigo, nome, descricao, categoria, tipo, preco_custo, preco_venda, estoque_atual, ativo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    foreach ($produtos_servico as $servico) {
        $stmt->execute([
            $servico['codigo'],
            $servico['nome'],
            $servico['descricao'],
            $servico['categoria'],
            $servico['tipo'],
            0.00, // Serviços não têm custo de estoque
            $servico['preco_venda'],
            0, // Serviços não têm estoque
            true
        ]);
        echo "  ✅ Serviço adicionado: {$servico['nome']}\n";
    }
    
    // Atualizar alguns produtos existentes para garantir variedade
    $pdo->exec("UPDATE comercial_produtos SET tipo = 'produto' WHERE tipo IS NULL OR tipo = ''");
    echo "  ✅ Produtos físicos atualizados\n";
    
    // Verificar estatísticas
    echo "\nEstatísticas atuais:\n";
    $stmt = $pdo->query("
        SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN ativo = 1 THEN 1 ELSE 0 END) as ativos,
            SUM(CASE WHEN tipo = 'produto' THEN 1 ELSE 0 END) as produtos,
            SUM(CASE WHEN tipo = 'servico' THEN 1 ELSE 0 END) as servicos
        FROM comercial_produtos
    ");
    
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "  📊 Total: {$stats['total']}\n";
    echo "  ✅ Ativos: {$stats['ativos']}\n";
    echo "  📦 Produtos: {$stats['produtos']}\n";
    echo "  🔧 Serviços: {$stats['servicos']}\n";
    
    echo "\n=== ATUALIZAÇÃO CONCLUÍDA! ===\n";
    echo "Agora o dashboard terá estatísticas mais variadas\n";
    
} catch (Exception $e) {
    echo "❌ ERRO: " . $e->getMessage() . "\n";
}
?>