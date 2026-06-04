<?php
$test = get_test((int) ($_GET['id'] ?? 0));
if (!$test) { http_response_code(404); exit('Тест не найден'); }
$title = $test['title'];
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $result = save_test_result((int) current_user()['id'], (int) $test['id'], $_POST['answers'] ?? []);
}

$questions = get_test_questions((int) $test['id']);
include __DIR__ . '/../components/header.php';
?>
<main class="content narrow">
    <?php if ($result): ?>
        <div class="result-box">
            <h2><?= $result['passed'] ? 'Тест пройден' : 'Нужно повторить' ?></h2>
            <p>Ваш результат: <strong><?= (int) $result['score'] ?>%</strong>, правильных ответов <?= (int) $result['correct'] ?> из <?= (int) $result['total'] ?>.</p>
        </div>
    <?php endif; ?>

    <form class="test-form" method="post" data-test-timer="<?= (int) $test['time_limit'] ?>">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        <div class="test-head">
            <div><h2><?= e($test['title']) ?></h2><p><?= e($test['description']) ?></p></div>
            <div class="timer" data-timer><?= (int) $test['time_limit'] ?>:00</div>
        </div>
        <?php foreach ($questions as $index => $question): ?>
            <fieldset class="question">
                <legend><?= $index + 1 ?>. <?= e($question['question_text']) ?></legend>
                <?php foreach ($question['answers'] as $answer): ?>
                    <label class="answer">
                        <input type="<?= $question['question_type'] === 'multiple' ? 'checkbox' : 'radio' ?>" name="answers[<?= (int) $question['id'] ?>]<?= $question['question_type'] === 'multiple' ? '[]' : '' ?>" value="<?= (int) $answer['id'] ?>">
                        <?= e($answer['answer_text']) ?>
                    </label>
                <?php endforeach; ?>
            </fieldset>
        <?php endforeach; ?>
        <button class="button" type="submit">Завершить тест</button>
    </form>
</main>
<?php include __DIR__ . '/../components/footer.php'; ?>
