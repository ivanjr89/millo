<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Cardápio | ' . APP_NAME;
$items = get_menu_items();
$categories = array_values(array_unique(array_map(static fn($item) => $item['categoria'], $items)));
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/header.php';
?>

<main>
    <section class="page-hero compact">
        <div class="container">
            <p class="eyebrow">Cardápio</p>
            <h1>Sabores premium para cada momento</h1>
            <p>Cafés, bebidas geladas, doces e opções artesanais com assinatura italiana.</p>
        </div>
    </section>
    <section class="section menu-section">
        <div class="container">
            <?php if ($items): ?>
                <?php foreach ($categories as $category): ?>
                    <div class="menu-category">
                        <h2><?= e($category) ?></h2>
                        <div class="menu-grid">
                            <?php foreach ($items as $item): ?>
                                <?php if ($item['categoria'] === $category): ?>
                                    <article class="menu-item">
                                        <img src="<?= e(image_url($item['imagem'])) ?>" alt="<?= e($item['nome']) ?>">
                                        <div>
                                            <div class="menu-title">
                                                <h3><?= e($item['nome']) ?></h3>
                                                <strong>R$ <?= number_format((float) $item['preco'], 2, ',', '.') ?></strong>
                                            </div>
                                            <p><?= e($item['descricao']) ?></p>
                                        </div>
                                    </article>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="empty-state">O cardápio será publicado em breve.</p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
