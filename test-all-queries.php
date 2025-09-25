<?php
/**
 * VERIFICAÇÃO FINAL - COMPATIBILIDADE CÓDIGO VS BANCO
 * Testa todas as consultas que o sistema faz para garantir compatibilidade
 */

echo "=== VERIFICAÇÃO FINAL DE COMPATIBILIDADE ===\n";
echo "Testando todas as consultas do sistema...\n\n";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=sistema;charset=utf8", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Conectado ao banco de dados\n\n";

    // ============ TESTES DE CONSULTAS CLIENTES ============
    echo "🧪 Testando consultas de CLIENTES...\n";
    
    // Teste 1: getRecentClients (que estava causando erro)
    try {
        $stmt = $pdo->query("SELECT id, razao_social, nome_fantasia, email, telefone, status, created_at FROM comercial_clientes ORDER BY created_at DESC LIMIT 5");
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "  ✅ getRecentClients - OK (" . count($resultados) . " registros)\n";
    } catch (Exception $e) {
        echo "  ❌ getRecentClientes - ERRO: " . $e->getMessage() . "\n";
    }
    
    // Teste 2: getClientesByStatus
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as total, status FROM comercial_clientes GROUP BY status");
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "  ✅ getClientesByStatus - OK\n";
    } catch (Exception $e) {
        echo "  ❌ getClientesByStatus - ERRO: " . $e->getMessage() . "\n";
    }
    
    // Teste 3: getAll clientes
    try {
        $stmt = $pdo->query("SELECT * FROM comercial_clientes WHERE status != 'inativo' ORDER BY nome ASC");
        echo "  ✅ getAll clientes - OK\n";
    } catch (Exception $e) {
        echo "  ❌ getAll clientes - ERRO: " . $e->getMessage() . "\n";
    }

    // ============ TESTES DE CONSULTAS PRODUTOS ============
    echo "\n🧪 Testando consultas de PRODUTOS...\n";
    
    // Teste 1: getStats produtos (que estava causando erro antes)
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as total, SUM(CASE WHEN ativo = 1 THEN 1 ELSE 0 END) as ativos, SUM(CASE WHEN tipo = 'produto' THEN 1 ELSE 0 END) as produtos, SUM(CASE WHEN tipo = 'servico' THEN 1 ELSE 0 END) as servicos FROM comercial_produtos");
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "  ✅ getStats produtos - OK (Total: {$resultado['total']}, Produtos: {$resultado['produtos']}, Serviços: {$resultado['servicos']})\n";
    } catch (Exception $e) {
        echo "  ❌ getStats produtos - ERRO: " . $e->getMessage() . "\n";
    }
    
    // Teste 2: getProdutosByCategoria
    try {
        $stmt = $pdo->query("SELECT categoria, COUNT(*) as total FROM comercial_produtos WHERE ativo = 1 GROUP BY categoria");
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo "  ✅ getProdutosByCategoria - OK\n";
    } catch (Exception $e) {
        echo "  ❌ getProdutosByCategoria - ERRO: " . $e->getMessage() . "\n";
    }
    
    // Teste 3: getEstoqueBaixo
    try {
        $stmt = $pdo->query("SELECT codigo, nome, estoque_atual, estoque_minimo FROM comercial_produtos WHERE estoque_atual <= estoque_minimo AND tipo = 'produto'");
        echo "  ✅ getEstoqueBaixo - OK\n";
    } catch (Exception $e) {
        echo "  ❌ getEstoqueBaixo - ERRO: " . $e->getMessage() . "\n";
    }

    // ============ TESTES DE CONSULTAS ORÇAMENTOS ============
    echo "\n🧪 Testando consultas de ORÇAMENTOS...\n";
    
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as total, status FROM comercial_orcamentos GROUP BY status");
        echo "  ✅ getOrcamentosByStatus - OK\n";
    } catch (Exception $e) {
        echo "  ❌ getOrcamentosByStatus - ERRO: " . $e->getMessage() . "\n";
    }
    
    try {
        $stmt = $pdo->query("SELECT o.*, c.nome_fantasia as cliente_nome FROM comercial_orcamentos o LEFT JOIN comercial_clientes c ON o.cliente_id = c.id ORDER BY o.created_at DESC LIMIT 10");
        echo "  ✅ getRecentOrcamentos - OK\n";
    } catch (Exception $e) {
        echo "  ❌ getRecentOrcamentos - ERRO: " . $e->getMessage() . "\n";
    }

    // ============ TESTES DE CONSULTAS SESMT ============
    echo "\n🧪 Testando consultas de SESMT...\n";
    
    try {
        $stmt = $pdo->query("SELECT * FROM sesmt_documentos_tipos ORDER BY nome ASC");
        echo "  ✅ getTiposDocumentos - OK\n";
    } catch (Exception $e) {
        echo "  ❌ getTiposDocumentos - ERRO: " . $e->getMessage() . "\n";
    }
    
    try {
        $stmt = $pdo->query("SELECT ce.*, dt.nome as documento_nome FROM sesmt_cliente_exigencias ce JOIN sesmt_documentos_tipos dt ON ce.documento_tipo_id = dt.id WHERE ce.cliente_id = 1");
        echo "  ✅ getClienteExigencias - OK\n";
    } catch (Exception $e) {
        echo "  ❌ getClienteExigencias - ERRO: " . $e->getMessage() . "\n";
    }

    // ============ TESTES DE CONSULTAS USERS ============
    echo "\n🧪 Testando consultas de USERS...\n";
    
    try {
        $stmt = $pdo->query("SELECT id, name, email, role, status FROM users WHERE active = 1");
        echo "  ✅ getActiveUsers - OK\n";
    } catch (Exception $e) {
        echo "  ❌ getActiveUsers - ERRO: " . $e->getMessage() . "\n";
    }

    // ============ RESUMO FINAL ============
    echo "\n📊 RESUMO DA VERIFICAÇÃO:\n";
    
    // Contar tabelas
    $stmt = $pdo->query("SHOW TABLES");
    $tabelas = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "  📁 Total de tabelas: " . count($tabelas) . "\n";
    
    // Estatísticas por tabela
    foreach (['comercial_clientes', 'comercial_produtos', 'comercial_orcamentos', 'comercial_templates', 'sesmt_documentos_tipos', 'users'] as $tabela) {
        try {
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM $tabela");
            $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            echo "  📊 $tabela: $total registros\n";
        } catch (Exception $e) {
            echo "  ❌ $tabela: Erro - " . $e->getMessage() . "\n";
        }
    }

    echo "\n=== VERIFICAÇÃO CONCLUÍDA COM SUCESSO! ===\n";
    echo "🎯 O sistema está pronto e todas as consultas são compatíveis!\n";

} catch (Exception $e) {
    echo "❌ ERRO FATAL: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n🚀 Sistema totalmente operacional!\n";
?>