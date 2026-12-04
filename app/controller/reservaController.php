<?php

require_once __DIR__ . '/../model/reserva.php';

class ReservaController {
    private Reserva $reservaModel;

    public function __construct() {
        $this->reservaModel = new Reserva();
    }

    private function verificarLogin(): void {
        if (empty($_SESSION['id'])) {
            header("Location: index.php?action=logout");
            exit;
        }
    }

    public function index(): void {
        $this->verificarLogin();
        $reservas = $this->reservaModel->listarPorUsuario((int)$_SESSION['id']);
        $flashErro = $_SESSION['flash_erro'] ?? null;
        $flashOk   = $_SESSION['flash_ok'] ?? null;
        unset($_SESSION['flash_erro'], $_SESSION['flash_ok']);

        include __DIR__ . '/../view/painel.php';
    }

    public function criar(): void {
        $this->verificarLogin();
        $laboratorio  = trim($_POST['laboratorio'] ?? '');
        $data_reserva = trim($_POST['data_reserva'] ?? '');
        $turno        = trim($_POST['turno'] ?? '');
        $finalidade   = trim($_POST['finalidade'] ?? '');

        if (empty($laboratorio) || empty($data_reserva) || empty($turno) || empty($finalidade)) {
            $_SESSION['flash_erro'] = "Preencha todos os campos da reserva.";
            header("Location: index.php?action=painel");
            exit;
        }

        if ($this->reservaModel->existeConflito($laboratorio, $data_reserva, $turno)) {
            $_SESSION['flash_erro'] = "Conflito de horário: este laboratório já está reservado nesta data e turno.";
            header("Location: index.php?action=painel");
            exit;
        }

        $this->reservaModel->criar($laboratorio, $data_reserva, $turno, $finalidade, (int)$_SESSION['id']);
        $_SESSION['flash_ok'] = "Reserva registrada com sucesso!";
        header("Location: index.php?action=painel");
        exit;
    }

    public function editar(): void {
        $this->verificarLogin();
        $id           = (int)($_POST['id'] ?? 0);
        $laboratorio  = trim($_POST['laboratorio'] ?? '');
        $data_reserva = trim($_POST['data_reserva'] ?? '');
        $turno        = trim($_POST['turno'] ?? '');
        $finalidade   = trim($_POST['finalidade'] ?? '');

        if ($id > 0 && !empty($laboratorio) && !empty($data_reserva) && !empty($turno) && !empty($finalidade)) {
            if ($this->reservaModel->existeConflito($laboratorio, $data_reserva, $turno, $id)) {
                $_SESSION['flash_erro'] = "Não foi possível alterar: já existe outra reserva nesse horário.";
                header("Location: index.php?action=painel");
                exit;
            }
            $this->reservaModel->editar($id, $laboratorio, $data_reserva, $turno, $finalidade, (int)$_SESSION['id']);
            $_SESSION['flash_ok'] = "Reserva atualizada com sucesso!";
        }
        header("Location: index.php?action=painel");
        exit;
    }

    public function excluir(): void {
        $this->verificarLogin();
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->reservaModel->excluir($id, (int)$_SESSION['id']);
            $_SESSION['flash_ok'] = "Reserva cancelada e removida.";
        }
        header("Location: index.php?action=painel");
        exit;
    }
}
?>