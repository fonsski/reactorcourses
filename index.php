<?php
session_start();

require_once __DIR__ . '/app/functions/config.php';
require_once __DIR__ . '/app/functions/db.php';
require_once __DIR__ . '/app/functions/security.php';
require_once __DIR__ . '/app/functions/auth.php';
require_once __DIR__ . '/app/functions/data.php';

$page = $_GET['page'] ?? 'dashboard';
$publicPages = ['login'];

if (!is_logged_in() && !in_array($page, $publicPages, true)) {
    redirect('login');
}

if ($page === 'logout') {
    logout_user();
}

if (str_starts_with($page, 'admin') && !is_admin()) {
    http_response_code(403);
    exit('Доступ запрещен');
}

$routes = [
    'login' => __DIR__ . '/app/pages/login.php',
    'dashboard' => __DIR__ . '/app/pages/dashboard.php',
    'materials' => __DIR__ . '/app/pages/materials.php',
    'material' => __DIR__ . '/app/pages/material.php',
    'courses' => __DIR__ . '/app/pages/courses.php',
    'course' => __DIR__ . '/app/pages/course.php',
    'tests' => __DIR__ . '/app/pages/tests.php',
    'test' => __DIR__ . '/app/pages/test.php',
    'analytics' => __DIR__ . '/app/pages/analytics.php',
    'profile' => __DIR__ . '/app/pages/profile.php',
    'admin' => __DIR__ . '/app/admin/index.php',
    'admin-users' => __DIR__ . '/app/admin/users.php',
    'admin-courses' => __DIR__ . '/app/admin/courses.php',
    'admin-materials' => __DIR__ . '/app/admin/materials.php',
    'admin-tests' => __DIR__ . '/app/admin/tests.php',
];

$pageFile = $routes[$page] ?? null;

if (!$pageFile || !file_exists($pageFile)) {
    http_response_code(404);
    $title = 'Страница не найдена';
    include __DIR__ . '/app/components/header.php';
    echo '<main class="content"><div class="empty-state"><h1>404</h1><p>Страница не найдена.</p></div></main>';
    include __DIR__ . '/app/components/footer.php';
    exit;
}

include $pageFile;
