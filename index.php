<?php
session_start();

require_once __DIR__ . '/App/Controller/usuarioController.php';
require_once __DIR__ . '/App/Controller/reservaController.php';

$usuarioController = new UsuarioController();
$reservaController = new ReservaController();

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'exibirCadastro':
        $usuarioController->exibirCadastro();
        break;
    case 'cadastrar':
        $usuarioController->cadastrar();
        break;
    case 'autenticar':
        $usuarioController->autenticar();
        break;
    case 'logout':
        $usuarioController->logout();
        break;
    case 'painel':
        $reservaController->index();
        break;
    case 'criar':
        $reservaController->criar();
        break;
    case 'editar':
        $reservaController->editar();
        break;
    case 'excluir':
        $reservaController->excluir();
        break;
    default:
        $usuarioController->index();
        break;
}
?>
