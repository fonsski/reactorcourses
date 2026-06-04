<?php

function get_categories(): array
{
    return db_all('SELECT * FROM categories ORDER BY name');
}

function get_materials(string $query = '', string $categoryId = ''): array
{
    $sql = 'SELECT m.*, c.title AS course_title, cat.name AS category_name
            FROM course_materials m
            JOIN courses c ON c.id = m.course_id
            LEFT JOIN categories cat ON cat.id = c.category_id
            WHERE 1=1';
    $params = [];

    if ($query !== '') {
        $sql .= ' AND (m.title LIKE ? OR m.content LIKE ?)';
        $params[] = '%' . $query . '%';
        $params[] = '%' . $query . '%';
    }

    if ($categoryId !== '') {
        $sql .= ' AND cat.id = ?';
        $params[] = (int) $categoryId;
    }

    return db_all($sql . ' ORDER BY m.id DESC', $params);
}

function get_material(int $id): ?array
{
    return db_one(
        'SELECT m.*, c.title AS course_title, cat.name AS category_name
         FROM course_materials m
         JOIN courses c ON c.id = m.course_id
         LEFT JOIN categories cat ON cat.id = c.category_id
         WHERE m.id = ?',
        [$id]
    );
}

function get_user_courses(int $userId, ?string $status = null): array
{
    $sql = 'SELECT c.*, uc.status, uc.progress, uc.started_at, uc.completed_at, cat.name AS category_name
            FROM user_courses uc
            JOIN courses c ON c.id = uc.course_id
            LEFT JOIN categories cat ON cat.id = c.category_id
            WHERE uc.user_id = ?';
    $params = [$userId];

    if ($status !== null) {
        $sql .= ' AND uc.status = ?';
        $params[] = $status;
    }

    return db_all($sql . ' ORDER BY uc.started_at DESC', $params);
}

function get_course(int $id, int $userId): ?array
{
    return db_one(
        'SELECT c.*, uc.status, uc.progress, cat.name AS category_name
         FROM courses c
         JOIN user_courses uc ON uc.course_id = c.id
         LEFT JOIN categories cat ON cat.id = c.category_id
         WHERE c.id = ? AND uc.user_id = ?',
        [$id, $userId]
    );
}

function get_course_materials(int $courseId): array
{
    return db_all('SELECT * FROM course_materials WHERE course_id = ? ORDER BY sort_order, id', [$courseId]);
}

function get_tests_for_user(int $userId): array
{
    return db_all(
        'SELECT t.*, c.title AS course_title, tr.score, tr.passed, tr.completed_at
         FROM tests t
         JOIN courses c ON c.id = t.course_id
         JOIN user_courses uc ON uc.course_id = c.id AND uc.user_id = ?
         LEFT JOIN test_results tr ON tr.test_id = t.id AND tr.user_id = ?
         ORDER BY t.id DESC',
        [$userId, $userId]
    );
}

function get_test(int $id): ?array
{
    return db_one('SELECT t.*, c.title AS course_title FROM tests t JOIN courses c ON c.id = t.course_id WHERE t.id = ?', [$id]);
}

function get_test_questions(int $testId): array
{
    $questions = db_all('SELECT * FROM questions WHERE test_id = ? ORDER BY id', [$testId]);

    foreach ($questions as &$question) {
        $question['answers'] = db_all('SELECT id, answer_text FROM answers WHERE question_id = ? ORDER BY id', [(int) $question['id']]);
    }

    return $questions;
}

function save_test_result(int $userId, int $testId, array $answers): array
{
    $questions = db_all('SELECT * FROM questions WHERE test_id = ?', [$testId]);
    $test = get_test($testId);
    $correct = 0;

    foreach ($questions as $question) {
        $right = array_map('intval', array_column(db_all('SELECT id FROM answers WHERE question_id = ? AND is_correct = 1', [(int) $question['id']]), 'id'));
        sort($right);

        $given = $answers[(string) $question['id']] ?? [];
        $given = is_array($given) ? array_map('intval', $given) : [(int) $given];
        sort($given);

        if ($right === $given) {
            $correct++;
        }
    }

    $total = max(count($questions), 1);
    $score = (int) round($correct / $total * 100);
    $passed = $score >= (int) ($test['passing_score'] ?? 70);

    db_exec_prepared(
        'INSERT INTO test_results (user_id, test_id, score, total_questions, passed, started_at, completed_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())',
        [$userId, $testId, $score, count($questions), $passed ? 1 : 0]
    );

    return ['score' => $score, 'correct' => $correct, 'total' => count($questions), 'passed' => $passed];
}

function user_stats(int $userId): array
{
    return [
        'progress' => db_one('SELECT COALESCE(ROUND(AVG(progress)), 0) AS value FROM user_courses WHERE user_id = ?', [$userId])['value'] ?? 0,
        'active_courses' => db_one('SELECT COUNT(*) AS value FROM user_courses WHERE user_id = ? AND status = "active"', [$userId])['value'] ?? 0,
        'passed_tests' => db_one('SELECT COUNT(*) AS value FROM test_results WHERE user_id = ? AND passed = 1', [$userId])['value'] ?? 0,
        'avg_score' => db_one('SELECT COALESCE(ROUND(AVG(score)), 0) AS value FROM test_results WHERE user_id = ?', [$userId])['value'] ?? 0,
    ];
}

function chart_data(int $userId): array
{
    return [
        'pie' => db_all('SELECT status AS label, COUNT(*) AS value FROM user_courses WHERE user_id = ? GROUP BY status', [$userId]),
        'line' => db_all('SELECT DATE(completed_at) AS label, ROUND(AVG(score)) AS value FROM test_results WHERE user_id = ? GROUP BY DATE(completed_at) ORDER BY label LIMIT 10', [$userId]),
        'bar' => db_all('SELECT u.name AS label, ROUND(AVG(tr.score)) AS value FROM test_results tr JOIN users u ON u.id = tr.user_id GROUP BY u.id, u.name ORDER BY value DESC LIMIT 8'),
    ];
}

function all_users(): array
{
    return db_all('SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON r.id = u.role_id ORDER BY u.created_at DESC');
}

function all_courses(): array
{
    return db_all('SELECT c.*, cat.name AS category_name FROM courses c LEFT JOIN categories cat ON cat.id = c.category_id ORDER BY c.created_at DESC');
}
