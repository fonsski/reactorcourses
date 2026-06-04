<?php $user = current_user(); ?>
<!doctype html>
<html lang="ru" data-theme="<?= e($_COOKIE['theme'] ?? 'light') ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? APP_NAME) ?> | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <?php if (is_logged_in()): ?>
        <?php include __DIR__ . '/sidebar.php'; ?>
    <?php endif; ?>
    <div class="main-area">
        <?php if (is_logged_in()): ?>
            <?php include __DIR__ . '/topbar.php'; ?>
        <?php endif; ?>
