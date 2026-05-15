<?php
session_start();
require_once "../config/db.php";

/* Recebe dados do formulário */
$usuario = $_POST['usuario'];
$senha   = $_POST['senha'];

/* Busca usuário ativo */
$sql = "SELECT * FROM usuarios WHERE usuario = ? AND ativo = 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

/* Verifica senha */
if ($user && password_verify($senha, $user['senha'])) {

    $_SESSION['usuario_id'] = $user['id'];
    $_SESSION['tipo']       = $user['tipo'];
    $_SESSION['nome']       = $user['nome'];

    // Agora todos vão para o mesmo dashboard em public/
    // A própria página dashboard.php decide o que mostrar
    header("Location: ../public/dashboard.php");
    exit;

} else {
    // Se errar, volta para a tela de login com erro
    header("Location: ../public/login.php?erro=1");
    exit;
}