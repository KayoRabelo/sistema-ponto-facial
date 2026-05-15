<?php
session_start();
require_once "../config/db.php";

/* Só ADMIN */
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

$nome  = $_POST['nome'];
$usuario = $_POST['usuario'];
$senha = $_POST['senha'];
$cpf   = $_POST['cpf'];
$cargo = $_POST['cargo'];

/* Criptografar senha */
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

/* Criar usuário */
$sqlUser = "INSERT INTO usuarios (usuario, senha, tipo)
            VALUES (?, ?, 'funcionario')";
$stmtUser = $conn->prepare($sqlUser);
$stmtUser->bind_param("ss", $usuario, $senha_hash);
$stmtUser->execute();


$usuario_id = $conn->insert_id;

/* Criar funcionário */
$sqlFunc = "INSERT INTO funcionarios (nome, cpf, cargo, usuario_id)
            VALUES (?, ?, ?, ?)";
$stmtFunc = $conn->prepare($sqlFunc);
$stmtFunc->bind_param("sssi", $nome, $cpf, $cargo, $usuario_id);
$stmtFunc->execute();

echo "Funcionário cadastrado com sucesso!";
