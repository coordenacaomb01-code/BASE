<?php
// Teste específico do botão Editar Orçamentos
require_once '../config/config.php';
require_once '../app/Core/Database.php';

echo "<h1>TESTE ESPECÍFICO - BOTÃO EDITAR ORÇAMENTOS</h1>";

try {
    $db = new Database();
    
    // Buscar orçamentos
    $orcamentos = $db->fetchAll("SELECT * FROM comercial_orcamentos ORDER BY id LIMIT 3");
    
    if ($orcamentos) {
        echo "<h2>✅ Orçamentos encontrados (" . count($orcamentos) . " registros)</h2>";
        
        foreach ($orcamentos as $orc) {
            $editUrl = APP_URL . "/comercial/orcamentos/edit/" . $orc['id'];
            
            echo "<div style='border: 1px solid #ccc; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
            echo "<h3>Orçamento ID: " . $orc['id'] . "</h3>";
            echo "<p><strong>Número:</strong> " . ($orc['numero'] ?? 'N/A') . "</p>";
            echo "<p><strong>Valor:</strong> R$ " . number_format($orc['valor_total'], 2, ',', '.') . "</p>";
            echo "<p><strong>Status:</strong> " . ($orc['status'] ?? 'N/A') . "</p>";
            
            echo "<div style='margin-top: 10px;'>";
            echo "<a href='{$editUrl}' style='background: #ff6b35; color: white; padding: 8px 15px; text-decoration: none; border-radius: 3px; margin-right: 10px;'>🔧 EDITAR ORÇAMENTO</a>";
            echo "<button onclick=\"testarLink('{$editUrl}')\" style='background: #007bff; color: white; padding: 8px 15px; border: none; border-radius: 3px;'>🧪 TESTAR LINK</button>";
            echo "</div>";
            echo "</div>";
        }
    } else {
        echo "<p>❌ Nenhum orçamento encontrado</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Erro: " . $e->getMessage() . "</p>";
}
?>

<script>
function testarLink(url) {
    console.log('Testando URL:', url);
    
    fetch(url)
        .then(response => {
            console.log('Status:', response.status);
            console.log('Status Text:', response.statusText);
            
            if (response.ok) {
                alert('✅ Link funcionando! Status: ' + response.status);
                window.open(url, '_blank');
            } else {
                alert('❌ Erro no link! Status: ' + response.status + ' - ' + response.statusText);
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('❌ Erro de conexão: ' + error.message);
        });
}
</script>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h1 { color: #2c3e50; }
h2 { color: #3498db; }
</style>