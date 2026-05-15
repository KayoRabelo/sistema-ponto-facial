<?php
session_start();
require_once $_SERVER['DOCUMENT_ROOT'] . "/registro_ponto/config/db.php";

if (!isset($_SESSION['usuario_id'])) {
    header("Location: /registro_ponto/public/login.php");
    exit;
}

if ($_SESSION['tipo'] != 'admin' && $_SESSION['tipo'] != 'fiscal') {
    die("Acesso negado");
}

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome']);
    $vinculo = $_POST['tipo_vinculo'];
    $cargo = trim($_POST['cargo']);

    $stmt = $conn->prepare("INSERT INTO funcionarios (nome, tipo_vinculo, cargo, ativo) VALUES (?, ?, ?, 1)");

    if (!$stmt) {
        die("Erro no prepare: " . $conn->error);
    }

    $stmt->bind_param("sss", $nome, $vinculo, $cargo);

    if ($stmt->execute()) {
        $mensagem = "<div class='alert alert-success'>Funcionário cadastrado com sucesso!</div>";
    } else {
        $mensagem = "<div class='alert alert-danger'>Erro: " . $stmt->error . "</div>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Cadastrar Funcionário</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f6f9;">

<div style="margin-left:260px; padding:30px;">

<h2>Cadastrar Funcionário</h2>

<?= $mensagem ?>

<div class="card p-4 shadow">

<form method="POST">

<div class="mb-3">
<label>Nome</label>
<input type="text" name="nome" class="form-control" required>
</div>

<div class="mb-3">
<label>Tipo de Vínculo</label>
<select name="tipo_vinculo" class="form-control">
<option value="CLT">CLT</option>
<option value="Diarista">Diarista</option>
</select>
</div>

<div class="mb-3">
<label>Cargo</label>
<input type="text" name="cargo" class="form-control" required>
</div>

<button type="submit" class="btn btn-success w-100">
Cadastrar Funcionário
</button>

</form>

</div>

<hr>

<h4>Funcionários Cadastrados</h4>

<table class="table table-bordered bg-white">
<tr>
<th>Nome</th>
<th>Vínculo</th>
<th>Cargo</th>
</tr>

<?php
$lista = $conn->query("SELECT * FROM funcionarios ORDER BY nome");
while($f = $lista->fetch_assoc()) {
    echo "<tr>
        <td>{$f['nome']}</td>
        <td>{$f['tipo_vinculo']}</td>
        <td>{$f['cargo']}</td>
    </tr>";
}
?>

</table>

</div>

</body>
</html>
