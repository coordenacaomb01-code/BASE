# Sistema de Gestão

[![PHP Version](https://img.shields.io/badge/PHP-7.4%2B-blue.svg)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-orange.svg)](https://mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)
[![Status](https://img.shields.io/badge/Status-Production%20Ready-brightgreen.svg)]()

Um sistema completo de gestão com controle de acesso baseado em perfis e permissões, desenvolvido em PHP com arquitetura MVC.

## Características

- **Arquitetura MVC em PHP**: Organização clara do código
- **Sistema de Autenticação**: Login seguro com sessões
- **Controle de Acesso**: Baseado em perfis e permissões granulares
- **Interface Responsiva**: Design moderno com cores vermelho e chumbo
- **Menu Dinâmico**: Muda conforme o perfil do usuário
- **Sidebar Retrátil**: Interface otimizada para desktop e mobile

## Perfis Padrão

### Administrador
- Acesso total ao sistema
- Gerenciamento de usuários, perfis e permissões
- Visualização de relatórios e configurações

### Gestor
- Acesso de gestão com algumas restrições
- Pode visualizar e gerenciar usuários
- Acesso a relatórios

### Usuário
- Acesso básico ao sistema
- Visualização do dashboard

## 🚀 Quick Start

### Instalação Rápida

1. **Clone o repositório**:
   ```bash
   git clone https://github.com/SEU_USUARIO/sistema-gestao.git
   cd sistema-gestao
   ```

2. **Configure o ambiente**:
   ```bash
   cp config/config.example.php config/config.php
   ```

3. **Configure o banco de dados** em `config/config.php`

4. **Execute o SQL**:
   - Importe `database/schema.sql` no phpMyAdmin

5. **Acesse o sistema**:
   ```
   http://localhost:8080/Sistema/
   ```

6. **Login inicial**:
   - Email: `admin@sistema.com`
   - Senha: `password`

## Instalação

### Pré-requisitos
- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Apache com mod_rewrite habilitado

### Passo a Passo

1. **Clone ou baixe o projeto** para a pasta `htdocs` do XAMPP:
   ```
   C:\xampp\htdocs\Sistema\
   ```

2. **Configure o banco de dados**:
   - Abra o phpMyAdmin
   - Execute o arquivo `database/schema.sql`
   - Ou crie o banco manualmente:
     ```sql
     CREATE DATABASE sistema_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
     ```

3. **Configure as credenciais** no arquivo `config/config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'sistema_db');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

4. **Acesse o sistema**:
   ```
   http://localhost:8080/Sistema/
   ```

5. **Login padrão**:
   - Email: `admin@sistema.com`
   - Senha: `password`

## Estrutura do Projeto

```
Sistema/
├── app/
│   ├── Controllers/     # Controladores MVC
│   ├── Models/          # Modelos de dados
│   ├── Views/           # Views e templates
│   ├── Core/            # Classes principais (App, Auth, Database)
│   └── Middleware/      # Middlewares de autenticação
├── config/              # Configurações do sistema
├── database/            # Scripts SQL
├── public/              # Arquivos públicos
│   ├── css/            # Folhas de estilo
│   ├── js/             # Scripts JavaScript
│   ├── assets/         # Imagens e recursos
│   └── index.php       # Ponto de entrada
└── .htaccess           # Configuração Apache
```

## Funcionalidades Principais

### Dashboard
- Estatísticas do sistema
- Links rápidos para funcionalidades
- Informações do usuário logado

### Gerenciamento de Usuários
- Criar, editar e excluir usuários
- Atribuir perfis de acesso
- Ativar/desativar usuários

### Sistema de Permissões
- Interface visual para gerenciar permissões
- Matriz de permissões por perfil
- Criação de novas permissões

### Interface Responsiva
- Design otimizado para mobile
- Menu lateral retrátil
- Cores personalizadas (vermelho e chumbo)

## Tecnologias Utilizadas

- **Backend**: PHP 7.4+ com PDO
- **Frontend**: HTML5, CSS3, JavaScript ES6+
- **Banco de Dados**: MySQL
- **Framework CSS**: Custom (sem dependências externas)
- **Ícones**: Font Awesome 6

## Segurança

- Senhas criptografadas com password_hash()
- Proteção contra SQL Injection com PDO
- Controle de sessão com timeout
- Validação de entrada de dados
- Proteção de rotas por permissões

## Configurações Avançadas

### Timeout de Sessão
Configurável em `config/config.php`:
```php
define('SESSION_TIMEOUT', 3600); // 1 hora
```

### Senha Mínima
```php
define('PASSWORD_MIN_LENGTH', 8);
```

### URL Base
```php
define('APP_URL', 'http://localhost:8080/Sistema/public');
```

## Desenvolvimento

### Adicionando Novas Funcionalidades

1. **Criar Controller**:
   ```php
   class NovoController extends Controller {
       public function index() {
           $this->requireAuth();
           $this->requirePermission('novo.view');
           // Sua lógica aqui
       }
   }
   ```

2. **Criar View**:
   ```php
   <?php
   ob_start();
   ?>
   <!-- Seu HTML aqui -->
   <?php
   $content = ob_get_clean();
   include '../app/Views/layouts/main.php';
   ?>
   ```

3. **Adicionar Permissões**:
   ```sql
   INSERT INTO permissions (name, description, module) 
   VALUES ('novo.view', 'Visualizar novo módulo', 'novo');
   ```

### Personalizando Cores

Edite as variáveis CSS em `public/css/style.css`:
```css
:root {
    --primary-red: #dc2626;
    --primary-gray: #6b7280;
    /* Outras cores... */
}
```

## Suporte

## 🤝 Contribuindo

1. **Fork** o projeto
2. **Crie** uma branch para sua feature (`git checkout -b feature/nova-feature`)
3. **Commit** suas mudanças (`git commit -m 'Adicionar nova feature'`)
4. **Push** para a branch (`git push origin feature/nova-feature`)
5. **Abra** um Pull Request

## 📄 Licença

Este projeto está licenciado sob a MIT License - veja o arquivo [LICENSE](LICENSE) para detalhes.

## 👥 Autores

- **Desenvolvedor Principal** - *Trabalho inicial* - [GitHub](https://github.com/SEU_USUARIO)

## 📞 Suporte

- **Issues**: [GitHub Issues](https://github.com/SEU_USUARIO/sistema-gestao/issues)
- **Documentação**: [Wiki](https://github.com/SEU_USUARIO/sistema-gestao/wiki)
- **Email**: suporte@sistema.com

## 🎯 Roadmap

Para dúvidas ou problemas:
1. Verifique os logs de erro do Apache/PHP
2. Confirme se o mod_rewrite está habilitado
3. Verifique as permissões de pasta
4. Teste a conexão com o banco de dados

## Próximas Funcionalidades

- [ ] Logs de auditoria
- [ ] Exportação de relatórios
- [ ] API REST
- [ ] Notificações em tempo real
- [ ] Backup automático
- [ ] Tema escuro
- [ ] Multi-idiomas

---

**Versão**: 1.0.0  
**Desenvolvido para**: Gestão empresarial moderna  
**Compatível com**: PHP 7.4+, MySQL 5.7+