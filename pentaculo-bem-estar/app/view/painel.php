<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel - Pentáculo do Bem-Estar</title>
    <link rel="stylesheet" href="public/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<nav class="navbar">
    <a href="index.php?action=painel" class="navbar-brand">⭐ Pentáculo do Bem-Estar</a>
    <div class="navbar-links">
        <span>Olá, <strong><?php echo htmlspecialchars($_SESSION['nome']); ?></strong></span>
        <a href="index.php?action=questionario" class="btn btn-primary" style="color:#fff;">+ Nova Avaliação</a>
        <a href="index.php?action=logout" style="color: var(--danger);">Sair</a>
    </div>
</nav>

<div class="container">
    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'excluido'): ?>
        <div class="alert alert-success">Avaliação removida do seu histórico com sucesso.</div>
    <?php endif; ?>

    <?php if (empty($historico)): ?>
        <div class="card" style="text-align: center; padding: 3rem 1.5rem;">
            <div style="font-size: 3.5rem; margin-bottom: 0.5rem;">🌟</div>
            <h2>Você ainda não realizou nenhuma avaliação</h2>
            <p style="color: var(--muted); max-width: 550px; margin: 0.75rem auto 1.5rem;">
                Responda às 15 afirmações sobre Alimentação, Atividade Física, Comportamento Preventivo, Relacionamentos e Controle do Estresse para gerar sua estrela personalizada.
            </p>
            <a href="index.php?action=questionario" class="btn btn-primary">Iniciar Minha Primeira Avaliação</a>
        </div>
    <?php else: ?>
        <!-- Resumo da Última Avaliação + Estrela Atual -->
        <div class="grid-2">
            <div class="card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                    <h3>Seu Pentáculo Atual</h3>
                    <span class="badge badge-<?php echo htmlspecialchars($ultimaAvaliacao['classificacao']); ?>">
                        <?php echo htmlspecialchars($ultimaAvaliacao['classificacao']); ?> (<?php echo $ultimaAvaliacao['pontuacao_total']; ?>/45 pts)
                    </span>
                </div>
                <div class="pentaculo-wrapper">
                    <div id="estrela-atual" style="width: 100%; max-width: 420px;"></div>
                </div>
                <div style="text-align:center; margin-top: 1rem;">
                    <a href="index.php?action=resultado&id=<?php echo $ultimaAvaliacao['id']; ?>" class="btn btn-outline">
                        Ver Análise Detalhada
                    </a>
                </div>
            </div>

            <div class="card">
                <h3 style="margin-bottom: 0.5rem;">Evolução da Pontuação Total</h3>
                <p style="color: var(--muted); font-size: 0.9rem; margin-bottom: 1rem;">
                    Acompanhe seu progresso ao longo das avaliações salvas no banco de dados.
                </p>
                <canvas id="graficoEvolucao" height="210"></canvas>

                <?php if ($avaliacaoAnterior): 
                    $diff = $ultimaAvaliacao['pontuacao_total'] - $avaliacaoAnterior['pontuacao_total'];
                ?>
                    <div style="margin-top: 1.25rem; padding: 0.9rem; background: #f8fafc; border-radius: 8px; border: 1px solid var(--border);">
                        <strong>Comparativo com a avaliação anterior:</strong>
                        <?php if ($diff > 0): ?>
                            <span style="color: var(--success); font-weight: 700;">+<?php echo $diff; ?> pontos de evolução!</span>
                        <?php elseif ($diff < 0): ?>
                            <span style="color: var(--danger); font-weight: 700;"><?php echo $diff; ?> pontos em relação à anterior.</span>
                        <?php else: ?>
                            <span style="color: var(--muted); font-weight: 700;">Pontuação mantida (0 pontos de diferença).</span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Tabela de Histórico Completo -->
        <div class="card">
            <h3 style="margin-bottom: 1rem;">Histórico de Avaliações Salvas</h3>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Alimentação</th>
                            <th>Ativ. Física</th>
                            <th>Preventivo</th>
                            <th>Relacionam.</th>
                            <th>Estresse</th>
                            <th>Total</th>
                            <th>Resultado</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($historico as $av): 
                            $pAlim = $av['a'] + $av['b'] + $av['c'];
                            $pAtiv = $av['d'] + $av['e'] + $av['f'];
                            $pPrev = $av['g'] + $av['h'] + $av['i'];
                            $pRel  = $av['j'] + $av['k'] + $av['l'];
                            $pEst  = $av['m'] + $av['n'] + $av['o'];
                        ?>
                        <tr>
                            <td><?php echo date('d/m/Y H:i', strtotime($av['data_avaliacao'])); ?></td>
                            <td><?php echo $pAlim; ?>/9</td>
                            <td><?php echo $pAtiv; ?>/9</td>
                            <td><?php echo $pPrev; ?>/9</td>
                            <td><?php echo $pRel; ?>/9</td>
                            <td><?php echo $pEst; ?>/9</td>
                            <td><strong><?php echo $av['pontuacao_total']; ?>/45</strong></td>
                            <td>
                                <span class="badge badge-<?php echo htmlspecialchars($av['classificacao']); ?>">
                                    <?php echo htmlspecialchars($av['classificacao']); ?>
                                </span>
                            </td>
                            <td style="display:flex; gap:0.5rem;">
                                <a href="index.php?action=resultado&id=<?php echo $av['id']; ?>" class="btn btn-outline" style="padding:0.35rem 0.7rem; font-size:0.85rem;">Abrir Estrela</a>
                                <a href="index.php?action=excluir_avaliacao&id=<?php echo $av['id']; ?>" class="btn-danger-sm" onclick="return confirm('Deseja realmente excluir esta avaliação?');">Excluir</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php if (!empty($historico)): ?>
