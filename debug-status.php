<?php
/**
 * DIAGNÓSTICO DE STATUS DO SISTEMA
 * Arquivo para verificar se todas as mudanças estão funcionando
 */

// Configurações básicas
define('BASE_PATH', __DIR__);
define('APP_URL', 'http://localhost:8080/Sistema/public');

echo "<!DOCTYPE html>";
echo "<html><head>";
echo "<title>Status do Sistema - Diagnóstico</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "<link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css' rel='stylesheet'>";
echo "</head><body>";

echo "<div class='container py-4'>";
echo "<h1><i class='fas fa-bug me-2'></i>Diagnóstico do Sistema</h1>";
echo "<p class='text-muted'>Verificando status de todas as implementações...</p>";

// 1. Verificar estrutura de arquivos
echo "<div class='card mt-4'>";
echo "<div class='card-header bg-primary text-white'>";
echo "<h5 class='mb-0'>1. Estrutura de Arquivos</h5>";
echo "</div>";
echo "<div class='card-body'>";

$arquivos_verificar = [
    'app/Controllers/ComercialController.php' => 'Controller Principal',
    'app/Models/Comercial/SesmtDocumento.php' => 'Model SESMT',
    'app/Views/comercial/clientes/sesmt-exigencias.php' => 'View SESMT',
    'install-sesmt.php' => 'Script de Instalação',
    'public/index.php' => 'Index Principal'
];

foreach ($arquivos_verificar as $arquivo => $descricao) {
    $caminho = BASE_PATH . '/' . $arquivo;
    if (file_exists($caminho)) {
        echo "<div class='alert alert-success py-2 mb-2'>";
        echo "<i class='fas fa-check me-2'></i><strong>$descricao:</strong> ✅ Encontrado";
        echo "<br><small class='text-muted'>$caminho</small>";
        echo "</div>";
    } else {
        echo "<div class='alert alert-danger py-2 mb-2'>";
        echo "<i class='fas fa-times me-2'></i><strong>$descricao:</strong> ❌ NÃO ENCONTRADO";
        echo "<br><small class='text-muted'>$caminho</small>";
        echo "</div>";
    }
}
echo "</div></div>";

// 2. Verificar banco de dados
echo "<div class='card mt-4'>";
echo "<div class='card-header bg-info text-white'>";
echo "<h5 class='mb-0'>2. Conexão com Banco de Dados</h5>";
echo "</div>";
echo "<div class='card-body'>";

try {
    // Tentar conectar ao banco
    $host = 'localhost';
    $dbname = 'sistema'; // Ajuste conforme necessário
    $username = 'root';
    $password = '';
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<div class='alert alert-success'>";
    echo "<i class='fas fa-database me-2'></i>Conexão com banco: ✅ Sucesso";
    echo "</div>";
    
    // Verificar tabelas SESMT
    $tabelas_sesmt = [
        'sesmt_documentos_tipos' => 'Tipos de Documentos',
        'sesmt_cliente_exigencias' => 'Exigências por Cliente',
        'tecnicos_documentos' => 'Documentos dos Técnicos'
    ];
    
    foreach ($tabelas_sesmt as $tabela => $descricao) {
        try {
            $stmt = $pdo->query("SHOW TABLES LIKE '$tabela'");
            if ($stmt->rowCount() > 0) {
                // Contar registros
                $count_stmt = $pdo->query("SELECT COUNT(*) as total FROM $tabela");
                $count = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];
                
                echo "<div class='alert alert-success py-2 mb-2'>";
                echo "<i class='fas fa-table me-2'></i><strong>$descricao:</strong> ✅ Existe ($count registros)";
                echo "</div>";
            } else {
                echo "<div class='alert alert-warning py-2 mb-2'>";
                echo "<i class='fas fa-exclamation-triangle me-2'></i><strong>$descricao:</strong> ⚠️ Tabela não encontrada";
                echo "</div>";
            }
        } catch (Exception $e) {
            echo "<div class='alert alert-danger py-2 mb-2'>";
            echo "<i class='fas fa-times me-2'></i><strong>$descricao:</strong> ❌ Erro: " . $e->getMessage();
            echo "</div>";
        }
    }
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>";
    echo "<i class='fas fa-exclamation-circle me-2'></i>Erro na conexão: " . $e->getMessage();
    echo "</div>";
}
echo "</div></div>";

