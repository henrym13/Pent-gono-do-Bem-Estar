<?php

require_once __DIR__ . "/../model/Avaliacao.php";

class AvaliacaoController {

    private $avaliacaoModel;

    public function __construct() {
        $this->avaliacaoModel = new Avaliacao();
    }

    private function verificarLogin() {
        if (!isset($_SESSION['id'])) {
            header("Location: index.php");
            exit;
        }
    }

    public static function getPerguntas() {
        return [
            'alimentacao' => [
                'titulo' => 'Alimentação',
                'cor' => '#10b981', // Esmeralda
                'profissional' => 'Nutrição',
                'itens' => [
                    'a' => 'Sua alimentação diária inclui pelo menos 5 porções de frutas e hortaliças.',
                    'b' => 'Você evita ingerir alimentos gordurosos e doces.',
                    'c' => 'Você faz 4 a 5 refeições variadas ao dia, incluindo um bom café da manhã.'
                ]
            ],
            'atividade_fisica' => [
                'titulo' => 'Atividade Física',
                'cor' => '#f59e0b', // Âmbar
                'profissional' => 'Educação Física',
                'itens' => [
                    'd' => 'Seu lazer inclui a prática de atividades físicas (exercícios, esportes ou dança).',
                    'e' => 'Ao menos duas vezes por semana você realiza exercícios que envolvam força e alongamento muscular.',
                    'f' => 'Você caminha ou pedala como meio de deslocamento e, preferencialmente, usa as escadas ao invés do elevador.'
                ]
            ],
            'comportamento_preventivo' => [
                'titulo' => 'Comportamento Preventivo',
                'cor' => '#3b82f6', // Azul
                'profissional' => 'Medicina / Enfermagem',
                'itens' => [
                    'g' => 'Você conhece sua pressão arterial, seus níveis de colesterol e procura controlá-los.',
                    'h' => 'Você se abstém de fumar e ingere álcool com moderação (ou não ingere).',
                    'i' => 'Você respeita as normas de trânsito (como pedestre, ciclista ou motorista), usa sempre cinto de segurança e, se dirige, nunca ingere álcool.'
                ]
            ],
            'relacionamentos' => [
                'titulo' => 'Relacionamentos',
                'cor' => '#ec4899', // Rosa
                'profissional' => 'Psicologia / Assistência Social',
                'itens' => [
                    'j' => 'Você procura cultivar amigos e está satisfeito com seus relacionamentos.',
                    'k' => 'Seu lazer inclui encontros com amigos, atividades em grupo, participação em associações ou entidades sociais.',
                    'l' => 'Você procura ser ativo em sua comunidade, sentindo-se útil no seu ambiente social.'
                ]
            ],
            'controle_estresse' => [
                'titulo' => 'Controle do Estresse',
                'cor' => '#8b5cf6', // Violeta
                'profissional' => 'Psicologia / Terapias Integrativas',
                'itens' => [
                    'm' => 'Você reserva tempo (ao menos cinco minutos) todos os dias para relaxar.',
                    'n' => 'Você mantém uma discussão sem alterar-se, mesmo quando contrariado.',
                    'o' => 'Você equilibra o tempo dedicado ao trabalho com o tempo dedicado ao lazer.'
                ]
            ]
        ];
    }

    public function questionario() {
        $this->verificarLogin();
        $grupos = self::getPerguntas();
        include __DIR__ . '/../view/questionario.php';
    }

    public function salvar() {
        $this->verificarLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=questionario");
            exit;
        }

        $letras = ['a','b','c','d','e','f','g','h','i','j','k','l','m','n','o'];
        $respostas = [];
        $total = 0;

        foreach ($letras as $letra) {
            if (!isset($_POST[$letra]) || !in_array((int)$_POST[$letra], [0, 1, 2, 3], true)) {
                $erro = "Por favor, responda todas as 15 questões antes de finalizar.";
                $grupos = self::getPerguntas();
                include __DIR__ . '/../view/questionario.php';
                exit;
            }
            $valor = (int)$_POST[$letra];
            $respostas[$letra] = $valor;
            $total += $valor;
        }

        if ($total <= 15) {
            $classificacao = "Negativo";
        } elseif ($total <= 30) {
            $classificacao = "Intermediário";
        } else {
            $classificacao = "Positivo";
        }

        $idSalvo = $this->avaliacaoModel->salvar($_SESSION['id'], $respostas, $total, $classificacao);

        if ($idSalvo) {
            header("Location: index.php?action=resultado&id=" . $idSalvo);
            exit;
        }

        $erro = "Ocorreu um erro ao salvar sua avaliação no banco de dados.";
        $grupos = self::getPerguntas();
        include __DIR__ . '/../view/questionario.php';
    }

    public function resultado() {
        $this->verificarLogin();

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $avaliacao = $this->avaliacaoModel->buscarPorId($id, $_SESSION['id']);

        if (!$avaliacao) {
            header("Location: index.php?action=painel");
            exit;
        }

        $grupos = self::getPerguntas();
        $historico = $this->avaliacaoModel->listarPorUsuario($_SESSION['id']);
        
        // Encontrar avaliação imediatamente anterior para comparação de progresso
        $avaliacaoAnterior = null;
        foreach ($historico as $index => $item) {
            if ((int)$item['id'] === $id && isset($historico[$index + 1])) {
                $avaliacaoAnterior = $historico[$index + 1];
                break;
            }
        }

        include __DIR__ . '/../view/resultado.php';
    }

    public function excluir() {
        $this->verificarLogin();
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $this->avaliacaoModel->excluir($id, $_SESSION['id']);
        }
        header("Location: index.php?action=painel&msg=excluido");
        exit;
    }
}
?>
