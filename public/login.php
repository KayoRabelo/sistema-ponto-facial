<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #0f172a; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .login-card { background: white; padding: 30px; border-radius: 10px; width: 350px; }
    </style>
</head>
<body>
    <div class="login-card">
        <h4 class="text-center mb-4">Acesso Administrativo</h4>
        
        <?php if(isset($_GET['erro'])): ?>
            <div class="alert alert-danger small">Dados incorretos ou bloqueados.</div>
        <?php endif; ?>

        <form method="POST" action="../actions/login_action.php">
            <div class="mb-3">
                <label>Usuário</label>
                <input type="text" name="usuario" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Senha</label>
                <input type="password" name="senha" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Entrar</button>
            <div class="text-center mt-3">
                <a href="../index.php" class="text-muted small">Voltar</a>
            </div>
        </form>
    </div>
</body>
</html>