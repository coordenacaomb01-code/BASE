# 🚀 Como Subir o Projeto para o GitHub

## 📋 Pré-requisitos
- [ ] Conta no GitHub
- [ ] Git instalado e configurado
- [ ] Repositório já inicializado (✅ Concluído)

## 🎯 Passos para Publicar no GitHub

### 1. Criar Repositório no GitHub
1. Acesse [github.com](https://github.com)
2. Clique em **"New repository"**
3. Configure o repositório:
   - **Nome**: `sistema-gestao` (ou o nome que preferir)
   - **Descrição**: `Sistema de Gestão com controle de acesso e permissões`
   - **Visibilidade**: Público ou Privado (sua escolha)
   - **❌ NÃO** marque "Add a README file" (já temos um)
   - **❌ NÃO** marque "Add .gitignore" (já temos um)

### 2. Conectar com o Repositório Remoto
Após criar o repositório, execute os comandos no terminal:

```bash
# Adicionar o repositório remoto (substitua USERNAME pelo seu usuário)
git remote add origin https://github.com/USERNAME/sistema-gestao.git

# Renomear branch para main (padrão atual do GitHub)
git branch -M main

# Fazer o primeiro push
git push -u origin main
```

### 3. Comandos Prontos para Copiar
Execute no terminal do projeto (substitua `USERNAME` pelo seu usuário GitHub):

```bash
git remote add origin https://github.com/USERNAME/sistema-gestao.git
git branch -M main
git push -u origin main
```

## 🔐 Configuração de Segurança

### Arquivos Protegidos
✅ Os seguintes arquivos **NÃO** serão enviados para o GitHub:
- `config/config.php` (configurações sensíveis)
- Logs e cache
- Uploads de usuários
- Arquivos temporários

### Template de Configuração
✅ Criado `config/config.example.php` para novos desenvolvedores

## 📚 Instruções para Colaboradores

### Clone do Repositório
```bash
git clone https://github.com/USERNAME/sistema-gestao.git
cd sistema-gestao
```

### Configuração Inicial
1. Copie o arquivo de configuração:
   ```bash
   cp config/config.example.php config/config.php
   ```

2. Edite `config/config.php` com suas configurações locais

3. Execute o SQL do banco de dados:
   - Importe `database/schema.sql` no phpMyAdmin

4. Acesse: `http://localhost/sistema-gestao/`

## 🔄 Fluxo de Trabalho Git

### Para Futuras Alterações
```bash
# Verificar status
git status

# Adicionar arquivos modificados
git add .

# Fazer commit
git commit -m "Descrição das alterações"

# Enviar para GitHub
git push
```

### Branches para Desenvolvimento
```bash
# Criar nova funcionalidade
git checkout -b feature/nova-funcionalidade

# Fazer commits na branch
git add .
git commit -m "Implementar nova funcionalidade"

# Fazer push da branch
git push -u origin feature/nova-funcionalidade

# No GitHub: criar Pull Request para merge
```

## 📊 Status Atual do Repositório

✅ **Pronto para GitHub**
- Repositório Git inicializado
- Commit inicial realizado
- .gitignore configurado
- Arquivos sensíveis protegidos
- Documentação completa

## 🎉 Próximos Passos

1. **Criar repositório no GitHub**
2. **Executar comandos de conexão**
3. **Verificar se o upload foi bem-sucedido**
4. **Configurar GitHub Pages** (opcional, para demo)
5. **Adicionar badges no README** (opcional)

---

💡 **Dica**: Depois do primeiro push, você pode acessar seu repositório em:
`https://github.com/USERNAME/sistema-gestao`