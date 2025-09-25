-- ===============================================
-- SISTEMA DE ESTOQUE E LOGÍSTICA
-- Script de criação das tabelas
-- ===============================================

-- 1. Tabela de Locais/Almoxarifados
CREATE TABLE IF NOT EXISTS logistica_locais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) UNIQUE NOT NULL,
    nome VARCHAR(255) NOT NULL,
    descricao TEXT,
    endereco TEXT,
    responsavel VARCHAR(255),
    telefone VARCHAR(20),
    tipo ENUM('almoxarifado', 'deposito', 'veiculo', 'cliente', 'fornecedor') DEFAULT 'almoxarifado',
    ativo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_codigo (codigo),
    INDEX idx_tipo (tipo),
    INDEX idx_ativo (ativo)
);

-- 2. Tabela de Categorias de Materiais
CREATE TABLE IF NOT EXISTS logistica_categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) UNIQUE NOT NULL,
    nome VARCHAR(255) NOT NULL,
    descricao TEXT,
    categoria_pai_id INT NULL,
    ativo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (categoria_pai_id) REFERENCES logistica_categorias(id) ON DELETE SET NULL,
    INDEX idx_codigo (codigo),
    INDEX idx_categoria_pai (categoria_pai_id)
);

-- 3. Tabela de Materiais/Produtos
CREATE TABLE IF NOT EXISTS logistica_materiais (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) UNIQUE NOT NULL,
    codigo_barras VARCHAR(100),
    nome VARCHAR(255) NOT NULL,
    descricao TEXT,
    categoria_id INT,
    subcategoria VARCHAR(100),
    
    -- Especificações técnicas
    marca VARCHAR(100),
    modelo VARCHAR(100),
    especificacoes TEXT,
    unidade_medida ENUM('UN', 'M', 'M2', 'M3', 'KG', 'L', 'PCT', 'CX', 'HR', 'KM') DEFAULT 'UN',
    
    -- Controle de estoque
    estoque_minimo DECIMAL(10,3) DEFAULT 0,
    estoque_maximo DECIMAL(10,3) DEFAULT 0,
    ponto_reposicao DECIMAL(10,3) DEFAULT 0,
    
    -- Valores
    preco_custo DECIMAL(12,2) DEFAULT 0.00,
    preco_venda DECIMAL(12,2) DEFAULT 0.00,
    
    -- Propriedades físicas
    peso DECIMAL(8,3),
    dimensoes VARCHAR(100), -- ex: 10x20x30cm
    
    -- Status e observações
    perecivel BOOLEAN DEFAULT FALSE,
    validade_dias INT DEFAULT 0,
    observacoes TEXT,
    ativo BOOLEAN DEFAULT TRUE,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (categoria_id) REFERENCES logistica_categorias(id) ON DELETE SET NULL,
    INDEX idx_codigo (codigo),
    INDEX idx_categoria (categoria_id),
    INDEX idx_ativo (ativo),
    INDEX idx_nome (nome)
);

-- 4. Tabela de Estoque por Local
CREATE TABLE IF NOT EXISTS logistica_estoques (
    id INT AUTO_INCREMENT PRIMARY KEY,
    material_id INT NOT NULL,
    local_id INT NOT NULL,
    quantidade DECIMAL(10,3) DEFAULT 0,
    quantidade_reservada DECIMAL(10,3) DEFAULT 0,
    quantidade_disponivel DECIMAL(10,3) GENERATED ALWAYS AS (quantidade - quantidade_reservada) STORED,
    
    -- Valores
    valor_unitario DECIMAL(12,2) DEFAULT 0.00,
    valor_total DECIMAL(15,2) GENERATED ALWAYS AS (quantidade * valor_unitario) STORED,
    
    -- Controle de lotes (se aplicável)
    lote VARCHAR(50),
    data_validade DATE,
    
    -- Posição física
    corredor VARCHAR(20),
    prateleira VARCHAR(20),
    posicao VARCHAR(20),
    
    ultima_movimentacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (material_id) REFERENCES logistica_materiais(id) ON DELETE CASCADE,
    FOREIGN KEY (local_id) REFERENCES logistica_locais(id) ON DELETE CASCADE,
    
    UNIQUE KEY uk_material_local_lote (material_id, local_id, lote),
    INDEX idx_material (material_id),
    INDEX idx_local (local_id),
    INDEX idx_quantidade (quantidade),
    INDEX idx_validade (data_validade)
);

