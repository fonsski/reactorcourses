<?php
$title = 'Вход';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (filter_var($email, FILTER_VALIDATE_EMAIL) && login_user($email, $password)) {
        if (!empty($_POST['remember'])) {
            setcookie('remember_login', '1', time() + 60 * 60 * 24 * 30, '/', '', false, true);
        }
        redirect('dashboard');
    }

    $error = 'Неверный email, пароль или пользователь заблокирован.';
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вход | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="login-page">
<main class="login-layout">
    <section class="login-hero">
        <div class="brand large"><span class="brand-mark">R</span><strong>Реактор</strong></div>
        <h1>Портал обучения сотрудников автосервиса</h1>
        <p>Курсы, материалы, тестирование и аналитика профессионального развития в одном рабочем пространстве.</p>
    </section>
    <form class="login-card" method="post">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <h2>Вход в систему</h2>
        <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
        <label>Email<input type="email" name="email" required placeholder="employee@reactor.local"></label>
        <label>Пароль<input type="password" name="password" required placeholder="Введите пароль"></label>
        <label class="checkbox"><input type="checkbox" name="remember"> Запомнить меня</label>
        <button class="button full" type="submit">Войти</button>
        <a class="muted-link" href="#" data-toast="Восстановление доступа подключается администратором.">Восстановить доступ</a>
    </form>
</main>
<script src="assets/js/app.js"></script>
</body>
</html>
