<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();

$editing = null;
if (isset($_GET['edit'])) {
    $stmt = db()->prepare('SELECT * FROM cardapio WHERE id = ? LIMIT 1');
    $stmt->execute([(int) $_GET['edit']]);
    $editing = $stmt->fetch() ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $stmt = db()->prepare('DELETE FROM cardapio WHERE id = ?');
        $stmt->execute([(int) $_POST['delete_id']]);
        flash('success', 'Produto removido.');
        redirect('cardapio.php');
    }

    $image = trim($_POST['imagem'] ?? '');
    if (!empty($_FILES['nova_imagem']['name'])) {
        $upload = upload_image($_FILES['nova_imagem']);
        if (!$upload['success']) {
            flash('error', $upload['message']);
            redirect('cardapio.php');
        }
        $image = $upload['path'];
    }

    $data = [
        trim($_POST['nome'] ?? ''),
        trim($_POST['descricao'] ?? ''),
        trim($_POST['categoria'] ?? ''),
        (float) str_replace(',', '.', $_POST['preco'] ?? '0'),
        $image,
        isset($_POST['destaque']) ? 1 : 0,
        isset($_POST['ativo']) ? 1 : 0,
    ];

    if (!empty($_POST['id'])) {
        $stmt = db()->prepare('UPDATE cardapio SET nome=?, descricao=?, categoria=?, preco=?, imagem=?, destaque=?, ativo=? WHERE id=?');
        $stmt->execute([...$data, (int) $_POST['id']]);
        flash('success', 'Produto atualizado.');
    } else {
        $stmt = db()->prepare('INSERT INTO cardapio (nome, descricao, categoria, preco, imagem, destaque, ativo) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute($data);
        flash('success', 'Produto criado.');
    }

    redirect('cardapio.php');
}

$items = db()->query('SELECT * FROM cardapio ORDER BY categoria ASC, nome ASC')->fetchAll();
$message = get_flash();
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cardápio admin | Millo Caffè</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="admin-shell">
    <?php require __DIR__ . '/partials/sidebar.php'; ?>
    <main class="admin-main">
        <div class="admin-top"><h1>Cardápio</h1><p>Cadastre produtos, preços e destaques.</p></div>
        <?php if ($message): ?><div class="alert <?= e($message['type']) ?>"><?= e($message['message']) ?></div><?php endif; ?>
        <section class="admin-card">
            <h2><?= $editing ? 'Editar produto' : 'Novo produto' ?></h2>
            <form class="admin-form" method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= e((string) ($editing['id'] ?? '')) ?>">
                <div class="form-grid">
                    <label>Nome<input type="text" name="nome" value="<?= e($editing['nome'] ?? '') ?>" required></label>
                    <label>Categoria<input type="text" name="categoria" value="<?= e($editing['categoria'] ?? '') ?>" required></label>
                    <label>Preço<input type="text" name="preco" value="<?= e((string) ($editing['preco'] ?? '')) ?>" required></label>
                    <label>Imagem<input type="text" name="imagem" value="<?= e($editing['imagem'] ?? '') ?>"></label>
                </div>
                <label>Descrição<textarea name="descricao" rows="4"><?= e($editing['descricao'] ?? '') ?></textarea></label>
                <label>Enviar imagem<input type="file" name="nova_imagem" accept=".jpg,.jpeg,.png,.webp"></label>
                <div class="checks">
                    <label class="check"><input type="checkbox" name="destaque" <?= !empty($editing['destaque']) ? 'checked' : '' ?>> Destaque</label>
                    <label class="check"><input type="checkbox" name="ativo" <?= !$editing || !empty($editing['ativo']) ? 'checked' : '' ?>> Ativo</label>
                </div>
                <button type="submit">Salvar produto</button>
            </form>
        </section>
        <section class="admin-card">
            <h2>Produtos cadastrados</h2>
            <table class="admin-table">
                <thead><tr><th>Produto</th><th>Categoria</th><th>Preço</th><th>Status</th><th>Ações</th></tr></thead>
                <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= e($item['nome']) ?></td>
                        <td><?= e($item['categoria']) ?></td>
                        <td>R$ <?= number_format((float) $item['preco'], 2, ',', '.') ?></td>
                        <td><?= $item['ativo'] ? 'Ativo' : 'Inativo' ?><?= $item['destaque'] ? ' / Destaque' : '' ?></td>
                        <td class="row-actions">
                            <a class="small-btn" href="cardapio.php?edit=<?= (int) $item['id'] ?>">Editar</a>
                            <form method="post" onsubmit="return confirm('Remover este produto?');">
                                <input type="hidden" name="delete_id" value="<?= (int) $item['id'] ?>">
                                <button class="danger small-btn" type="submit">Remover</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </main>
</div>
</body>
</html>
