<?php
$title = 'Управление материалами';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $fileName = '';
    if (!empty($_FILES['file']['name']) && is_uploaded_file($_FILES['file']['tmp_name'])) {
        $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $_FILES['file']['name']);
        move_uploaded_file($_FILES['file']['tmp_name'], UPLOAD_DIR . $safeName);
        $fileName = $safeName;
    }

    db_exec_prepared('INSERT INTO course_materials (course_id, title, content, file_path, sort_order) VALUES (?, ?, ?, ?, ?)', [
        (int) ($_POST['course_id'] ?? 1),
        trim($_POST['title'] ?? ''),
        trim($_POST['content'] ?? ''),
        $fileName,
        (int) ($_POST['sort_order'] ?? 100),
    ]);
    redirect('admin-materials');
}

$materials = get_materials();
$courses = all_courses();
include __DIR__ . '/../components/header.php';
?>
<main class="content">
    <section class="panel form-panel">
        <h2>Добавить материал</h2>
        <form class="form-grid" method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input name="title" placeholder="Название" required>
            <select name="course_id"><?php foreach ($courses as $course): ?><option value="<?= (int) $course['id'] ?>"><?= e($course['title']) ?></option><?php endforeach; ?></select>
            <input type="number" name="sort_order" value="100" placeholder="Порядок">
            <input type="file" name="file" accept=".pdf,.doc,.docx,.png,.jpg,.jpeg,.mp4">
            <textarea name="content" placeholder="Текст материала"></textarea>
            <button class="button" type="submit">Добавить</button>
        </form>
    </section>
    <section class="cards material-grid">
        <?php foreach ($materials as $material): include __DIR__ . '/../components/card_material.php'; endforeach; ?>
    </section>
</main>
<?php include __DIR__ . '/../components/footer.php'; ?>
