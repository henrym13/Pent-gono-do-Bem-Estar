/**
 * Renderiza o Pentáculo do Bem-Estar (Markus V. Nahas, 2013) em SVG vetorial dinâmico.
 *
 * Geometria fiel à imagem de referência:
 * - Estrela de 5 pontas:
 *   1. Topo (0° / -90°): Alimentação (a, b, c)
 *   2. Direita Superior (-18°): Atividade Física (d, e, f)
 *   3. Direita Inferior (+54°): Comportamento Preventivo (g, h, i)
 *   4. Esquerda Inferior (+126°): Relacionamentos (j, k, l)
 *   5. Esquerda Superior (-162°): Controle do Estresse (m, n, o)
 *
 * - Cada braço da estrela cobre 72°, dividido em 3 fatias de 24° (uma para cada questão a..o).
 * - Cada fatia possui 3 anéis concêntricos (1, 2, 3):
 *   0 = branco (nenhum anel preenchido)
 *   1 = preenche do centro até o 1º círculo
 *   2 = preenche do centro até o 2º círculo
 *   3 = preenche do centro até a borda recortada do 3º nível (zig-zag da estrela)
 */

function renderizarPentaculo(containerId, respostas, opcoes = {}) {
    const container = document.getElementById(containerId);
    if (!container) return;

    const size = opcoes.size || 520;
    const cx = size / 2;
    const cy = size / 2 + 10;

    // Raios proporcionais ao tamanho do SVG
    const r1 = size * 0.088;  // 1º círculo
    const r2 = size * 0.165;  // 2º círculo
    const r3 = size * 0.242;  // 3º nível (vales internos da estrela)
    const rMid = size * 0.275; // Pequeno pico intermediário dentro da ponta (como na imagem)
    const rTip = size * 0.435; // Ponta externa da estrela

    const dominios = [
        {
            nome: ['Alimentação'],
            cor: '#10b981',
            letras: ['a', 'b', 'c'],
            startAngle: -126 // Topo centrado em -90° (-126° a -54°)
        },
        {
            nome: ['Atividade', 'física'],
            cor: '#f59e0b',
            letras: ['d', 'e', 'f'],
            startAngle: -54  // Direita superior centrado em -18° (-54° a +18°)
        },
        {
            nome: ['Comportamento', 'Preventivo'],
            cor: '#3b82f6',
            letras: ['g', 'h', 'i'],
            startAngle: 18   // Direita inferior centrado em +54° (+18° a +90°)
        },
        {
            nome: ['Relacionamentos'],
            cor: '#ec4899',
            letras: ['j', 'k', 'l'],
            startAngle: 90   // Esquerda inferior centrado em +126° (+90° a +162°)
        },
        {
            nome: ['Controle do', 'estresse'],
            cor: '#8b5cf6',
            letras: ['m', 'n', 'o'],
            startAngle: 162  // Esquerda superior centrado em +198° (+162° a +234°)
        }
    ];

    const degToRad = (deg) => (deg * Math.PI) / 180;
    const polar = (r, angleDeg) => ({
        x: cx + r * Math.cos(degToRad(angleDeg)),
        y: cy + r * Math.sin(degToRad(angleDeg))
    });

    // Helper para criar setor circular (níveis 1 e 2)
    function criarSetorCircular(r, a1, a2) {
        const p1 = polar(r, a1);
        const p2 = polar(r, a2);
        return `M ${cx} ${cy} L ${p1.x.toFixed(2)} ${p1.y.toFixed(2)} A ${r} ${r} 0 0 1 ${p2.x.toFixed(2)} ${p2.y.toFixed(2)} Z`;
    }

    // Helper para criar o setor de nível 3 com o contorno poligonal exato da figura de Nahas
    function criarSetorNivel3(sliceIndex, a1, a2) {
        const aMid = (a1 + a2) / 2;
        if (sliceIndex === 0) {
            // Fatia esquerda do braço: vai de r3 (borda do braço) até rMid (pico central)
            const p1 = polar(r3, a1);
            const p2 = polar(rMid, a2);
            return `M ${cx} ${cy} L ${p1.x.toFixed(2)} ${p1.y.toFixed(2)} L ${p2.x.toFixed(2)} ${p2.y.toFixed(2)} Z`;
        } else if (sliceIndex === 1) {
            // Fatia central do braço: sobe de rMid até um vértice central e volta para rMid
            const p1 = polar(rMid, a1);
            const pPeak = polar(rMid * 1.08, aMid);
            const p2 = polar(rMid, a2);
            return `M ${cx} ${cy} L ${p1.x.toFixed(2)} ${p1.y.toFixed(2)} L ${pPeak.x.toFixed(2)} ${pPeak.y.toFixed(2)} L ${p2.x.toFixed(2)} ${p2.y.toFixed(2)} Z`;
        } else {
            // Fatia direita do braço: vai de rMid até r3 (borda direita do braço)
            const p1 = polar(rMid, a1);
            const p2 = polar(r3, a2);
            return `M ${cx} ${cy} L ${p1.x.toFixed(2)} ${p1.y.toFixed(2)} L ${p2.x.toFixed(2)} ${p2.y.toFixed(2)} Z`;
        }
    }

    let svg = `<svg viewBox="0 0 ${size} ${size}" width="100%" style="max-width:${size}px; height:auto; display:block;" xmlns="http://www.w3.org/2000/svg">`;

    // 1. Preenchimento colorido das 15 fatias de acordo com a pontuação (0, 1, 2, 3)
    dominios.forEach((dom) => {
        dom.letras.forEach((letra, idx) => {
            const val = parseInt(respostas[letra] ?? 0, 10);
            const a1 = dom.startAngle + idx * 24;
            const a2 = a1 + 24;

            if (val >= 1) {
                let pathData = '';
                if (val === 1) {
                    pathData = criarSetorCircular(r1, a1, a2);
                } else if (val === 2) {
                    pathData = criarSetorCircular(r2, a1, a2);
                } else if (val >= 3) {
                    pathData = criarSetorNivel3(idx, a1, a2);
                }
                svg += `<path d="${pathData}" fill="${dom.cor}" fill-opacity="0.82" />`;
            }
        });
    });

    // 2. Círculos tracejados dos níveis 1 e 2
    svg += `<circle cx="${cx}" cy="${cy}" r="${r1}" fill="none" stroke="#334155" stroke-width="1.2" stroke-dasharray="4,3" />`;
    svg += `<circle cx="${cx}" cy="${cy}" r="${r2}" fill="none" stroke="#334155" stroke-width="1.2" stroke-dasharray="4,3" />`;

    // 3. Linhas radiais tracejadas internas (divisões entre subitens) e contínuas (divisões entre domínios)
    dominios.forEach((dom) => {
        dom.letras.forEach((letra, idx) => {
            const a1 = dom.startAngle + idx * 24;
            const a2 = a1 + 24;
            const aMid = (a1 + a2) / 2;

            // Linha tracejada separando as sub-fatias (entre a-b e b-c)
            if (idx > 0) {
                const pEnd = polar(rMid, a1);
                svg += `<line x1="${cx}" y1="${cy}" x2="${pEnd.x.toFixed(2)}" y2="${pEnd.y.toFixed(2)}" stroke="#475569" stroke-width="1.1" stroke-dasharray="4,3" />`;
            }

            // Rótulo da letra (a..o) posicionado logo fora do nível 3
            const pLetra = polar(rMid * 1.19, aMid);
            svg += `<text x="${pLetra.x.toFixed(2)}" y="${pLetra.y.toFixed(2)}" text-anchor="middle" dominant-baseline="central" font-size="13" font-weight="700" fill="#1e293b">${letra}</text>`;
        });

        // Contorno interno em zig-zag do nível 3 de cada braço
        const a0 = dom.startAngle;
        const a1 = a0 + 24;
        const a2 = a0 + 48;
        const a3 = a0 + 72;
        const aCenter = a0 + 36;

        const z0 = polar(r3, a0);
        const z1 = polar(rMid, a1);
        const zPeak = polar(rMid * 1.08, aCenter);
        const z2 = polar(rMid, a2);
        const z3 = polar(r3, a3);

        svg += `<polyline points="${z0.x.toFixed(2)},${z0.y.toFixed(2)} ${z1.x.toFixed(2)},${z1.y.toFixed(2)} ${zPeak.x.toFixed(2)},${zPeak.y.toFixed(2)} ${z2.x.toFixed(2)},${z2.y.toFixed(2)} ${z3.x.toFixed(2)},${z3.y.toFixed(2)}" fill="none" stroke="#0f172a" stroke-width="2.2" stroke-linejoin="round" />`;

        // Linha radial forte separando os 5 domínios (do centro até o vale da estrela)
        svg += `<line x1="${cx}" y1="${cy}" x2="${z0.x.toFixed(2)}" y2="${z0.y.toFixed(2)}" stroke="#0f172a" stroke-width="2.2" />`;

        // Nome do domínio dentro da ponta externa da estrela
        const pLabel = polar(rTip * 0.78, aCenter);
        dom.nome.forEach((linha, lineIdx) => {
            const offsetY = (lineIdx - (dom.nome.length - 1) / 2) * 15;
            svg += `<text x="${pLabel.x.toFixed(2)}" y="${(pLabel.y + offsetY).toFixed(2)}" text-anchor="middle" dominant-baseline="central" font-size="12.5" font-weight="700" fill="#0f172a">${linha}</text>`;
        });
    });

    // 4. Contorno externo da Estrela de 5 Pontas
    let starPoints = [];
    dominios.forEach((dom) => {
        const valley = polar(r3, dom.startAngle);
        const tip = polar(rTip, dom.startAngle + 36);
        starPoints.push(`${valley.x.toFixed(2)},${valley.y.toFixed(2)}`);
        starPoints.push(`${tip.x.toFixed(2)},${tip.y.toFixed(2)}`);
    });
    svg += `<polygon points="${starPoints.join(' ')}" fill="none" stroke="#0f172a" stroke-width="3.2" stroke-linejoin="miter" />`;

    // 5. Números indicadores de nível (1, 2, 3) no eixo horizontal direito (como na figura original)
    const pNum1 = polar(r1 * 0.85, -4);
    const pNum2 = polar(r2 * 0.90, -3);
    const pNum3 = polar(r3 * 0.93, -2);
    svg += `<text x="${pNum1.x.toFixed(2)}" y="${pNum1.y.toFixed(2)}" font-size="11" font-weight="700" fill="#0f172a">1</text>`;
    svg += `<text x="${pNum2.x.toFixed(2)}" y="${pNum2.y.toFixed(2)}" font-size="11" font-weight="700" fill="#0f172a">2</text>`;
    svg += `<text x="${pNum3.x.toFixed(2)}" y="${pNum3.y.toFixed(2)}" font-size="11" font-weight="700" fill="#0f172a">3</text>`;

    svg += `</svg>`;
    container.innerHTML = svg;
}
