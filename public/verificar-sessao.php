<?php
session_start();

echo "<h1>🔍 VERIFICAR SESSÃO</h1>";

echo "<h2>📋 Status da Sessão:</h2>";
echo "<p><strong>Session ID:</strong> " . session_id() . "</p>";
echo "<p><strong>Sessão vazia?</strong> " . (empty($_SESSION) ? "✅ SIM" : "❌ NÃO") . "</p>";

if (!empty($_SESSION)) {
    echo "<h3>📦 Dados na sessão:</h3>";
    echo "<pre>" . print_r($_SESSION, true) . "</pre>";
} else {
    echo "<p style='color: #d63384; background: #ffe6e6; padding: 10px; border-radius: 5px;'>⚠️ <strong>SESSÃO VAZIA</strong> - Você foi deslogado!</p>";
}

echo "<h2>🔧 Fazer Login Novamente:</h2>";
echo "<p>Use as credenciais padrão:</p>";
echo "<ul>";
echo "<li><strong>Email:</strong> admin@sistema.com</li>";
echo "<li><strong>Senha:</strong> admin123</li>";
echo "</ul>";

echo "<p><a href='/Sistema/public/auth/login' style='background: #dc3545; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;'>🔐 IR PARA LOGIN</a></p>";

echo "<h2>🎯 Depois do Login:</h2>";
echo "<p>Após fazer login, teste novamente:</p>";
echo "<ul>";
echo "<li><a href='/Sistema/public/comercial/orcamentos' target='_blank'>Lista de Orçamentos</a></li>";
echo "<li><a href='/Sistema/public/comercial/orcamentos/edit/1' target='_blank'>Editar Orçamento 1</a></li>";
echo "<li><a href='/Sistema/public/comercial/orcamentos/edit/2' target='_blank'>Editar Orçamento 2</a></li>";
echo "</ul>";

echo "<h2>🤔 Por que fui deslogado?</h2>";
echo "<p>Possíveis motivos:</p>";
echo "<ul>";
echo "<li>⏰ <strong>Timeout da sessão</strong> - Ficou muito tempo inativo</li>";
echo "<li>🔄 <strong>Restart do Apache</strong> - Perdeu as sessões</li>";
echo "<li>🍪 <strong>Cookies expirados</strong> - Navegador limpou</li>";
echo "<li>🔧 <strong>Mudanças no código</strong> - Invalidou a sessão</li>";
echo "</ul>";

echo "<h2>✅ Teste Final:</h2>";
echo "<p>1. Faça login primeiro</p>";
echo "<p>2. Vá para a lista de orçamentos</p>";
echo "<p>3. Clique no botão Editar</p>";
echo "<p>4. Agora deve funcionar normalmente! 🎉</p>";

?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
h1 { color: #2c3e50; }
h2 { color: #3498db; margin-top: 25px; }
h3 { color: #27ae60; }
pre { background: #f8f9fa; padding: 15px; border-radius: 5px; overflow-x: auto; }
ul li { margin: 5px 0; }
</style>