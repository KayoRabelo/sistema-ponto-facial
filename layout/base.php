<?php
if (!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION['usuario_id'])) {
    header("Location: /registro_ponto/public/login.php");
    exit;
}

$base = $_SERVER['DOCUMENT_ROOT'] . "/registro_ponto";
?>
