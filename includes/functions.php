<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function is_logged_in(): bool
{
    return isset($_SESSION['admin_user']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function image_url(?string $path): string
{
    $path = trim((string) $path);
    if ($path === '') {
        return DEFAULT_IMAGE;
    }

    if (preg_match('/^https?:\/\//i', $path)) {
        return $path;
    }

    return $path;
}

function get_page(string $slug): array
{
    $stmt = db()->prepare('SELECT * FROM paginas WHERE slug = ? AND status = "ativo" LIMIT 1');
    $stmt->execute([$slug]);
    $page = $stmt->fetch();

    if ($page) {
        return $page;
    }

    $defaults = [
        'home' => ['titulo' => 'Millo Caffè', 'subtitulo' => 'Café italiano premium para momentos memoráveis.', 'conteudo' => 'Uma experiência elegante em cada xícara.', 'imagem_principal' => DEFAULT_IMAGE],
        'quem-somos' => ['titulo' => 'Quem Somos', 'subtitulo' => 'Tradição italiana, alma contemporânea.', 'conteudo' => 'A Millo Caffè nasceu para unir grãos selecionados, atendimento acolhedor e um ambiente sofisticado.', 'imagem_principal' => DEFAULT_IMAGE],
        'contato' => ['titulo' => 'Contato', 'subtitulo' => 'Estamos prontos para receber você.', 'conteudo' => 'Fale com a Millo Caffè para reservas, eventos e encomendas especiais.', 'imagem_principal' => DEFAULT_IMAGE],
    ];

    return $defaults[$slug] ?? $defaults['home'];
}

function get_home_sections(): array
{
    $stmt = db()->query('SELECT * FROM secoes_home WHERE ativo = 1 ORDER BY ordem ASC, id ASC');
    return $stmt->fetchAll();
}

function get_section(string $key): ?array
{
    $stmt = db()->prepare('SELECT * FROM secoes_home WHERE chave = ? AND ativo = 1 LIMIT 1');
    $stmt->execute([$key]);
    $section = $stmt->fetch();
    return $section ?: null;
}

function get_featured_products(int $limit = 3): array
{
    $stmt = db()->prepare('SELECT * FROM cardapio WHERE ativo = 1 AND destaque = 1 ORDER BY id DESC LIMIT ?');
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function get_menu_items(?string $category = null): array
{
    if ($category) {
        $stmt = db()->prepare('SELECT * FROM cardapio WHERE ativo = 1 AND categoria = ? ORDER BY categoria ASC, nome ASC');
        $stmt->execute([$category]);
        return $stmt->fetchAll();
    }

    $stmt = db()->query('SELECT * FROM cardapio WHERE ativo = 1 ORDER BY categoria ASC, nome ASC');
    return $stmt->fetchAll();
}

function get_gallery_images(int $limit = 8): array
{
    $stmt = db()->prepare('SELECT * FROM imagens_site WHERE categoria = "galeria" ORDER BY id DESC LIMIT ?');
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function upload_image(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Selecione uma imagem válida.'];
    }

    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        return ['success' => false, 'message' => 'A imagem deve ter no máximo 5MB.'];
    }

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, $allowed, true)) {
        return ['success' => false, 'message' => 'Use apenas imagens jpg, jpeg, png ou webp.'];
    }

    $mime = mime_content_type($file['tmp_name']);
    $validMimes = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($mime, $validMimes, true)) {
        return ['success' => false, 'message' => 'O arquivo enviado não parece ser uma imagem permitida.'];
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $filename = uniqid('millo_', true) . '.' . $extension;
    $destination = UPLOAD_DIR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => false, 'message' => 'Não foi possível salvar a imagem.'];
    }

    return ['success' => true, 'path' => UPLOAD_URL . $filename, 'filename' => $filename];
}

function admin_count(string $table, string $where = '1=1'): int
{
    $allowed = ['usuarios', 'paginas', 'secoes_home', 'cardapio', 'imagens_site'];
    if (!in_array($table, $allowed, true)) {
        return 0;
    }

    return (int) db()->query("SELECT COUNT(*) FROM {$table} WHERE {$where}")->fetchColumn();
}
