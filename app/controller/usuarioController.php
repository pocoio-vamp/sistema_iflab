<?php

require_once __DIR__ . '/../model/usuario.php';

class UsuarioController {
    private Usuario $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
    }

    public function index(): void {
        if (isset($_SESSION['id'])) {
            header("Location: index.php?action=painel");
            exit;
        }
        include __DIR__ . '/../view/login.php';
    }

    public function exibirCadastro(): void {
        if (isset($_SESSION['id'])) {
            header("Location: index.php?action=painel");
            exit;
        }
        include __DIR__ . '/../view/cadastro.php';
    }

    public function cadastrar(): void {
        $nome      = trim($_POST['nome'] ?? '');
        $matricula = trim($_POST['matricula'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $perfil    = trim($_POST['perfil'] ?? 'Estudante');
        $senha     = $_POST['senha'] ?? '';

        if (empty($nome) || empty($matricula) || empty($email) || empty($senha)) {
            $erro = "Preencha todos os campos obrigatórios.";
            include __DIR__ . '/../view/cadastro.php';
            exit;
        }

        if ($this->usuarioModel->buscarPorEmail($email) || $this->usuarioModel->buscarPorMatricula($matricula)) {
            $erro = "E-mail ou matrícula já cadastrados no sistema.";
            include __DIR__ . '/../view/cadastro.php';
            exit;
        }

        if ($this->usuarioModel->criar($nome, $matricula, $email, $perfil, $senha)) {
            $sucesso = "Cadastro realizado com sucesso! Faça seu login.";
            include __DIR__ . '/../view/login.php';
            exit;
        }

        $erro = "Não foi possível concluir o cadastro.";
        include __DIR__ . '/../view/cadastro.php';
    }

    public function autenticar(): void {
        if (!isset($_POST['email'], $_POST['senha'])) {
            header("Location: index.php");
            exit;
        }

        $email = trim($_POST['email']);
        $senha = $_POST['senha'];

        if (empty($email) || empty($senha)) {
            $erro = "Informe seu e-mail institucional e senha.";
            include __DIR__ . '/../view/login.php';
            exit;
        }

        $usuario = $this->usuarioModel->buscarPorEmail($email);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            session_regenerate_id(true);
            $_SESSION['id']        = $usuario['id'];
            $_SESSION['nome']      = $usuario['nome'];
            $_SESSION['matricula'] = $usuario['matricula'];
            $_SESSION['perfil']    = $usuario['perfil'];

            header("Location: index.php?action=painel");
            exit;
        }

        $erro = "Credenciais inválidas. Verifique e-mail e senha.";
        include __DIR__ . '/../view/login.php';
    }

    public function logout(): void {
        $_SESSION = [];
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
?>
