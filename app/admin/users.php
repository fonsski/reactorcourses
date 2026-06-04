<?php
$title = 'Пользователи';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if ($name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        db_exec_prepared(
            'INSERT INTO users (role_id, username, name, email, password, phone, position, is_active, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())',
            [
                (int) ($_POST['role_id'] ?? 2),
                trim($_POST['username'] ?? $email),
                $name,
                $email,
                password_hash($_POST['password'] ?: 'password', PASSWORD_DEFAULT),
                trim($_POST['phone'] ?? ''),
                trim($_POST['position'] ?? ''),
                isset($_POST['is_active']) ? 1 : 0,
            ]
        );
        redirect('admin-users');
    }
}

$users = all_users();
include __DIR__ . '/../components/header.php';
?>
<main class="content">
    <section class="panel form-panel">
        <h2>Создать сотрудника</h2>
        <form class="form-grid" method="post">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input name="name" placeholder="ФИО" required>
            <input name="username" placeholder="Логин">
            <input type="email" name="email" placeholder="Email" required>
            <input name="phone" placeholder="Телефон">
            <input name="position" placeholder="Должность">
            <input type="password" name="password" placeholder="Пароль">
            <select name="role_id"><option value="2">Сотрудник</option><option value="1">Администратор</option></select>
            <label class="checkbox"><input type="checkbox" name="is_active" checked> Активен</label>
            <button class="button" type="submit">Добавить</button>
        </form>
    </section>
    <section class="table-panel">
        <table>
            <thead><tr><th>Имя</th><th>Email</th><th>Роль</th><th>Должность</th><th>Статус</th></tr></thead>
            <tbody>
            <?php foreach ($users as $row): ?>
                <tr><td><?= e($row['name']) ?></td><td><?= e($row['email']) ?></td><td><?= e($row['role_name']) ?></td><td><?= e($row['position']) ?></td><td><?= (int) $row['is_active'] ? 'Активен' : 'Заблокирован' ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</main>
<?php include __DIR__ . '/../components/footer.php'; ?>