-- 5. Tabela de Movimentações de Estoque
CREATE TABLE IF NOT EXISTS logistica_movimentacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(50) UNIQUE NOT NULL,
    
    -- Material e locais
    material_id INT NOT NULL,
    local_origem_id INT,
    local_destino_id INT,
    
    -- Tipo de movimentação
    tipo ENUM('entrada', 'saida', 'transferencia', 'ajuste', 'perda', 'devolucao') NOT NULL,
    subtipo VARCHAR(50), -- ex: compra, venda, producao, consumo, etc.
    
    -- Quantidades
    quantidade DECIMAL(10,3) NOT NULL,
    valor_unitario DECIMAL(12,2) DEFAULT 0.00,
    valor_total DECIMAL(15,2) GENERATED ALWAYS AS (quantidade * valor_unitario) STORED,
    
    -- Documentos
    documento_numero VARCHAR(100),
    documento_tipo ENUM('nf', 'os', 'requisicao', 'devolucao', 'ajuste', 'outro'),
    
    -- Lote e validade
    lote VARCHAR(50),
    data_validade DATE,
    
    -- Observações e responsável
    observacoes TEXT,
    motivo TEXT,
    responsavel_id INT,
    aprovado_por INT,
    
    -- Datas
    data_movimentacao DATETIME DEFAULT CURRENT_TIMESTAMP,
    data_aprovacao DATETIME,
    
    -- Status
    status ENUM('pendente', 'aprovado', 'cancelado') DEFAULT 'pendente',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (material_id) REFERENCES logistica_materiais(id) ON DELETE CASCADE,
    FOREIGN KEY (local_origem_id) REFERENCES logistica_locais(id) ON DELETE SET NULL,
    FOREIGN KEY (local_destino_id) REFERENCES logistica_locais(id) ON DELETE SET NULL,
    FOREIGN KEY (responsavel_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (aprovado_por) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_numero (numero),
    INDEX idx_material (material_id),
    INDEX idx_tipo (tipo),
    INDEX idx_data (data_movimentacao),
    INDEX idx_status (status)
);

-- 6. Tabela de Ferramentas
CREATE TABLE IF NOT EXISTS logistica_ferramentas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) UNIQUE NOT NULL,
    nome VARCHAR(255) NOT NULL,
    descricao TEXT,
    categoria ENUM('eletrica', 'manual', 'medicao', 'seguranca', 'especial') DEFAULT 'manual',
    
    -- Especificações
    marca VARCHAR(100),
    modelo VARCHAR(100),
    numero_serie VARCHAR(100),
    
    -- Status e localização
    status ENUM('disponivel', 'emprestada', 'manutencao', 'perdida', 'descartada') DEFAULT 'disponivel',
    local_id INT,
    
    -- Empréstimo atual
    emprestada_para INT,
    data_emprestimo DATETIME,
    data_prevista_devolucao DATETIME,
    
    -- Manutenção
    necessita_calibracao BOOLEAN DEFAULT FALSE,
    proxima_calibracao DATE,
    ultima_manutencao DATE,
    
    -- Valores
    valor_aquisicao DECIMAL(10,2),
    data_aquisicao DATE,
    
    observacoes TEXT,
    ativo BOOLEAN DEFAULT TRUE,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (local_id) REFERENCES logistica_locais(id) ON DELETE SET NULL,
    FOREIGN KEY (emprestada_para) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_codigo (codigo),
    INDEX idx_status (status),
    INDEX idx_categoria (categoria),
    INDEX idx_emprestada_para (emprestada_para)
);

