<?php
/**
 * Script de Instalação - Sistema SESMT
 * Executa a criação das tabelas necessárias para o módulo SESMT
 */

echo "=== INSTALAÇÃO SISTEMA SESMT ===\n";
echo "Iniciando instalação...\n\n";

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

    // 1. Criar tabela de tipos de documentos SESMT
    echo "Criando tabela 'sesmt_documentos_tipos'...\n";
    $sql1 = "
    CREATE TABLE IF NOT EXISTS sesmt_documentos_tipos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100) NOT NULL,
        descricao TEXT,
        obrigatorio_por_nr BOOLEAN DEFAULT FALSE,
        nr_relacionada VARCHAR(10),
        validade_meses INT DEFAULT 12,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql1);
    echo "✅ Tabela 'sesmt_documentos_tipos' criada!\n";

    // 2. Criar tabela de exigências por cliente
    echo "Criando tabela 'sesmt_cliente_exigencias'...\n";
    $sql2 = "
    CREATE TABLE IF NOT EXISTS sesmt_cliente_exigencias (
        id INT AUTO_INCREMENT PRIMARY KEY,
        cliente_id INT NOT NULL,
        documento_tipo_id INT NOT NULL,
        obrigatorio BOOLEAN DEFAULT TRUE,
        observacoes TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (documento_tipo_id) REFERENCES sesmt_documentos_tipos(id),
        UNIQUE KEY unique_cliente_documento (cliente_id, documento_tipo_id)
    )";
    $pdo->exec($sql2);
    echo "✅ Tabela 'sesmt_cliente_exigencias' criada!\n";

    // 3. Criar tabela de documentos dos técnicos
    echo "Criando tabela 'tecnicos_documentos'...\n";
    $sql3 = "
    CREATE TABLE IF NOT EXISTS tecnicos_documentos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        tecnico_id INT NOT NULL,
        documento_tipo_id INT NOT NULL,
        numero_documento VARCHAR(50),
        data_emissao DATE,
        data_vencimento DATE,
        arquivo_path VARCHAR(255),
        status ENUM('valido', 'vencido', 'vencendo') DEFAULT 'valido',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (documento_tipo_id) REFERENCES sesmt_documentos_tipos(id),
        UNIQUE KEY unique_tecnico_documento (tecnico_id, documento_tipo_id)
    )";
    $pdo->exec($sql3);
    echo "✅ Tabela 'tecnicos_documentos' criada!\n";

    // 4. Inserir tipos de documentos padrão
    echo "\nInserindo tipos de documentos padrão...\n";
    
    $documentos_tipos = [
        ['NR-10', 'Segurança em Instalações e Serviços em Eletricidade', true, 'NR-10', 24],
        ['NR-35', 'Trabalho em Altura', true, 'NR-35', 24],
        ['NR-33', 'Segurança e Saúde nos Trabalhos em Espaços Confinados', true, 'NR-33', 12],
        ['NR-6', 'Equipamento de Proteção Individual - EPI', true, 'NR-6', 12],
        ['ASO', 'Atestado de Saúde Ocupacional', true, null, 12],
        ['CNH', 'Carteira Nacional de Habilitação', false, null, 60],
        ['Certidão Criminal', 'Certidão de Antecedentes Criminais', false, null, 6],
        ['Curso Técnico', 'Certificado de Curso Técnico', false, null, 0],
        ['CREA', 'Registro no Conselho Regional de Engenharia', false, null, 12],
        ['Atestado Médico', 'Atestado Médico Geral', false, null, 6]
    ];

    $stmt = $pdo->prepare("INSERT IGNORE INTO sesmt_documentos_tipos (nome, descricao, obrigatorio_por_nr, nr_relacionada, validade_meses) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($documentos_tipos as $doc) {
        $stmt->execute($doc);
        echo "  ✅ Tipo adicionado: {$doc[0]}\n";
    }

    echo "\n=== INSTALAÇÃO CONCLUÍDA COM SUCESSO! ===\n";
    echo "Resumo:\n";
    echo "- 3 tabelas criadas\n";
    echo "- " . count($documentos_tipos) . " tipos de documentos inseridos\n";
    echo "- Sistema SESMT pronto para uso\n\n";

    // Verificar dados inseridos
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM sesmt_documentos_tipos");
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    echo "Total de tipos de documentos no banco: $total\n";

} catch (Exception $e) {
    echo "❌ ERRO: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nScript finalizado com sucesso!\n";
?>