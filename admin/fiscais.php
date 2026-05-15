<?php
include "../config/auth.php";
somente('admin');
require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $codigo_ponto = $_POST['codigo_ponto'];

    // Insere apenas como um registro de autorização (tipo fiscal)
    // Sem necessidade de senha ou login de painel
    $sql = "INSERT INTO usuarios (nome, tipo, codigo_ponto, ativo) VALUES (?, 'fiscal', ?, 1)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $nome, $codigo_ponto);
    
    if($stmt->execute()) {
        $msg = "Fiscal $nome cadastrado! Código: $codigo_ponto";
    }
}

$fiscais = $conn->query("SELECT nome, codigo_ponto FROM usuarios WHERE tipo = 'fiscal'");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container" style="max-width: 700px;">
        <div class="card shadow-sm p-4">
            <h3>Cadastrar Fiscal de Ponto</h3>
            <?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
            <form method="POST">
                <div class="mb-3">
                    <label>Nome do Fiscal</label>
                    <input type="text" name="nome" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Código de Autorização</label>
                    <input type="text" name="codigo_ponto" class="form-control" placeholder="Ex: 1234" required>
                </div>
                <button class="btn btn-primary w-100">Salvar Fiscal</button>
            </form>
        </div>

        <table class="table mt-4 bg-white">
            <thead><tr><th>Fiscal</th><th>Código</th></tr></thead>
            <tbody>
                <?php while($f = $fiscais->fetch_assoc()): ?>
                    <tr><td><?= $f['nome'] ?></td><td><strong><?= $f['codigo_ponto'] ?></strong></td></tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>