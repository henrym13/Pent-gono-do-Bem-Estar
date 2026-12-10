<?php
session_start();

require_once __DIR__ . '/app/controller/UsuarioController.php';
require_once __DIR__ . '/app/controller/AvaliacaoController.php';

$usuarioController = new UsuarioController();
$avaliacaoController = new AvaliacaoController();

$action = $_GET['action'] ?? 'index';

switch ($action) {
    // Autenticação e Usuário
    case 'autenticar':
        $usuarioController->autenticar();
        break;
    case 'cadastro':
        $usuarioController->cadastro();
        break;
    case 'registrar':
        $usuarioController->registrar();
        break;
    case 'painel':
        $usuarioController->painel();
        break;
    case 'logout':
        $usuarioController->logout();
        break;

    // Avaliação Pentáculo do Bem-Estar
    case 'questionario':
        $avaliacaoController->questionario();
        break;
    case 'salvar_avaliacao':
        $avaliacaoController->salvar();
        break;
    case 'resultado':
        $avaliacaoController->resultado();
        break;
    case 'excluir_avaliacao':
        $avaliacaoController->excluir();
        break;

    default:
        $usuarioController->index();
        break;
}
?>
