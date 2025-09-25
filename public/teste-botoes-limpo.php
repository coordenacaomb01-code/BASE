<?php
require_once '../config/config.php';
require_once '../app/Core/Database.php';

$db = new Database();
$orcamentos = $db->fetchAll("SELECT o.*, c.nome as cliente_nome 
                            FROM comercial_orcamentos o 
                            LEFT JOIN comercial_clientes c ON o.cliente_id = c.id 
                            ORDER BY o.id");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste Botões Orçamentos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; }
        .container { margin-top: 30px; }
        .btn-group .btn { margin-right: 2px; }
        .table { background: white; }
        .debug-info { background: #e9ecef; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="debug-info">
            <h4>🔧 TESTE DOS BOTÕES DE EDITAR ORÇAMENTOS</h4>
            <p><strong>APP_URL:</strong> <?php echo APP_URL; ?></p>
            <p><strong>Orçamentos encontrados:</strong> <?php echo count($orcamentos); ?></p>
            <p><strong>Status:</strong> <span id="status">Aguardando teste...</span></p>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">📋 Lista de Orçamentos - TESTE FUNCIONAL</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Número</th>
                                <th>Cliente</th>
                                <th>Valor</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($orcamentos)): ?>
                                <?php foreach ($orcamentos as $orcamento): ?>
                                    <tr>
                                        <td><?php echo $orcamento['id']; ?></td>
                                        <td><?php echo $orcamento['numero'] ?? 'N/A'; ?></td>
                                        <td><?php echo $orcamento['cliente_nome'] ?? 'Cliente não informado'; ?></td>
                                        <td>R$ <?php echo number_format($orcamento['valor_total'], 2, ',', '.'); ?></td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?php echo ucfirst($orcamento['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="<?php echo APP_URL; ?>/comercial/orcamentos/show/<?php echo $orcamento['id']; ?>" 
                                                   class="btn btn-outline-info" 
                                                   title="Visualizar"
                                                   onclick="logClick('show', <?php echo $orcamento['id']; ?>)">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?php echo APP_URL; ?>/comercial/orcamentos/edit/<?php echo $orcamento['id']; ?>" 
                                                   class="btn btn-outline-warning" 
                                                   title="Editar"
                                                   onclick="logClick('edit', <?php echo $orcamento['id']; ?>)"
                                                   data-id="<?php echo $orcamento['id']; ?>"
                                                   id="edit-btn-<?php echo $orcamento['id']; ?>">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button onclick="deleteOrcamento(<?php echo $orcamento['id']; ?>)" 
                                                        class="btn btn-outline-danger" 
                                                        title="Excluir">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <h5 class="text-muted">Nenhum orçamento encontrado</h5>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="debug-info mt-4">
            <h5>🧪 Log de Cliques:</h5>
            <div id="click-log" style="background: white; padding: 10px; border-radius: 3px; min-height: 100px; font-family: monospace; font-size: 12px;">
                Aguardando cliques nos botões...<br>
            </div>
        </div>

        <div class="debug-info">
            <h5>🔗 Links Diretos para Teste:</h5>
            <?php foreach ($orcamentos as $orcamento): ?>
                <p>
                    <strong>Orçamento <?php echo $orcamento['id']; ?>:</strong>
                    <a href="<?php echo APP_URL; ?>/comercial/orcamentos/edit/<?php echo $orcamento['id']; ?>" 
                       target="_blank" class="btn btn-sm btn-primary">
                        🔧 Editar ID <?php echo $orcamento['id']; ?>
                    </a>
                    <code><?php echo APP_URL; ?>/comercial/orcamentos/edit/<?php echo $orcamento['id']; ?></code>
                </p>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Log de cliques
        function logClick(action, id) {
            const log = document.getElementById('click-log');
            const time = new Date().toLocaleTimeString();
            log.innerHTML += `${time} - Clique em ${action.toUpperCase()} para orçamento ID ${id}<br>`;
            
            const status = document.getElementById('status');
            status.innerHTML = `Último clique: ${action.toUpperCase()} ID ${id}`;
            status.style.color = '#28a745';
            
            console.log(`[${time}] Clique registrado:`, {action, id});
            
            // Não prevenir o comportamento padrão - deixar o link funcionar
            return true;
        }

        function deleteOrcamento(id) {
            logClick('delete', id);
            if (confirm("Tem certeza que deseja excluir este orçamento?")) {
                window.location.href = "<?php echo APP_URL; ?>/comercial/orcamentos/delete/" + id;
            }
        }

        // Debug inicial
        document.addEventListener('DOMContentLoaded', function() {
            const editButtons = document.querySelectorAll('a[href*="/edit/"]');
            console.log('🔍 Botões de editar encontrados:', editButtons.length);
            
            editButtons.forEach((btn, index) => {
                console.log(`🔗 Botão ${index + 1}:`, btn.href);
                
                // Adicionar evento extra para debug
                btn.addEventListener('click', function(e) {
                    console.log('🖱️ Clique capturado no botão:', this.href);
                    logClick('edit-captured', this.dataset.id);
                });
            });
        });
    </script>
</body>
</html>