// 3. Verificar URLs e Rotas
echo "<div class='card mt-4'>";
echo "<div class='card-header bg-warning text-white'>";
echo "<h5 class='mb-0'>3. URLs e Rotas</h5>";
echo "</div>";
echo "<div class='card-body'>";

$rotas_testar = [
    '/comercial/clientes' => 'Lista de Clientes',
    '/comercial/clientes/sesmt-exigencias/1' => 'SESMT Exigências',
    '/comercial/templates' => 'Templates',
    '/comercial/orcamentos' => 'Orçamentos'
];

foreach ($rotas_testar as $rota => $descricao) {
    $url_completa = APP_URL . $rota;
    echo "<div class='mb-2'>";
    echo "<strong>$descricao:</strong> ";
    echo "<a href='$url_completa' target='_blank' class='btn btn-sm btn-outline-primary ms-2'>";
    echo "<i class='fas fa-external-link-alt me-1'></i>Testar";
    echo "</a>";
    echo "<br><small class='text-muted'>$url_completa</small>";
    echo "</div>";
}
echo "</div></div>";

// 4. Informações do Servidor
echo "<div class='card mt-4'>";
echo "<div class='card-header bg-secondary text-white'>";
echo "<h5 class='mb-0'>4. Informações do Servidor</h5>";
echo "</div>";
echo "<div class='card-body'>";
echo "<div class='row'>";
echo "<div class='col-md-6'>";
echo "<strong>PHP Version:</strong> " . phpversion() . "<br>";
echo "<strong>Server:</strong> " . $_SERVER['SERVER_SOFTWARE'] . "<br>";
echo "<strong>Document Root:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "</div>";
echo "<div class='col-md-6'>";
echo "<strong>Current Time:</strong> " . date('Y-m-d H:i:s') . "<br>";
echo "<strong>Memory Limit:</strong> " . ini_get('memory_limit') . "<br>";
echo "<strong>Max Execution Time:</strong> " . ini_get('max_execution_time') . "s<br>";
echo "</div>";
echo "</div>";
echo "</div></div>";

// 5. Teste de Controller
echo "<div class='card mt-4'>";
echo "<div class='card-header bg-success text-white'>";
echo "<h5 class='mb-0'>5. Teste do Controller</h5>";
echo "</div>";
echo "<div class='card-body'>";

$controller_path = BASE_PATH . '/app/Controllers/ComercialController.php';
if (file_exists($controller_path)) {
    $controller_content = file_get_contents($controller_path);
    
    // Verificar métodos importantes
    $metodos_verificar = [
        'sesmtExigencias' => 'Método SESMT Exigências',
        'clientes' => 'Método Clientes',
        'templates' => 'Método Templates',
        'orcamentos' => 'Método Orçamentos'
    ];
    
    foreach ($metodos_verificar as $metodo => $descricao) {
        if (strpos($controller_content, "function $metodo") !== false || strpos($controller_content, "public function $metodo") !== false) {
            echo "<div class='alert alert-success py-2 mb-2'>";
            echo "<i class='fas fa-check me-2'></i><strong>$descricao:</strong> ✅ Implementado";
            echo "</div>";
        } else {
            echo "<div class='alert alert-danger py-2 mb-2'>";
            echo "<i class='fas fa-times me-2'></i><strong>$descricao:</strong> ❌ Não encontrado";
            echo "</div>";
        }
    }
} else {
    echo "<div class='alert alert-danger'>";
    echo "<i class='fas fa-exclamation-circle me-2'></i>Controller não encontrado!";
    echo "</div>";
}
echo "</div></div>";

echo "<div class='alert alert-info mt-4'>";
echo "<i class='fas fa-info-circle me-2'></i>";
echo "<strong>Como usar este diagnóstico:</strong><br>";
echo "1. Verifique se todos os arquivos estão ✅<br>";
echo "2. Teste se a conexão com banco está funcionando<br>";
echo "3. Clique nos links para testar as rotas<br>";
echo "4. Se algo estiver ❌, isso explica por que as mudanças não aparecem";
echo "</div>";

echo "</div>"; // container
echo "</body></html>";
?>