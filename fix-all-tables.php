<?php
/**
 * SCRIPT COMPLETO DE REVISÃO E CORREÇÃO DE TODAS AS TABELAS
 * Verifica e corrige todas as estruturas de tabelas do sistema
 */

echo "=== REVISÃO COMPLETA DE TODAS AS TABELAS ===\n";
echo "Verificando e corrigindo estruturas...\n\n";

try {
    $pdo = new PDO("mysql:host=localhost;dbname=sistema;charset=utf8", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Conectado ao banco de dados\n\n";

    // ============ TABELA COMERCIAL_CLIENTES ============
    echo "🔍 Verificando tabela 'comercial_clientes'...\n";
    
    // Verificar se tabela existe
    $stmt = $pdo->query("SHOW TABLES LIKE 'comercial_clientes'");
    if ($stmt->rowCount() === 0) {
        echo "❌ Tabela não existe, criando...\n";
        $sql = "CREATE TABLE comercial_clientes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(255) NOT NULL,
            nome_fantasia VARCHAR(255),
            razao_social VARCHAR(255),
            cnpj VARCHAR(18),
            cpf VARCHAR(14),
            inscricao_estadual VARCHAR(20),
            email VARCHAR(255),
            telefone VARCHAR(20),
            celular VARCHAR(20),
            endereco TEXT,
            numero VARCHAR(10),
            complemento VARCHAR(100),
            bairro VARCHAR(100),
            cidade VARCHAR(100),
            estado VARCHAR(2),
            cep VARCHAR(10),
            responsavel VARCHAR(255),
            cargo_responsavel VARCHAR(100),
            email_responsavel VARCHAR(255),
            telefone_responsavel VARCHAR(20),
            observacoes TEXT,
            segmento VARCHAR(100),
            porte ENUM('micro', 'pequeno', 'medio', 'grande') DEFAULT 'micro',
            funcionarios INT DEFAULT 0,
            faturamento_anual DECIMAL(15,2),
            site VARCHAR(255),
            redes_sociais TEXT,
            data_fundacao DATE,
            status ENUM('ativo', 'inativo', 'prospeccao', 'bloqueado') DEFAULT 'ativo',
            origem ENUM('indicacao', 'site', 'telefone', 'email', 'redes_sociais', 'feira', 'outros') DEFAULT 'outros',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )";
        $pdo->exec($sql);
        echo "✅ Tabela criada!\n";
    } else {
        // Verificar e adicionar colunas faltantes
        $stmt = $pdo->query("DESCRIBE comercial_clientes");
        $colunas_existentes = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $colunas_existentes[] = $row['Field'];
        }
        
        $colunas_necessarias = [
            'nome_fantasia' => "VARCHAR(255)",
            'inscricao_estadual' => "VARCHAR(20)",
            'numero' => "VARCHAR(10)",
            'complemento' => "VARCHAR(100)",
            'bairro' => "VARCHAR(100)",
            'cargo_responsavel' => "VARCHAR(100)",
            'email_responsavel' => "VARCHAR(255)",
            'telefone_responsavel' => "VARCHAR(20)",
            'segmento' => "VARCHAR(100)",
            'porte' => "ENUM('micro', 'pequeno', 'medio', 'grande') DEFAULT 'micro'",
            'funcionarios' => "INT DEFAULT 0",
            'faturamento_anual' => "DECIMAL(15,2)",
            'site' => "VARCHAR(255)",
            'redes_sociais' => "TEXT",
            'data_fundacao' => "DATE",
            'origem' => "ENUM('indicacao', 'site', 'telefone', 'email', 'redes_sociais', 'feira', 'outros') DEFAULT 'outros'"
        ];
        
        foreach ($colunas_necessarias as $coluna => $definicao) {
            if (!in_array($coluna, $colunas_existentes)) {
                echo "  Adicionando coluna '$coluna'...\n";
                $pdo->exec("ALTER TABLE comercial_clientes ADD COLUMN $coluna $definicao");
            }
        }
        echo "✅ Tabela 'comercial_clientes' atualizada!\n";
    }

    // ============ TABELA COMERCIAL_PRODUTOS ============
    echo "\n🔍 Verificando tabela 'comercial_produtos'...\n";
    
    $stmt = $pdo->query("DESCRIBE comercial_produtos");
    $colunas_existentes = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $colunas_existentes[] = $row['Field'];
    }
    
    $colunas_necessarias = [
        'tipo' => "ENUM('produto', 'servico') DEFAULT 'produto'",
        'status' => "ENUM('ativo', 'inativo', 'descontinuado') DEFAULT 'ativo'",
        'imagem' => "VARCHAR(255)",
        'tags' => "TEXT",
        'ncm' => "VARCHAR(10)",
        'origem' => "ENUM('nacional', 'importado') DEFAULT 'nacional'",
        'codigo_barras' => "VARCHAR(50)",
        'garantia_meses' => "INT DEFAULT 0",
        'peso_liquido' => "DECIMAL(8,3)",
        'peso_bruto' => "DECIMAL(8,3)",
        'largura' => "DECIMAL(8,2)",
        'altura' => "DECIMAL(8,2)",
        'profundidade' => "DECIMAL(8,2)"
    ];
    
    foreach ($colunas_necessarias as $coluna => $definicao) {
        if (!in_array($coluna, $colunas_existentes)) {
            echo "  Adicionando coluna '$coluna' em produtos...\n";
            $pdo->exec("ALTER TABLE comercial_produtos ADD COLUMN $coluna $definicao");
        }
    }
    echo "✅ Tabela 'comercial_produtos' atualizada!\n";

    // ============ TABELA COMERCIAL_ORCAMENTOS ============
    echo "\n🔍 Verificando tabela 'comercial_orcamentos'...\n";
    
    $stmt = $pdo->query("DESCRIBE comercial_orcamentos");
    $colunas_existentes = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $colunas_existentes[] = $row['Field'];
    }
    
    $colunas_necessarias = [
        'vendedor_id' => "INT",
        'prazo_entrega' => "INT DEFAULT 0",
        'condicoes_pagamento' => "TEXT",
        'validade_dias' => "INT DEFAULT 30",
        'desconto_percentual' => "DECIMAL(5,2) DEFAULT 0.00",
        'desconto_valor' => "DECIMAL(10,2) DEFAULT 0.00",
        'frete' => "DECIMAL(10,2) DEFAULT 0.00",
        'impostos' => "DECIMAL(10,2) DEFAULT 0.00",
        'margem_lucro' => "DECIMAL(5,2) DEFAULT 0.00"
    ];
    
    foreach ($colunas_necessarias as $coluna => $definicao) {
        if (!in_array($coluna, $colunas_existentes)) {
            echo "  Adicionando coluna '$coluna' em orçamentos...\n";
            $pdo->exec("ALTER TABLE comercial_orcamentos ADD COLUMN $coluna $definicao");
        }
    }
    echo "✅ Tabela 'comercial_orcamentos' atualizada!\n";

    // ============ TABELA COMERCIAL_TEMPLATES ============
    echo "\n🔍 Verificando tabela 'comercial_templates'...\n";
    
    $stmt = $pdo->query("DESCRIBE comercial_templates");
    $colunas_existentes = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $colunas_existentes[] = $row['Field'];
    }
    
    $colunas_necessarias = [
        'categoria' => "VARCHAR(100)",
        'tags' => "TEXT",
        'versao' => "VARCHAR(10) DEFAULT '1.0'",
        'autor' => "VARCHAR(255)",
        'uso_contador' => "INT DEFAULT 0",
        'ultima_utilizacao' => "DATETIME"
    ];
    
    foreach ($colunas_necessarias as $coluna => $definicao) {
        if (!in_array($coluna, $colunas_existentes)) {
            echo "  Adicionando coluna '$coluna' em templates...\n";
            $pdo->exec("ALTER TABLE comercial_templates ADD COLUMN $coluna $definicao");
        }
    }
    echo "✅ Tabela 'comercial_templates' atualizada!\n";

    // ============ TABELA COMERCIAL_PROSPECCOES ============
    echo "\n🔍 Verificando tabela 'comercial_prospeccoes'...\n";
    
    $stmt = $pdo->query("DESCRIBE comercial_prospeccoes");
    $colunas_existentes = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $colunas_existentes[] = $row['Field'];
    }
    
    $colunas_necessarias = [
        'contatos_realizados' => "INT DEFAULT 0",
        'ultimo_contato' => "DATETIME",
        'meio_contato' => "ENUM('telefone', 'email', 'whatsapp', 'presencial', 'outros') DEFAULT 'telefone'",
        'temperatura' => "ENUM('frio', 'morno', 'quente') DEFAULT 'frio'",
        'probabilidade' => "DECIMAL(5,2) DEFAULT 0.00",
        'concorrentes' => "TEXT",
        'prazo_decisao' => "DATE",
        'orcamento_enviado' => "BOOLEAN DEFAULT FALSE",
        'proposta_enviada' => "BOOLEAN DEFAULT FALSE"
    ];
    
    foreach ($colunas_necessarias as $coluna => $definicao) {
        if (!in_array($coluna, $colunas_existentes)) {
            echo "  Adicionando coluna '$coluna' em prospecções...\n";
            $pdo->exec("ALTER TABLE comercial_prospeccoes ADD COLUMN $coluna $definicao");
        }
    }
    echo "✅ Tabela 'comercial_prospeccoes' atualizada!\n";

    // ============ TABELA COMERCIAL_FORNECEDORES ============
    echo "\n🔍 Verificando tabela 'comercial_fornecedores'...\n";
    
    $stmt = $pdo->query("DESCRIBE comercial_fornecedores");
    $colunas_existentes = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $colunas_existentes[] = $row['Field'];
    }
    
    $colunas_necessarias = [
        'numero' => "VARCHAR(10)",
        'complemento' => "VARCHAR(100)",
        'bairro' => "VARCHAR(100)",
        'site' => "VARCHAR(255)",
        'prazo_pagamento' => "INT DEFAULT 30",
        'condicoes_especiais' => "TEXT",
        'avaliacao' => "ENUM('excelente', 'bom', 'regular', 'ruim') DEFAULT 'bom'",
        'categoria' => "VARCHAR(100)"
    ];
    
    foreach ($colunas_necessarias as $coluna => $definicao) {
        if (!in_array($coluna, $colunas_existentes)) {
            echo "  Adicionando coluna '$coluna' em fornecedores...\n";
            $pdo->exec("ALTER TABLE comercial_fornecedores ADD COLUMN $coluna $definicao");
        }
    }
    echo "✅ Tabela 'comercial_fornecedores' atualizada!\n";

    // ============ TABELA USERS ============
    echo "\n🔍 Verificando tabela 'users'...\n";
    
    $stmt = $pdo->query("DESCRIBE users");
    $colunas_existentes = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $colunas_existentes[] = $row['Field'];
    }
    
    $colunas_necessarias = [
        'telefone' => "VARCHAR(20)",
        'endereco' => "TEXT",
        'data_nascimento' => "DATE",
        'cpf' => "VARCHAR(14)",
        'cargo' => "VARCHAR(100)",
        'salario' => "DECIMAL(10,2)",
        'data_admissao' => "DATE",
        'foto' => "VARCHAR(255)",
        'status' => "ENUM('ativo', 'inativo', 'licenca', 'ferias') DEFAULT 'ativo'",
        'ultimo_login' => "DATETIME"
    ];
    
    foreach ($colunas_necessarias as $coluna => $definicao) {
        if (!in_array($coluna, $colunas_existentes)) {
            echo "  Adicionando coluna '$coluna' em users...\n";
            $pdo->exec("ALTER TABLE users ADD COLUMN $coluna $definicao");
        }
    }
    echo "✅ Tabela 'users' atualizada!\n";

    // ============ ATUALIZAR DADOS EXISTENTES ============
    echo "\n🔄 Atualizando dados existentes...\n";
    
    // Atualizar clientes
    $pdo->exec("UPDATE comercial_clientes SET nome_fantasia = nome WHERE nome_fantasia IS NULL OR nome_fantasia = ''");
    $pdo->exec("UPDATE comercial_clientes SET porte = 'micro' WHERE porte IS NULL OR porte = ''");
    $pdo->exec("UPDATE comercial_clientes SET origem = 'outros' WHERE origem IS NULL OR origem = ''");
    echo "  ✅ Clientes atualizados\n";
    
    // Atualizar produtos
    $pdo->exec("UPDATE comercial_produtos SET tipo = 'produto' WHERE tipo IS NULL OR tipo = ''");
    $pdo->exec("UPDATE comercial_produtos SET status = 'ativo' WHERE status IS NULL OR status = ''");
    $pdo->exec("UPDATE comercial_produtos SET origem = 'nacional' WHERE origem IS NULL OR origem = ''");
    echo "  ✅ Produtos atualizados\n";
    
    // Atualizar users
    $pdo->exec("UPDATE users SET status = 'ativo' WHERE status IS NULL OR status = ''");
    echo "  ✅ Usuários atualizados\n";

    echo "\n=== REVISÃO COMPLETA FINALIZADA! ===\n";
    echo "Todas as tabelas foram verificadas e corrigidas.\n";
    echo "O sistema agora deve funcionar sem erros de colunas faltantes.\n\n";

    // Verificar estatísticas finais
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM comercial_clientes");
    $total_clientes = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM comercial_produtos");
    $total_produtos = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    echo "📊 Estatísticas finais:\n";
    echo "  - Clientes: $total_clientes\n";
    echo "  - Produtos: $total_produtos\n";
    echo "  - Todas as estruturas de tabelas corrigidas!\n";

} catch (Exception $e) {
    echo "❌ ERRO: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
    exit(1);
}

echo "\nSistema pronto para uso! 🚀\n";
?>