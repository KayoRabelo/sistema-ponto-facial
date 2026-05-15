<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    die("Acesso negado");
}

date_default_timezone_set('America/Sao_Paulo');

$sql = "
SELECT 
    f.nome,
    f.tipo_vinculo,
    p.data,
    MAX(CASE WHEN p.tipo_ponto = 'entrada' THEN p.hora END) AS entrada,
    MAX(CASE WHEN p.tipo_ponto = 'saida_almoco' THEN p.hora END) AS saida_almoco,
    MAX(CASE WHEN p.tipo_ponto = 'volta_almoco' THEN p.hora END) AS volta_almoco,
    MAX(CASE WHEN p.tipo_ponto = 'saida' THEN p.hora END) AS saida,
    MAX(CASE WHEN p.tipo_ponto = 'entrada_extra' THEN p.hora END) AS entrada_extra,
    MAX(CASE WHEN p.tipo_ponto = 'saida_extra' THEN p.hora END) AS saida_extra
FROM pontos p
JOIN funcionarios f ON f.id = p.funcionario_id
GROUP BY f.id, p.data
ORDER BY p.data DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Relatório</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<h3>Relatório de Pontos</h3>

<table class="table table-bordered text-center mt-4">
<thead class="table-dark">
<tr>
<th>Nome</th>
<th>Vínculo</th>
<th>Data</th>
<th>Entrada</th>
<th>Saída Almoço</th>
<th>Volta</th>
<th>Saída</th>
<th>Entrada Extra</th>
<th>Saída Extra</th>
<th>Total Dia</th>
<th>Total Extra</th>
</tr>
</thead>
<tbody>

<?php while($row = $result->fetch_assoc()) {

$entrada = $row['entrada'];
$saida_almoco = $row['saida_almoco'];
$volta_almoco = $row['volta_almoco'];
$saida = $row['saida'];
$entrada_extra = $row['entrada_extra'];
$saida_extra = $row['saida_extra'];

$total_dia = "00:00";
$total_extra = "00:00";

if ($entrada && $saida_almoco && $volta_almoco && $saida) {
    $manha = strtotime($saida_almoco) - strtotime($entrada);
    $tarde = strtotime($saida) - strtotime($volta_almoco);
    $total_dia = gmdate("H:i", $manha + $tarde);
}

if ($entrada_extra && $saida_extra) {
    $extra = strtotime($saida_extra) - strtotime($entrada_extra);
    $total_extra = gmdate("H:i", $extra);
}
?>

<tr>
<td><?= $row['nome'] ?></td>
<td><?= $row['tipo_vinculo'] ?></td>
<td><?= date('d/m/Y', strtotime($row['data'])) ?></td>
<td><?= $entrada ?></td>
<td><?= $saida_almoco ?></td>
<td><?= $volta_almoco ?></td>
<td><?= $saida ?></td>
<td><?= $entrada_extra ?></td>
<td><?= $saida_extra ?></td>
<td><strong><?= $total_dia ?></strong></td>
<td><strong><?= $total_extra ?></strong></td>
</tr>

<?php } ?>

</tbody>
</table>

</div>
</body>
</html>
