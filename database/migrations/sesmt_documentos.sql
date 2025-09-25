-- Tabela para tipos de documentos SESMT
CREATE TABLE IF NOT EXISTS sesmt_documentos_tipos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    nr_relacionada VARCHAR(10),
    obrigatorio_por_lei BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela para documentos do cliente (quais ele exige)
CREATE TABLE IF NOT EXISTS sesmt_cliente_exigencias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cliente_id INT NOT NULL,
    documento_tipo_id INT NOT NULL,
    observacoes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES comercial_clientes(id) ON DELETE CASCADE,
    FOREIGN KEY (documento_tipo_id) REFERENCES sesmt_documentos_tipos(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cliente_documento (cliente_id, documento_tipo_id)
);

-- Tabela para documentos dos técnicos
CREATE TABLE IF NOT EXISTS tecnicos_documentos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tecnico_id INT NOT NULL,
    documento_tipo_id INT NOT NULL,
    numero_documento VARCHAR(100),
    data_emissao DATE,
    data_validade DATE,
    status ENUM('valido', 'vencido', 'pendente') DEFAULT 'pendente',
    arquivo_path VARCHAR(255),
    observacoes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (documento_tipo_id) REFERENCES sesmt_documentos_tipos(id) ON DELETE CASCADE,
    UNIQUE KEY unique_tecnico_documento (tecnico_id, documento_tipo_id)
);

-- Inserir tipos de documentos padrão
INSERT INTO sesmt_documentos_tipos (nome, descricao, nr_relacionada, obrigatorio_por_lei) VALUES
('NR-10 Básico', 'Curso de Segurança em Instalações e Serviços em Eletricidade - Básico', 'NR-10', TRUE),
('NR-10 SEP', 'Curso de Segurança em Instalações e Serviços em Eletricidade - Sistema Elétrico de Potência', 'NR-10', FALSE),
('NR-35', 'Curso de Trabalho em Altura', 'NR-35', TRUE),
('NR-33', 'Curso de Segurança e Saúde nos Trabalhos em Espaços Confinados', 'NR-33', FALSE),
('NR-6', 'Treinamento sobre Equipamento de Proteção Individual', 'NR-6', TRUE),
('Primeiro Socorros', 'Curso de Primeiros Socorros', NULL, FALSE),
('Combate a Incêndio', 'Curso de Prevenção e Combate a Incêndio', 'NR-23', FALSE),
('ASO', 'Atestado de Saúde Ocupacional', 'NR-7', TRUE),
('EPI Específico', 'Certificado de Aprovação de EPI específico da função', 'NR-6', FALSE),
('Radiocomunicação', 'Certificado de Operador de Radiocomunicação', NULL, FALSE);