<?php
/**
 * Script de Instalação - Tabelas Comerciais Adicionais
 * Adiciona tabelas que ainda estão faltando no sistema
 */

echo "=== INSTALAÇÃO - TABELAS COMERCIAIS ADICIONAIS ===\n";
echo "Adicionando tabelas faltantes...\n\n";

try {
    // Configurações de conexão
    $host = 'localhost';
    $dbname = 'sistema';
    $username = 'root';
    $password = '';
    
    echo "Conectando ao banco de dados...\n";
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✅ Conexão estabelecida com sucesso!\n\n";

    // 1. Criar tabela de produtos comerciais
    echo "Criando tabela 'comercial_produtos'...\n";
    $sql_produtos = "
    CREATE TABLE IF NOT EXISTS comercial_produtos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        codigo VARCHAR(50) UNIQUE,
        nome VARCHAR(255) NOT NULL,
        descricao TEXT,
        categoria VARCHAR(100),
        subcategoria VARCHAR(100),
        marca VARCHAR(100),
        modelo VARCHAR(100),
        unidade_medida ENUM('UN', 'M', 'M2', 'M3', 'KG', 'PCT', 'CX', 'HR') DEFAULT 'UN',
        preco_custo DECIMAL(10,2) DEFAULT 0.00,
        preco_venda DECIMAL(10,2) DEFAULT 0.00,
        margem_lucro DECIMAL(5,2) DEFAULT 0.00,
        estoque_minimo INT DEFAULT 0,
        estoque_atual INT DEFAULT 0,
        peso DECIMAL(8,3),
        dimensoes VARCHAR(100),
        fornecedor VARCHAR(255),
        observacoes TEXT,
        ativo BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql_produtos);
    echo "✅ Tabela 'comercial_produtos' criada!\n";

    // 2. Criar tabela de categorias de produtos
    echo "Criando tabela 'comercial_categorias'...\n";
    $sql_categorias = "
    CREATE TABLE IF NOT EXISTS comercial_categorias (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100) NOT NULL,
        descricao TEXT,
        categoria_pai_id INT,
        ativo BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (categoria_pai_id) REFERENCES comercial_categorias(id) ON DELETE SET NULL
    )";
    $pdo->exec($sql_categorias);
    echo "✅ Tabela 'comercial_categorias' criada!\n";

    // 3. Criar tabela de fornecedores
    echo "Criando tabela 'comercial_fornecedores'...\n";
    $sql_fornecedores = "
    CREATE TABLE IF NOT EXISTS comercial_fornecedores (
        id INT AUTO_INCREMENT PRIMARY KEY,
        razao_social VARCHAR(255) NOT NULL,
        nome_fantasia VARCHAR(255),
        cnpj VARCHAR(18),
        inscricao_estadual VARCHAR(20),
        email VARCHAR(255),
        telefone VARCHAR(20),
        contato_comercial VARCHAR(255),
        endereco TEXT,
        cidade VARCHAR(100),
        estado VARCHAR(2),
        cep VARCHAR(10),
        banco VARCHAR(100),
        agencia VARCHAR(20),
        conta VARCHAR(30),
        observacoes TEXT,
        ativo BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql_fornecedores);
    echo "✅ Tabela 'comercial_fornecedores' criada!\n";

    // 4. Criar tabela de vendas
    echo "Criando tabela 'comercial_vendas'...\n";
    $sql_vendas = "
    CREATE TABLE IF NOT EXISTS comercial_vendas (
        id INT AUTO_INCREMENT PRIMARY KEY,
        numero VARCHAR(50) UNIQUE,
        cliente_id INT,
        vendedor_id INT,
        data_venda DATE,
        valor_bruto DECIMAL(10,2) DEFAULT 0.00,
        desconto DECIMAL(10,2) DEFAULT 0.00,
        valor_total DECIMAL(10,2) DEFAULT 0.00,
        forma_pagamento ENUM('dinheiro', 'pix', 'cartao_credito', 'cartao_debito', 'boleto', 'transferencia') DEFAULT 'dinheiro',
        status ENUM('pendente', 'confirmada', 'entregue', 'cancelada') DEFAULT 'pendente',
        observacoes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (cliente_id) REFERENCES comercial_clientes(id) ON DELETE SET NULL,
        FOREIGN KEY (vendedor_id) REFERENCES users(id) ON DELETE SET NULL
    )";
    $pdo->exec($sql_vendas);
    echo "✅ Tabela 'comercial_vendas' criada!\n";

    // 5. Criar tabela de itens de venda
    echo "Criando tabela 'comercial_venda_itens'...\n";
    $sql_venda_itens = "
    CREATE TABLE IF NOT EXISTS comercial_venda_itens (
        id INT AUTO_INCREMENT PRIMARY KEY,
        venda_id INT NOT NULL,
        produto_id INT,
        descricao VARCHAR(255) NOT NULL,
        quantidade DECIMAL(8,2) DEFAULT 1.00,
        preco_unitario DECIMAL(8,2) DEFAULT 0.00,
        desconto DECIMAL(8,2) DEFAULT 0.00,
        preco_total DECIMAL(10,2) DEFAULT 0.00,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (venda_id) REFERENCES comercial_vendas(id) ON DELETE CASCADE,
        FOREIGN KEY (produto_id) REFERENCES comercial_produtos(id) ON DELETE SET NULL
    )";
    $pdo->exec($sql_venda_itens);
    echo "✅ Tabela 'comercial_venda_itens' criada!\n";

    // 6. Criar tabela de contratos
    echo "Criando tabela 'comercial_contratos'...\n";
    $sql_contratos = "
    CREATE TABLE IF NOT EXISTS comercial_contratos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        numero VARCHAR(50) UNIQUE,
        cliente_id INT,
        tipo ENUM('servico', 'produto', 'manutencao', 'consultoria') DEFAULT 'servico',
        titulo VARCHAR(255),
        descricao TEXT,
        valor_total DECIMAL(10,2) DEFAULT 0.00,
        data_inicio DATE,
        data_fim DATE,
        data_vencimento DATE,
        status ENUM('rascunho', 'ativo', 'suspenso', 'finalizado', 'cancelado') DEFAULT 'rascunho',
        renovacao_automatica BOOLEAN DEFAULT FALSE,
        observacoes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (cliente_id) REFERENCES comercial_clientes(id) ON DELETE SET NULL
    )";
    $pdo->exec($sql_contratos);
    echo "✅ Tabela 'comercial_contratos' criada!\n";

    // 7. Inserir dados de exemplo
    echo "\nInserindo dados de exemplo...\n";
    
    // Categorias de exemplo
    $stmt = $pdo->prepare("INSERT IGNORE INTO comercial_categorias (nome, descricao) VALUES (?, ?)");
    $categorias_exemplo = [
        ['CFTV', 'Equipamentos de Circuito Fechado de TV'],
        ['Alarmes', 'Sistemas de Alarme e Detecção'],
        ['Controle de Acesso', 'Equipamentos para Controle de Acesso'],
        ['Telecomunicações', 'Equipamentos de Comunicação'],
        ['Cabeamento', 'Cabos e Conectores'],
        ['Ferramentas', 'Ferramentas e Equipamentos de Instalação']
    ];
    
    foreach ($categorias_exemplo as $categoria) {
        $stmt->execute($categoria);
        echo "  ✅ Categoria adicionada: {$categoria[0]}\n";
    }
    
    // Produtos de exemplo
    $stmt = $pdo->prepare("INSERT IGNORE INTO comercial_produtos (codigo, nome, descricao, categoria, preco_custo, preco_venda, estoque_atual, ativo) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $produtos_exemplo = [
        ['CAM001', 'Câmera IP 2MP', 'Câmera IP Full HD com visão noturna', 'CFTV', 150.00, 250.00, 20, true],
        ['CAM002', 'Câmera Dome 4MP', 'Câmera dome vandal proof 4 megapixels', 'CFTV', 280.00, 450.00, 15, true],
        ['DVR001', 'DVR 8 Canais', 'DVR 8 canais Full HD com HD 1TB', 'CFTV', 320.00, 580.00, 8, true],
        ['ALM001', 'Central de Alarme', 'Central 8 zonas com discadora', 'Alarmes', 80.00, 150.00, 12, true],
        ['SEN001', 'Sensor Presença', 'Sensor infravermelho passivo', 'Alarmes', 25.00, 45.00, 50, true],
        ['CAB001', 'Cabo Coaxial RG59', 'Cabo coaxial para CFTV - rolo 100m', 'Cabeamento', 120.00, 200.00, 25, true],
        ['CON001', 'Conector BNC', 'Conector BNC macho para câmeras', 'Cabeamento', 2.50, 5.00, 200, true],
        ['FON001', 'Fonte 12V 5A', 'Fonte chaveada 12V 5 amperes', 'CFTV', 35.00, 65.00, 30, true]
    ];
    
    foreach ($produtos_exemplo as $produto) {
        $stmt->execute($produto);
        echo "  ✅ Produto adicionado: {$produto[1]}\n";
    }
    
    // Fornecedores de exemplo
    $stmt = $pdo->prepare("INSERT IGNORE INTO comercial_fornecedores (razao_social, nome_fantasia, cnpj, email, telefone, contato_comercial, ativo) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $fornecedores_exemplo = [
        ['TechSecurity Equipamentos Ltda', 'TechSecurity', '12.345.678/0001-90', 'vendas@techsecurity.com.br', '(11) 3456-7890', 'João Vendas', true],
        ['Alarmes Brasil S/A', 'Alarmes Brasil', '23.456.789/0001-01', 'comercial@alarmesbrasil.com.br', '(11) 4567-8901', 'Maria Comercial', true],
        ['Cabos & Conectores Ind.', 'C&C Indústria', '34.567.890/0001-12', 'pedidos@cabosconectores.com.br', '(11) 5678-9012', 'Pedro Industrial', true]
    ];
    
    foreach ($fornecedores_exemplo as $fornecedor) {
        $stmt->execute($fornecedor);
        echo "  ✅ Fornecedor adicionado: {$fornecedor[1]}\n";
    }

    echo "\n=== INSTALAÇÃO CONCLUÍDA COM SUCESSO! ===\n";
    echo "Resumo das novas tabelas:\n";
    echo "- comercial_produtos (8 produtos exemplo)\n";
    echo "- comercial_categorias (6 categorias)\n";
    echo "- comercial_fornecedores (3 fornecedores)\n";
    echo "- comercial_vendas (estrutura completa)\n";
    echo "- comercial_venda_itens (itens de venda)\n";
    echo "- comercial_contratos (contratos de serviço)\n\n";

    // Verificar dados inseridos
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM comercial_produtos");
    $total_produtos = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    echo "Total de produtos no banco: $total_produtos\n";
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM comercial_categorias");
    $total_categorias = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    echo "Total de categorias no banco: $total_categorias\n";

} catch (Exception $e) {
    echo "❌ ERRO: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nScript finalizado com sucesso!\n";
echo "Sistema comercial agora possui todas as tabelas necessárias!\n";
?>