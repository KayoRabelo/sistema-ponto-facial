<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel de Controle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .card-hover:hover { transform: scale(1.03); transition: 0.3s; }
        .main-content { margin-left: 260px; padding: 30px; }
        @media (max-width: 768px) { .main-content { margin-left: 0; } }
    </style>
</head>
<body>

<?php 
if(file_exists("../layout/sidebar.php")) {
    include "../layout/sidebar.php"; 
}
?>

<div class="main-content">
    <h2>Olá, <?= $_SESSION['nome'] ?>!</h2>
    <p>Nível de acesso: <span class="badge bg-info text-dark"><?= strtoupper($_SESSION['tipo']) ?></span></p>

    <div class="row mt-4">

        <div class="col-md-4 mb-3">
            <div class="card shadow card-hover border-warning">
                <div class="card-body text-center">
                    <h5>Terminal de Ponto</h5>
                    <p class="small text-muted">Ir para a tela de batida</p>
                    <a href="../index.php" class="btn btn-warning mt-2 w-100">Abrir Terminal</a>
                </div>
            </div>
        </div>

        <?php if ($_SESSION['tipo'] === 'admin') { ?>
        <div class="col-md-4 mb-3">
            <div class="card shadow card-hover border-info">
                <div class="card-body text-center">
                    <h5>Gerenciar Fiscais</h5>
                    <p class="small text-muted">Configurar nomes e códigos</p>
                    <a href="../admin/fiscais.php" class="btn btn-info mt-2 w-100 text-white">Acessar</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow card-hover border-success">
                <div class="card-body text-center">
                    <h5>Relatórios Excel</h5>
                    <p class="small text-muted">Exportar para o RH</p>
                    <a href="../admin/relatorios.php" class="btn btn-success mt-2 w-100">Gerar Planilha</a>
                </div>
            </div>
        </div>
        <?php } ?>

        <?php if ($_SESSION['tipo'] === 'admin' || $_SESSION['tipo'] === 'fiscal') { ?>
            <div class="col-md-4 mb-3">
                <div class="card shadow card-hover border-primary">
                    <div class="card-body text-center">
                        <h5>Ver Registros</h5>
                        <p class="small text-muted">Ver quem bateu ponto</p>
                        <a href="../admin/pontos.php" class="btn btn-primary mt-2 w-100">Visualizar</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow card-hover border-success">
                    <div class="card-body text-center">
                        <h5>Funcionários</h5>
                        <p class="small text-muted">Gerenciar cadastros</p>
                        <a href="../admin/funcionarios.php" class="btn btn-success mt-2 w-100">Acessar</a>
                    </div>
                </div>
            </div>
        <?php } ?>

        <?php if ($_SESSION['tipo'] === 'admin') { ?>
            <div class="col-md-4 mb-3">
                <div class="card shadow card-hover border-dark text-white bg-dark">
                    <div class="card-body text-center">
                        <h5>KPI & Estatísticas</h5>
                        <p class="small text-light">Relatórios gerenciais</p>
                        <a href="../admin/kpi_dashboard.php" class="btn btn-outline-light mt-2 w-100">Ver KPI</a>
                    </div>
                </div>
            </div>
        <?php } ?>

    </div>
    
    <div class="mt-5">
        <a href="../actions/logout.php" class="btn btn-outline-danger">Sair do Sistema</a>
    </div>

</div>

</body>
</html>