-- Tabelas do módulo Comercial
-- Execute este arquivo após a criação das tabelas base do sistema

-- Tabela de clientes
CREATE TABLE IF NOT EXISTS clientes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(255) NOT NULL,
    razao_social VARCHAR(255),
    cnpj VARCHAR(18),
    cpf VARCHAR(14),
    inscricao_estadual VARCHAR(50),
    inscricao_municipal VARCHAR(50),
    email VARCHAR(255),
    telefone VARCHAR(20),
    celular VARCHAR(20),
    website VARCHAR(255),
    
    -- Endereço
    cep VARCHAR(10),
    endereco VARCHAR(255),
    numero VARCHAR(20),
    complemento VARCHAR(100),
    bairro VARCHAR(100),
    cidade VARCHAR(100),
    estado VARCHAR(2),
    
    -- Informações comerciais
    segmento VARCHAR(100),
    porte ENUM('micro', 'pequena', 'media', 'grande') DEFAULT 'micro',
    faturamento_anual DECIMAL(15,2),
    numero_funcionarios INT,
    
    -- Dados do contato principal
    contato_nome VARCHAR(255),
    contato_cargo VARCHAR(100),
    contato_email VARCHAR(255),
    contato_telefone VARCHAR(20),
    
    -- Status e observações
    status ENUM('ativo', 'inativo', 'suspenso') DEFAULT 'ativo',
    observacoes TEXT,
    
    -- Auditoria
    created_by INT,
    updated_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_cnpj (cnpj),
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_segmento (segmento)
);

-- Tabela de templates de orçamento
CREATE TABLE IF NOT EXISTS templates_orcamento (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(255) NOT NULL,
    descricao TEXT,
    categoria ENUM('servicos', 'produtos', 'consultoria', 'manutencao', 'desenvolvimento') NOT NULL,
    status ENUM('ativo', 'inativo') DEFAULT 'ativo',
    
    -- Configurações do template
    validade_dias INT DEFAULT 30,
    observacoes_padrao TEXT,
    termos_condicoes TEXT,
    
    -- Auditoria
    created_by INT,
    updated_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_categoria (categoria),
    INDEX idx_status (status)
);

-- Tabela de itens dos templates
CREATE TABLE IF NOT EXISTS template_itens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    template_id INT NOT NULL,
    descricao TEXT NOT NULL,
    quantidade DECIMAL(10,3) DEFAULT 1,
    unidade VARCHAR(20) DEFAULT 'un',
    valor_unitario DECIMAL(10,2) NOT NULL,
    valor_total DECIMAL(12,2) GENERATED ALWAYS AS (quantidade * valor_unitario) STORED,
    ordem INT DEFAULT 0,
    
    FOREIGN KEY (template_id) REFERENCES templates_orcamento(id) ON DELETE CASCADE,
    
    INDEX idx_template (template_id),
    INDEX idx_ordem (ordem)
);

-- Tabela de orçamentos
CREATE TABLE IF NOT EXISTS orcamentos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    numero VARCHAR(50) NOT NULL UNIQUE,
    cliente_id INT NOT NULL,
    template_id INT NULL,
    
    -- Dados do orçamento
    titulo VARCHAR(255),
    descricao TEXT,
    valor_subtotal DECIMAL(12,2) DEFAULT 0,
    valor_desconto DECIMAL(12,2) DEFAULT 0,
    percentual_desconto DECIMAL(5,2) DEFAULT 0,
    valor_total DECIMAL(12,2) DEFAULT 0,
    
    -- Status e datas
    status ENUM('rascunho', 'enviado', 'aprovado', 'rejeitado', 'expirado') DEFAULT 'rascunho',
    data_envio DATETIME NULL,
    data_aprovacao DATETIME NULL,
    data_rejeicao DATETIME NULL,
    validade DATE,
    
    -- Observações e termos
    observacoes TEXT,
    termos_condicoes TEXT,
    observacoes_internas TEXT,
    
    -- Auditoria
    created_by INT,
    updated_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
    FOREIGN KEY (template_id) REFERENCES templates_orcamento(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_numero (numero),
    INDEX idx_cliente (cliente_id),
    INDEX idx_status (status),
    INDEX idx_validade (validade),
    INDEX idx_data_envio (data_envio)
);

-- Tabela de itens dos orçamentos
CREATE TABLE IF NOT EXISTS orcamento_itens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    orcamento_id INT NOT NULL,
    descricao TEXT NOT NULL,
    quantidade DECIMAL(10,3) DEFAULT 1,
    unidade VARCHAR(20) DEFAULT 'un',
    valor_unitario DECIMAL(10,2) NOT NULL,
    valor_total DECIMAL(12,2) GENERATED ALWAYS AS (quantidade * valor_unitario) STORED,
    ordem INT DEFAULT 0,
    
    FOREIGN KEY (orcamento_id) REFERENCES orcamentos(id) ON DELETE CASCADE,
    
    INDEX idx_orcamento (orcamento_id),
    INDEX idx_ordem (ordem)
);

