<?php
require_once __DIR__ . '/../includes/functions.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $stmt = db()->prepare('SELECT * FROM usuarios WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($senha, $user['senha'])) {
        session_regenerate_id(true);
        $_SESSION['admin_user'] = ['id' => $user['id'], 'nome' => $user['nome'], 'email' => $user['email']];
        redirect('dashboard.php');
    }

    flash('error', 'Email ou senha inválidos.');
}

$message = get_flash();
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Millo Caffè</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="login-body">
    <main class="login-card">
        <div class="admin-logo"><span>M</span><strong>Millo Caffè</strong></div>
        <h1>Painel administrativo</h1>
        <?php if ($message): ?><div class="alert <?= e($message['type']) ?>"><?= e($message['message']) ?></div><?php endif; ?>
        <form method="post">
            <label>Email<input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></label>
            <label>Senha<input type="password" name="senha" required></label>
            <button type="submit">Entrar</button>
        </form>
        <a href="../index.php">Voltar ao site</a>
    </main>
</body>
</html>
