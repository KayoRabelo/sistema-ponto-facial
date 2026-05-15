<?php
require_once "../config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bater Ponto</title>
</head>
<body>

<h2>Registro de Ponto</h2>

<?php
if (isset($_GET['sucesso'])) {
    echo "<p style='color:green;'>Ponto registrado com sucesso!</p>";
}
?>

<form action="../actions/registrar_ponto.php" method="POST">

    <label>Funcionário:</label><br>
    <select name="funcionario_id" required>
        <?php
        $result = $conn->query("SELECT id, nome FROM funcionarios WHERE ativo = 1");
        while ($row = $result->fetch_assoc()) {
            echo "<option value='{$row['id']}'>{$row['nome']}</option>";
        }
        ?>
    </select>
    <br><br>

    <label>Tipo:</label><br>
    <select name="tipo" required>
        <option value="Entrada">Entrada</option>
        <option value="Saída">Saída</option>
    </select>
    <br><br>

    <label>Solicitante:</label><br>
    <input type="text" name="solicitante" required>
    <br><br>

    <label>Código de Validação:</label><br>
    <input type="password" name="codigo" required>
    <br><br>

    <label>Motivo:</label><br>
    <input type="text" name="motivo">
    <br><br>

    <label>Observação:</label><br>
    <textarea name="observacao"></textarea>
    <br><br>

    <button type="submit">Registrar Ponto</button>

</form>

</body>
</html>