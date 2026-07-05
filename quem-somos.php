<?php
require_once __DIR__ . '/includes/functions.php';
$page = get_page('quem-somos');
$pageTitle = $page['titulo'] . ' | ' . APP_NAME;
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/header.php';
?>

<main>
    <section class="page-hero" style="background-image: linear-gradient(90deg, rgba(5,5,5,.86), rgba(5,5,5,.38)), url('<?= e(image_url($page['imagem_principal'])) ?>');">
        <div class="container">
            <p class="eyebrow">Millo Caffè</p>
            <h1><?= e($page['titulo']) ?></h1>
            <p><?= e($page['subtitulo']) ?></p>
        </div>
    </section>
    <section class="section">
        <div class="container content-page">
            <h2>Uma cafeteria com alma italiana</h2>
            <p><?= nl2br(e($page['conteudo'])) ?></p>
            <div class="values-grid">
                <article><span>01</span><h3>Grãos selecionados</h3><p>Origem, torra e preparo escolhidos com cuidado para preservar aroma e corpo.</p></article>
                <article><span>02</span><h3>Hospitalidade</h3><p>Atendimento próximo, elegante e atento aos pequenos detalhes da experiência.</p></article>
                <article><span>03</span><h3>Ambiente premium</h3><p>Design contemporâneo com a atmosfera clássica das cafeterias italianas.</p></article>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
