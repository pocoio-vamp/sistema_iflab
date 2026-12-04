CREATE DATABASE IF NOT EXISTS sistema_iflab
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE sistema_iflab;

-- Tabela de Usuários (Estudantes, Docentes e Técnicos do IFRN)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    matricula VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    perfil ENUM('Estudante', 'Docente', 'Tecnico') NOT NULL DEFAULT 'Estudante',
    senha VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela de Reservas de Laboratórios / Equipamentos
CREATE TABLE IF NOT EXISTS reservas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    laboratorio VARCHAR(100) NOT NULL,
    data_reserva DATE NOT NULL,
    turno ENUM('Matutino', 'Vespertino', 'Noturno') NOT NULL,
    finalidade VARCHAR(255) NOT NULL,
    status ENUM('Confirmada', 'Pendente', 'Cancelada') NOT NULL DEFAULT 'Confirmada',
    usuario_id INT NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reservas_usuarios
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- Usuário padrão para testes (Senha: ifrn2026)
INSERT INTO usuarios (nome, matricula, email, perfil, senha) VALUES
('Aluno Teste IFRN', '20241144010001', 'aluno.teste@escolar.ifrn.edu.br', 'Estudante',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');