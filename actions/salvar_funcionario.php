<?php
include "../config/auth.php";
require_once "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome']);
    $tipo_vinculo = $_POST['tipo_vinculo'];
    $cargo = trim($_POST['cargo']);

    if (empty($nome) || empty($tipo_vinculo) || empty($cargo)) {
        die("Preencha todos os campos.");
    }

    $sql = "INSERT INTO funcionarios (nome, tipo_vinculo, cargo, ativo)
            VALUES (?, ?, ?, 1)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Erro no prepare: " . $conn->error);
    }

    $stmt->bind_param("sss", $nome, $tipo_vinculo, $cargo);

    if ($stmt->execute()) {
        echo "<script>alert('Funcionário cadastrado com sucesso!'); window.location.href='../admin/funcionarios.php';</script>";
    } else {
        echo "Erro ao cadastrar: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
