<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IFLab MVC — Acesso ao Sistema (IFRN)</title>
    <link rel="stylesheet" href="public/css/auth.css">
</head>
<body class="auth-page">
    <div class="auth-card">
        <h1>IFLab • IFRN</h1>
        <p class="sub">Agendamento de Laboratórios de Informática</p>

        <?php if (!empty($erro)): ?>
            <div class="alerta-erro"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <?php if (!empty($sucesso)): ?>
            <div class="alerta-ok"><?= htmlspecialchars($sucesso) ?></div>
        <?php endif; ?>

        <form action="index.php?action=autenticar" method="POST">
            <label for="email">E-mail Institucional</label>
            <input type="email" id="email" name="email" placeholder="ex: nome@escolar.ifrn.edu.br" required>

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>

            <button type="submit" class="btn-primary">Entrar no Sistema</button>
        </form>

        <div class="auth-link">
            Não possui conta? <a href="index.php?action=exibirCadastro">Cadastre-se com sua matrícula</a>
        </div>
    </div>
</body>
</html>
