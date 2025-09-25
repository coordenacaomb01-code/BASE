<?php
// Verificar o HTML gerado na página de orçamentos
require_once '../config/config.php';
require_once '../app/Core/Database.php';

echo "<h1>🔍 VERIFICAR HTML DOS BOTÕES</h1>";

$db = new Database();
$orcamentos = $db->fetchAll("SELECT o.*, c.nome as cliente_nome, c.email as cliente_email 
                            FROM comercial_orcamentos o 
                            LEFT JOIN comercial_clientes c ON o.cliente_id = c.id 
                            ORDER BY o.created_at DESC LIMIT 3");

echo "<h2>HTML gerado pelos botões (como no sistema real):</h2>";

if ($orcamentos) {
    foreach ($orcamentos as $orcamento) {
        echo "<div style='border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
        echo "<h3>Orçamento ID: " . $orcamento['id'] . " - " . ($orcamento['numero'] ?? 'N/A') . "</h3>";
        
        echo "<h4>Código HTML dos botões:</h4>";
        echo "<pre style='background: #f8f9fa; padding: 10px; border-radius: 3px; overflow-x: auto;'>";
        echo htmlspecialchars('
<div class="btn-group btn-group-sm">
    <a href="' . APP_URL . '/comercial/orcamentos/show/' . $orcamento['id'] . '" 
       class="btn btn-outline-info" title="Visualizar">
        <i class="fas fa-eye"></i>
    </a>
    <a href="' . APP_URL . '/comercial/orcamentos/edit/' . $orcamento['id'] . '" 
       class="btn btn-outline-warning" title="Editar">
        <i class="fas fa-edit"></i>
    </a>
    <button onclick="deleteOrcamento(' . $orcamento['id'] . ')" 
            class="btn btn-outline-danger" title="Excluir">
        <i class="fas fa-trash"></i>
    </button>
</div>');
        echo "</pre>";
        
        echo "<h4>Botões funcionais (teste aqui):</h4>";
        echo '<div class="btn-group btn-group-sm">';
        echo '<a href="' . APP_URL . '/comercial/orcamentos/show/' . $orcamento['id'] . '" class="btn btn-outline-info" title="Visualizar" style="margin-right: 5px; padding: 8px 12px; background: #17a2b8; color: white; text-decoration: none; border-radius: 4px;">';
        echo '<i class="fas fa-eye"></i> Ver';
        echo '</a>';
        echo '<a href="' . APP_URL . '/comercial/orcamentos/edit/' . $orcamento['id'] . '" class="btn btn-outline-warning" title="Editar" style="margin-right: 5px; padding: 8px 12px; background: #ffc107; color: #212529; text-decoration: none; border-radius: 4px; font-weight: bold;">';
        echo '<i class="fas fa-edit"></i> EDITAR';
        echo '</a>';
        echo '<button onclick="deleteOrcamento(' . $orcamento['id'] . ')" class="btn btn-outline-danger" title="Excluir" style="padding: 8px 12px; background: #dc3545; color: white; border: none; border-radius: 4px;">';
        echo '<i class="fas fa-trash"></i> Excluir';
        echo '</button>';
        echo '</div>';
        
        echo "<h4>URLs geradas:</h4>";
        echo "<ul>";
        echo "<li><strong>Visualizar:</strong> <a href='" . APP_URL . "/comercial/orcamentos/show/" . $orcamento['id'] . "' target='_blank'>" . APP_URL . "/comercial/orcamentos/show/" . $orcamento['id'] . "</a></li>";
        echo "<li><strong>Editar:</strong> <a href='" . APP_URL . "/comercial/orcamentos/edit/" . $orcamento['id'] . "' target='_blank'>" . APP_URL . "/comercial/orcamentos/edit/" . $orcamento['id'] . "</a></li>";
        echo "<li><strong>Excluir:</strong> " . APP_URL . "/comercial/orcamentos/delete/" . $orcamento['id'] . "</li>";
        echo "</ul>";
        
        echo "</div>";
    }
}

echo "<h2>🧪 Teste de Clique Simulado:</h2>";
echo "<button onclick='testarClique()' style='padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;'>🖱️ SIMULAR CLIQUE NO BOTÃO EDITAR</button>";
echo "<div id='resultado-clique' style='margin-top: 10px; padding: 10px; background: #f8f9fa; border-radius: 5px; display: none;'></div>";

echo "<h2>📋 Verificação do Bootstrap/CSS:</h2>";
echo "<p>Verificando se o Bootstrap está carregado corretamente:</p>";
echo "<div class='alert alert-info' style='background: #d1ecf1; border: 1px solid #b6d4fe; border-radius: 5px; padding: 10px;'>Este texto deve aparecer como um alert do Bootstrap</div>";
?>

<script>
function deleteOrcamento(id) {
    alert("Função deleteOrcamento chamada para ID: " + id);
    if (confirm("Tem certeza que deseja excluir este orçamento?")) {
        window.location.href = "<?php echo APP_URL; ?>/comercial/orcamentos/delete/" + id;
    }
}

function testarClique() {
    const div = document.getElementById('resultado-clique');
    div.style.display = 'block';
    div.innerHTML = '🔍 Verificando se o clique nos botões funciona...';
    
    // Simular clique no primeiro botão de editar
    const editButtons = document.querySelectorAll('a[href*="/edit/"]');
    if (editButtons.length > 0) {
        const firstButton = editButtons[0];
        div.innerHTML += '<br>✅ Encontrado ' + editButtons.length + ' botão(ões) de editar';
        div.innerHTML += '<br>🔗 URL do primeiro botão: ' + firstButton.href;
        div.innerHTML += '<br>🖱️ Simulando clique...';
        
        setTimeout(() => {
            window.open(firstButton.href, '_blank');
            div.innerHTML += '<br>✅ Clique simulado! Nova aba deve ter aberto.';
        }, 1000);
    } else {
        div.innerHTML += '<br>❌ Nenhum botão de editar encontrado na página!';
    }
}

// Verificar se há JavaScript conflitante
console.log('🔍 Debug dos botões de orçamento carregado');
console.log('📍 APP_URL:', '<?php echo APP_URL; ?>');
console.log('🔗 Botões de editar encontrados:', document.querySelectorAll('a[href*="/edit/"]').length);
</script>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h1 { color: #2c3e50; }
h2 { color: #3498db; }
h3 { color: #27ae60; }
h4 { color: #e67e22; }
pre { font-size: 12px; }
.btn-group { display: flex; gap: 2px; align-items: center; }
</style>