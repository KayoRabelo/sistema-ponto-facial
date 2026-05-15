<?php
include "../config/auth.php";
somente('admin');
require_once "../config/db.php";

$inicio = $_GET['data_inicio'];
$fim = $_GET['data_fim'];

// Nome do arquivo
$filename = "relatorio_ponto_" . date('d_m_Y', strtotime($inicio)) . ".xls";

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=\"$filename\"");

// SQL ajustado para bater com as colunas do seu print
// Tentamos buscar o nome do fiscal pelo codigo_ponto gravado no registro
$sql = "SELECT 
            p.*, 
            f.nome as funcionario_nome, 
            u.nome as fiscal_nome 
        FROM pontos p
        INNER JOIN funcionarios f ON p.funcionario_id = f.id
        LEFT JOIN usuarios u ON p.codigo_ponto = u.codigo_ponto
        WHERE p.data BETWEEN ? AND ?
        ORDER BY p.data DESC, p.hora DESC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro na query: " . $conn->error);
}

$stmt->bind_param("ss", $inicio, $fim);
$stmt->execute();
$dados = $stmt->get_result();

echo "<table border='1'>";
echo "<tr>
        <th style='background-color: #d9d9d9;'>Tipo de Controle</th>
        <th style='background-color: #d9d9d9;'>Nome</th>
        <th style='background-color: #d9d9d9;'>Solicitante</th>
        <th style='background-color: #d9d9d9;'>Assinatura</th>
        <th style='background-color: #d9d9d9;'>Motivo ou Observação</th>
        <th style='background-color: #d9d9d9;'>Data Criado</th>
      </tr>";

while ($row = $dados->fetch_assoc()) {
    $data_hora = date('d/m/Y', strtotime($row['data'])) . " " . $row['hora'];
    
    // Por enquanto, como não definimos "Tipo de Controle", vamos deixar "Hora" como padrão
    $tipo_controle = "Hora"; 

    echo "<tr>";
    echo "<td>" . $tipo_controle . "</td>";
    echo "<td>" . mb_convert_encoding($row['funcionario_nome'], "HTML-ENTITIES", "UTF-8") . "</td>";
    echo "<td>" . mb_convert_encoding($row['solicitante'], "HTML-ENTITIES", "UTF-8") . "</td>";
    echo "<td>" . mb_convert_encoding(($row['fiscal_nome'] ?? "Sistema"), "HTML-ENTITIES", "UTF-8") . "</td>";
    echo "<td>" . mb_convert_encoding($row['observacao'], "HTML-ENTITIES", "UTF-8") . "</td>";
    echo "<td>" . $data_hora . "</td>";
    echo "</tr>";
}
echo "</table>";
exit;