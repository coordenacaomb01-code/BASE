<?php
// Teste dos botões CRUD - Orçamentos e Prospecções
require_once '../config/config.php';
require_once '../app/Core/Database.php';

echo "<h1>TESTE DOS BOTÕES CRUD - ORÇAMENTOS E PROSPECÇÕES</h1>";

try {
    $db = new Database();
    
    // Teste de conexão
    echo "<h2>✅ Conexão com banco de dados: OK</h2>";
    
    // Teste de orçamentos
    echo "<h2>ORÇAMENTOS:</h2>";
    $orcamentos = $db->query("SELECT o.*, c.nome as cliente_nome, c.email as cliente_email 
                             FROM comercial_orcamentos o 
                             LEFT JOIN comercial_clientes c ON o.cliente_id = c.id 
                             ORDER BY o.created_at DESC");
    
    if ($orcamentos) {
        echo "<p>✅ Consulta de orçamentos: OK (" . count($orcamentos) . " registros)</p>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Número</th><th>Cliente</th><th>Valor</th><th>Status</th><th>Ações</th></tr>";
        
        foreach ($orcamentos as $orc) {
            echo "<tr>";
            echo "<td>" . $orc['id'] . "</td>";
            echo "<td>" . ($orc['numero'] ?? 'N/A') . "</td>";
            echo "<td>" . ($orc['cliente_nome'] ?? 'N/A') . "</td>";
            echo "<td>R$ " . number_format($orc['valor_total'], 2, ',', '.') . "</td>";
            echo "<td>" . ($orc['status'] ?? 'N/A') . "</td>";
            echo "<td>";
            echo "<a href='" . APP_URL . "/comercial/orcamentos/edit/" . $orc['id'] . "' style='margin-right: 5px; background: orange; color: white; padding: 5px; text-decoration: none;'>EDITAR</a>";
            echo "<a href='" . APP_URL . "/comercial/orcamentos/show/" . $orc['id'] . "' style='background: blue; color: white; padding: 5px; text-decoration: none;'>VER</a>";
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>❌ Nenhum orçamento encontrado</p>";
    }
    
    // Teste de prospecções
    echo "<h2>PROSPECÇÕES:</h2>";
    $prospeccoes = $db->query("SELECT p.*, c.nome as cliente_nome, c.email as cliente_email 
                              FROM comercial_prospeccoes p 
                              LEFT JOIN comercial_clientes c ON p.cliente_id = c.id 
                              ORDER BY p.created_at DESC");
    
    if ($prospeccoes) {
        echo "<p>✅ Consulta de prospecções: OK (" . count($prospeccoes) . " registros)</p>";
        echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Cliente</th><th>Origem</th><th>Status</th><th>Valor Estimado</th><th>Ações</th></tr>";
        
        foreach ($prospeccoes as $pros) {
            echo "<tr>";
            echo "<td>" . $pros['id'] . "</td>";
            echo "<td>" . ($pros['cliente_nome'] ?? 'N/A') . "</td>";
            echo "<td>" . ($pros['origem'] ?? 'N/A') . "</td>";
            echo "<td>" . ($pros['status'] ?? 'N/A') . "</td>";
            echo "<td>R$ " . number_format($pros['valor_estimado'], 2, ',', '.') . "</td>";
            echo "<td>";
            echo "<a href='" . APP_URL . "/comercial/prospeccoes/edit/" . $pros['id'] . "' style='margin-right: 5px; background: orange; color: white; padding: 5px; text-decoration: none;'>EDITAR</a>";
            echo "<a href='" . APP_URL . "/comercial/prospeccoes/show/" . $pros['id'] . "' style='background: blue; color: white; padding: 5px; text-decoration: none;'>VER</a>";
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>❌ Nenhuma prospecção encontrada</p>";
    }
    
    // Links para testar
    echo "<h2>LINKS PARA TESTE:</h2>";
    echo "<ul>";
    echo "<li><a href='" . APP_URL . "/comercial/orcamentos'>📋 Página de Orçamentos</a></li>";
    echo "<li><a href='" . APP_URL . "/comercial/prospeccoes'>🎯 Página de Prospecções</a></li>";
    echo "<li><a href='" . APP_URL . "/comercial/templates'>📄 Página de Templates</a></li>";
    echo "<li><a href='" . APP_URL . "/comercial/clientes'>👥 Página de Clientes</a></li>";
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<p>❌ Erro: " . $e->getMessage() . "</p>";
}
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
h1 { color: #2c3e50; }
h2 { color: #3498db; }
table { margin: 10px 0; }
th { background: #34495e; color: white; padding: 8px; }
td { padding: 8px; }
a { margin: 5px; }
</style>