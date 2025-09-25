-- Atualização do Schema - Nova Estrutura de Módulos
-- Execute este script após a instalação inicial

USE sistema_db;

-- Limpar permissões antigas para reestruturar
DELETE FROM profile_permissions;
DELETE FROM permissions;

-- Inserir novos perfis específicos
INSERT INTO profiles (name, description) VALUES 
('Cliente', 'Acesso do cliente ao sistema'),
('Técnico', 'Acesso dos técnicos de campo'),
('Comercial', 'Equipe comercial e vendas'),
('Operacional', 'Gestão operacional e projetos'),
('Logística', 'Controle de estoque e frota'),
('RH', 'Recursos humanos e gestão de pessoas')
ON DUPLICATE KEY UPDATE description = VALUES(description);

-- ===== PERMISSÕES POR MÓDULO =====

-- COMERCIAL
INSERT INTO permissions (name, description, module) VALUES 
('comercial.dashboard', 'Dashboard Comercial', 'comercial'),
('comercial.clientes.view', 'Visualizar clientes', 'comercial'),
('comercial.clientes.create', 'Criar clientes', 'comercial'),
('comercial.clientes.edit', 'Editar clientes', 'comercial'),
('comercial.clientes.delete', 'Excluir clientes', 'comercial'),
('comercial.templates.view', 'Visualizar templates de orçamento', 'comercial'),
('comercial.templates.create', 'Criar templates de orçamento', 'comercial'),
('comercial.templates.edit', 'Editar templates de orçamento', 'comercial'),
('comercial.templates.delete', 'Excluir templates de orçamento', 'comercial'),
('comercial.orcamentos.view', 'Visualizar orçamentos', 'comercial'),
('comercial.orcamentos.create', 'Criar orçamentos', 'comercial'),
('comercial.orcamentos.edit', 'Editar orçamentos', 'comercial'),
('comercial.orcamentos.delete', 'Excluir orçamentos', 'comercial'),
('comercial.prospeccoes.view', 'Visualizar prospecções', 'comercial'),
('comercial.prospeccoes.create', 'Criar prospecções', 'comercial'),
('comercial.prospeccoes.edit', 'Editar prospecções', 'comercial'),
('comercial.prospeccoes.delete', 'Excluir prospecções', 'comercial');

-- OPERACIONAL
INSERT INTO permissions (name, description, module) VALUES 
('operacional.equipes.view', 'Visualizar equipes', 'operacional'),
('operacional.equipes.create', 'Criar equipes', 'operacional'),
('operacional.equipes.edit', 'Editar equipes', 'operacional'),
('operacional.equipes.delete', 'Excluir equipes', 'operacional'),
('operacional.projetos.view', 'Visualizar projetos', 'operacional'),
('operacional.projetos.create', 'Criar projetos', 'operacional'),
('operacional.projetos.edit', 'Editar projetos', 'operacional'),
('operacional.projetos.delete', 'Excluir projetos', 'operacional'),
('operacional.projetos.planejar', 'Planejar projetos', 'operacional'),
('operacional.projetos.alocar_equipe', 'Alocar equipe aos projetos', 'operacional'),
('operacional.chamados.view', 'Visualizar chamados', 'operacional'),
('operacional.chamados.create', 'Criar chamados', 'operacional'),
('operacional.chamados.edit', 'Editar chamados', 'operacional'),
('operacional.chamados.alocar_equipe', 'Alocar equipe aos chamados', 'operacional'),
('operacional.preventiva.templates.view', 'Visualizar templates de preventiva', 'operacional'),
('operacional.preventiva.templates.create', 'Criar templates de preventiva', 'operacional'),
('operacional.preventiva.agendamento.view', 'Visualizar agendamentos', 'operacional'),
('operacional.preventiva.agendamento.create', 'Criar agendamentos', 'operacional'),
('operacional.seguranca.senhas.view', 'Visualizar senhas', 'operacional'),
('operacional.seguranca.senhas.create', 'Criar senhas', 'operacional'),
('operacional.seguranca.senhas.edit', 'Editar senhas', 'operacional'),
('operacional.seguranca.senhas.delete', 'Excluir senhas', 'operacional');

