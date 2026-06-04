<header class="topbar">
    <button class="icon-button only-mobile" type="button" data-sidebar-toggle>☰</button>
    <div>
        <p class="eyebrow">Портал обучения</p>
        <h1><?= e($title ?? 'Рабочий стол') ?></h1>
    </div>
    <div class="topbar-actions">
        <button class="theme-toggle" type="button" data-theme-toggle>Тема</button>
        <div class="user-chip">
            <span><?= e(mb_substr($user['name'] ?? 'U', 0, 1)) ?></span>
            <div>
                <strong><?= e($user['name'] ?? '') ?></strong>
                <small><?= e($user['position'] ?? '') ?></small>
            </div>
        </div>
    </div>
</header>
