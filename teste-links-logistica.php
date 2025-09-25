<?php
require_once 'config/config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste - Links do Menu Logística</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>🔗 Teste de Links do Menu Logística</h1>
        
        <div class="alert alert-info">
            <strong>Status:</strong> Menu de logística usando links relativos com APP_URL<br>
            <strong>APP_URL:</strong> <code><?php echo APP_URL; ?></code>
        </div>
        
        <div class="row g-3">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5>Dashboard</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <a href="<?php echo APP_URL; ?>/logistica/dashboard" class="text-decoration-none">
                                    📊 Dashboard Logística
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5>Gestão de Estoque</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <a href="<?php echo APP_URL; ?>/logistica/materiais" class="text-decoration-none">
                                    📦 Materiais
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="<?php echo APP_URL; ?>/logistica/estoques" class="text-decoration-none">
                                    📋 Estoques
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="<?php echo APP_URL; ?>/logistica/movimentacoes" class="text-decoration-none">
                                    🔄 Movimentações
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="<?php echo APP_URL; ?>/logistica/locais" class="text-decoration-none">
                                    📍 Locais
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h5>Ferramentas & Equipamentos</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <a href="<?php echo APP_URL; ?>/logistica/ferramentas" class="text-decoration-none">
                                    🔧 Ferramentas
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="<?php echo APP_URL; ?>/logistica/emprestimos" class="text-decoration-none">
                                    🤝 Empréstimos
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="<?php echo APP_URL; ?>/logistica/calibracoes" class="text-decoration-none">
                                    ⚖️ Calibrações
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5>Frota de Veículos</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <a href="<?php echo APP_URL; ?>/logistica/veiculos" class="text-decoration-none">
                                    🚗 Veículos
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="<?php echo APP_URL; ?>/logistica/deslocamentos" class="text-decoration-none">
                                    🗺️ Deslocamentos
                                </a>
                            </li>
                            <li class="list-group-item">
                                <a href="<?php echo APP_URL; ?>/logistica/manutencoes" class="text-decoration-none">
                                    🔧 Manutenções
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-secondary text-white">
                        <h5>Relatórios</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <a href="<?php echo APP_URL; ?>/logistica/relatorios/estoque" class="btn btn-outline-secondary w-100 mb-2">
                                    📊 Relatório de Estoque
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="<?php echo APP_URL; ?>/logistica/relatorios/movimentacoes" class="btn btn-outline-secondary w-100 mb-2">
                                    📈 Relatório de Movimentações
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="<?php echo APP_URL; ?>/logistica/relatorios/custos" class="btn btn-outline-secondary w-100 mb-2">
                                    💰 Relatório de Custos
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="alert alert-success mt-4">
            <h5>✅ Correção dos Links Realizada:</h5>
            <ul class="mb-0">
                <li><strong>Dashboard:</strong> Todos os botões usando <code>&lt;?php echo APP_URL; ?&gt;</code></li>
                <li><strong>Materiais:</strong> Forms e JavaScript atualizados</li>
                <li><strong>Consistência:</strong> Mesma lógica usada pelo resto do sistema</li>
                <li><strong>Flexibilidade:</strong> Funciona em qualquer ambiente (localhost, produção)</li>
            </ul>
        </div>
        
        <div class="mt-4">
            <a href="<?php echo APP_URL; ?>/dashboard" class="btn btn-primary">
                ← Voltar ao Dashboard Principal
            </a>
            <a href="<?php echo APP_URL; ?>/logistica/dashboard" class="btn btn-success">
                📦 Acessar Dashboard Logística
            </a>
        </div>
        
        <div class="mt-3">
            <small class="text-muted">
                Links gerados dinamicamente baseados na configuração APP_URL: <code><?php echo APP_URL; ?></code>
            </small>
        </div>
    </div>
</body>
</html>