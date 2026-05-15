<?php
$host = "localhost";
$user = "SEU_USUARIO_DO_BANCO";
$pass = "SUA_SENHA_DO_BANCO";
$db   = "NOME_DO_BANCO";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

/* Forçar timezone Brasil */
date_default_timezone_set('America/Sao_Paulo');
$conn->query("SET time_zone = '-03:00'");
?>
