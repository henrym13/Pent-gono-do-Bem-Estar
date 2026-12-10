<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Pentáculo do Bem-Estar</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<div class="auth-container">
    <div class="card">
        <div style="text-align: center; margin-bottom: 1.5rem;">
            <span style="font-size: 2.2rem;">⭐</span>
            <h1 style="font-size: 1.5rem; color: var(--primary); margin-top: 0.25rem;">Criar Conta</h1>
            <p style="color: var(--muted); font-size: 0.9rem;">Salve seus resultados e acompanhe seu progresso</p>
        </div>

        <?php if (isset($erro)): ?>
            <div class="alert alert-danger">
                <?php echo htmlspecialchars($erro); ?>
            </div>
        <?php endif; ?>

        <form action="index.php?action=registrar" method="POST">
            <div class="form-group">
                <label for="nome">Nome completo</label>
                <input type="text" id="nome" name="nome" class="form-control" placeholder="Seu nome" required>
            </div>

            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="seu@email.com" required>
            </div>

            <div class="form-group">
                <label for="senha">Senha (mínimo 6 caracteres)</label>
                <input type="password" id="senha" name="senha" class="form-control" minlength="6" required>
            </div>

            <div class="form-group">
                <label for="confirmar_senha">Confirmar senha</label>
                <input type="password" id="confirmar_senha" name="confirmar_senha" class="form-control" minlength="6" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Criar conta e acessar</button>
        </form>

        <div style="text-align: center; margin-top: 1.25rem; font-size: 0.9rem; color: var(--muted);">
            Já possui cadastro? <a href="index.php" style="color: var(--primary); font-weight: 600;">Fazer login</a>
        </div>
    </div>
</div>

</body>
</html>
