<?php
$material = get_material((int) ($_GET['id'] ?? 0));
if (!$material) { http_response_code(404); exit('Материал не найден'); }
$title = $material['title'];
include __DIR__ . '/../components/header.php';
?>
<main class="content narrow">
    <article class="reader">
        <span class="badge"><?= e($material['category_name']) ?></span>
        <h2><?= e($material['title']) ?></h2>
        <p class="muted"><?= e($material['course_title']) ?></p>
        <div class="reader-content"><?= nl2br(e($material['content'])) ?></div>
        <?php if ($material['file_path']): ?>
            <a class="button" href="<?= e(UPLOAD_URL . $material['file_path']) ?>" download>Скачать файл</a>
        <?php endif; ?>
    </article>
</main>
<?php include __DIR__ . '/../components/footer.php'; ?>