<script src="public/js/pentaculo.js"></script>
<script>
    // Renderizar a estrela da última avaliação
    const respostasAtuais = <?php echo json_encode([
        'a' => (int)$ultimaAvaliacao['a'], 'b' => (int)$ultimaAvaliacao['b'], 'c' => (int)$ultimaAvaliacao['c'],
        'd' => (int)$ultimaAvaliacao['d'], 'e' => (int)$ultimaAvaliacao['e'], 'f' => (int)$ultimaAvaliacao['f'],
        'g' => (int)$ultimaAvaliacao['g'], 'h' => (int)$ultimaAvaliacao['h'], 'i' => (int)$ultimaAvaliacao['i'],
        'j' => (int)$ultimaAvaliacao['j'], 'k' => (int)$ultimaAvaliacao['k'], 'l' => (int)$ultimaAvaliacao['l'],
        'm' => (int)$ultimaAvaliacao['m'], 'n' => (int)$ultimaAvaliacao['n'], 'o' => (int)$ultimaAvaliacao['o'],
    ]); ?>;
    renderizarPentaculo('estrela-atual', respostasAtuais, { size: 420 });

    // Gráfico de linha com evolução cronológica
    const historicoCronologico = <?php echo json_encode(array_reverse($historico)); ?>;
    const labels = historicoCronologico.map(item => {
        const d = new Date(item.data_avaliacao.replace(' ', 'T'));
        return d.toLocaleDateString('pt-BR', { day: '2-digit', month: '2-digit' });
    });
    const totais = historicoCronologico.map(item => parseInt(item.pontuacao_total, 10));

    new Chart(document.getElementById('graficoEvolucao'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Pontuação Total (máx. 45)',
                data: totais,
                borderColor: '#0f766e',
                backgroundColor: 'rgba(15, 118, 110, 0.15)',
                borderWidth: 3,
                tension: 0.3,
                fill: true,
                pointRadius: 5,
                pointBackgroundColor: '#0f766e'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { min: 0, max: 45, ticks: { stepSize: 5 } }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
<?php endif; ?>

</body>
</html>
