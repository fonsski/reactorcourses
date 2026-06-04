<?php
$title = 'Управление тестами';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $testTitle = trim($_POST['title'] ?? '');
    if ($testTitle !== '') {
        db_exec_prepared('INSERT INTO tests (course_id, title, description, time_limit, passing_score) VALUES (?, ?, ?, ?, ?)', [
            (int) ($_POST['course_id'] ?? 1),
            $testTitle,
            trim($_POST['description'] ?? ''),
            (int) ($_POST['time_limit'] ?? 20),
            (int) ($_POST['passing_score'] ?? 70),
        ]);
        redirect('admin-tests');
    }
}

$tests = db_all('SELECT t.*, c.title AS course_title FROM tests t JOIN courses c ON c.id = t.course_id ORDER BY t.id DESC');
$courses = all_courses();
include __DIR__ . '/../components/header.php';
?>
<main class="content">
    <section class="panel form-panel">
        <h2>Создать тест</h2>
        <form class="form-grid" method="post">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input name="title" placeholder="Название теста" required>
            <select name="course_id"><?php foreach ($courses as $course): ?><option value="<?= (int) $course['id'] ?>"><?= e($course['title']) ?></option><?php endforeach; ?></select>
            <input type="number" name="time_limit" value="20" placeholder="Минуты">
            <input type="number" name="passing_score" value="70" placeholder="Проходной балл">
            <textarea name="description" placeholder="Описание"></textarea>
            <button class="button" type="submit">Создать</button>
        </form>
    </section>
    <section class="table-panel">
        <table>
            <thead><tr><th>Тест</th><th>Курс</th><th>Время</th><th>Проходной балл</th></tr></thead>
            <tbody>
            <?php foreach ($tests as $test): ?>
                <tr><td><?= e($test['title']) ?></td><td><?= e($test['course_title']) ?></td><td><?= (int) $test['time_limit'] ?> мин</td><td><?= (int) $test['passing_score'] ?>%</td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</main>
<?php include __DIR__ . '/../components/footer.php'; ?>
