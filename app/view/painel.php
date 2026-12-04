<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IFLab MVC — Painel de Reservas</title>
    <link rel="stylesheet" href="public/css/painel.css">
</head>
<body class="painel-page">
    <header class="topo">
        <div>
            <h1>IFLab • Reserva de Laboratórios (IFRN)</h1>
            <span>Olá, <strong><?= htmlspecialchars($_SESSION['nome']) ?></strong> (<?= htmlspecialchars($_SESSION['perfil']) ?> • Mat. <?= htmlspecialchars($_SESSION['matricula']) ?>)</span>
        </div>
        <a class="btn-sair" href="index.php?action=logout">Sair</a>
    </header>

    <main class="container">
        <?php if (!empty($flashErro)): ?>
            <div class="alerta-erro"><?= htmlspecialchars($flashErro) ?></div>
        <?php endif; ?>

        <?php if (!empty($flashOk)): ?>
            <div class="alerta-ok"><?= htmlspecialchars($flashOk) ?></div>
        <?php endif; ?>

        <?php include __DIR__ . '/listar.php'; ?>
    </main>
</body>
</html>
