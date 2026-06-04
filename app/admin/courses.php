<?php
$title = 'Управление курсами';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $titleInput = trim($_POST['title'] ?? '');
    if ($titleInput !== '') {
        db_exec_prepared('INSERT INTO courses (category_id, title, description, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())', [
            (int) ($_POST['category_id'] ?? 1),
            $titleInput,
            trim($_POST['description'] ?? ''),
        ]);
        redirect('admin-courses');
    }
}

$courses = all_courses();
$categories = get_categories();
include __DIR__ . '/../components/header.php';
?>
<main class="content">
    <section class="panel form-panel">
        <h2>Создать курс</h2>
        <form class="form-grid" method="post">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input name="title" placeholder="Название курса" required>
            <select name="category_id">
                <?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>"><?= e($category['name']) ?></option><?php endforeach; ?>
            </select>
            <textarea name="description" placeholder="Описание"></textarea>
            <button class="button" type="submit">Создать</button>
        </form>
    </section>
    <section class="cards course-grid">
        <?php foreach ($courses as $course): ?>
            <article class="course-card"><span class="badge"><?= e($course['category_name']) ?></span><h3><?= e($course['title']) ?></h3><p><?= e($course['description']) ?></p></article>
        <?php endforeach; ?>
    </section>
</main>
<?php include __DIR__ . '/../components/footer.php'; ?>
