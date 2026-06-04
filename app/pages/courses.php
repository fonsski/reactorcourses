<?php
$title = 'Мои курсы';
$user = current_user();
$activeCourses = get_user_courses((int) $user['id'], 'active');
$archiveCourses = array_merge(get_user_courses((int) $user['id'], 'completed'), get_user_courses((int) $user['id'], 'cancelled'));
include __DIR__ . '/../components/header.php';
?>
<main class="content">
    <div class="tabs">
        <button class="active" data-tab-button="active">Текущие</button>
        <button data-tab-button="archive">Архив</button>
    </div>
    <section class="cards course-grid" data-tab="active">
        <?php foreach ($activeCourses as $course): include __DIR__ . '/../components/card_course.php'; endforeach; ?>
    </section>
    <section class="cards course-grid hidden" data-tab="archive">
        <?php foreach ($archiveCourses as $course): include __DIR__ . '/../components/card_course.php'; endforeach; ?>
    </section>
</main>
<?php include __DIR__ . '/../components/footer.php'; ?>
