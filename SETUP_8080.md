# ⚠️ IMPORTANTE - Configuração da Porta 8080

O sistema foi configurado para funcionar na **porta 8080** do Apache.

## 🔗 Acesso ao Sistema

**URL Principal:** `http://localhost:8080/Sistema/`

## ✅ Verificações de Configuração

### 1. Arquivo de Configuração
- ✅ `config/config.php` - Atualizado para porta 8080
- ✅ `config/config.example.php` - Atualizado para porta 8080

### 2. URLs de Acesso
- **Sistema Principal:** `http://localhost:8080/Sistema/`
- **Login:** `http://localhost:8080/Sistema/auth/login`
- **Dashboard:** `http://localhost:8080/Sistema/dashboard`
- **Módulo Comercial:** `http://localhost:8080/Sistema/comercial`

### 3. Credenciais de Acesso
- **Usuário:** `admin`
- **Senha:** `admin123`

## 🚀 Para Iniciar o Sistema

1. **Inicie o XAMPP**
   - Abra o XAMPP Control Panel
   - Inicie o Apache (porta 8080)
   - Inicie o MySQL

2. **Acesse o Sistema**
   ```
   http://localhost:8080/Sistema/
   ```

3. **Faça Login**
   - User: admin
   - Password: admin123

4. **Navegue pelos Módulos**
   - Dashboard principal
   - Módulo Comercial (totalmente implementado)
   - Outros módulos (em desenvolvimento)

## 🔧 Solução de Problemas

### Se o sistema não carregar:
1. Verifique se o Apache está rodando na porta 8080
2. Confirme que o mod_rewrite está habilitado
3. Verifique se o arquivo .htaccess está presente na raiz

### Se aparecer erro de banco:
1. Verifique se o MySQL está rodando
2. Confirme as credenciais em `config/config.php`
3. Execute os scripts SQL da pasta `database/`

### Se aparecer erro 404:
1. Verifique se o caminho está correto: `localhost:8080/Sistema/`
2. Confirme se o .htaccess está configurado
3. Verifique se o mod_rewrite está ativo no Apache

## 📱 Módulos Disponíveis

### ✅ Implementados
- **Dashboard Principal** - Visão geral do sistema
- **Módulo Comercial** - Completo com:
  - Dashboard Comercial
  - Gestão de Clientes
  - Templates de Orçamento
  - Controle de Orçamentos
  - Sistema de Prospecção

### 🔄 Em Desenvolvimento
- Módulo Operacional
- Módulo Logística
- Módulo Gestão
- Módulo RH
- Módulo Cliente
- Módulo Técnicos
- Módulo Administração

---

**🎉 O sistema está pronto para uso na porta 8080!**

Acesse `http://localhost:8080/Sistema/` e faça login com admin/admin123 para começar a usar o sistema.