-- 7. Tabela de Histórico de Ferramentas
CREATE TABLE IF NOT EXISTS logistica_ferramentas_historico (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ferramenta_id INT NOT NULL,
    acao ENUM('emprestimo', 'devolucao', 'manutencao', 'calibracao', 'perda', 'descarte') NOT NULL,
    
    usuario_id INT,
    data_acao DATETIME DEFAULT CURRENT_TIMESTAMP,
    observacoes TEXT,
    
    -- Para empréstimos
    data_prevista_devolucao DATETIME,
    data_real_devolucao DATETIME,
    
    -- Para manutenções
    tipo_manutencao VARCHAR(100),
    custo DECIMAL(10,2),
    fornecedor VARCHAR(255),
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (ferramenta_id) REFERENCES logistica_ferramentas(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_ferramenta (ferramenta_id),
    INDEX idx_acao (acao),
    INDEX idx_data (data_acao)
);

-- 8. Tabela de Veículos (Frota)
CREATE TABLE IF NOT EXISTS logistica_veiculos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    placa VARCHAR(10) UNIQUE NOT NULL,
    tipo ENUM('carro', 'van', 'caminhao', 'moto', 'caminhonete') NOT NULL,
    marca VARCHAR(100),
    modelo VARCHAR(100),
    ano INT,
    cor VARCHAR(50),
    
    -- Documentação
    renavam VARCHAR(20),
    chassi VARCHAR(50),
    
    -- Status
    status ENUM('ativo', 'manutencao', 'indisponivel', 'vendido') DEFAULT 'ativo',
    
    -- Responsável atual
    responsavel_id INT,
    
    -- Controle
    km_atual DECIMAL(10,1) DEFAULT 0,
    proxima_revisao_km DECIMAL(10,1),
    proxima_revisao_data DATE,
    
    -- Valores
    valor_aquisicao DECIMAL(12,2),
    data_aquisicao DATE,
    
    observacoes TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (responsavel_id) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_placa (placa),
    INDEX idx_status (status),
    INDEX idx_responsavel (responsavel_id)
);

-- 9. Tabela de Deslocamentos
CREATE TABLE IF NOT EXISTS logistica_deslocamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    veiculo_id INT NOT NULL,
    motorista_id INT NOT NULL,
    
    -- Trajeto
    origem VARCHAR(255) NOT NULL,
    destino VARCHAR(255) NOT NULL,
    cliente_id INT,
    
    -- Odômetro
    km_saida DECIMAL(10,1),
    km_chegada DECIMAL(10,1),
    km_percorrida DECIMAL(10,1) GENERATED ALWAYS AS (km_chegada - km_saida) STORED,
    
    -- Horários
    data_saida DATETIME NOT NULL,
    data_chegada DATETIME,
    
    -- Finalidade
    finalidade ENUM('atendimento', 'entrega', 'coleta', 'vistoria', 'manutencao', 'pessoal') NOT NULL,
    descricao TEXT,
    
    -- Custos
    combustivel_litros DECIMAL(8,2),
    combustivel_valor DECIMAL(10,2),
    pedagios DECIMAL(10,2) DEFAULT 0,
    outros_custos DECIMAL(10,2) DEFAULT 0,
    
    -- Status
    status ENUM('em_andamento', 'finalizado', 'cancelado') DEFAULT 'em_andamento',
    
    observacoes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (veiculo_id) REFERENCES logistica_veiculos(id) ON DELETE CASCADE,
    FOREIGN KEY (motorista_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (cliente_id) REFERENCES comercial_clientes(id) ON DELETE SET NULL,
    
    INDEX idx_veiculo (veiculo_id),
    INDEX idx_motorista (motorista_id),
    INDEX idx_data_saida (data_saida),
    INDEX idx_status (status)
);

