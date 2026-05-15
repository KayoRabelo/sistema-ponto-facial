<?php
if (!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../public/login.php");
    exit;
}
?>

<style>
body {
    margin: 0;
    font-family: Arial;
}

.sidebar {
    width: 250px;
    height: 100vh;
    position: fixed;
    background: #111827;
    color: white;
    padding-top: 20px;
}

.sidebar h4 {
    text-align: center;
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    padding: 12px 20px;
    color: white;
    text-decoration: none;
}

.sidebar a:hover {
    background: #1f2937;
}

.content {
    margin-left: 250px;
    padding: 30px;
    background: #f4f6f9;
    min-height: 100vh;
}
</style>

<div class="sidebar">

    <h4>Sistema Ponto</h4>

    <a href="../public/dashboard.php">🏠 Dashboard</a>

    <?php if ($_SESSION['tipo'] === 'admin' || $_SESSION['tipo'] === 'fiscal') { ?>
        <a href="../public/registrar_ponto.php">🕒 Registrar Ponto</a>
    <?php } ?>

    <?php if ($_SESSION['tipo'] === 'admin') { ?>
        <a href="../admin/funcionarios.php">👥 Funcionários</a>
        <a href="../admin/relatorio_pontos.php">📊 Relatório</a>
        <a href="../admin/kpi_dashboard.php">📈 KPI</a>
    <?php } ?>

    <a href="../public/logout.php">🚪 Logout</a>

</div>
