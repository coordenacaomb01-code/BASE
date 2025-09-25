<?php
echo "<h1>🔐 RESETAR SENHA DO ADMIN</h1>";

try {
    require_once '../app/Core/Database.php';
    
    $db = new Database();
    
    // Nova senha: admin123
    $newPassword = password_hash('admin123', PASSWORD_DEFAULT);
    
    // Atualizar senha do admin
    $result = $db->execute(
        "UPDATE users SET password = ? WHERE email = 'admin@sistema.com'",
        [$newPassword]
    );
    
    if ($result) {
        echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "✅ <strong>SENHA RESETADA COM SUCESSO!</strong><br><br>";
        echo "<strong>Credenciais atualizadas:</strong><br>";
        echo "📧 <strong>Email:</strong> admin@sistema.com<br>";
        echo "🔑 <strong>Senha:</strong> admin123<br>";
        echo "</div>";
        
        echo "<p><a href='/Sistema/public/auth/login' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;'>🔐 FAZER LOGIN AGORA</a></p>";
        
    } else {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
        echo "❌ Erro ao atualizar senha";
        echo "</div>";
    }
    
    // Verificar se a atualização funcionou
    echo "<h2>📋 Verificação:</h2>";
    $user = $db->fetch("SELECT id, email, created_at FROM users WHERE email = 'admin@sistema.com'");
    
    if ($user) {
        echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px;'>";
        echo "<strong>Usuário encontrado:</strong><br>";
        echo "ID: " . $user['id'] . "<br>";
        echo "Email: " . $user['email'] . "<br>";
        echo "Criado em: " . $user['created_at'] . "<br>";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
    echo "❌ <strong>ERRO:</strong> " . $e->getMessage();
    echo "</div>";
    
    // Tentar criar um novo usuário admin se não existir
    echo "<h2>🔧 Criando novo usuário admin...</h2>";
    
    try {
        $newPassword = password_hash('admin123', PASSWORD_DEFAULT);
        
        $result = $db->execute(
            "INSERT INTO users (email, password, profile_id, created_at) VALUES (?, ?, 1, NOW()) ON DUPLICATE KEY UPDATE password = VALUES(password)",
            ['admin@sistema.com', $newPassword]
        );
        
        if ($result) {
            echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px;'>";
            echo "✅ <strong>USUÁRIO ADMIN CRIADO/ATUALIZADO!</strong><br><br>";
            echo "📧 <strong>Email:</strong> admin@sistema.com<br>";
            echo "🔑 <strong>Senha:</strong> admin123<br>";
            echo "</div>";
        }
        
    } catch (Exception $e2) {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
        echo "❌ Erro ao criar usuário: " . $e2->getMessage();
        echo "</div>";
    }
}

echo "<h2>🎯 Próximos passos:</h2>";
echo "<ol>";
echo "<li>Use as credenciais acima para fazer login</li>";
echo "<li>Acesse: <a href='/Sistema/public/comercial/orcamentos'>Lista de Orçamentos</a></li>";
echo "<li>Teste o botão Editar</li>";
echo "</ol>";

?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
h1 { color: #2c3e50; }
h2 { color: #3498db; margin-top: 25px; }
ol li { margin: 8px 0; }
</style>