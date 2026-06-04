<article class="course-card">
    <div class="card-head">
        <span class="badge"><?= e($course['category_name'] ?? 'Обучение') ?></span>
        <span class="status"><?= e($course['status'] ?? '') ?></span>
    </div>
    <h3><?= e($course['title']) ?></h3>
    <p><?= e($course['description']) ?></p>
    <div class="progress">
        <span style="width: <?= (int) $course['progress'] ?>%"></span>
    </div>
    <div class="card-foot">
        <small><?= (int) $course['progress'] ?>% завершено</small>
        <a class="button small" href="index.php?page=course&id=<?= (int) $course['id'] ?>">Открыть</a>
    </div>
</article>
