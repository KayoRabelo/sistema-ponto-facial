<?php
require_once "../config/db.php";

$funcionario_id  = $_POST['funcionario_id'];
$tipo_ponto      = $_POST['tipo'];
$solicitante     = $_POST['solicitante']; // Nome da sua lista fixa
$codigo_digitado = $_POST['codigo'];
$observacao      = $_POST['observacao'] ?? ''; // Captura a observação do formulário

// 1. Verifica se o código pertence a algum fiscal cadastrado
$stmt = $conn->prepare("SELECT nome FROM usuarios WHERE codigo_ponto = ? AND tipo = 'fiscal' AND ativo = 1");
$stmt->bind_param("s", $codigo_digitado);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    // 2. Sucesso: Grava o ponto com o solicitante E a observação
    // Adicionei 'observacao' no INSERT e um '?' a mais
    $sql = "INSERT INTO pontos (funcionario_id, data, hora, tipo_ponto, solicitante, observacao) 
            VALUES (?, CURDATE(), CURTIME(), ?, ?, ?)";
    
    $save = $conn->prepare($sql);
    
    // "isss" significa: 1 Inteiro (ID) e 3 Strings (Tipo, Solicitante, Observação)
    $save->bind_param("isss", $funcionario_id, $tipo_ponto, $solicitante, $observacao);
    
    if ($save->execute()) {
        header("Location: ../index.php?sucesso=1");
    } else {
        echo "Erro ao salvar no banco: " . $conn->error;
    }
} else {
    // Código errado
    header("Location: ../index.php?erro=1");
}
exit;