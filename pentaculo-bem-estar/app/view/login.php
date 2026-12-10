<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pentáculo do Bem-Estar</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<div class="auth-container">
    <div class="card">
        <div style="text-align: center; margin-bottom: 1.5rem;">
            <span style="font-size: 2.2rem;">⭐</span>
            <h1 style="font-size: 1.5rem; color: var(--primary); margin-top: 0.25rem;">Pentáculo do Bem-Estar</h1>
            <p style="color: var(--muted); font-size: 0.9rem;">Avalie seu estilo de vida e acompanhe sua evolução</p>
        </div>

        <?php if (isset($erro)): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($erro); ?>
            </div>
        <?php endif; ?>

        <form action="index.php?action=autenticar" method="POST">
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="seu@email.com" required>
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Entrar</button>
        </form>

        <div style="text-align: center; margin-top: 1.25rem; font-size: 0.9rem; color: var(--muted);">
            Ainda não tem conta? <a href="index.php?action=cadastro" style="color: var(--primary); font-weight: 600;">Cadastre-se</a>
        </div>
    </div>
</div>

</body>
</html>
