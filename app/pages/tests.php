<?php
$title = 'Тестирование';
$tests = get_tests_for_user((int) current_user()['id']);
include __DIR__ . '/../components/header.php';
?>
<main class="content">
    <section class="table-panel">
        <table>
            <thead><tr><th>Тест</th><th>Курс</th><th>Время</th><th>Результат</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($tests as $test): ?>
                <tr>
                    <td><?= e($test['title']) ?></td>
                    <td><?= e($test['course_title']) ?></td>
                    <td><?= (int) $test['time_limit'] ?> мин</td>
                    <td><?= $test['score'] !== null ? (int) $test['score'] . '%' : 'Не пройден' ?></td>
                    <td><a class="button small" href="index.php?page=test&id=<?= (int) $test['id'] ?>">Запустить</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</main>
<?php include __DIR__ . '/../components/footer.php'; ?>
