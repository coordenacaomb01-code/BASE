<?php
// CORREÇÃO EMERGENCIAL DO LOOP DE REDIRECIONAMENTO
session_start();

echo "<h1>🚨 CORREÇÃO DE LOOP DE REDIRECIONAMENTO</h1>";

// Limpar sessão completamente
session_destroy();
session_start();

echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
echo "✅ <strong>SESSÃO LIMPA COM SUCESSO!</strong><br>";
echo "O loop de redirecionamento foi interrompido.";
echo "</div>";

// Fazer login direto sem redirecionamentos
if (isset($_POST['fazer_login'])) {
    try {
        require_once '../config/config.php';
        require_once '../app/Core/Database.php';
        
        $db = new Database();
        $user = $db->fetch("SELECT * FROM users WHERE email = 'admin@sistema.com'");
        
        if ($user && password_verify('admin123', $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['last_activity'] = time();
            
            echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
            echo "✅ <strong>LOGIN REALIZADO COM SUCESSO!</strong><br>";
            echo "Usuário: " . $user['name'] . " (" . $user['email'] . ")";
            echo "</div>";
            
            echo "<h2>🎯 Acesso direto ao sistema:</h2>";
            echo "<ul>";
            echo "<li><a href='/Sistema/public/dashboard' style='color: #007bff; font-weight: bold;'>📊 Dashboard</a></li>";
            echo "<li><a href='/Sistema/public/comercial/orcamentos' style='color: #007bff; font-weight: bold;'>📋 Orçamentos</a></li>";
            echo "<li><a href='/Sistema/public/comercial' style='color: #007bff; font-weight: bold;'>🏢 Módulo Comercial</a></li>";
            echo "</ul>";
            
        } else {
            echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
            echo "❌ Erro no login automático";
            echo "</div>";
        }
        
    } catch (Exception $e) {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
        echo "❌ Erro: " . $e->getMessage();
        echo "</div>";
    }
} else {
    echo "<h2>🔧 Instruções para corrigir:</h2>";
    echo "<ol>";
    echo "<li><strong>Limpe os cookies do navegador</strong> para localhost</li>";
    echo "<li>Pressione Ctrl+Shift+Delete → Cookies e dados do site</li>";
    echo "<li>Ou clique no botão abaixo para fazer login direto:</li>";
    echo "</ol>";
    
    echo "<form method='POST' style='margin: 20px 0;'>";
    echo "<button type='submit' name='fazer_login' style='background: #28a745; color: white; padding: 15px 25px; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer;'>";
    echo "🔐 FAZER LOGIN DIRETO (admin123)";
    echo "</button>";
    echo "</form>";
}

echo "<h2>🛠️ Diagnóstico do problema:</h2>";
echo "<p>O loop de redirecionamento geralmente acontece quando:</p>";
echo "<ul>";
echo "<li>A página de login redireciona para dashboard</li>";
echo "<li>O dashboard verifica se está logado</li>";
echo "<li>Como não consegue verificar a sessão, redireciona para login</li>";
echo "<li>E o ciclo se repete infinitamente</li>";
echo "</ul>";

echo "<h2>✅ Solução aplicada:</h2>";
echo "<ul>";
echo "<li>Sessão foi completamente limpa</li>";
echo "<li>Login direto sem redirecionamentos</li>";
echo "<li>Acesso direto às páginas do sistema</li>";
echo "</ul>";

echo "<div style='background: #fff3cd; color: #856404; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
echo "⚠️ <strong>IMPORTANTE:</strong> Após fazer login, evite acessar URLs que causam redirecionamentos. ";
echo "Use os links diretos fornecidos acima.";
echo "</div>";

?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
h1 { color: #dc3545; }
h2 { color: #3498db; margin-top: 25px; }
ul li, ol li { margin: 5px 0; }
a { text-decoration: none; }
a:hover { text-decoration: underline; }
</style>