<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $stmt = db()->prepare('DELETE FROM imagens_site WHERE id = ?');
        $stmt->execute([(int) $_POST['delete_id']]);
        flash('success', 'Imagem removida da biblioteca.');
        redirect('imagens.php');
    }

    $upload = upload_image($_FILES['arquivo'] ?? []);
    if (!$upload['success']) {
        flash('error', $upload['message']);
        redirect('imagens.php');
    }

    $stmt = db()->prepare('INSERT INTO imagens_site (titulo, arquivo, categoria, criado_em) VALUES (?, ?, ?, NOW())');
    $stmt->execute([
        trim($_POST['titulo'] ?? 'Imagem Millo Caffè'),
        $upload['path'],
        trim($_POST['categoria'] ?? 'galeria'),
    ]);
    flash('success', 'Imagem enviada com sucesso.');
    redirect('imagens.php');
}

$images = db()->query('SELECT * FROM imagens_site ORDER BY id DESC')->fetchAll();
$message = get_flash();
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Imagens | Millo Caffè</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-shell">
    <?php require __DIR__ . '/partials/sidebar.php'; ?>
    <main class="admin-main">
        <div class="admin-top"><h1>Imagens</h1><p>Envie imagens para galeria e seções do site.</p></div>
        <?php if ($message): ?><div class="alert <?= e($message['type']) ?>"><?= e($message['message']) ?></div><?php endif; ?>
        <section class="admin-card">
            <form class="admin-form inline-form" method="post" enctype="multipart/form-data">
                <label>Título<input type="text" name="titulo" required></label>
                <label>Categoria<input type="text" name="categoria" value="galeria" required></label>
                <label>Arquivo<input type="file" name="arquivo" accept=".jpg,.jpeg,.png,.webp" required></label>
                <button type="submit">Enviar imagem</button>
            </form>
        </section>
        <section class="image-library">
            <?php foreach ($images as $image): ?>
                <article class="image-card">
                    <img src="../<?= e(image_url($image['arquivo'])) ?>" alt="<?= e($image['titulo']) ?>">
                    <div>
                        <h3><?= e($image['titulo']) ?></h3>
                        <p><?= e($image['categoria']) ?></p>
                        <code><?= e($image['arquivo']) ?></code>
                        <form method="post" onsubmit="return confirm('Remover esta imagem da biblioteca?');">
                            <input type="hidden" name="delete_id" value="<?= (int) $image['id'] ?>">
                            <button class="danger" type="submit">Remover</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    </main>
</div>
</body>
</html>
