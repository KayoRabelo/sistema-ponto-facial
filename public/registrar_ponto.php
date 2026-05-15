<?php
session_start();
require_once "../config/db.php";



$funcionarios = $conn->query("SELECT id, nome FROM funcionarios WHERE ativo = 1 ORDER BY nome");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Terminal de Ponto</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.relogio {
    font-size: 70px;
    font-weight: bold;
    color: #00ffcc;
}

.data {
    font-size: 24px;
    color: #ffffff;
}

.card-terminal {
    background: #1e293b;
    border-radius: 20px;
}

.alert-sucesso {
    font-size: 20px;
    animation: piscar 1s ease-in-out 3;
}

@keyframes piscar {
    0% {opacity:1;}
    50% {opacity:0.4;}
    100% {opacity:1;}
}
</style>
</head>
<body>

<?php include "../layout/sidebar.php"; ?>

<div class="content" style="background:#0f172a; color:white; min-height:100vh;">

<div class="container text-center mt-5">

<h2 class="mb-4">Terminal de Registro de Ponto</h2>

<div class="relogio" id="relogio"></div>
<div class="data mb-4" id="dataAtual"></div>

<div class="card card-terminal p-4 shadow">

<?php if(isset($_GET['sucesso'])) { ?>
<div class="alert alert-success alert-sucesso">
✔ Ponto registrado com sucesso!
</div>
<?php } ?>

<form method="POST" action="../actions/registrar_ponto.php">

<div class="mb-3">
<select name="funcionario_id" class="form-select form-select-lg" required>
<option value="">Selecione o Funcionário</option>
<?php while($f = $funcionarios->fetch_assoc()) { ?>
<option value="<?= $f['id'] ?>"><?= $f['nome'] ?></option>
<?php } ?>
</select>
</div>

<div class="mb-3">
<select name="tipo" class="form-select form-select-lg" required>
<option value="entrada">🟢 Entrada</option>
<option value="saida_almoco">🍽 Saída Almoço</option>
<option value="volta_almoco">🔄 Volta Almoço</option>
<option value="saida">🔴 Saída</option>
<option value="entrada_extra">🟡 Entrada Extra</option>
<option value="saida_extra">🟠 Saída Extra</option>
</select>
</div>

<button class="btn btn-warning btn-lg w-100">
Registrar Agora
</button>

</form>

</div>

</div>

</div>

<script>
function atualizarRelogio() {
const agora = new Date();

const horas = agora.getHours().toString().padStart(2,'0');
const minutos = agora.getMinutes().toString().padStart(2,'0');
const segundos = agora.getSeconds().toString().padStart(2,'0');

document.getElementById("relogio").innerText = `${horas}:${minutos}:${segundos}`;

const dia = agora.getDate().toString().padStart(2,'0');
const mes = (agora.getMonth()+1).toString().padStart(2,'0');
const ano = agora.getFullYear();

document.getElementById("dataAtual").innerText = `${dia}/${mes}/${ano}`;
}

setInterval(atualizarRelogio,1000);
atualizarRelogio();
</script>

</body>
</html>