-- Tabela de prospecções
CREATE TABLE IF NOT EXISTS prospeccoes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    
    -- Dados da empresa
    empresa VARCHAR(255) NOT NULL,
    cnpj VARCHAR(18),
    segmento VARCHAR(100),
    porte ENUM('micro', 'pequena', 'media', 'grande'),
    website VARCHAR(255),
    
    -- Dados do contato
    contato_nome VARCHAR(255) NOT NULL,
    contato_cargo VARCHAR(100),
    contato_email VARCHAR(255),
    contato_telefone VARCHAR(20),
    contato_linkedin VARCHAR(255),
    
    -- Endereço
    cidade VARCHAR(100),
    estado VARCHAR(2),
    pais VARCHAR(50) DEFAULT 'Brasil',
    
    -- Informações da prospecção
    origem ENUM('website', 'telefone', 'email', 'indicacao', 'redes_sociais', 'eventos', 'cold_call') NOT NULL,
    status ENUM('novo', 'contato_inicial', 'qualificado', 'proposta', 'negociacao', 'convertido', 'perdido') DEFAULT 'novo',
    valor_estimado DECIMAL(12,2),
    probabilidade INT DEFAULT 0, -- Percentual de 0 a 100
    
    -- Necessidades e observações
    necessidade TEXT,
    observacoes TEXT,
    observacoes_internas TEXT,
    
    -- Datas importantes
    data_primeiro_contato DATETIME,
    data_ultima_atividade DATETIME,
    data_conversao DATETIME NULL,
    data_perda DATETIME NULL,
    motivo_perda TEXT,
    
    -- Cliente gerado (quando convertido)
    cliente_id INT NULL,
    
    -- Auditoria
    created_by INT,
    updated_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_empresa (empresa),
    INDEX idx_status (status),
    INDEX idx_origem (origem),
    INDEX idx_segmento (segmento),
    INDEX idx_valor_estimado (valor_estimado),
    INDEX idx_data_ultima_atividade (data_ultima_atividade)
);

