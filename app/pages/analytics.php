<?php
$title = 'Аналитика';
$user = current_user();
$stats = user_stats((int) $user['id']);
$charts = chart_data((int) $user['id']);
include __DIR__ . '/../components/header.php';
?>
<main class="content">
    <section class="metric-grid">
        <div class="metric"><span>Завершенность</span><strong><?= (int) $stats['progress'] ?>%</strong></div>
        <div class="metric"><span>Средний балл</span><strong><?= (int) $stats['avg_score'] ?>%</strong></div>
        <div class="metric"><span>Тесты</span><strong><?= (int) $stats['passed_tests'] ?></strong></div>
        <div class="metric"><span>Курсы</span><strong><?= (int) $stats['active_courses'] ?></strong></div>
    </section>
    <section class="grid three">
        <div class="panel"><h2>Статусы курсов</h2><canvas class="chart" data-chart="pie"></canvas></div>
        <div class="panel"><h2>Динамика</h2><canvas class="chart" data-chart="line"></canvas></div>
        <div class="panel"><h2>Рейтинг</h2><canvas class="chart" data-chart="bar"></canvas></div>
    </section>
</main>
<?php include __DIR__ . '/../components/footer.php'; ?>
