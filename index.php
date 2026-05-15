<?php
// Arquivo: C:\xampp\htdocs\registro_ponto\index.php
require_once "config/db.php"; 

// Busca os funcionários ativos
$funcionarios = $conn->query("SELECT id, nome FROM funcionarios WHERE ativo = 1 ORDER BY nome");

// Lista fixa de solicitantes
$solicitantes = [
    "Lenamiria", 
    "****(TESTE - T.I)", 
    "ALESSANDRO DE JESUS CRUZ", 
    "Antônio Jutay",
    "ARIANE", 
    "Breno", 
    "BRUNO VIDIGAL", 
    "IVAN JORGE RAMOS DE SOUZA JUNIOR",
    "LUCIANA ELEUTERIO", 
    "NEI (só usar quando autorizado!!)", 
    "VANESSA (RH/DP)"
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Terminal de Ponto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #0f172a; color: white; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 100vh; font-family: sans-serif; }
        .card-ponto { background: #1e293b; padding: 30px; border-radius: 15px; width: 100%; max-width: 500px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .relogio { font-size: 45px; font-weight: bold; color: #00ffcc; text-align: center; margin-bottom: 5px; }
        .data-atual { text-align: center; color: #94a3b8; margin-bottom: 20px; font-size: 1.1rem; }
        label { color: #cbd5e1; font-weight: 600; margin-bottom: 5px; margin-top: 10px; display: block; }
        .btn-salvar { background-color: #f59e0b; color: #0f172a; font-weight: bold; border: none; padding: 12px; margin-top: 20px; }
        .btn-salvar:hover { background-color: #d97706; }
        .acesso-admin { margin-top: 30px; color: #475569; text-decoration: none; font-size: 0.8rem; }
        .acesso-admin:hover { color: #94a3b8; }
        .alert { margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="card-ponto">
    <div class="relogio" id="relogio">00:00:00</div>
    <div class="data-atual" id="data">--/--/----</div>

    <?php if(isset($_GET['sucesso'])): ?>
        <div class="alert alert-success text-center small">✔ Ponto registrado com sucesso!</div>
    <?php endif; ?>

    <?php if(isset($_GET['erro'])): ?>
        <div class="alert alert-danger text-center small">❌ Código do Fiscal incorreto!</div>
    <?php endif; ?>

    <form method="POST" action="actions/registrar_ponto.php">
        
        <label>Funcionário</label>
        <select name="funcionario_id" class="form-select" required>
            <option value="">Selecione seu nome...</option>
            <?php while($f = $funcionarios->fetch_assoc()): ?>
                <option value="<?= $f['id'] ?>"><?= $f['nome'] ?></option>
            <?php endwhile; ?>
        </select>

        <label>Tipo de Registro</label>
        <select name="tipo" class="form-select" required>
            <option value="">Selecione o tipo...</option>
            <option value="entrada">🟢 Entrada</option>
            <option value="saida_almoco">🍽 Saída Almoço</option>
            <option value="volta_almoco">🔄 Volta Almoço</option>
            <option value="saida">🔴 Saída</option>
            <option value="entrada_extra">➕ Entrada Extra</option>
            <option value="saida_extra">➖ Saída Extra</option>
        </select>

        <label>Solicitante (Autorizado por:)</label>
        <select name="solicitante" class="form-select" required>
            <option value="">Selecione quem autorizou...</option>
            <?php foreach($solicitantes as $s): ?>
                <option value="<?= $s ?>"><?= $s ?></option>
            <?php endforeach; ?>
        </select>

        <label>Código do Fiscal</label>
        <input type="password" name="codigo" class="form-control" maxlength="10" placeholder="Código de liberação" required>

        <label>Observação / Motivo</label>
        <textarea name="observacao" class="form-control" rows="2" placeholder="Opcional"></textarea>

        <button type="submit" class="btn btn-warning w-100 btn-salvar shadow-sm">REGISTRAR PONTO</button>
    </form>
</div>

<a href="public/login.php" class="acesso-admin">Área Administrativa</a>

<script>
    function atualizarRelogio() {
        const agora = new Date();
        document.getElementById('relogio').innerHTML = agora.toLocaleTimeString('pt-br');
        document.getElementById('data').innerHTML = agora.toLocaleDateString('pt-br');
    }
    setInterval(atualizarRelogio, 1000);
    atualizarRelogio();
</script>

</body>
</html>