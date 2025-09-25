<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste de Cache - Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <div class="text-center">
            <h1 class="display-4 text-success">
                <i class="fas fa-check-circle me-3"></i>
                Sistema Funcionando!
            </h1>
            <p class="lead text-muted">Se você está vendo esta página, significa que:</p>
            
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card border-success">
                        <div class="card-body">
                            <i class="fas fa-server fa-3x text-success mb-3"></i>
                            <h5>Servidor OK</h5>
                            <p class="text-muted">Apache/XAMPP funcionando corretamente</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-info">
                        <div class="card-body">
                            <i class="fas fa-code fa-3x text-info mb-3"></i>
                            <h5>PHP OK</h5>
                            <p class="text-muted">Interpretador PHP processando arquivos</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-warning">
                        <div class="card-body">
                            <i class="fas fa-globe fa-3x text-warning mb-3"></i>
                            <h5>Rede OK</h5>
                            <p class="text-muted">Comunicação localhost funcionando</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="alert alert-info mt-4">
                <h6><i class="fas fa-lightbulb me-2"></i>Hora atual do servidor:</h6>
                <h4><?php echo date('d/m/Y H:i:s'); ?></h4>
                <small>Se esta hora não estiver atualizada, pode haver problema de cache</small>
            </div>
            
            <div class="mt-4">
                <h5>Links de Teste:</h5>
                <div class="btn-group-vertical">
                    <a href="http://localhost:8080/Sistema/public/" class="btn btn-primary mb-2">
                        <i class="fas fa-home me-2"></i>Página Principal
                    </a>
                    <a href="http://localhost:8080/Sistema/public/comercial/clientes" class="btn btn-success mb-2">
                        <i class="fas fa-users me-2"></i>Módulo Clientes
                    </a>
                    <a href="http://localhost:8080/Sistema/public/comercial/clientes/sesmt-exigencias/1" class="btn btn-warning mb-2">
                        <i class="fas fa-shield-alt me-2"></i>SESMT Exigências
                    </a>
                    <a href="http://localhost:8080/Sistema/debug-status.php" class="btn btn-info mb-2">
                        <i class="fas fa-bug me-2"></i>Diagnóstico Completo
                    </a>
                </div>
            </div>
            
            <div class="alert alert-warning mt-4">
                <h6><i class="fas fa-exclamation-triangle me-2"></i>Se as mudanças não aparecem:</h6>
                <ol class="text-start">
                    <li>Pressione <kbd>Ctrl+F5</kbd> para forçar atualização</li>
                    <li>Limpe o cache do navegador</li>
                    <li>Tente em aba anônima/privada</li>
                    <li>Verifique se os arquivos foram salvos corretamente</li>
                </ol>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>