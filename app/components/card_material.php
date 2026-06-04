<article class="material-card">
    <span class="badge"><?= e($material['category_name'] ?? 'Материал') ?></span>
    <h3><?= e($material['title']) ?></h3>
    <p><?= e(mb_substr(strip_tags($material['content']), 0, 130)) ?>...</p>
    <div class="card-foot">
        <small><?= e($material['course_title'] ?? '') ?></small>
        <a class="button small ghost" href="index.php?page=material&id=<?= (int) $material['id'] ?>">Смотреть</a>
    </div>
</article>
