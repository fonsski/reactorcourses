<?php
$user = current_user();
$course = get_course((int) ($_GET['id'] ?? 0), (int) $user['id']);
if (!$course) { http_response_code(404); exit('Курс не найден'); }
$materials = get_course_materials((int) $course['id']);
$title = $course['title'];
include __DIR__ . '/../components/header.php';
?>
<main class="content narrow">
    <article class="reader">
        <span class="badge"><?= e($course['category_name']) ?></span>
        <h2><?= e($course['title']) ?></h2>
        <p><?= e($course['description']) ?></p>
        <div class="progress large"><span style="width: <?= (int) $course['progress'] ?>%"></span></div>
    </article>
    <section class="panel">
        <div class="section-title"><h2>Материалы курса</h2></div>
        <div class="compact-list">
            <?php foreach ($materials as $material): ?>
                <a href="index.php?page=material&id=<?= (int) $material['id'] ?>">
                    <strong><?= e($material['title']) ?></strong>
                    <span><?= e(mb_substr(strip_tags($material['content']), 0, 90)) ?>...</span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php include __DIR__ . '/../components/footer.php'; ?>