-- LOGÍSTICA
INSERT INTO permissions (name, description, module) VALUES 
('logistica.estoques.view', 'Visualizar estoques', 'logistica'),
('logistica.estoques.create', 'Criar estoques', 'logistica'),
('logistica.estoques.edit', 'Editar estoques', 'logistica'),
('logistica.materiais.view', 'Visualizar materiais', 'logistica'),
('logistica.materiais.create', 'Criar materiais', 'logistica'),
('logistica.materiais.edit', 'Editar materiais', 'logistica'),
('logistica.ferramentas.view', 'Visualizar ferramentas', 'logistica'),
('logistica.ferramentas.create', 'Criar ferramentas', 'logistica'),
('logistica.ferramentas.edit', 'Editar ferramentas', 'logistica'),
('logistica.movimentacoes.view', 'Visualizar movimentações', 'logistica'),
('logistica.movimentacoes.create', 'Criar movimentações', 'logistica'),
('logistica.frota.veiculos.view', 'Visualizar veículos', 'logistica'),
('logistica.frota.veiculos.create', 'Criar veículos', 'logistica'),
('logistica.frota.veiculos.edit', 'Editar veículos', 'logistica'),
('logistica.frota.deslocamentos.view', 'Visualizar deslocamentos', 'logistica'),
('logistica.frota.deslocamentos.create', 'Registrar deslocamentos', 'logistica'),
('logistica.frota.manutencoes.view', 'Visualizar manutenções', 'logistica'),
('logistica.frota.manutencoes.create', 'Criar manutenções', 'logistica');

-- GESTÃO
INSERT INTO permissions (name, description, module) VALUES 
('gestao.kanban.chamados', 'Kanban de chamados', 'gestao'),
('gestao.kanban.projetos', 'Kanban de projetos', 'gestao'),
('gestao.kanban.estatisticas', 'Estatísticas do kanban', 'gestao'),
('gestao.dashboard', 'Dashboard de gestão', 'gestao'),
('gestao.relatorios.view', 'Visualizar relatórios dinâmicos', 'gestao'),
('gestao.relatorios.create', 'Criar relatórios dinâmicos', 'gestao'),
('gestao.analise_atendimentos', 'Análise de atendimentos', 'gestao'),
('gestao.tendencias', 'Análise de tendências', 'gestao'),
('gestao.contratos.view', 'Visualizar contratos', 'gestao'),
('gestao.contratos.create', 'Criar contratos', 'gestao'),
('gestao.contratos.edit', 'Editar contratos', 'gestao'),
('gestao.contratos.delete', 'Excluir contratos', 'gestao'),
('gestao.projetos.fechamento', 'Fechamento de obra', 'gestao');

-- RH
INSERT INTO permissions (name, description, module) VALUES 
('rh.funcionarios.view', 'Visualizar funcionários', 'rh'),
('rh.funcionarios.create', 'Criar funcionários', 'rh'),
('rh.funcionarios.edit', 'Editar funcionários', 'rh'),
('rh.funcionarios.delete', 'Excluir funcionários', 'rh'),
('rh.documentos.tipos.view', 'Visualizar tipos de documentos', 'rh'),
('rh.documentos.tipos.create', 'Criar tipos de documentos', 'rh'),
('rh.documentos.create', 'Criar documentos', 'rh'),
('rh.documentos.view', 'Visualizar documentos', 'rh'),
('rh.documentos.vencidos', 'Ver documentos vencidos', 'rh'),
('rh.documentos.vencendo', 'Ver documentos vencendo', 'rh'),
('rh.holerites.view', 'Visualizar holerites', 'rh'),
('rh.holerites.create', 'Criar holerites', 'rh'),
('rh.holerites.meus', 'Ver meus holerites', 'rh'),
('rh.horas.painel', 'Painel de horas', 'rh'),
('rh.horas.registrar', 'Registrar horas', 'rh'),
('rh.horas.relatorio', 'Relatório de horas', 'rh');

-- CLIENTE
INSERT INTO permissions (name, description, module) VALUES 
('cliente.chamados.create', 'Abrir chamado', 'cliente'),
('cliente.solicitacoes.view', 'Acompanhar solicitações', 'cliente');

-- TÉCNICOS
INSERT INTO permissions (name, description, module) VALUES 
('tecnicos.fila_chamados', 'Fila de chamados', 'tecnicos'),
('tecnicos.movimentacao_estoque', 'Movimentação de estoque', 'tecnicos'),
('tecnicos.biblioteca_casos', 'Biblioteca de casos', 'tecnicos'),
('tecnicos.busca_avancada', 'Busca avançada', 'tecnicos');

-- PERFIL USUÁRIO
INSERT INTO permissions (name, description, module) VALUES 
('perfil.holerites', 'Meus holerites', 'perfil'),
('perfil.atestados', 'Meus atestados', 'perfil'),
('perfil.configuracoes', 'Configurações do perfil', 'perfil');

