-- Arquivo de seed para criar usuário Super Admin e dar todas as permissões

-- 1. (Opcional) Inserir o perfil 'Super Admin' se ele não existir
-- O ID 1 é geralmente reservado para o administrador mestre.
INSERT INTO profiles (id, name, description)
SELECT 1, 'Super Admin', 'Acesso total a todas as funcionalidades do sistema.'
WHERE NOT EXISTS (SELECT 1 FROM profiles WHERE id = 1);

-- 2. Inserir o usuário 'admin' se ele não existir
-- A senha é 'password'. Em um ambiente real, use uma senha forte e gerada aleatoriamente.
-- O hash foi gerado com password_hash('password', PASSWORD_DEFAULT)
INSERT INTO users (id, name, email, password, profile_id, status)
SELECT 1, 'Admin B.A.S.E', 'admin@base.com', '$2y$10$3g.PAy.QG/aH6jPSd3s1a.W5J7.m4A3iPSvA2mDs/xS.M.5b5Rz/e', 1, 'active'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'admin@base.com');

-- 3. Limpar permissões antigas do perfil 'Super Admin' para evitar duplicatas
DELETE FROM profile_permissions WHERE profile_id = 1;

-- 4. Atribuir TODAS as permissões existentes ao perfil 'Super Admin'
-- Isso garante que o Super Admin sempre tenha acesso a tudo, mesmo que novas permissões sejam adicionadas.
INSERT INTO profile_permissions (profile_id, permission_id)
SELECT 1, p.id
FROM permissions p;

-- Mensagem de sucesso
-- SELECT 'Usuário Super Admin criado e todas as permissões foram concedidas com sucesso.' AS status;
