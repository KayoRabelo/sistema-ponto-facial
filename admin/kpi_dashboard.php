<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    die("Acesso negado");
}

date_default_timezone_set('America/Sao_Paulo');

$mes_atual = date('m');
$ano_atual = date('Y');

/* Total de funcionários ativos */
$funcionarios = $conn->query("SELECT COUNT(*) as total FROM funcionarios WHERE ativo = 1");
$total_func = $funcionarios->fetch_assoc()['total'];

/* Consulta de horas do mês */
$sql = "
SELECT 
    f.id,
    f.nome,
    SUM(
        CASE 
            WHEN p.tipo_ponto IN ('entrada','saida_almoco','volta_almoco','saida') 
            THEN TIME_TO_SEC(p.hora) 
            ELSE 0 
        END
    ) as total_segundos
FROM pontos p
JOIN funcionarios f ON f.id = p.funcionario_id
WHERE MONTH(p.data) = $mes_atual
AND YEAR(p.data) = $ano_atual
GROUP BY f.id
";

$result = $conn->query($sql);

$total_horas_mes = 0;
$ranking = [];

while($row = $result->fetch_assoc()) {
    $horas = $row['total_segundos'];
    $total_horas_mes += $horas;

    $ranking[] = [
        'nome' => $row['nome'],
        'horas' => $horas
    ];
}

/* Ordenar ranking */
usort($ranking, function($a, $b){
    return $b['horas'] - $a['horas'];
});

$media = $total_func > 0 ? $total_horas_mes / $total_func : 0;

function formatarHoras($segundos) {
    return gmdate("H:i", $segundos);
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>KPI Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

.card-kpi {
    border-left: 5px solid #0d6efd;
}
</style>

</head>
<body>

<div class="sidebar">
    <h4 class="text-center">Sistema Ponto</h4>
    <a href="../public/dashboard.php">🏠 Dashboard</a>
    <a href="funcionarios.php">👥 Funcionários</a>
    <a href="relatorio_pontos.php">📊 Relatório</a>
    <a href="kpi_dashboard.php">📈 KPI</a>
    <a href="../public/logout.php">🚪 Logout</a>
</div>

<div class="content">

<h2 class="mb-4">Dashboard Gerencial - <?= date('m/Y') ?></h2>

<div class="row mb-4">

    <div class="col-md-3">
        <div class="card shadow card-kpi p-3">
            <h6>Total Funcionários</h6>
            <h3><?= $total_func ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow card-kpi p-3">
            <h6>Total Horas do Mês</h6>
            <h3><?= formatarHoras($total_horas_mes) ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow card-kpi p-3">
            <h6>Média por Funcionário</h6>
            <h3><?= formatarHoras($media) ?></h3>
        </div>
    </div>

</div>

<div class="card shadow p-4">
<h4>Ranking de Produtividade</h4>
<table class="table table-bordered mt-3">
<thead class="table-dark">
<tr>
<th>Posição</th>
<th>Funcionário</th>
<th>Total Horas</th>
</tr>
</thead>
<tbody>

<?php 
$pos = 1;
foreach($ranking as $r) {
?>
<tr>
<td><?= $pos ?></td>
<td><?= $r['nome'] ?></td>
<td><?= formatarHoras($r['horas']) ?></td>
</tr>
<?php 
$pos++;
} 
?>

</tbody>
</table>
</div>

</div>

</body>
</html>
