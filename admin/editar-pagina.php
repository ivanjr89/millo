<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM paginas WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$page = $stmt->fetch();

if (!$page) {
    flash('error', 'Página não encontrada.');
    redirect('paginas.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $image = trim($_POST['imagem_principal'] ?? '');
    if (!empty($_FILES['nova_imagem']['name'])) {
        $upload = upload_image($_FILES['nova_imagem']);
        if (!$upload['success']) {
            flash('error', $upload['message']);
            redirect('editar-pagina.php?id=' . $id);
        }
        $image = $upload['path'];
    }

    $stmt = db()->prepare('UPDATE paginas SET titulo=?, subtitulo=?, conteudo=?, imagem_principal=?, status=?, atualizado_em=NOW() WHERE id=?');
    $stmt->execute([
        trim($_POST['titulo'] ?? ''),
        trim($_POST['subtitulo'] ?? ''),
        trim($_POST['conteudo'] ?? ''),
        $image,
        $_POST['status'] === 'inativo' ? 'inativo' : 'ativo',
        $id,
    ]);
    flash('success', 'Página atualizada com sucesso.');
    redirect('editar-pagina.php?id=' . $id);
}

$message = get_flash();
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar página | Millo Caffè</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-shell">
    <?php require __DIR__ . '/partials/sidebar.php'; ?>
    <main class="admin-main">
        <div class="admin-top"><h1>Editar <?= e($page['titulo']) ?></h1><p>Atualize a página selecionada.</p></div>
        <?php if ($message): ?><div class="alert <?= e($message['type']) ?>"><?= e($message['message']) ?></div><?php endif; ?>
        <section class="admin-card">
            <form class="admin-form" method="post" enctype="multipart/form-data">
                <label>Título<input type="text" name="titulo" value="<?= e($page['titulo']) ?>" required></label>
                <label>Subtítulo<input type="text" name="subtitulo" value="<?= e($page['subtitulo']) ?>"></label>
                <label>Conteúdo<textarea name="conteudo" rows="9"><?= e($page['conteudo']) ?></textarea></label>
                <label>Imagem atual<input type="text" name="imagem_principal" value="<?= e($page['imagem_principal']) ?>"></label>
                <img class="preview-img" src="../<?= e(image_url($page['imagem_principal'])) ?>" alt="Preview">
                <label>Enviar nova imagem<input type="file" name="nova_imagem" accept=".jpg,.jpeg,.png,.webp"></label>
                <label>Status<select name="status"><option value="ativo" <?= $page['status'] === 'ativo' ? 'selected' : '' ?>>Ativo</option><option value="inativo" <?= $page['status'] === 'inativo' ? 'selected' : '' ?>>Inativo</option></select></label>
                <button type="submit">Salvar página</button>
            </form>
        </section>
    </main>
</div>
</body>
</html>
