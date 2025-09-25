-- Database: sistema_db

CREATE DATABASE IF NOT EXISTS sistema_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sistema_db;

-- Tabela de perfis de usuário
CREATE TABLE profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de usuários
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    profile_id INT NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (profile_id) REFERENCES profiles(id)
);

-- Tabela de permissões
CREATE TABLE permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    module VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de relacionamento perfil-permissões
CREATE TABLE profile_permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    profile_id INT NOT NULL,
    permission_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (profile_id) REFERENCES profiles(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE,
    UNIQUE KEY unique_profile_permission (profile_id, permission_id)
);

-- Inserir perfis padrão
INSERT INTO profiles (name, description) VALUES 
('Administrador', 'Acesso total ao sistema'),
('Gestor', 'Acesso de gestão com algumas restrições'),
('Usuário', 'Acesso básico ao sistema');

-- Inserir permissões padrão
INSERT INTO permissions (name, description, module) VALUES 
-- Dashboard
('dashboard.view', 'Visualizar dashboard', 'dashboard'),

-- Usuários
('users.view', 'Visualizar usuários', 'users'),
('users.create', 'Criar usuários', 'users'),
('users.edit', 'Editar usuários', 'users'),
('users.delete', 'Excluir usuários', 'users'),

-- Perfis
('profiles.view', 'Visualizar perfis', 'profiles'),
('profiles.create', 'Criar perfis', 'profiles'),
('profiles.edit', 'Editar perfis', 'profiles'),
('profiles.delete', 'Excluir perfis', 'profiles'),

-- Permissões
('permissions.view', 'Visualizar permissões', 'permissions'),
('permissions.manage', 'Gerenciar permissões', 'permissions'),

-- Configurações
('settings.view', 'Visualizar configurações', 'settings'),
('settings.edit', 'Editar configurações', 'settings'),

-- Relatórios
('reports.view', 'Visualizar relatórios', 'reports'),
('reports.export', 'Exportar relatórios', 'reports'),

-- RH - Funcionários
('rh.funcionarios.view', 'Visualizar funcionários', 'rh'),
('rh.funcionarios.create', 'Criar funcionários', 'rh'),
('rh.funcionarios.edit', 'Editar funcionários', 'rh'),
('rh.funcionarios.delete', 'Excluir funcionários', 'rh'),

-- Comercial - Dashboard
('comercial.dashboard', 'Visualizar dashboard comercial', 'comercial'),

-- Comercial - Clientes
('comercial.clientes.view', 'Visualizar clientes comerciais', 'comercial'),
('comercial.clientes.create', 'Criar clientes comerciais', 'comercial'),
('comercial.clientes.edit', 'Editar clientes comerciais', 'comercial'),
('comercial.clientes.delete', 'Excluir clientes comerciais', 'comercial'),

-- Comercial - Produtos
('comercial.produtos.view', 'Visualizar produtos', 'comercial'),
('comercial.produtos.create', 'Criar produtos', 'comercial'),
('comercial.produtos.edit', 'Editar produtos', 'comercial'),
('comercial.produtos.delete', 'Excluir produtos', 'comercial'),

-- Comercial - Templates
('comercial.templates.view', 'Visualizar templates de orçamento', 'comercial'),
('comercial.templates.create', 'Criar templates de orçamento', 'comercial'),
('comercial.templates.edit', 'Editar templates de orçamento', 'comercial'),
('comercial.templates.delete', 'Excluir templates de orçamento', 'comercial'),

-- Comercial - Orçamentos
('comercial.orcamentos.view', 'Visualizar orçamentos', 'comercial'),
('comercial.orcamentos.create', 'Criar orçamentos', 'comercial'),
('comercial.orcamentos.edit', 'Editar orçamentos', 'comercial'),
('comercial.orcamentos.delete', 'Excluir orçamentos', 'comercial'),
('comercial.orcamentos.aprovar', 'Aprovar orçamentos', 'comercial'),

