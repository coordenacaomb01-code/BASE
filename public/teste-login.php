<?php
echo "<h1>🔐 TESTE DE LOGIN</h1>";

try {
    require_once '../config/config.php';
    require_once '../app/Core/Database.php';
    
    $email = 'admin@sistema.com';
    $senhas_para_testar = ['password', 'admin123', '123456', 'admin'];
    
    $db = new Database();
    $user = $db->fetch("SELECT * FROM users WHERE email = ?", [$email]);
    
    if (!$user) {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
        echo "❌ Usuário não encontrado: {$email}";
        echo "</div>";
        exit;
    }
    
    echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "✅ <strong>Usuário encontrado:</strong><br>";
    echo "ID: " . $user['id'] . "<br>";
    echo "Email: " . $user['email'] . "<br>";
    echo "Profile ID: " . ($user['profile_id'] ?? 'N/A') . "<br>";
    echo "</div>";
    
    echo "<h2>🧪 Testando senhas:</h2>";
    
    foreach ($senhas_para_testar as $senha) {
        $valida = password_verify($senha, $user['password']);
        
        if ($valida) {
            echo "<div style='background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin: 5px 0;'>";
            echo "✅ <strong>SENHA CORRETA:</strong> {$senha}";
            echo "</div>";
        } else {
            echo "<div style='background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin: 5px 0;'>";
            echo "❌ Senha incorreta: {$senha}";
            echo "</div>";
        }
    }
    
    // Criar nova senha conhecida
    echo "<h2>🔧 Criando nova senha conhecida:</h2>";
    
    $nova_senha = 'admin123';
    $hash_nova = password_hash($nova_senha, PASSWORD_DEFAULT);
    
    // Usar PDO diretamente para update
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=sistema;charset=utf8", 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $resultado = $stmt->execute([$hash_nova, $email]);
        
        if ($resultado) {
            echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px;'>";
            echo "✅ <strong>NOVA SENHA CRIADA COM SUCESSO!</strong><br><br>";
            echo "<strong>CREDENCIAIS DEFINITIVAS:</strong><br>";
            echo "📧 <strong>Email:</strong> admin@sistema.com<br>";
            echo "🔑 <strong>Senha:</strong> admin123<br>";
            echo "</div>";
            
            // Verificar se a nova senha funciona
            $verificacao = password_verify($nova_senha, $hash_nova);
            echo "<p><strong>Verificação:</strong> " . ($verificacao ? "✅ Senha funciona" : "❌ Erro na senha") . "</p>";
            
        } else {
            echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
            echo "❌ Erro ao atualizar senha";
            echo "</div>";
        }
        
    } catch (Exception $e2) {
        echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
        echo "❌ Erro PDO: " . $e2->getMessage();
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px;'>";
    echo "❌ <strong>ERRO:</strong> " . $e->getMessage();
    echo "</div>";
}

echo "<h2>🎯 LOGIN DIRETO:</h2>";
echo "<p><a href='/Sistema/public/auth/login' style='background: #007bff; color: white; padding: 15px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 16px;'>🔐 FAZER LOGIN COM admin123</a></p>";

?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
h1 { color: #2c3e50; }
h2 { color: #3498db; margin-top: 25px; }
</style>