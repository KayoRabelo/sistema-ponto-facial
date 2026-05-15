<?php
session_start();
require_once "../config/db.php";

/* Segurança: Só ADMIN pode ver esta página */
if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: ../public/login.php");
    exit;
}

/* SQL atualizado para buscar as colunas de solicitante e observação */
$sql = "
    SELECT f.nome, p.data, p.hora, p.tipo_ponto, p.solicitante, p.observacao
    FROM pontos p
    JOIN funcionarios f ON p.funcionario_id = f.id
    ORDER BY p.data DESC, p.hora DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Admin - Registros de Ponto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; padding: 20px; }
        .tabela-container { 
            background: white; 
            padding: 20px; 
            border-radius: 10px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); /* Corrigido aqui: de shadow para box-shadow */
        }
        h2 { color: #333; margin-bottom: 20px; border-left: 5px solid #007bff; padding-left: 15px; }
        .badge-entrada { background-color: #28a745; color: white; }
        .badge-saida { background-color: #dc3545; color: white; }
    </style>
</head>
<body>

<div class="container-fluid tabela-container">
    <h2>Registros de Ponto Realizados</h2>

    <table class="table table-striped table-hover mt-3">
        <thead class="table-dark">
            <tr>
                <th>Funcionário</th>
                <th>Data</th>
                <th>Hora</th>
                <th>Tipo</th>
                <th>Solicitante (Autorizado por)</th>
                <th>Observação / Motivo</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo $row['nome']; ?></strong></td>
                        <td><?php echo date('d/m/Y', strtotime($row['data'])); ?></td>
                        <td><?php echo $row['hora']; ?></td>
                        <td>
                            <?php 
                                $classe = ($row['tipo_ponto'] == 'entrada') ? 'badge-entrada' : 'badge-saida';
                                $texto = ucfirst($row['tipo_ponto']);
                            ?>
                            <span class="badge <?php echo $classe; ?>">
                                <?php echo $texto; ?>
                            </span>
                        </td>
                        <td><span class="text-primary fw-bold"><?php echo $row['solicitante']; ?></span></td>
                        <td><small><?php echo !empty($row['observacao']) ? $row['observacao'] : '<span class="text-muted">Sem obs.</span>'; ?></small></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">Nenhum registro encontrado ou erro na tabela.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div class="mt-4">
        <a href="dashboard.php" class="btn btn-secondary">Voltar ao Dashboard</a>
    </div>
</div>

</body>
</html>