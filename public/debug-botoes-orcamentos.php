<?php
// Debug dos botões de orçamentos
require_once '../config/config.php';
require_once '../app/Core/Database.php';

echo "<h1>🔍 DEBUG - BOTÕES EDITAR ORÇAMENTOS</h1>";

echo "<h2>1. Verificando Configuração</h2>";
echo "<p><strong>APP_URL:</strong> " . APP_URL . "</p>";

try {
    $db = new Database();
    
    echo "<h2>2. Verificando Orçamentos no Banco</h2>";
    $orcamentos = $db->fetchAll("SELECT o.*, c.nome as cliente_nome, c.email as cliente_email 
                                FROM comercial_orcamentos o 
                                LEFT JOIN comercial_clientes c ON o.cliente_id = c.id 
                                ORDER BY o.created_at DESC");
    
    if ($orcamentos) {
        echo "<p>✅ Encontrados " . count($orcamentos) . " orçamentos</p>";
        
        echo "<h3>🔗 Simulação dos Botões:</h3>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #f8f9fa;'>";
        echo "<th style='padding: 10px;'>ID</th>";
        echo "<th style='padding: 10px;'>Número</th>";
        echo "<th style='padding: 10px;'>Cliente</th>";
        echo "<th style='padding: 10px;'>Links Gerados</th>";
        echo "<th style='padding: 10px;'>Teste</th>";
        echo "</tr>";
        
        foreach ($orcamentos as $orcamento) {
            $showUrl = APP_URL . "/comercial/orcamentos/show/" . $orcamento['id'];
            $editUrl = APP_URL . "/comercial/orcamentos/edit/" . $orcamento['id'];
            $deleteUrl = APP_URL . "/comercial/orcamentos/delete/" . $orcamento['id'];
            
            echo "<tr>";
            echo "<td style='padding: 8px;'>" . $orcamento['id'] . "</td>";
            echo "<td style='padding: 8px;'>" . ($orcamento['numero'] ?? 'N/A') . "</td>";
            echo "<td style='padding: 8px;'>" . ($orcamento['cliente_nome'] ?? 'N/A') . "</td>";
            echo "<td style='padding: 8px; font-size: 12px;'>";
            echo "<strong>Edit:</strong> " . $editUrl . "<br>";
            echo "<strong>Show:</strong> " . $showUrl . "<br>";
            echo "<strong>Delete:</strong> " . $deleteUrl;
            echo "</td>";
            echo "<td style='padding: 8px;'>";
            
            // Botões como na view original
            echo "<div class='btn-group btn-group-sm'>";
            echo "<a href='{$showUrl}' class='btn btn-outline-info' title='Visualizar' style='margin-right: 2px; padding: 4px 8px; background: #17a2b8; color: white; text-decoration: none; border-radius: 3px;'>";
            echo "<i class='fas fa-eye'></i>";
            echo "</a>";
            echo "<a href='{$editUrl}' class='btn btn-outline-warning' title='Editar' style='margin-right: 2px; padding: 4px 8px; background: #ffc107; color: black; text-decoration: none; border-radius: 3px;'>";
            echo "<i class='fas fa-edit'></i> EDITAR";
            echo "</a>";
            echo "<button onclick=\"deleteOrcamento({$orcamento['id']})\" class='btn btn-outline-danger' title='Excluir' style='padding: 4px 8px; background: #dc3545; color: white; border: none; border-radius: 3px;'>";
            echo "<i class='fas fa-trash'></i>";
            echo "</button>";
            echo "</div>";
            
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        echo "<h3>🧪 Teste JavaScript dos Links:</h3>";
        echo "<div id='teste-resultado' style='background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "Clique nos botões acima ou teste os links individuais aqui:";
        echo "</div>";
        
        foreach ($orcamentos as $orcamento) {
            $editUrl = APP_URL . "/comercial/orcamentos/edit/" . $orcamento['id'];
            echo "<button onclick=\"testarLink('{$editUrl}', 'Orçamento {$orcamento['id']}')\" style='margin: 5px; padding: 8px 12px; background: #007bff; color: white; border: none; border-radius: 3px; cursor: pointer;'>";
            echo "🔧 Testar Edit Orçamento {$orcamento['id']}";
            echo "</button>";
        }
        
    } else {
        echo "<p>❌ Nenhum orçamento encontrado no banco</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Erro: " . $e->getMessage() . "</p>";
}
?>

<script>
function deleteOrcamento(id) {
    if (confirm("Tem certeza que deseja excluir este orçamento?")) {
        window.location.href = "<?php echo APP_URL; ?>/comercial/orcamentos/delete/" + id;
    }
}

function testarLink(url, nome) {
    const div = document.getElementById('teste-resultado');
    div.innerHTML = `⏳ Testando ${nome}...<br>URL: ${url}`;
    
    fetch(url)
        .then(response => {
            console.log(`Status para ${nome}:`, response.status);
            
            if (response.ok) {
                div.innerHTML = `✅ <strong>${nome} - SUCESSO!</strong><br>Status: ${response.status}<br>URL: ${url}<br><a href="${url}" target="_blank">Abrir em nova aba</a>`;
                div.style.background = '#d4edda';
                div.style.color = '#155724';
            } else {
                div.innerHTML = `❌ <strong>${nome} - ERRO!</strong><br>Status: ${response.status}<br>URL: ${url}`;
                div.style.background = '#f8d7da';
                div.style.color = '#721c24';
            }
        })
        .catch(error => {
            div.innerHTML = `❌ <strong>${nome} - ERRO DE CONEXÃO!</strong><br>Erro: ${error.message}<br>URL: ${url}`;
            div.style.background = '#f8d7da';
            div.style.color = '#721c24';
        });
}
</script>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h1 { color: #2c3e50; }
h2 { color: #3498db; }
h3 { color: #27ae60; }
table { width: 100%; margin: 10px 0; }
th, td { border: 1px solid #ddd; text-align: left; }
th { background-color: #f2f2f2; }
.btn-group { display: flex; gap: 2px; }
</style>