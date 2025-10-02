<?php
  $title = 'دسته‌بندی‌ها';
  $page = 'categories';
  require_once __DIR__.'/lib/i18n.php';
  require_once __DIR__.'/lib/db.php';
  $cats = db_fetch_categories();
  if ($cats === null) { $cats = include __DIR__.'/config/categories.php'; }
  include __DIR__ . '/partials/header.php';
?>

    <main class="container section">
        <h1 class="section-title"><?php echo t('categories.title','دسته‌بندی‌ها'); ?></h1>
        <div class="grid-3">
        <?php foreach ($cats as $slug => $cat): ?>
            <a href="category.php?slug=<?php echo urlencode($slug); ?>" class="category-card has-image" style="background-image:url('<?php echo htmlspecialchars($cat['image']); ?>')"><?php echo htmlspecialchars($cat['title']); ?></a>
        <?php endforeach; ?>
        </div>
    </main>

<?php include __DIR__ . '/partials/footer.php'; ?>


