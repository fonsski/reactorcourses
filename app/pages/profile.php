<?php
$title = 'Профиль';
$user = current_user();
$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $password = $_POST['password'] ?? '';

    if (mb_strlen($name) < 2) {
        $errors[] = 'Имя должно содержать минимум 2 символа.';
    }

    if (!$errors) {
        db_exec_prepared('UPDATE users SET name = ?, phone = ?, position = ?, updated_at = NOW() WHERE id = ?', [$name, $phone, $position, (int) $user['id']]);
        if ($password !== '') {
            if (mb_strlen($password) < 8) {
                $errors[] = 'Пароль должен быть не короче 8 символов.';
            } else {
                db_exec_prepared('UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), (int) $user['id']]);
            }
        }
        $message = $errors ? '' : 'Профиль обновлен.';
        $user = current_user();
    }
}

include __DIR__ . '/../components/header.php';
?>
<main class="content narrow">
    <form class="panel form" method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <?php foreach ($errors as $error): ?><div class="alert"><?= e($error) ?></div><?php endforeach; ?>
        <?php if ($message): ?><div class="success"><?= e($message) ?></div><?php endif; ?>
        <label>ФИО<input name="name" value="<?= e($user['name']) ?>" required></label>
        <label>Email<input value="<?= e($user['email']) ?>" disabled></label>
        <label>Телефон<input name="phone" value="<?= e($user['phone']) ?>"></label>
        <label>Должность<input name="position" value="<?= e($user['position']) ?>"></label>
        <label>Новый пароль<input type="password" name="password" placeholder="Оставьте пустым, если менять не нужно"></label>
        <label>Аватар<input type="file" name="avatar" accept="image/*"></label>
        <button class="button" type="submit">Сохранить</button>
    </form>
</main>
<?php include __DIR__ . '/../components/footer.php'; ?>