-- ADMINISTRAÇÃO
INSERT INTO permissions (name, description, module) VALUES 
('admin.usuarios.view', 'Gestão de usuários', 'admin'),
('admin.usuarios.create', 'Criar usuários', 'admin'),
('admin.usuarios.edit', 'Editar usuários', 'admin'),
('admin.usuarios.delete', 'Excluir usuários', 'admin'),
('admin.sistema.logs', 'Logs do sistema', 'admin'),
('admin.sistema.informacoes', 'Informações do sistema', 'admin'),
('admin.ia.config', 'Configuração de IA', 'admin'),
('admin.relatorios.ia', 'Relatórios com IA', 'admin'),
('admin.configuracoes.avancadas', 'Configurações avançadas', 'admin'),
('admin.qrcodes.gestao', 'Gestão de QR Codes', 'admin'),
('admin.mapa.funcionalidades', 'Mapa das funcionalidades', 'admin'),
('admin.sistema.pdf', 'Sistema de PDF', 'admin');

-- ===== ATRIBUIÇÃO DE PERMISSÕES POR PERFIL =====

-- ADMINISTRADOR - todas as permissões
INSERT INTO profile_permissions (profile_id, permission_id) 
SELECT 1, id FROM permissions;

-- CLIENTE - acesso limitado
INSERT INTO profile_permissions (profile_id, permission_id) 
SELECT (SELECT id FROM profiles WHERE name = 'Cliente'), id FROM permissions 
WHERE name IN (
    'dashboard.view',
    'cliente.chamados.create',
    'cliente.solicitacoes.view',
    'perfil.configuracoes'
);

-- TÉCNICO - acesso técnico
INSERT INTO profile_permissions (profile_id, permission_id) 
SELECT (SELECT id FROM profiles WHERE name = 'Técnico'), id FROM permissions 
WHERE name IN (
    'dashboard.view',
    'tecnicos.fila_chamados',
    'tecnicos.movimentacao_estoque',
    'tecnicos.biblioteca_casos',
    'tecnicos.busca_avancada',
    'operacional.chamados.view',
    'operacional.chamados.edit',
    'logistica.movimentacoes.view',
    'logistica.movimentacoes.create',
    'perfil.holerites',
    'perfil.atestados',
    'perfil.configuracoes'
);

-- COMERCIAL - módulo comercial completo
INSERT INTO profile_permissions (profile_id, permission_id) 
SELECT (SELECT id FROM profiles WHERE name = 'Comercial'), id FROM permissions 
WHERE name LIKE 'comercial.%' OR name IN (
    'dashboard.view',
    'gestao.contratos.view',
    'perfil.holerites',
    'perfil.atestados',
    'perfil.configuracoes'
);

-- OPERACIONAL - módulo operacional
INSERT INTO profile_permissions (profile_id, permission_id) 
SELECT (SELECT id FROM profiles WHERE name = 'Operacional'), id FROM permissions 
WHERE name LIKE 'operacional.%' OR name IN (
    'dashboard.view',
    'gestao.projetos.fechamento',
    'perfil.holerites',
    'perfil.atestados',
    'perfil.configuracoes'
);

-- LOGÍSTICA - módulo logística
INSERT INTO profile_permissions (profile_id, permission_id) 
SELECT (SELECT id FROM profiles WHERE name = 'Logística'), id FROM permissions 
WHERE name LIKE 'logistica.%' OR name IN (
    'dashboard.view',
    'perfil.holerites',
    'perfil.atestados',
    'perfil.configuracoes'
);

-- RH - módulo RH completo
INSERT INTO profile_permissions (profile_id, permission_id) 
SELECT (SELECT id FROM profiles WHERE name = 'RH'), id FROM permissions 
WHERE name LIKE 'rh.%' OR name IN (
    'dashboard.view',
    'perfil.configuracoes'
);

-- GESTOR - acesso a gestão + outros módulos
INSERT INTO profile_permissions (profile_id, permission_id) 
SELECT 2, id FROM permissions 
WHERE name LIKE 'gestao.%' 
   OR name LIKE 'comercial.%' 
   OR name LIKE 'operacional.%'
   OR name LIKE 'logistica.%'
   OR name IN (
       'dashboard.view',
       'perfil.holerites',
       'perfil.atestados',
       'perfil.configuracoes'
   );

-- USUÁRIO BÁSICO - acesso mínimo
INSERT INTO profile_permissions (profile_id, permission_id) 
SELECT 3, id FROM permissions 
WHERE name IN (
    'dashboard.view',
    'perfil.holerites',
    'perfil.atestados',
    'perfil.configuracoes'
);