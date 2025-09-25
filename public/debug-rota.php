<?php
// Debug específico da rota de editar orçamentos
echo "<h1>DEBUG - ROTA EDITAR ORÇAMENTOS</h1>";

// Simular a URL de edição
$_GET['url'] = 'comercial/orcamentos/edit/1';
echo "<h2>URL sendo testada: " . $_GET['url'] . "</h2>";

// Parse da URL
function parseUrl() {
    if (isset($_GET['url'])) {
        return explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL));
    }
    return [];
}

$url = parseUrl();
echo "<h3>URL parseada:</h3>";
echo "<pre>";
print_r($url);
echo "</pre>";

// Verificar arquivos
$controllers = [
    'ComercialController.php',
    'Comercial.php'
];

echo "<h3>Verificando controllers:</h3>";
foreach ($controllers as $ctrl) {
    $path = "../app/Controllers/" . $ctrl;
    if (file_exists($path)) {
        echo "✅ Existe: " . $path . "<br>";
    } else {
        echo "❌ Não existe: " . $path . "<br>";
    }
}

// Testar se o método existe
if (file_exists("../app/Controllers/ComercialController.php")) {
    require_once "../app/Controllers/ComercialController.php";
    
    echo "<h3>Métodos do ComercialController:</h3>";
    $reflection = new ReflectionClass('ComercialController');
    $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);
    
    foreach ($methods as $method) {
        if (strpos($method->name, 'orcamentos') !== false) {
            echo "✅ " . $method->name . "<br>";
        }
    }
}

echo "<h3>Teste de Roteamento:</h3>";
echo "Controller esperado: ComercialController<br>";
echo "Método esperado: orcamentos<br>";
echo "Parâmetros esperados: [edit, 1]<br>";
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h1 { color: #2c3e50; }
h2 { color: #3498db; }
h3 { color: #27ae60; }
pre { background: #f8f9fa; padding: 10px; border-radius: 5px; }
</style>