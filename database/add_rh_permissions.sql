-- Script para adicionar permissões de RH
USE sistema_db;

-- Inserir permissões do módulo RH (se não existirem)
INSERT IGNORE INTO permissions (name, description, module) VALUES 
('rh.funcionarios.view', 'Visualizar funcionários', 'rh'),
('rh.funcionarios.create', 'Criar funcionários', 'rh'),
('rh.funcionarios.edit', 'Editar funcionários', 'rh'),
('rh.funcionarios.delete', 'Excluir funcionários', 'rh');

-- Atribuir as novas permissões ao perfil Administrador (profile_id = 1)
INSERT IGNORE INTO profile_permissions (profile_id, permission_id) 
SELECT 1, id FROM permissions WHERE name LIKE 'rh.%';