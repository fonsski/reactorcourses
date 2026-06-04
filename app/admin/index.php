<?php
$title = 'Админ-панель';
$users = all_users();
$courses = all_courses();
$charts = chart_data((int) current_user()['id']);
include __DIR__ . '/../components/header.php';
?>
<main class="content">
    <section class="metric-grid">
        <div class="metric"><span>Пользователи</span><strong><?= count($users) ?></strong></div>
        <div class="metric"><span>Курсы</span><strong><?= count($courses) ?></strong></div>
        <div class="metric"><span>Материалы</span><strong><?= count(get_materials()) ?></strong></div>
        <div class="metric"><span>Категории</span><strong><?= count(get_categories()) ?></strong></div>
    </section>
    <section class="grid two">
        <div class="panel">
            <div class="section-title"><h2>Последние пользователи</h2><a href="index.php?page=admin-users">Управлять</a></div>
            <div class="compact-list">
                <?php foreach (array_slice($users, 0, 6) as $row): ?>
                    <a href="index.php?page=admin-users"><strong><?= e($row['name']) ?></strong><span><?= e($row['role_name']) ?> · <?= e($row['position']) ?></span></a>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="panel">
            <div class="section-title"><h2>Курсы</h2><a href="index.php?page=admin-courses">Управлять</a></div>
            <div class="compact-list">
                <?php foreach (array_slice($courses, 0, 6) as $row): ?>
                    <a href="index.php?page=admin-courses"><strong><?= e($row['title']) ?></strong><span><?= e($row['category_name']) ?></span></a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php include __DIR__ . '/../components/footer.php'; ?>