-- Comercial - Prospecções
('comercial.prospeccoes.view', 'Visualizar prospecções', 'comercial'),
('comercial.prospeccoes.create', 'Criar prospecções', 'comercial'),
('comercial.prospeccoes.edit', 'Editar prospecções', 'comercial'),
('comercial.prospeccoes.delete', 'Excluir prospecções', 'comercial'),
('comercial.prospeccoes.aprovar', 'Aprovar prospecções', 'comercial'),

-- Comercial - Cofre de Senhas
('comercial.cofre.view', 'Visualizar cofre de senhas', 'comercial'),
('comercial.cofre.create', 'Adicionar senhas ao cofre', 'comercial'),
('comercial.cofre.edit', 'Editar senhas do cofre', 'comercial'),
('comercial.cofre.delete', 'Excluir senhas do cofre', 'comercial'),
('comercial.cofre.access', 'Acessar senhas do cofre', 'comercial');

-- Atribuir permissões aos perfis
-- Administrador - todas as permissões
INSERT INTO profile_permissions (profile_id, permission_id) 
SELECT 1, id FROM permissions;

-- Gestor - permissões limitadas
INSERT INTO profile_permissions (profile_id, permission_id) 
SELECT 2, id FROM permissions WHERE name IN (
    'dashboard.view',
    'users.view',
    'users.create',
    'users.edit',
    'reports.view',
    'reports.export',
    'comercial.dashboard',
    'comercial.clientes.view',
    'comercial.clientes.create',
    'comercial.clientes.edit',
    'comercial.produtos.view',
    'comercial.orcamentos.view',
    'comercial.orcamentos.create',
    'comercial.prospeccoes.view',
    'comercial.prospeccoes.create'
);

-- Usuário - permissões básicas
INSERT INTO profile_permissions (profile_id, permission_id) 
SELECT 3, id FROM permissions WHERE name IN (
    'dashboard.view'
);