-- 10. Tabela de Manutenções de Veículos
CREATE TABLE IF NOT EXISTS logistica_manutencoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    veiculo_id INT NOT NULL,
    tipo ENUM('preventiva', 'corretiva', 'revisao', 'emergencial') NOT NULL,
    
    -- Detalhes
    descricao TEXT NOT NULL,
    km_manutencao DECIMAL(10,1),
    data_manutencao DATE NOT NULL,
    
    -- Fornecedor/Oficina
    fornecedor VARCHAR(255),
    numero_os VARCHAR(50),
    
    -- Custos
    valor_mao_obra DECIMAL(10,2) DEFAULT 0,
    valor_pecas DECIMAL(10,2) DEFAULT 0,
    valor_total DECIMAL(10,2) GENERATED ALWAYS AS (valor_mao_obra + valor_pecas) STORED,
    
    -- Status
    status ENUM('agendada', 'em_andamento', 'finalizada', 'cancelada') DEFAULT 'agendada',
    
    -- Próxima manutenção
    proxima_km DECIMAL(10,1),
    proxima_data DATE,
    
    observacoes TEXT,
    responsavel_id INT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (veiculo_id) REFERENCES logistica_veiculos(id) ON DELETE CASCADE,
    FOREIGN KEY (responsavel_id) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_veiculo (veiculo_id),
    INDEX idx_tipo (tipo),
    INDEX idx_data (data_manutencao),
    INDEX idx_status (status)
);

-- ===============================================
-- DADOS INICIAIS
-- ===============================================

-- Locais padrão
INSERT IGNORE INTO logistica_locais (codigo, nome, descricao, tipo) VALUES
('ALM001', 'Almoxarifado Principal', 'Depósito central da empresa', 'almoxarifado'),
('ALM002', 'Almoxarifado Secundário', 'Depósito para materiais de menor giro', 'almoxarifado'),
('VAN001', 'Van de Serviços', 'Estoque móvel na van de atendimento', 'veiculo'),
('EXT001', 'Cliente Externo', 'Local virtual para saídas para clientes', 'cliente');

-- Categorias padrão
INSERT IGNORE INTO logistica_categorias (codigo, nome, descricao) VALUES
('ELET', 'Materiais Elétricos', 'Cabos, fios, disjuntores, etc.'),
('CFTV', 'CFTV e Segurança', 'Câmeras, DVRs, sensores, etc.'),
('FERRA', 'Ferramentas', 'Ferramentas manuais e elétricas'),
('EPI', 'EPIs', 'Equipamentos de proteção individual'),
('CONS', 'Consumíveis', 'Materiais de consumo geral'),
('INFO', 'Informática', 'Equipamentos e acessórios de TI');

-- Materiais de exemplo
INSERT IGNORE INTO logistica_materiais (codigo, nome, descricao, categoria_id, unidade_medida, estoque_minimo, preco_custo, preco_venda) VALUES
('CAB001', 'Cabo UTP Cat6 - Metro', 'Cabo de rede categoria 6', 1, 'M', 100, 2.50, 4.00),
('CAM001', 'Câmera IP 2MP', 'Câmera IP Full HD com visão noturna', 2, 'UN', 5, 180.00, 320.00),
('DVR001', 'DVR 8 Canais', 'DVR 8 canais Full HD', 2, 'UN', 2, 450.00, 780.00),
('FUR001', 'Furadeira de Impacto', 'Furadeira profissional 800W', 3, 'UN', 1, 120.00, 0.00),
('CAP001', 'Capacete de Segurança', 'Capacete EPI cor branca', 4, 'UN', 10, 15.00, 0.00);

-- Estoque inicial
INSERT IGNORE INTO logistica_estoques (material_id, local_id, quantidade, valor_unitario) VALUES
(1, 1, 500, 2.50),
(2, 1, 15, 180.00),
(3, 1, 8, 450.00),
(4, 1, 3, 120.00),
(5, 1, 25, 15.00);

-- Veículo de exemplo
INSERT IGNORE INTO logistica_veiculos (placa, tipo, marca, modelo, ano, status, km_atual) VALUES
('ABC1234', 'van', 'Fiat', 'Ducato', 2020, 'ativo', 45000.0);