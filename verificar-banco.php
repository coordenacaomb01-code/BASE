<?php
/**
 * Script para verificar bancos de dados disponíveis
 */

echo "=== VERIFICAÇÃO DE BANCOS DISPONÍVEIS ===\n";

try {
    // Conectar sem especificar banco
    $pdo = new PDO("mysql:host=localhost;charset=utf8", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Conexão MySQL estabelecida!\n\n";
    
    // Listar bancos
    echo "Bancos de dados disponíveis:\n";
    $stmt = $pdo->query("SHOW DATABASES");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "  - " . $row['Database'] . "\n";
    }
    
    // Verificar se existe banco 'sistema'
    $stmt = $pdo->query("SHOW DATABASES LIKE 'sistema'");
    if ($stmt->rowCount() === 0) {
        echo "\n❌ Banco 'sistema' não existe!\n";
        echo "Criando banco 'sistema'...\n";
        
        $pdo->exec("CREATE DATABASE sistema CHARACTER SET utf8 COLLATE utf8_general_ci");
        echo "✅ Banco 'sistema' criado com sucesso!\n";
    } else {
        echo "\n✅ Banco 'sistema' já existe!\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERRO: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nVerificação concluída!\n";
?>