-- Criar usuário administrador padrão
INSERT INTO users (name, email, password, profile_id) VALUES 
('Administrador', 'admin@sistema.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1);
-- Senha: password

-- ======================================
-- MÓDULO COMERCIAL
-- ======================================

-- Tabela de clientes comerciais
CREATE TABLE comercial_clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    razao_social VARCHAR(200) NOT NULL,
    nome_fantasia VARCHAR(200),
    cnpj VARCHAR(18) UNIQUE,
    cpf VARCHAR(14) UNIQUE,
    tipo_pessoa ENUM('juridica', 'fisica') NOT NULL,
    inscricao_estadual VARCHAR(50),
    inscricao_municipal VARCHAR(50),
    telefone VARCHAR(20),
    email VARCHAR(100),
    site VARCHAR(100),
    
    -- Endereço
    cep VARCHAR(10),
    endereco VARCHAR(200),
    numero VARCHAR(20),
    complemento VARCHAR(100),
    bairro VARCHAR(100),
    cidade VARCHAR(100),
    estado CHAR(2),
    
    -- Informações comerciais
    segmento VARCHAR(100),
    porte ENUM('MEI', 'ME', 'EPP', 'Médio', 'Grande') DEFAULT 'ME',
    status ENUM('ativo', 'inativo', 'prospeccao') DEFAULT 'prospeccao',
    origem ENUM('indicacao', 'site', 'telemarketing', 'evento', 'outros') DEFAULT 'outros',
    
    -- Dados do contato principal
    contato_nome VARCHAR(100),
    contato_cargo VARCHAR(100),
    contato_telefone VARCHAR(20),
    contato_email VARCHAR(100),
    
    -- Observações e notas
    observacoes TEXT,
    
    -- Auditoria
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Tabela de categorias de produtos/serviços
CREATE TABLE comercial_categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    ativo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabela de produtos/serviços
CREATE TABLE comercial_produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT,
    codigo VARCHAR(50) UNIQUE,
    nome VARCHAR(200) NOT NULL,
    descricao TEXT,
    tipo ENUM('produto', 'servico') NOT NULL,
    unidade_medida VARCHAR(20) DEFAULT 'UN',
    
    -- Preços
    preco_custo DECIMAL(10,2) DEFAULT 0.00,
    preco_venda DECIMAL(10,2) NOT NULL,
    margem_lucro DECIMAL(5,2) DEFAULT 0.00,
    
    -- Status e controle
    ativo BOOLEAN DEFAULT TRUE,
    destaque BOOLEAN DEFAULT FALSE,
    
    -- Auditoria
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (categoria_id) REFERENCES comercial_categorias(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Tabela de propostas/orçamentos
CREATE TABLE comercial_propostas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(20) UNIQUE NOT NULL,
    cliente_id INT NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT,
    
    -- Status da proposta
    status ENUM('rascunho', 'enviada', 'aprovada', 'rejeitada', 'expirada') DEFAULT 'rascunho',
    
    -- Valores
    valor_bruto DECIMAL(10,2) DEFAULT 0.00,
    desconto_percentual DECIMAL(5,2) DEFAULT 0.00,
    desconto_valor DECIMAL(10,2) DEFAULT 0.00,
    valor_liquido DECIMAL(10,2) DEFAULT 0.00,
    
    -- Prazos
    data_vencimento DATE,
    prazo_entrega INT, -- em dias
    
    -- Condições
    forma_pagamento VARCHAR(200),
    observacoes TEXT,
    
    -- Aprovação
    aprovada_por INT,
    data_aprovacao TIMESTAMP NULL,
    motivo_rejeicao TEXT,
    
    -- Auditoria
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (cliente_id) REFERENCES comercial_clientes(id),
    FOREIGN KEY (aprovada_por) REFERENCES users(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Tabela de itens da proposta
CREATE TABLE comercial_proposta_itens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    proposta_id INT NOT NULL,
    produto_id INT,
    
    -- Dados do item (podem ser diferentes do produto base)
    descricao VARCHAR(200) NOT NULL,
    quantidade DECIMAL(10,3) NOT NULL DEFAULT 1,
    valor_unitario DECIMAL(10,2) NOT NULL,
    desconto_percentual DECIMAL(5,2) DEFAULT 0.00,
    valor_total DECIMAL(10,2) NOT NULL,
    
    -- Observações específicas do item
    observacoes TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (proposta_id) REFERENCES comercial_propostas(id) ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES comercial_produtos(id)
);

-- Tabela de templates de propostas
CREATE TABLE comercial_templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    conteudo_html TEXT,
    
    -- Campos personalizáveis
    campos_personalizados JSON,
    
    -- Status
    ativo BOOLEAN DEFAULT TRUE,
    padrao BOOLEAN DEFAULT FALSE,
    
    -- Auditoria
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Inserir categorias padrão
INSERT INTO comercial_categorias (nome, descricao) VALUES 
('SESMT', 'Serviços de Segurança e Medicina do Trabalho'),
('Consultoria', 'Serviços de consultoria empresarial'),
('Treinamentos', 'Cursos e treinamentos corporativos'),
('Software', 'Licenças e desenvolvimento de software');

-- Inserir produtos/serviços de exemplo
INSERT INTO comercial_produtos (categoria_id, codigo, nome, descricao, tipo, preco_venda) VALUES 
(1, 'SESMT001', 'PCMSO - Programa de Controle Médico', 'Elaboração e implementação do Programa de Controle Médico de Saúde Ocupacional', 'servico', 2500.00),
(1, 'SESMT002', 'PPRA - Programa de Prevenção de Riscos', 'Elaboração do Programa de Prevenção de Riscos Ambientais', 'servico', 3000.00),
(2, 'CONS001', 'Consultoria Empresarial', 'Consultoria para otimização de processos empresariais', 'servico', 150.00),
(3, 'TREI001', 'Treinamento NR-35', 'Treinamento sobre trabalho em altura', 'servico', 80.00);

-- ======================================
-- SISTEMA DE TEMPLATES DE ORÇAMENTO
-- ======================================

-- Tabela de categorias de templates
CREATE TABLE comercial_template_categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    icone VARCHAR(50), -- FontAwesome icon
    ativo BOOLEAN DEFAULT TRUE,
    ordem INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de templates de orçamento parametrizados
CREATE TABLE comercial_orcamento_templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    nome VARCHAR(200) NOT NULL,
    descricao TEXT,
    
    -- Configuração do template
    parametros JSON, -- Parâmetros configuráveis
    formulas_calculo JSON, -- Fórmulas para cálculos
    template_ia TEXT, -- Template para IA processar
    
    -- Preços base
    preco_base DECIMAL(10,2) DEFAULT 0.00,
    unidade_medida VARCHAR(20) DEFAULT 'UN',
    
    -- Status
    ativo BOOLEAN DEFAULT TRUE,
    publico BOOLEAN DEFAULT TRUE, -- Se outros usuários podem usar
    
    -- Auditoria
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (categoria_id) REFERENCES comercial_template_categorias(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Tabela de orçamentos gerados
CREATE TABLE comercial_orcamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(20) UNIQUE NOT NULL,
    cliente_id INT NOT NULL,
    template_id INT,
    
    -- Status do orçamento
    status ENUM('rascunho', 'gerado', 'enviado', 'aprovado', 'rejeitado', 'expirado') DEFAULT 'rascunho',
    
    -- Dados do orçamento
    titulo VARCHAR(200) NOT NULL,
    parametros_preenchidos JSON, -- Parâmetros preenchidos pelo comercial
    descricao_gerada TEXT, -- Descrição gerada pela IA
    observacoes TEXT,
    
    -- Valores calculados
    valor_bruto DECIMAL(10,2) DEFAULT 0.00,
    desconto_percentual DECIMAL(5,2) DEFAULT 0.00,
    valor_liquido DECIMAL(10,2) DEFAULT 0.00,
    
    -- Prazos
    data_vencimento DATE,
    prazo_execucao INT, -- em dias
    
    -- Processamento IA
    processado_ia BOOLEAN DEFAULT FALSE,
    data_processamento_ia TIMESTAMP NULL,
    prompt_ia TEXT,
    resposta_ia TEXT,
    
    -- Auditoria
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (cliente_id) REFERENCES comercial_clientes(id),
    FOREIGN KEY (template_id) REFERENCES comercial_orcamento_templates(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- ======================================
-- COFRE DE SENHAS
-- ======================================

-- Tabela de categorias de dispositivos
CREATE TABLE comercial_dispositivo_categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    icone VARCHAR(50), -- FontAwesome icon
    descricao TEXT,
    ativo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela do cofre de senhas dos dispositivos
CREATE TABLE comercial_cofre_senhas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    categoria_id INT,
    
    -- Identificação do dispositivo
    nome_dispositivo VARCHAR(200) NOT NULL,
    tipo_dispositivo VARCHAR(100), -- ex: Router, Camera, Switch, etc
    marca VARCHAR(100),
    modelo VARCHAR(100),
    numero_serie VARCHAR(100),
    
    -- Localização
    localizacao VARCHAR(200),
    ip_address VARCHAR(45), -- Suporta IPv4 e IPv6
    porta INT,
    
    -- Credenciais (criptografadas)
    usuario_admin VARCHAR(255), -- Criptografado
    senha_admin TEXT, -- Criptografado
    usuario_guest VARCHAR(255), -- Criptografado  
    senha_guest TEXT, -- Criptografado
    
    -- Chaves adicionais
    chave_wifi TEXT, -- Criptografado
    pin_dispositivo VARCHAR(255), -- Criptografado
    codigo_desbloqueio VARCHAR(255), -- Criptografado
    
    -- Informações adicionais
    observacoes TEXT,
    data_instalacao DATE,
    data_ultima_manutencao DATE,
    proxima_manutencao DATE,
    
    -- Controle de acesso
    visivel_para_tecnicos BOOLEAN DEFAULT TRUE,
    requer_aprovacao_acesso BOOLEAN DEFAULT FALSE,
    
    -- Auditoria e segurança
    acessos_log TEXT, -- Log de acessos às senhas
    created_by INT,
    updated_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (cliente_id) REFERENCES comercial_clientes(id),
    FOREIGN KEY (categoria_id) REFERENCES comercial_dispositivo_categorias(id),
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (updated_by) REFERENCES users(id)
);

-- ======================================
-- SISTEMA DE PROSPECÇÕES
-- ======================================

-- Tabela de prospecções
CREATE TABLE comercial_prospeccoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    orcamento_id INT,
    cliente_id INT NOT NULL,
    
    -- Informações da prospecção
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT,
    valor_estimado DECIMAL(10,2),
    probabilidade_fechamento INT DEFAULT 50, -- %
    
    -- Status e prioridade
    status ENUM('nova', 'em_analise', 'aguardando_aprovacao', 'aprovada', 'rejeitada', 'cancelada') DEFAULT 'nova',
    prioridade ENUM('baixa', 'media', 'alta', 'urgente') DEFAULT 'media',
    
    -- Datas importantes
    data_contato_inicial DATE,
    data_prevista_fechamento DATE,
    data_followup DATE,
    
    -- Aprovação
    aprovada_por INT,
    data_aprovacao TIMESTAMP NULL,
    motivo_rejeicao TEXT,
    
    -- Observações e notas
    observacoes TEXT,
    proximos_passos TEXT,
    
    -- Auditoria
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (orcamento_id) REFERENCES comercial_orcamentos(id),
    FOREIGN KEY (cliente_id) REFERENCES comercial_clientes(id),
    FOREIGN KEY (aprovada_por) REFERENCES users(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Inserir categorias de templates padrão
INSERT INTO comercial_template_categorias (nome, descricao, icone, ordem) VALUES 
('Controle de Acesso', 'Templates para sistemas de controle de acesso', 'fa-key', 1),
('Infraestrutura de Rede', 'Templates para cabeamento e pontos de rede', 'fa-network-wired', 2),
('Sistema de Câmeras', 'Templates para CFTV e monitoramento', 'fa-video', 3),
('Automação Predial', 'Templates para automação e IoT', 'fa-home', 4),
('Segurança Eletrônica', 'Templates para alarmes e sensores', 'fa-shield-alt', 5);

-- Inserir categorias de dispositivos padrão
INSERT INTO comercial_dispositivo_categorias (nome, icone, descricao) VALUES 
('Roteadores', 'fa-router', 'Equipamentos de roteamento de rede'),
('Switches', 'fa-network-wired', 'Switches e equipamentos de rede'),
('Câmeras IP', 'fa-video', 'Câmeras de segurança IP'),
('DVR/NVR', 'fa-hdd', 'Gravadores digitais de vídeo'),
('Controle de Acesso', 'fa-key', 'Catracas, fechaduras e controladores'),
('Sensores', 'fa-sensor', 'Sensores diversos e IoT'),
('Access Points', 'fa-wifi', 'Pontos de acesso Wi-Fi');

-- Template de exemplo: Controle de Acesso
INSERT INTO comercial_orcamento_templates (categoria_id, nome, descricao, parametros, template_ia, preco_base, created_by) VALUES 
(1, 'Instalação de Controle de Acesso Básico', 'Template para orçamento de sistema básico de controle de acesso', 
'{"tipo_porta": {"label": "Tipo de Porta", "type": "select", "options": ["Madeira", "Vidro", "Metal"], "required": true}, "precisa_infraestrutura": {"label": "Precisa de Infraestrutura?", "type": "boolean", "required": true}, "metros_cabeamento": {"label": "Metros de Cabeamento", "type": "number", "required": true, "min": 0}, "tem_forro": {"label": "Tem Forro?", "type": "boolean", "required": false}, "quantidade_portas": {"label": "Quantidade de Portas", "type": "number", "required": true, "min": 1}}',
'Elaborar orçamento detalhado para instalação de controle de acesso considerando: {{quantidade_portas}} portas do tipo {{tipo_porta}}, {{#if precisa_infraestrutura}}com necessidade de infraestrutura de {{metros_cabeamento}} metros{{else}}sem necessidade de infraestrutura adicional{{/if}}{{#if tem_forro}}, local possui forro{{else}}, local sem forro{{/if}}. Incluir materiais, mão de obra e prazo de execução.',
500.00, 1);