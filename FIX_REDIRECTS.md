# 🔧 Solução para ERR_TOO_MANY_REDIRECTS

Se você está enfrentando o erro `ERR_TOO_MANY_REDIRECTS`, siga estes passos:

## 🚀 URLs Corretas para Acesso

### ✅ URL Principal (Recomendada)
```
http://localhost:8080/Sistema/public/
```

### ✅ URL Alternativa (Redirecionamento)
```
http://localhost:8080/Sistema/
```

## 🔧 Passos para Correção

### 1. Verificar Apache
- Confirme que o Apache está rodando na porta 8080
- Verifique se o mod_rewrite está habilitado

### 2. Testar Configuração
Acesse primeiro: `http://localhost:8080/Sistema/public/test.php`

Este arquivo mostra as configurações do servidor e deve exibir:
- Host: localhost:8080
- APP_URL configurada corretamente

### 3. Acessar o Sistema
Após confirmar que o teste funciona, acesse:
```
http://localhost:8080/Sistema/public/
```

### 4. Login
- **Usuário:** admin
- **Senha:** admin123

## 🛠️ Configurações Aplicadas

### ✅ Arquivos Corrigidos:
- `.htaccess` - Regras de redirecionamento otimizadas
- `config/config.php` - URL dinâmica configurada
- `index.php` - Redirecionamento condicional

### ✅ URLs Funcionais:
- **Sistema:** `http://localhost:8080/Sistema/public/`
- **Login:** `http://localhost:8080/Sistema/public/auth/login`
- **Dashboard:** `http://localhost:8080/Sistema/public/dashboard`
- **Comercial:** `http://localhost:8080/Sistema/public/comercial`

## 🧪 Teste Rápido

1. **Teste básico:** `http://localhost:8080/Sistema/public/test.php`
2. **Sistema:** `http://localhost:8080/Sistema/public/`
3. **Login:** admin / admin123
4. **Navegar:** Módulo Comercial

## 📞 Se ainda houver problemas:

1. **Limpe o cache do navegador** (Ctrl+Shift+Delete)
2. **Tente em modo anônimo/incógnito**
3. **Verifique o arquivo .htaccess** na raiz do projeto
4. **Confirme que o mod_rewrite está ativo** no Apache

---

**✅ O sistema deve funcionar corretamente com estas correções!**