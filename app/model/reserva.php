<?php

require_once __DIR__ . '/../config/database.php';

class Reserva {
    private mysqli $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->conectar();
    }

    public function listarPorUsuario(int $usuario_id): array {
        $sql = "SELECT * FROM reservas WHERE usuario_id = ? ORDER BY data_reserva ASC, id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $dados = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $dados;
    }

    public function existeConflito(string $laboratorio, string $data_reserva, string $turno, ?int $ignorarId = null): bool {
        if ($ignorarId !== null) {
            $sql = "SELECT id FROM reservas WHERE laboratorio = ? AND data_reserva = ? AND turno = ? AND status != 'Cancelada' AND id != ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sssi", $laboratorio, $data_reserva, $turno, $ignorarId);
        } else {
            $sql = "SELECT id FROM reservas WHERE laboratorio = ? AND data_reserva = ? AND turno = ? AND status != 'Cancelada'";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sss", $laboratorio, $data_reserva, $turno);
        }
        $stmt->execute();
        $existe = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        return $existe;
    }

    public function criar(string $laboratorio, string $data_reserva, string $turno, string $finalidade, int $usuario_id): bool {
        $sql = "INSERT INTO reservas (laboratorio, data_reserva, turno, finalidade, usuario_id) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssi", $laboratorio, $data_reserva, $turno, $finalidade, $usuario_id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function editar(int $id, string $laboratorio, string $data_reserva, string $turno, string $finalidade, int $usuario_id): bool {
        $sql = "UPDATE reservas SET laboratorio = ?, data_reserva = ?, turno = ?, finalidade = ? WHERE id = ? AND usuario_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssii", $laboratorio, $data_reserva, $turno, $finalidade, $id, $usuario_id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function excluir(int $id, int $usuario_id): bool {
        $sql = "DELETE FROM reservas WHERE id = ? AND usuario_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $id, $usuario_id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
?>
