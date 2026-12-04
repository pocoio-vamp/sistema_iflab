<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IFLab MVC — Cadastro Acadêmico</title>
    <link rel="stylesheet" href="public/css/auth.css">
</head>
<body class="auth-page">
    <div class="auth-card">
        <h1>Novo Cadastro — IFRN</h1>
        <p class="sub">Preencha seus dados institucionais</p>

        <?php if (!empty($erro)): ?>
            <div class="alerta-erro"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form action="index.php?action=cadastrar" method="POST">
            <label for="nome">Nome Completo</label>
            <input type="text" id="nome" name="nome" required>

            <label for="matricula">Matrícula SUAP</label>
            <input type="text" id="matricula" name="matricula" placeholder="Ex: 20241144010001" required>

            <label for="email">E-mail Institucional</label>
            <input type="email" id="email" name="email" required>

            <label for="perfil">Perfil Acadêmico</label>
            <select id="perfil" name="perfil">
                <option value="Estudante">Estudante</option>
                <option value="Docente">Docente</option>
                <option value="Tecnico">Técnico Administrativo</option>
            </select>

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required>

            <button type="submit" class="btn-primary">Criar Conta</button>
        </form>

        <div class="auth-link">
            <a href="index.php">Voltar para o Login</a>
        </div>
    </div>
</body>
</html>