-- Tabela de atividades de prospecção (histórico de interações)
CREATE TABLE IF NOT EXISTS prospeccao_atividades (
    id INT PRIMARY KEY AUTO_INCREMENT,
    prospeccao_id INT NOT NULL,
    tipo ENUM('ligacao', 'email', 'reuniao', 'proposta', 'follow_up', 'outro') NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT,
    data_atividade DATETIME NOT NULL,
    data_agendamento DATETIME NULL, -- Para atividades futuras
    status ENUM('agendada', 'realizada', 'cancelada') DEFAULT 'realizada',
    
    -- Resultado da atividade
    resultado ENUM('positivo', 'neutro', 'negativo') DEFAULT 'neutro',
    proximo_passo TEXT,
    
    -- Arquivos anexos
    arquivo_nome VARCHAR(255),
    arquivo_path VARCHAR(500),
    
    -- Auditoria
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (prospeccao_id) REFERENCES prospeccoes(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_prospeccao (prospeccao_id),
    INDEX idx_tipo (tipo),
    INDEX idx_data_atividade (data_atividade),
    INDEX idx_data_agendamento (data_agendamento),
    INDEX idx_status (status)
);

-- Trigger para atualizar a data da última atividade na prospecção
DELIMITER //
CREATE TRIGGER update_prospeccao_ultima_atividade 
    AFTER INSERT ON prospeccao_atividades
    FOR EACH ROW
BEGIN
    UPDATE prospeccoes 
    SET data_ultima_atividade = NEW.data_atividade,
        updated_at = CURRENT_TIMESTAMP
    WHERE id = NEW.prospeccao_id;
END//
DELIMITER ;

-- Trigger para gerar número sequencial do orçamento
DELIMITER //
CREATE TRIGGER generate_orcamento_numero 
    BEFORE INSERT ON orcamentos
    FOR EACH ROW
BEGIN
    DECLARE next_number INT;
    DECLARE year_current YEAR;
    
    SET year_current = YEAR(CURDATE());
    
    SELECT COALESCE(MAX(CAST(SUBSTRING(numero, 5) AS UNSIGNED)), 0) + 1 
    INTO next_number
    FROM orcamentos 
    WHERE numero LIKE CONCAT(year_current, '%');
    
    SET NEW.numero = CONCAT(year_current, LPAD(next_number, 4, '0'));
END//
DELIMITER ;

-- Trigger para atualizar valor total do orçamento quando itens são modificados
DELIMITER //
CREATE TRIGGER update_orcamento_total_insert 
    AFTER INSERT ON orcamento_itens
    FOR EACH ROW
BEGIN
    UPDATE orcamentos 
    SET valor_subtotal = (
        SELECT SUM(valor_total) 
        FROM orcamento_itens 
        WHERE orcamento_id = NEW.orcamento_id
    ),
    valor_total = valor_subtotal - valor_desconto,
    updated_at = CURRENT_TIMESTAMP
    WHERE id = NEW.orcamento_id;
END//

CREATE TRIGGER update_orcamento_total_update 
    AFTER UPDATE ON orcamento_itens
    FOR EACH ROW
BEGIN
    UPDATE orcamentos 
    SET valor_subtotal = (
        SELECT SUM(valor_total) 
        FROM orcamento_itens 
        WHERE orcamento_id = NEW.orcamento_id
    ),
    valor_total = valor_subtotal - valor_desconto,
    updated_at = CURRENT_TIMESTAMP
    WHERE id = NEW.orcamento_id;
END//

CREATE TRIGGER update_orcamento_total_delete 
    AFTER DELETE ON orcamento_itens
    FOR EACH ROW
BEGIN
    UPDATE orcamentos 
    SET valor_subtotal = (
        SELECT COALESCE(SUM(valor_total), 0)
        FROM orcamento_itens 
        WHERE orcamento_id = OLD.orcamento_id
    ),
    valor_total = valor_subtotal - valor_desconto,
    updated_at = CURRENT_TIMESTAMP
    WHERE id = OLD.orcamento_id;
END//
DELIMITER ;

-- Inserir alguns dados de exemplo (opcional)
INSERT INTO clientes (nome, razao_social, cnpj, email, telefone, endereco, cidade, estado, status, created_by) VALUES
('Empresa ABC Ltda', 'ABC Comércio e Serviços Ltda', '12.345.678/0001-90', 'contato@abc.com.br', '(11) 1234-5678', 'Rua das Flores, 123', 'São Paulo', 'SP', 'ativo', 1),
('Tech Solutions', 'Tech Solutions Informática Ltda', '98.765.432/0001-10', 'vendas@techsolutions.com.br', '(11) 9876-5432', 'Av. Paulista, 456', 'São Paulo', 'SP', 'ativo', 1),
('Comércio XYZ', 'XYZ Produtos e Serviços S/A', '11.222.333/0001-44', 'comercial@xyz.com.br', '(11) 1111-2222', 'Rua do Comércio, 789', 'São Paulo', 'SP', 'ativo', 1);

INSERT INTO templates_orcamento (nome, descricao, categoria, created_by) VALUES
('Desenvolvimento de Website', 'Template para projetos de desenvolvimento web', 'desenvolvimento', 1),
('Consultoria em TI', 'Template para serviços de consultoria tecnológica', 'consultoria', 1),
('Manutenção de Sistemas', 'Template para contratos de manutenção', 'manutencao', 1);

INSERT INTO template_itens (template_id, descricao, quantidade, unidade, valor_unitario, ordem) VALUES
(1, 'Análise e levantamento de requisitos', 1, 'projeto', 2500.00, 1),
(1, 'Design e prototipação', 1, 'projeto', 3000.00, 2),
(1, 'Desenvolvimento frontend', 80, 'horas', 120.00, 3),
(1, 'Desenvolvimento backend', 60, 'horas', 150.00, 4),
(1, 'Testes e homologação', 1, 'projeto', 1500.00, 5),
(2, 'Diagnóstico inicial', 1, 'projeto', 1000.00, 1),
(2, 'Relatório de recomendações', 1, 'projeto', 2000.00, 2),
(2, 'Implementação das melhorias', 40, 'horas', 200.00, 3),
(3, 'Suporte técnico mensal', 1, 'mês', 800.00, 1),
(3, 'Backup e monitoramento', 1, 'mês', 300.00, 2),
(3, 'Atualizações de sistema', 1, 'mês', 500.00, 3);

INSERT INTO prospeccoes (empresa, contato_nome, contato_email, contato_telefone, origem, status, valor_estimado, segmento, created_by) VALUES
('Inovação Digital Ltda', 'João Silva', 'joao@inovacao.com.br', '(11) 3333-4444', 'website', 'qualificado', 15000.00, 'Tecnologia', 1),
('Construtora Alpha', 'Maria Santos', 'maria@alpha.com.br', '(11) 5555-6666', 'indicacao', 'proposta', 25000.00, 'Construção', 1),
('Escola Beta', 'Pedro Costa', 'pedro@beta.edu.br', '(11) 7777-8888', 'telefone', 'novo', 8000.00, 'Educação', 1),
('Clínica Saúde+', 'Ana Oliveira', 'ana@saude.com.br', '(11) 9999-0000', 'redes_sociais', 'contato_inicial', 12000.00, 'Saúde', 1);

-- Comentário: Execute este arquivo após ter criado as tabelas base do sistema (users, permissions, etc.)
-- Para verificar se as tabelas foram criadas corretamente, execute: SHOW TABLES LIKE '%comercial%' ou DESCRIBE nome_da_tabela;