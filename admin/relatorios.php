<?php
include "../config/auth.php";
somente('admin');
require_once "../config/db.php";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatórios de Ponto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container" style="max-width: 500px;">
        <div class="card shadow p-4">
            <h3 class="text-center mb-4">Gerar Relatório (Excel)</h3>
            <form action="gerar_excel.php" method="GET">
                <div class="mb-3">
                    <label>Data Inicial</label>
                    <input type="date" name="data_inicio" class="form-control" required value="<?= date('Y-m-01') ?>">
                </div>
                <div class="mb-3">
                    <label>Data Final</label>
                    <input type="date" name="data_fim" class="form-control" required value="<?= date('Y-m-t') ?>">
                </div>
                <button type="submit" class="btn btn-success w-100">Baixar Planilha Excel</button>
                <a href="dashboard.php" class="btn btn-secondary w-100 mt-2">Voltar</a>
            </form>
        </div>
    </div>
</body>
</html>