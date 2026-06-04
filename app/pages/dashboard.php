<?php
$title = 'Рабочий стол';
$user = current_user();
$stats = user_stats((int) $user['id']);
$courses = array_slice(get_user_courses((int) $user['id'], 'active'), 0, 4);
$materials = array_slice(get_materials(), 0, 4);
$tests = array_slice(get_tests_for_user((int) $user['id']), 0, 3);
$charts = chart_data((int) $user['id']);
include __DIR__ . '/../components/header.php';
?>
<main class="content">
    <section class="metric-grid">
        <div class="metric"><span>Средний прогресс</span><strong><?= (int) $stats['progress'] ?>%</strong></div>
        <div class="metric"><span>Активные курсы</span><strong><?= (int) $stats['active_courses'] ?></strong></div>
        <div class="metric"><span>Пройдено тестов</span><strong><?= (int) $stats['passed_tests'] ?></strong></div>
        <div class="metric"><span>Средний балл</span><strong><?= (int) $stats['avg_score'] ?>%</strong></div>
    </section>

    <section class="grid two">
        <div class="panel">
            <div class="section-title"><h2>Текущие курсы</h2><a href="index.php?page=courses">Все</a></div>
            <div class="cards">
                <?php foreach ($courses as $course): include __DIR__ . '/../components/card_course.php'; endforeach; ?>
            </div>
        </div>
        <div class="panel">
            <div class="section-title"><h2>Успеваемость</h2><span class="badge">Live</span></div>
            <canvas class="chart" data-chart="line"></canvas>
        </div>
    </section>

    <section class="grid two">
        <div class="panel">
            <div class="section-title"><h2>Последние материалы</h2><a href="index.php?page=materials">Открыть</a></div>
            <div class="compact-list">
                <?php foreach ($materials as $material): ?>
                    <a href="index.php?page=material&id=<?= (int) $material['id'] ?>">
                        <strong><?= e($material['title']) ?></strong>
                        <span><?= e($material['category_name']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="panel">
            <div class="section-title"><h2>Ближайшие тесты</h2><a href="index.php?page=tests">Все</a></div>
            <div class="compact-list">
                <?php foreach ($tests as $test): ?>
                    <a href="index.php?page=test&id=<?= (int) $test['id'] ?>">
                        <strong><?= e($test['title']) ?></strong>
                        <span><?= (int) $test['time_limit'] ?> мин · <?= e($test['course_title']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php include __DIR__ . '/../components/footer.php'; ?>
