<?php
// Script para injetar botões funcionais na página de orçamentos
echo "<h1>🔧 CORREÇÃO DOS BOTÕES DE ORÇAMENTOS</h1>";

echo "<h2>Instruções:</h2>";
echo "<ol>";
echo "<li>Abra a página: <a href='http://localhost:8080/Sistema/public/comercial/orcamentos' target='_blank'>http://localhost:8080/Sistema/public/comercial/orcamentos</a></li>";
echo "<li>Pressione F12 para abrir o Console do Navegador</li>";
echo "<li>Cole o código JavaScript abaixo no console e pressione Enter</li>";
echo "</ol>";

echo "<h3>📋 Código JavaScript para colar no console:</h3>";
echo "<textarea style='width: 100%; height: 300px; font-family: monospace; font-size: 12px; background: #f8f9fa; border: 1px solid #ccc; padding: 10px;' readonly>";
echo "// Corrigir botões de editar orçamentos
console.log('🔧 Iniciando correção dos botões...');

// Encontrar todos os botões de editar
const editButtons = document.querySelectorAll('a[href*=\"/orcamentos/edit/\"]');
console.log('📍 Botões encontrados:', editButtons.length);

editButtons.forEach((btn, index) => {
    const originalHref = btn.href;
    console.log(`🔗 Botão \${index + 1}: \${originalHref}`);
    
    // Remover eventos existentes
    btn.onclick = null;
    
    // Adicionar novo evento
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        console.log('🖱️ Clique capturado! Redirecionando para:', originalHref);
        window.location.href = originalHref;
    });
    
    // Adicionar visual feedback
    btn.style.backgroundColor = '#28a745';
    btn.style.color = 'white';
    btn.title = 'Botão Corrigido - Clique para editar';
});

console.log('✅ Correção concluída! Botões devem funcionar agora.');

// Teste adicional - criar botões de emergência
const table = document.querySelector('table tbody');
if (table) {
    const rows = table.querySelectorAll('tr');
    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length > 0) {
            const idCell = cells[0];
            const id = idCell.textContent.trim();
            
            if (id && !isNaN(id)) {
                const actionsCell = cells[cells.length - 1];
                
                // Criar botão de emergência
                const emergencyBtn = document.createElement('a');
                emergencyBtn.href = 'http://localhost:8080/Sistema/public/comercial/orcamentos/edit/' + id;
                emergencyBtn.innerHTML = '🚨 EDIT';
                emergencyBtn.style.cssText = 'background: #ff6600; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; margin-left: 5px; font-weight: bold;';
                emergencyBtn.title = 'Botão de Emergência - ID ' + id;
                
                actionsCell.appendChild(emergencyBtn);
            }
        }
    });
}

console.log('🚨 Botões de emergência adicionados!');";
echo "</textarea>";

echo "<h3>🎯 Alternativa: Links Diretos</h3>";
echo "<p>Se o JavaScript não funcionar, use os links diretos abaixo:</p>";

try {
    require_once '../config/config.php';
    require_once '../app/Core/Database.php';
    
    $db = new Database();
    $orcamentos = $db->fetchAll("SELECT id, numero FROM comercial_orcamentos ORDER BY id");
    
    if ($orcamentos) {
        echo "<div style='background: #e7f3ff; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        foreach ($orcamentos as $orc) {
            $editUrl = APP_URL . "/comercial/orcamentos/edit/" . $orc['id'];
            echo "<p style='margin: 5px 0;'>";
            echo "<strong>Orçamento " . $orc['id'] . " (" . ($orc['numero'] ?? 'N/A') . "):</strong> ";
            echo "<a href='{$editUrl}' target='_blank' style='background: #007bff; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; margin-left: 10px;'>";
            echo "🔧 EDITAR";
            echo "</a>";
            echo "<code style='margin-left: 10px; font-size: 11px; color: #666;'>{$editUrl}</code>";
            echo "</p>";
        }
        echo "</div>";
    }
} catch (Exception $e) {
    echo "<p>Erro ao carregar orçamentos: " . $e->getMessage() . "</p>";
}

echo "<h3>📱 Teste Rápido</h3>";
echo "<p>Clique no botão abaixo para testar se a navegação funciona:</p>";
echo "<a href='http://localhost:8080/Sistema/public/comercial/orcamentos/edit/1' target='_blank' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-size: 16px; font-weight: bold;'>";
echo "🧪 TESTAR EDITAR ORÇAMENTO ID 1";
echo "</a>";
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h1 { color: #2c3e50; }
h2 { color: #3498db; }
h3 { color: #27ae60; }
ol { margin: 10px 0; }
li { margin: 5px 0; }
</style>