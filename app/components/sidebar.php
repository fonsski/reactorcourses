<aside class="sidebar" id="sidebar">
    <a class="brand" href="index.php?page=dashboard">
        <span class="brand-mark">R</span>
        <span>
            <strong>Реактор</strong>
            <small>корпоративное обучение</small>
        </span>
    </a>

    <nav class="nav">
        <a class="<?= active_page('dashboard') ?>" href="index.php?page=dashboard">Рабочий стол</a>
        <a class="<?= active_page('materials') ?>" href="index.php?page=materials">Учебные материалы</a>
        <a class="<?= active_page('courses') ?>" href="index.php?page=courses">Мои курсы</a>
        <a class="<?= active_page('tests') ?>" href="index.php?page=tests">Тестирование</a>
        <a class="<?= active_page('analytics') ?>" href="index.php?page=analytics">Аналитика</a>
        <a class="<?= active_page('profile') ?>" href="index.php?page=profile">Профиль</a>
        <?php if (is_admin()): ?>
            <div class="nav-divider"></div>
            <a class="<?= active_page('admin') ?>" href="index.php?page=admin">Админ-панель</a>
            <a class="<?= active_page('admin-users') ?>" href="index.php?page=admin-users">Пользователи</a>
            <a class="<?= active_page('admin-courses') ?>" href="index.php?page=admin-courses">Курсы</a>
            <a class="<?= active_page('admin-materials') ?>" href="index.php?page=admin-materials">Материалы</a>
            <a class="<?= active_page('admin-tests') ?>" href="index.php?page=admin-tests">Тесты</a>
        <?php endif; ?>
    </nav>

    <a class="logout" href="index.php?page=logout">Выход</a>
</aside>
