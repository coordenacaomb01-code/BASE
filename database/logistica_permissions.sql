-- ===============================================
-- PERMISSÕES DO MÓDULO DE ESTOQUE E LOGÍSTICA
-- ===============================================

-- ESTOQUE E MATERIAIS
INSERT IGNORE INTO permissions (name, description, module) VALUES 
('logistica.dashboard', 'Dashboard de Logística', 'logistica'),
('logistica.estoques.view', 'Visualizar estoques', 'logistica'),
('logistica.estoques.create', 'Criar estoques', 'logistica'),
('logistica.estoques.edit', 'Editar estoques', 'logistica'),
('logistica.estoques.delete', 'Excluir estoques', 'logistica'),

('logistica.materiais.view', 'Visualizar materiais', 'logistica'),
('logistica.materiais.create', 'Criar materiais', 'logistica'),
('logistica.materiais.edit', 'Editar materiais', 'logistica'),
('logistica.materiais.delete', 'Excluir materiais', 'logistica'),

('logistica.movimentacoes.view', 'Visualizar movimentações', 'logistica'),
('logistica.movimentacoes.create', 'Criar movimentações', 'logistica'),
('logistica.movimentacoes.edit', 'Editar movimentações', 'logistica'),
('logistica.movimentacoes.approve', 'Aprovar movimentações', 'logistica'),

('logistica.locais.view', 'Visualizar locais', 'logistica'),
('logistica.locais.create', 'Criar locais', 'logistica'),
('logistica.locais.edit', 'Editar locais', 'logistica'),

('logistica.categorias.view', 'Visualizar categorias', 'logistica'),
('logistica.categorias.create', 'Criar categorias', 'logistica'),
('logistica.categorias.edit', 'Editar categorias', 'logistica'),

-- FERRAMENTAS
('logistica.ferramentas.view', 'Visualizar ferramentas', 'logistica'),
('logistica.ferramentas.create', 'Criar ferramentas', 'logistica'),
('logistica.ferramentas.edit', 'Editar ferramentas', 'logistica'),
('logistica.ferramentas.emprestar', 'Emprestar ferramentas', 'logistica'),
('logistica.ferramentas.devolver', 'Devolver ferramentas', 'logistica'),

-- FROTA
('logistica.frota.veiculos.view', 'Visualizar veículos', 'logistica'),
('logistica.frota.veiculos.create', 'Criar veículos', 'logistica'),
('logistica.frota.veiculos.edit', 'Editar veículos', 'logistica'),

('logistica.frota.deslocamentos.view', 'Visualizar deslocamentos', 'logistica'),
('logistica.frota.deslocamentos.create', 'Registrar deslocamentos', 'logistica'),
('logistica.frota.deslocamentos.edit', 'Editar deslocamentos', 'logistica'),

('logistica.frota.manutencoes.view', 'Visualizar manutenções', 'logistica'),
('logistica.frota.manutencoes.create', 'Criar manutenções', 'logistica'),
('logistica.frota.manutencoes.edit', 'Editar manutenções', 'logistica'),

-- RELATÓRIOS
('logistica.relatorios.estoque', 'Relatórios de estoque', 'logistica'),
('logistica.relatorios.movimentacoes', 'Relatórios de movimentações', 'logistica'),
('logistica.relatorios.frota', 'Relatórios de frota', 'logistica'),
('logistica.relatorios.ferramentas', 'Relatórios de ferramentas', 'logistica');

-- Atribuir permissões para o perfil Admin (id = 1)
INSERT IGNORE INTO profile_permissions (profile_id, permission_id) 
SELECT 1, id FROM permissions WHERE module = 'logistica';