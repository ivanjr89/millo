<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();
$message = get_flash();
$stats = [
    'Páginas' => admin_count('paginas'),
    'Seções ativas' => admin_count('secoes_home', 'ativo = 1'),
    'Produtos ativos' => admin_count('cardapio', 'ativo = 1'),
    'Imagens' => admin_count('imagens_site'),
];
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Millo Caffè</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-shell">
    <?php require __DIR__ . '/partials/sidebar.php'; ?>
    <main class="admin-main">
        <div class="admin-top"><h1>Dashboard</h1><p>Olá, <?= e($_SESSION['admin_user']['nome']) ?>.</p></div>
        <?php if ($message): ?><div class="alert <?= e($message['type']) ?>"><?= e($message['message']) ?></div><?php endif; ?>
        <section class="stats-grid">
            <?php foreach ($stats as $label => $total): ?>
                <article class="stat-card"><span><?= e($label) ?></span><strong><?= $total ?></strong></article>
            <?php endforeach; ?>
        </section>
        <section class="admin-card">
            <h2>Atalhos</h2>
            <div class="quick-actions">
                <a href="paginas.php">Editar páginas e home</a>
                <a href="cardapio.php">Gerenciar cardápio</a>
                <a href="imagens.php">Gerenciar galeria</a>
                <a href="../index.php" target="_blank">Ver site</a>
            </div>
        </section>
    </main>
</div>
<script src="../assets/js/admin.js"></script>
</body>
</html>
