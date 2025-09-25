<?php
session_start();

echo "<h1>🔍 DEBUG DO LOGIN</h1>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<h2>📋 Dados recebidos:</h2>";
    echo "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
    echo "<p><strong>Senha:</strong> " . str_repeat('*', strlen($password)) . " (length: " . strlen($password) . ")</p>";
    
    try {
        require_once '../config/config.php';
        require_once '../app/Core/Database.php';
        
        $db = new Database();
        $user = $db->fetch("SELECT * FROM users WHERE email = ?", [$email]);
        
        if ($user) {
            echo "<h2>✅ Usuário encontrado:</h2>";
            echo "<div style='background: #f8f9fa; padding: 15px; border-radius: 5px;'>";
            echo "<strong>ID:</strong> " . $user['id'] . "<br>";
            echo "<strong>Email:</strong> " . $user['email'] . "<br>";
            echo "<strong>Status:</strong> " . $user['status'] . "<br>";
            echo "<strong>Role:</strong> " . $user['role'] . "<br>";
            echo "</div>";
            
            // Testar verificação de senha
            $senha_valida = password_verify($password, $user['password']);
            echo "<h2>🔐 Verificação de senha:</h2>";
            if ($senha_valida) {
                echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px;'>";
                echo "✅ <strong>SENHA CORRETA!</strong>";
                echo "</div>";
                
                // Verificar status
                if ($user['status'] === 'ativo') {
                    echo "<h2>✅ STATUS VÁLIDO</h2>";
                    echo "<p>Login deve funcionar!</p>";
                    
                    // Simular sessão
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_role'] = $user['role'];
                    
                    echo "<p><a href='/Sistema/public/dashboard' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>🎯 IR PARA DASHBOARD</a></p>";
                    
                } else {
                    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
                    echo "❌ Status inválido: " . $user['status'] . " (esperado: 'ativo')";
                    echo "</div>";
                }
                
            } else {
                echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
                echo "❌ <strong>SENHA INCORRETA!</strong>";
                echo "</div>";
            }
            
        } else {
            echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
            echo "❌ <strong>USUÁRIO NÃO ENCONTRADO!</strong>";
            echo "</div>";
        }
        
    } catch (Exception $e) {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
        echo "❌ <strong>ERRO:</strong> " . $e->getMessage();
        echo "</div>";
    }
    
} else {
    echo "<p>Este script testa o processo de login. Use o formulário abaixo:</p>";
}
?>

<form method="POST" style="max-width: 400px; margin: 20px 0;">
    <h2>🔐 Teste de Login</h2>
    
    <div style="margin-bottom: 15px;">
        <label>Email:</label><br>
        <input type="email" name="email" value="admin@sistema.com" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
    </div>
    
    <div style="margin-bottom: 15px;">
        <label>Senha:</label><br>
        <input type="password" name="password" value="admin123" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
    </div>
    
    <button type="submit" style="background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">
        🧪 TESTAR LOGIN
    </button>
</form>

<p><a href="/Sistema/public/auth/login">🔙 Voltar ao login oficial</a></p>

<style>
body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
h1 { color: #2c3e50; }
h2 { color: #3498db; margin-top: 25px; }
</style>