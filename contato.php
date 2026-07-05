<?php
require_once __DIR__ . '/includes/functions.php';
$page = get_page('contato');
$pageTitle = $page['titulo'] . ' | ' . APP_NAME;
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/header.php';
?>

<main>
    <section class="page-hero" style="background-image: linear-gradient(90deg, rgba(5,5,5,.86), rgba(5,5,5,.38)), url('<?= e(image_url($page['imagem_principal'])) ?>');">
        <div class="container">
            <p class="eyebrow">Contato</p>
            <h1><?= e($page['titulo']) ?></h1>
            <p><?= e($page['subtitulo']) ?></p>
        </div>
    </section>
    <section class="section contact-section">
        <div class="container contact-grid">
            <div>
                <h2>Fale com a Millo Caffè</h2>
                <p><?= nl2br(e($page['conteudo'])) ?></p>
                <div class="contact-list">
                    <p><strong>WhatsApp:</strong> (11) 99999-9999</p>
                    <p><strong>Email:</strong> contato@millocaffe.com.br</p>
                    <p><strong>Endereço:</strong> Rua Milano, 120 - Jardins, São Paulo</p>
                </div>
            </div>
            <form class="contact-form" action="https://formsubmit.co/contato@millocaffe.com.br" method="post">
                <label>Nome<input type="text" name="nome" required></label>
                <label>Email<input type="email" name="email" required></label>
                <label>Mensagem<textarea name="mensagem" rows="5" required></textarea></label>
                <button class="btn btn-gold" type="submit">Enviar mensagem</button>
            </form>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
