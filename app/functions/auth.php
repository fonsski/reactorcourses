<?php

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    return db_one(
        'SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON r.id = u.role_id WHERE u.id = ?',
        [(int) $_SESSION['user_id']]
    );
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function is_admin(): bool
{
    $user = current_user();
    return ($user['role_name'] ?? '') === 'admin';
}

function login_user(string $email, string $password): bool
{
    $user = db_one(
        'SELECT u.*, r.name AS role_name FROM users u JOIN roles r ON r.id = u.role_id WHERE u.email = ?',
        [$email]
    );

    if (!$user || !(int) $user['is_active'] || !password_verify($password, $user['password'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    return true;
}

function logout_user(): never
{
    $_SESSION = [];
    session_destroy();
    redirect('login');
}
