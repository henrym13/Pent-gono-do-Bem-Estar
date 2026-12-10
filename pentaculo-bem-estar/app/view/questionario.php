<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questionário - Pentáculo do Bem-Estar</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php?action=painel" class="navbar-brand">⭐ Pentáculo do Bem-Estar</a>
    <div class="navbar-links">
        <a href="index.php?action=painel">← Voltar ao Painel</a>
        <a href="index.php?action=logout" style="color: var(--danger);">Sair</a>
    </div>
</nav>

<div class="container">
    <div class="card">
        <h1 style="font-size: 1.6rem; color: var(--primary);">Avaliação do Estilo de Vida (Pentáculo do Bem-Estar)</h1>
        <p style="color: var(--muted); margin-top: 0.4rem;">
            Fonte: <em>Nahas, Markus V. Atividade Física, Saúde e Qualidade de Vida. Londrina: Midiograf, 2013 (6ª Edição).</em>
        </p>

        <div style="background: #f0fdfa; border: 1px solid #99f6e4; border-radius: 8px; padding: 1rem; margin-top: 1rem;">
            <strong>Como responder:</strong> Escolha a pontuação que melhor reflete seu comportamento atual no dia a dia:
            <ul style="margin: 0.5rem 0 0 1.25rem; font-size: 0.92rem;">
                <li><strong>0</strong> — Absolutamente não faz parte do seu estilo de vida</li>
                <li><strong>1</strong> — Às vezes corresponde ao seu comportamento</li>
                <li><strong>2</strong> — Quase sempre verdadeiro</li>
                <li><strong>3</strong> — A afirmação é sempre verdadeira no seu dia a dia</li>
            </ul>
        </div>
    </div>

    <?php if (isset($erro)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <form action="index.php?action=salvar_avaliacao" method="POST">
        <?php 
        $escala = [
            0 => '0 - Nunca faz parte',
            1 => '1 - Às vezes',
            2 => '2 - Quase sempre',
            3 => '3 - Sempre verdadeiro'
        ];
        foreach ($grupos as $chave => $grupo): 
        ?>
        <div class="card">
            <div class="domain-header">
                <span class="domain-dot" style="background: <?php echo $grupo['cor']; ?>;"></span>
                <h2 style="font-size: 1.2rem;"><?php echo htmlspecialchars($grupo['titulo']); ?></h2>
            </div>

            <?php foreach ($grupo['itens'] as $letra => $texto): ?>
            <div class="question-item">
                <label class="question-text">
                    <span style="color: var(--primary); text-transform: uppercase;"><?php echo $letra; ?>.</span>
                    <?php echo htmlspecialchars($texto); ?>
                </label>

                <div class="options-grid">
                    <?php foreach ($escala as $valor => $rotulo): 
                        $checked = (isset($_POST[$letra]) && (int)$_POST[$letra] === $valor) ? 'checked' : '';
                    ?>
                    <label class="option-label">
                        <input type="radio" name="<?php echo $letra; ?>" value="<?php echo $valor; ?>" <?php echo $checked; ?> required>
                        <span><?php echo $rotulo; ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endforeach; ?>

        <div style="display: flex; justify-content: flex-end; gap: 1rem; margin-bottom: 3rem;">
            <a href="index.php?action=painel" class="btn btn-outline">Cancelar</a>
            <button type="submit" class="btn btn-primary" style="padding: 0.85rem 2rem; font-size: 1.05rem;">
                Gerar Meu Pentáculo e Salvar Resultado
            </button>
        </div>
    </form>
</div>

</body>
</html>
