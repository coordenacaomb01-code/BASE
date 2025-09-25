<?php
/**
 * Script para verificar estrutura da tabela comercial_produtos
 * e corrigir colunas faltantes
 */

echo "=== VERIFICAÇÃO E CORREÇÃO - TABELA PRODUTOS ===\n";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=sistema;charset=utf8", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Conectado ao banco de dados\n\n";
    
    // Verificar estrutura atual da tabela
    echo "Estrutura atual da tabela 'comercial_produtos':\n";
    $stmt = $pdo->query("DESCRIBE comercial_produtos");
    $colunas_existentes = [];
    
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $colunas_existentes[] = $row['Field'];
        echo "  - {$row['Field']} ({$row['Type']})\n";
    }
    
    echo "\n";
    
    // Colunas que provavelmente estão sendo referenciadas no código
    $colunas_necessarias = [
        'tipo' => "VARCHAR(50) DEFAULT 'produto'",
        'status' => "ENUM('ativo', 'inativo', 'descontinuado') DEFAULT 'ativo'",
        'imagem' => "VARCHAR(255)",
        'tags' => "TEXT",
        'ncm' => "VARCHAR(10)",
        'origem' => "ENUM('nacional', 'importado') DEFAULT 'nacional'"
    ];
    
    echo "Verificando e adicionando colunas faltantes...\n";
    
    foreach ($colunas_necessarias as $coluna => $definicao) {
        if (!in_array($coluna, $colunas_existentes)) {
            echo "Adicionando coluna '$coluna'...\n";
            $sql = "ALTER TABLE comercial_produtos ADD COLUMN $coluna $definicao";
            $pdo->exec($sql);
            echo "✅ Coluna '$coluna' adicionada com sucesso!\n";
        } else {
            echo "✅ Coluna '$coluna' já existe\n";
        }
    }
    
    echo "\nAtualizando produtos existentes com valores padrão...\n";
    
    // Atualizar produtos existentes
    $pdo->exec("UPDATE comercial_produtos SET tipo = 'produto' WHERE tipo IS NULL OR tipo = ''");
    $pdo->exec("UPDATE comercial_produtos SET status = 'ativo' WHERE status IS NULL OR status = ''");
    $pdo->exec("UPDATE comercial_produtos SET origem = 'nacional' WHERE origem IS NULL OR origem = ''");
    
    echo "✅ Produtos atualizados!\n";
    
    // Verificar estrutura final
    echo "\nEstrutura final da tabela:\n";
    $stmt = $pdo->query("DESCRIBE comercial_produtos");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "  ✅ {$row['Field']} ({$row['Type']})\n";
    }
    
    echo "\n=== CORREÇÃO CONCLUÍDA COM SUCESSO! ===\n";
    
} catch (Exception $e) {
    echo "❌ ERRO: " . $e->getMessage() . "\n";
}
?>