<?php

class Database {
    private string $host = "localhost";
    private string $username = "root";
    private string $senha = "";
    private string $banco = "sistema_iflab";

    public mysqli $conn;

    public function conectar(): mysqli {
        $this->conn = new mysqli($this->host, $this->username, $this->senha, $this->banco);

        if ($this->conn->connect_error) {
            die("Erro na conexão com o banco de dados: " . $this->conn->connect_error);
        }

        $this->conn->set_charset("utf8mb4");
        return $this->conn;
    }
}
?>