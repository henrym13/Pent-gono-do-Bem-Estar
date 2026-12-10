<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - Pentáculo do Bem-Estar</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<nav class="navbar no-print">
    <a href="index.php?action=painel" class="navbar-brand">⭐ Pentáculo do Bem-Estar</a>
    <div class="navbar-links">
        <a href="index.php?action=painel">← Meu Painel e Histórico</a>
        <a href="index.php?action=questionario" class="btn btn-outline">Refazer Teste</a>
        <button onclick="window.print()" class="btn btn-primary">🖨️ Imprimir / PDF</button>
    </div>
</nav>

<div class="container">
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
            <div>
                <h1 style="font-size: 1.5rem;">Resultado do Pentáculo do Bem-Estar</h1>
                <p style="color: var(--muted); font-size: 0.9rem;">
                    Avaliado: <strong><?php echo htmlspecialchars($_SESSION['nome']); ?></strong> | 
                    Data: <?php echo date('d/m/Y \à\s H:i', strtotime($avaliacao['data_avaliacao'])); ?>
                </p>
            </div>
            <div style="text-align: right;">
                <span style="font-size: 1.6rem; font-weight: 800; color: var(--primary);">
                    <?php echo $avaliacao['pontuacao_total']; ?> / 45 pontos
                </span><br>
                <span class="badge badge-<?php echo htmlspecialchars($avaliacao['classificacao']); ?>" style="font-size: 0.95rem;">
                    Perfil <?php echo htmlspecialchars($avaliacao['classificacao']); ?>
                </span>
            </div>
        </div>
    </div>

    <div class="grid-2">
        <!-- Coluna Esquerda: A Estrela Preenchida -->
        <div class="card">
            <h3 style="text-align:center; margin-bottom:0.5rem;">Representação Visual do Estilo de Vida</h3>
            <p style="text-align:center; color:var(--muted); font-size:0.85rem; margin-bottom:1rem;">
                Quanto mais preenchida a estrela, mais positivos são seus hábitos em cada dimensão.
            </p>
            <div class="pentaculo-wrapper">
                <div id="pentaculo-resultado" style="width:100%; max-width:500px;"></div>
            </div>
            <div style="display:flex; justify-content:center; gap:1rem; flex-wrap:wrap; margin-top:0.75rem; font-size:0.82rem; color:var(--muted);">
                <span>⬜ 0: Em branco</span>
                <span>🔹 1: Até 1º círculo</span>
                <span>🔷 2: Até 2º círculo</span>
                <span>⭐ 3: Até 3º nível</span>
            </div>
        </div>

        <!-- Coluna Direita: Análise da Qualidade de Vida -->
        <div class="card">
            <h3 style="margin-bottom: 1rem;">Análise da Sua Qualidade de Vida</h3>

            <?php
            $total = (int)$avaliacao['pontuacao_total'];
            if ($total <= 15): ?>
                <div class="alert alert-danger">
                    <strong>Classificação: Negativo (Até 15 pontos)</strong><br>
                    Seu estilo de vida atual apresenta vários fatores de risco à saúde e ao bem-estar. Pequenas mudanças graduais na rotina podem gerar grande impacto positivo.
                </div>
            <?php elseif ($total <= 30): ?>
                <div class="alert" style="background:#fef3c7; color:#92400e; border:1px solid #fde68a;">
                    <strong>Classificação: Intermediário — Pode melhorar (16 a 30 pontos)</strong><br>
                    Você já possui alguns hábitos saudáveis consolidados, mas existem aspectos importantes que ainda deixam espaços em branco na sua estrela.
                </div>
            <?php else: ?>
                <div class="alert alert-success">
                    <strong>Classificação: Positivo (31 a 45 pontos)</strong><br>
                    Parabéns! Seu estilo de vida reflete hábitos predominantemente saudáveis e equilibrados nas diversas dimensões do bem-estar.
                </div>
            <?php endif; ?>

            <h4 style="margin: 1.25rem 0 0.75rem;">Desempenho por Dimensão</h4>
            <?php 
            $itensAtencao = [];
            foreach ($grupos as $chave => $grupo):
                $somaDominio = 0;
                foreach ($grupo['itens'] as $letra => $texto) {
                    $nota = (int)$avaliacao[$letra];
                    $somaDominio += $nota;
                    if ($nota <= 1) {
                        $itensAtencao[] = [
                            'letra' => strtoupper($letra),
                            'dominio' => $grupo['titulo'],
                            'profissional' => $grupo['profissional'],
                            'texto' => $texto,
                            'nota' => $nota
                        ];
                    }
                }
                $percentual = round(($somaDominio / 9) * 100);
            ?>
                <div style="margin-bottom: 0.9rem;">
                    <div style="display:flex; justify-content:space-between; font-size:0.9rem; font-weight:600;">
                        <span><?php echo htmlspecialchars($grupo['titulo']); ?></span>
                        <span><?php echo $somaDominio; ?>/9 pts (<?php echo $percentual; ?>%)</span>
                    </div>
                    <div style="background:#e2e8f0; height:10px; border-radius:999px; overflow:hidden; margin-top:0.25rem;">
                        <div style="width:<?php echo $percentual; ?>%; background:<?php echo $grupo['cor']; ?>; height:100%;"></div>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if ($avaliacaoAnterior): 
                $diff = $avaliacao['pontuacao_total'] - $avaliacaoAnterior['pontuacao_total'];
            ?>
                <div style="margin-top: 1.25rem; padding: 0.85rem; background: #f1f5f9; border-radius: 8px; font-size: 0.9rem;">
                    <strong>Progresso registrado:</strong> Na avaliação de <?php echo date('d/m/Y', strtotime($avaliacaoAnterior['data_avaliacao'])); ?>, você fez <strong><?php echo $avaliacaoAnterior['pontuacao_total']; ?> pts</strong>. 
                    Nesta avaliação, você variou <strong><?php echo ($diff >= 0 ? '+' : '') . $diff; ?> pts</strong>.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Itens que Merecem Atenção (Respostas 0 e 1) -->
    <div class="card">
        <h3 style="margin-bottom: 0.5rem;">Itens que Merecem Atenção (Pontuações 0 e 1)</h3>
        <p style="color: var(--muted); font-size: 0.92rem; margin-bottom: 1rem;">
            De acordo com Markus V. Nahas, o mais importante é identificar os espaços em branco (respostas 0 e 1) e conversar com profissionais de saúde (Educação Física, Nutrição, Medicina, Psicologia) sobre como implementar pequenas mudanças sustentáveis.
        </p>

        <?php if (empty($itensAtencao)): ?>
            <div class="alert alert-success">
                Excelente! Você não marcou 0 ou 1 em nenhum item. Mantenha a regularidade dos seus hábitos!
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Dimensão</th>
                            <th>Comportamento a Melhorar</th>
                            <th>Nota</th>
                            <th>Profissional Indicado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($itensAtencao as $item): ?>
                        <tr>
                            <td><strong><?php echo $item['letra']; ?></strong></td>
                            <td><?php echo htmlspecialchars($item['dominio']); ?></td>
                            <td><?php echo htmlspecialchars($item['texto']); ?></td>
                            <td><span class="badge badge-Negativo"><?php echo $item['nota']; ?></span></td>
                            <td><strong><?php echo htmlspecialchars($item['profissional']); ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="public/js/pentaculo.js"></script>
<script>
    const respostas = <?php echo json_encode([
        'a' => (int)$avaliacao['a'], 'b' => (int)$avaliacao['b'], 'c' => (int)$avaliacao['c'],
        'd' => (int)$avaliacao['d'], 'e' => (int)$avaliacao['e'], 'f' => (int)$avaliacao['f'],
        'g' => (int)$avaliacao['g'], 'h' => (int)$avaliacao['h'], 'i' => (int)$avaliacao['i'],
        'j' => (int)$avaliacao['j'], 'k' => (int)$avaliacao['k'], 'l' => (int)$avaliacao['l'],
        'm' => (int)$avaliacao['m'], 'n' => (int)$avaliacao['n'], 'o' => (int)$avaliacao['o'],
    ]); ?>;
    renderizarPentaculo('pentaculo-resultado', respostas, { size: 500 });
</script>

</body>
</html>
