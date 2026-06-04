<?php
$title = 'Учебные материалы';
$query = trim($_GET['q'] ?? '');
$selectedCategory = $_GET['category'] ?? '';
$materials = get_materials($query, $selectedCategory);
$categories = get_categories();
include __DIR__ . '/../components/header.php';
?>
<main class="content">
    <form class="toolbar" method="get">
        <input type="hidden" name="page" value="materials">
        <input name="q" value="<?= e($query) ?>" placeholder="Поиск по материалам">
        <select name="category">
            <option value="">Все категории</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= (int) $category['id'] ?>" <?= (string) $category['id'] === (string) $selectedCategory ? 'selected' : '' ?>><?= e($category['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="button" type="submit">Найти</button>
    </form>
    <section class="cards material-grid">
        <?php foreach ($materials as $material): include __DIR__ . '/../components/card_material.php'; endforeach; ?>
    </section>
</main>
<?php include __DIR__ . '/../components/footer.php'; ?>
