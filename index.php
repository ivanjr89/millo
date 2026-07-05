<?php
require_once __DIR__ . '/includes/functions.php';
$page = get_page('home');
$pageTitle = APP_NAME . ' | Cafeteria premium italiana';
$hero = get_section('hero');
$essencia = get_section('nossa_essencia');
$feitos = get_section('feitos_para_voce');
$ambiente = get_section('ambiente');
$products = get_featured_products(3);
$gallery = get_gallery_images(8);
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/header.php';
?>

<main>
    <section class="hero" style="background-image: linear-gradient(90deg, rgba(5,5,5,.86), rgba(5,5,5,.42)), url('<?= e(image_url($hero['imagem'] ?? $page['imagem_principal'])) ?>');">
        <div class="container hero-content">
            <p class="eyebrow">Caffè italiano premium</p>
            <h1><?= e($hero['titulo'] ?? $page['titulo']) ?></h1>
            <p><?= e($hero['subtitulo'] ?? $page['subtitulo']) ?></p>
            <a class="btn btn-gold" href="cardapio.php">Conheça o cardápio</a>
        </div>
    </section>

    <section class="section essence">
        <div class="container split">
            <div>
                <p class="eyebrow">Nossa Essência</p>
                <h2><?= e($essencia['titulo'] ?? 'Tradição, aroma e presença') ?></h2>
                <p><?= e($essencia['conteudo'] ?? 'Selecionamos grãos de origem nobre e preparamos cada bebida com precisão italiana, criando uma experiência premium do primeiro aroma ao último gole.') ?></p>
            </div>
            <img src="<?= e(image_url($essencia['imagem'] ?? null)) ?>" alt="<?= e($essencia['titulo'] ?? 'Café premium') ?>">
        </div>
    </section>

    <section class="section dark-band">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Feitos para você</p>
                <h2><?= e($feitos['titulo'] ?? 'Favoritos da casa') ?></h2>
                <p><?= e($feitos['subtitulo'] ?? 'Bebidas e delícias preparadas para tornar cada pausa mais especial.') ?></p>
            </div>
            <div class="product-grid">
                <?php if ($products): ?>
                    <?php foreach ($products as $product): ?>
                        <article class="product-card">
                            <img src="<?= e(image_url($product['imagem'])) ?>" alt="<?= e($product['nome']) ?>">
                            <div>
                                <span><?= e($product['categoria']) ?></span>
                                <h3><?= e($product['nome']) ?></h3>
                                <p><?= e($product['descricao']) ?></p>
                                <strong>R$ <?= number_format((float) $product['preco'], 2, ',', '.') ?></strong>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <?php foreach (['Espresso Millo', 'Cappuccino Dourado', 'Cornetto Italiano'] as $item): ?>
                        <article class="product-card">
                            <img src="<?= e(DEFAULT_IMAGE) ?>" alt="<?= e($item) ?>">
                            <div>
                                <span>Especial</span>
                                <h3><?= e($item) ?></h3>
                                <p>Uma criação assinatura da Millo Caffè, feita com ingredientes selecionados.</p>
                                <strong>R$ 24,00</strong>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section ambience">
        <div class="container split reverse">
            <img src="<?= e(image_url($ambiente['imagem'] ?? null)) ?>" alt="<?= e($ambiente['titulo'] ?? 'Ambiente Millo Caffè') ?>">
            <div>
                <p class="eyebrow">Ambiente</p>
                <h2><?= e($ambiente['titulo'] ?? 'Elegância em cada detalhe') ?></h2>
                <p><?= e($ambiente['conteudo'] ?? 'Um espaço sofisticado, acolhedor e moderno para encontros, trabalho, celebrações discretas e momentos de pausa.') ?></p>
                <a class="btn btn-outline" href="quem-somos.php">Conheça nossa história</a>
            </div>
        </div>
    </section>

    <section class="section instagram">
        <div class="container">
            <div class="section-heading">
                <p class="eyebrow">Instagram</p>
                <h2>Momentos Millo</h2>
            </div>
            <div class="gallery-grid">
                <?php if ($gallery): ?>
                    <?php foreach ($gallery as $image): ?>
                        <img src="<?= e(image_url($image['arquivo'])) ?>" alt="<?= e($image['titulo']) ?>">
                    <?php endforeach; ?>
                <?php else: ?>
                    <?php for ($i = 1; $i <= 8; $i++): ?>
                        <img src="<?= e(DEFAULT_IMAGE) ?>" alt="Galeria Millo Caffè <?= $i ?>">
                    <?php endfor; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
