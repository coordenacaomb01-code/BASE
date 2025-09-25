<?php
/**
 * Script de Instalação Completa - Sistema Comercial
 * Cria todas as tabelas necessárias para o módulo comercial
 */

echo "=== INSTALAÇÃO COMPLETA - SISTEMA COMERCIAL ===\n";
echo "Criando todas as tabelas necessárias...\n\n";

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

    // 1. Criar tabela de clientes comerciais
    echo "Criando tabela 'comercial_clientes'...\n";
    $sql_clientes = "
    CREATE TABLE IF NOT EXISTS comercial_clientes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(255) NOT NULL,
        razao_social VARCHAR(255),
        cnpj VARCHAR(18),
        cpf VARCHAR(14),
        email VARCHAR(255),
        telefone VARCHAR(20),
        celular VARCHAR(20),
        endereco TEXT,
        cidade VARCHAR(100),
        estado VARCHAR(2),
        cep VARCHAR(10),
        responsavel VARCHAR(255),
        observacoes TEXT,
        status ENUM('ativo', 'inativo', 'prospeccao') DEFAULT 'ativo',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql_clientes);
    echo "✅ Tabela 'comercial_clientes' criada!\n";

    // 2. Criar tabela de templates comerciais
    echo "Criando tabela 'comercial_templates'...\n";
    $sql_templates = "
    CREATE TABLE IF NOT EXISTS comercial_templates (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(255) NOT NULL,
        tipo ENUM('proposta', 'contrato', 'orcamento', 'email') NOT NULL,
        conteudo LONGTEXT,
        variaveis JSON,
        ativo BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql_templates);
    echo "✅ Tabela 'comercial_templates' criada!\n";

    // 3. Criar tabela de orçamentos
    echo "Criando tabela 'comercial_orcamentos'...\n";
    $sql_orcamentos = "
    CREATE TABLE IF NOT EXISTS comercial_orcamentos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        cliente_id INT,
        numero VARCHAR(50) UNIQUE,
        titulo VARCHAR(255),
        descricao TEXT,
        valor_total DECIMAL(10,2) DEFAULT 0.00,
        status ENUM('rascunho', 'enviado', 'aprovado', 'rejeitado', 'vencido') DEFAULT 'rascunho',
        data_vencimento DATE,
        observacoes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (cliente_id) REFERENCES comercial_clientes(id) ON DELETE SET NULL
    )";
    $pdo->exec($sql_orcamentos);
    echo "✅ Tabela 'comercial_orcamentos' criada!\n";

    // 4. Criar tabela de itens de orçamento
    echo "Criando tabela 'comercial_orcamento_itens'...\n";
    $sql_orcamento_itens = "
    CREATE TABLE IF NOT EXISTS comercial_orcamento_itens (
        id INT AUTO_INCREMENT PRIMARY KEY,
        orcamento_id INT NOT NULL,
        descricao VARCHAR(255) NOT NULL,
        quantidade DECIMAL(8,2) DEFAULT 1.00,
        valor_unitario DECIMAL(8,2) DEFAULT 0.00,
        valor_total DECIMAL(10,2) DEFAULT 0.00,
        observacoes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (orcamento_id) REFERENCES comercial_orcamentos(id) ON DELETE CASCADE
    )";
    $pdo->exec($sql_orcamento_itens);
    echo "✅ Tabela 'comercial_orcamento_itens' criada!\n";

    // 5. Criar tabela de prospecções
    echo "Criando tabela 'comercial_prospeccoes'...\n";
    $sql_prospeccoes = "
    CREATE TABLE IF NOT EXISTS comercial_prospeccoes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        cliente_id INT,
        origem ENUM('indicacao', 'site', 'telefone', 'email', 'redes_sociais', 'feira', 'outros') DEFAULT 'outros',
        status ENUM('novo', 'contatado', 'interessado', 'proposta_enviada', 'fechado', 'perdido') DEFAULT 'novo',
        prioridade ENUM('baixa', 'media', 'alta', 'urgente') DEFAULT 'media',
        valor_estimado DECIMAL(10,2),
        data_contato DATE,
        proximo_contato DATE,
        observacoes TEXT,
        vendedor VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (cliente_id) REFERENCES comercial_clientes(id) ON DELETE SET NULL
    )";
    $pdo->exec($sql_prospeccoes);
    echo "✅ Tabela 'comercial_prospeccoes' criada!\n";

    // 6. Criar tabela de usuários (se não existir)
    echo "Criando tabela 'users'...\n";
    $sql_users = "
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'vendedor', 'tecnico', 'financeiro') DEFAULT 'vendedor',
        active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql_users);
    echo "✅ Tabela 'users' criada!\n";

    // 7. Inserir dados de exemplo
    echo "\nInserindo dados de exemplo...\n";
    
    // Clientes de exemplo
    $stmt = $pdo->prepare("INSERT IGNORE INTO comercial_clientes (nome, razao_social, cnpj, email, telefone, cidade, estado, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $clientes_exemplo = [
        ['Indústria ABC S/A', 'ABC Indústria e Comércio S/A', '11.222.333/0001-44', 'contato@abc.com.br', '(11) 3333-4444', 'São Paulo', 'SP', 'ativo'],
        ['Comércio XYZ Ltda', 'XYZ Comércio de Equipamentos Ltda', '22.333.444/0001-55', 'vendas@xyz.com.br', '(11) 4444-5555', 'São Paulo', 'SP', 'ativo'],
        ['Empresa DEF ME', 'DEF Microempresa', null, 'def@email.com', '(11) 5555-6666', 'São Paulo', 'SP', 'prospeccao']
    ];
    
    foreach ($clientes_exemplo as $cliente) {
        $stmt->execute($cliente);
        echo "  ✅ Cliente adicionado: {$cliente[0]}\n";
    }
    
    // Templates de exemplo
    $stmt = $pdo->prepare("INSERT IGNORE INTO comercial_templates (nome, tipo, conteudo, ativo) VALUES (?, ?, ?, ?)");
    $templates_exemplo = [
        ['Proposta Padrão CFTV', 'proposta', 'Proposta para instalação de sistema CFTV...', true],
        ['Orçamento Alarme', 'orcamento', 'Orçamento para sistema de alarme...', true],
        ['Email Follow-up', 'email', 'Caro cliente, entramos em contato para...', true]
    ];
    
    foreach ($templates_exemplo as $template) {
        $stmt->execute($template);
        echo "  ✅ Template adicionado: {$template[0]}\n";
    }
    
    // Usuário admin padrão
    $stmt = $pdo->prepare("INSERT IGNORE INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt->execute(['Administrador', 'admin@sistema.com', $password_hash, 'admin']);
    echo "  ✅ Usuário admin criado (email: admin@sistema.com, senha: admin123)\n";

    echo "\n=== INSTALAÇÃO CONCLUÍDA COM SUCESSO! ===\n";
    echo "Resumo:\n";
    echo "- 6 tabelas do sistema comercial criadas\n";
    echo "- 3 clientes de exemplo inseridos\n";
    echo "- 3 templates de exemplo inseridos\n";
    echo "- 1 usuário administrador criado\n";
    echo "- Sistema pronto para uso!\n\n";

    // Verificar dados inseridos
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM comercial_clientes");
    $total_clientes = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    echo "Total de clientes no banco: $total_clientes\n";
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM sesmt_documentos_tipos");
    $total_documentos = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    echo "Total de tipos de documentos SESMT: $total_documentos\n";

} catch (Exception $e) {
    echo "❌ ERRO: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nScript finalizado com sucesso!\n";
echo "Agora você pode acessar: http://localhost:8080/Sistema/public/comercial/clientes\n";
?>