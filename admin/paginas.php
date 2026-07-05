<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['section_id'])) {
    $stmt = db()->prepare('UPDATE secoes_home SET titulo=?, subtitulo=?, conteudo=?, imagem=?, ordem=?, ativo=? WHERE id=?');
    $stmt->execute([
        trim($_POST['titulo'] ?? ''),
        trim($_POST['subtitulo'] ?? ''),
        trim($_POST['conteudo'] ?? ''),
        trim($_POST['imagem'] ?? ''),
        (int) ($_POST['ordem'] ?? 0),
        isset($_POST['ativo']) ? 1 : 0,
        (int) $_POST['section_id'],
    ]);
    flash('success', 'Seção da home atualizada com sucesso.');
    redirect('paginas.php');
}

$pages = db()->query('SELECT * FROM paginas ORDER BY id ASC')->fetchAll();
$sections = db()->query('SELECT * FROM secoes_home ORDER BY ordem ASC, id ASC')->fetchAll();
$message = get_flash();
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Páginas | Millo Caffè</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-shell">
    <?php require __DIR__ . '/partials/sidebar.php'; ?>
    <main class="admin-main">
        <div class="admin-top"><h1>Páginas e Home</h1><p>Edite textos, imagens e status das seções.</p></div>
        <?php if ($message): ?><div class="alert <?= e($message['type']) ?>"><?= e($message['message']) ?></div><?php endif; ?>

        <section class="admin-card">
            <h2>Páginas</h2>
            <table class="admin-table">
                <thead><tr><th>Título</th><th>Slug</th><th>Status</th><th>Ações</th></tr></thead>
                <tbody>
                <?php foreach ($pages as $page): ?>
                    <tr>
                        <td><?= e($page['titulo']) ?></td>
                        <td><?= e($page['slug']) ?></td>
                        <td><?= e($page['status']) ?></td>
                        <td><a class="small-btn" href="editar-pagina.php?id=<?= (int) $page['id'] ?>">Editar</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section class="admin-card">
            <h2>Seções da Home</h2>
            <div class="section-admin-grid">
                <?php foreach ($sections as $section): ?>
                    <form class="admin-form mini-form" method="post">
                        <input type="hidden" name="section_id" value="<?= (int) $section['id'] ?>">
                        <h3><?= e($section['chave']) ?></h3>
                        <label>Título<input type="text" name="titulo" value="<?= e($section['titulo']) ?>"></label>
                        <label>Subtítulo<input type="text" name="subtitulo" value="<?= e($section['subtitulo']) ?>"></label>
                        <label>Conteúdo<textarea name="conteudo" rows="4"><?= e($section['conteudo']) ?></textarea></label>
                        <label>Imagem<input type="text" name="imagem" value="<?= e($section['imagem']) ?>" placeholder="assets/uploads/imagem.webp"></label>
                        <label>Ordem<input type="number" name="ordem" value="<?= (int) $section['ordem'] ?>"></label>
                        <label class="check"><input type="checkbox" name="ativo" <?= $section['ativo'] ? 'checked' : '' ?>> Ativa</label>
                        <button type="submit">Salvar seção</button>
                    </form>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
</div>
<script src="../assets/js/admin.js"></script>
</body>
</html>
