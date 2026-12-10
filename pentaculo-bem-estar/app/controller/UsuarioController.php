<?php 

require_once __DIR__ . "/../model/Usuario.php";
require_once __DIR__ . "/../model/Avaliacao.php";

class UsuarioController {

    private $usuarioModel;
    private $avaliacaoModel;
    
    public function __construct() {
        $this->usuarioModel = new Usuario();
        $this->avaliacaoModel = new Avaliacao();
    }

    public function index() {
        if (isset($_SESSION['id'])) {
            header("Location: index.php?action=painel");
            exit;
        }
        include __DIR__ . '/../view/login.php';
    }

    public function autenticar() {
        if (!isset($_POST['email'], $_POST['senha'])) {
            header("Location: index.php");
            exit;
        }

        $email = trim($_POST['email']);
        $senha = $_POST['senha'];

        if (empty($email) || empty($senha)) {
            $erro = "Preencha corretamente seu e-mail e senha."; 
            include __DIR__ . '/../view/login.php';
            exit; 
        }

        $usuario = $this->usuarioModel->buscarPorEmail($email); 

        $senhaValida = false;
        if ($usuario) {
            if (password_verify($senha, $usuario['senha'])) {
                $senhaValida = true;
            } elseif ($senha === $usuario['senha'] || md5($senha) === $usuario['senha']) {
                $senhaValida = true;
            }
        }

        if ($senhaValida) {
            session_regenerate_id(true); 
            $_SESSION['id'] = $usuario['id'];
            $_SESSION['nome'] = $usuario['nome'];

            header("Location: index.php?action=painel"); 
            exit;
        }

        $erro = "E-mail ou senha inválidos."; 
        include __DIR__ . '/../view/login.php';
    }

    public function cadastro() {
        if (isset($_SESSION['id'])) {
            header("Location: index.php?action=painel");
            exit;
        }
        include __DIR__ . '/../view/cadastro.php';
    }

    public function registrar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=cadastro");
            exit;
        }

        $nome = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $confirmar = $_POST['confirmar_senha'] ?? '';

        if (empty($nome) || empty($email) || empty($senha)) {
            $erro = "Todos os campos são obrigatórios.";
            include __DIR__ . '/../view/cadastro.php';
            exit;
        }

        if ($senha !== $confirmar) {
            $erro = "As senhas não coincidem.";
            include __DIR__ . '/../view/cadastro.php';
            exit;
        }

        if (strlen($senha) < 6) {
            $erro = "A senha deve ter pelo menos 6 caracteres.";
            include __DIR__ . '/../view/cadastro.php';
            exit;
        }

        if ($this->usuarioModel->buscarPorEmail($email)) {
            $erro = "Este e-mail já está cadastrado.";
            include __DIR__ . '/../view/cadastro.php';
            exit;
        }

        $novoId = $this->usuarioModel->cadastrar($nome, $email, $senha);
        if ($novoId) {
            session_regenerate_id(true);
            $_SESSION['id'] = $novoId;
            $_SESSION['nome'] = $nome;
            header("Location: index.php?action=painel");
            exit;
        }

        $erro = "Erro ao criar conta. Tente novamente.";
        include __DIR__ . '/../view/cadastro.php';
    }

    public function painel() {
        if (!isset($_SESSION['id'])) {
            header("Location: index.php");
            exit;
        }

        $historico = $this->avaliacaoModel->listarPorUsuario($_SESSION['id']);
        $ultimaAvaliacao = !empty($historico) ? $historico[0] : null;
        $avaliacaoAnterior = count($historico) > 1 ? $historico[1] : null;

        include __DIR__ . "/../view/painel.php";
    }

    public function logout() {
        session_destroy(); 
        header("Location: index.php");
        exit; 
    }
}
?>