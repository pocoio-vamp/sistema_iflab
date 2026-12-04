<?php

require_once __DIR__ . '/../config/database.php';

class Usuario {
    private mysqli $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->conectar();
    }

    public function buscarPorEmail(string $email): ?array {
        $sql = "SELECT * FROM usuarios WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $resultado ?: null;
    }

    public function buscarPorMatricula(string $matricula): ?array {
        $sql = "SELECT id FROM usuarios WHERE matricula = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $matricula);
        $stmt->execute();
        $resultado = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $resultado ?: null;
    }

    public function criar(string $nome, string $matricula, string $email, string $perfil, string $senha): bool {
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nome, matricula, email, perfil, senha) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssss", $nome, $matricula, $email, $perfil, $senhaHash);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
?>
