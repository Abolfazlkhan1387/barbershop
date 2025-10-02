<?php
  $page = 'categories';
  require_once __DIR__.'/lib/i18n.php';
  require_once __DIR__.'/lib/db.php';
  $cats = db_fetch_categories();
  if ($cats === null) { $cats = include __DIR__.'/config/categories.php'; }
  $slug = isset($_GET['slug']) ? $_GET['slug'] : '';
  $cat = isset($cats[$slug]) ? $cats[$slug] : null;
  $title = $cat ? (isset($cat['i18n_key']) ? t($cat['i18n_key'], $cat['title']) : $cat['title']) : t('categories.title','دسته‌بندی‌ها');
  include __DIR__ . '/partials/header.php';
?>

    <main class="container section">
        <h1 class="section-title"><?php echo htmlspecialchars($title); ?></h1>
        <div class="grid-3" id="productGrid">
        <?php
          $rows = db_fetch_products_by_category($slug);
          if ($rows === null) {
            $rows = [
              [ 'id' => $slug.'-1', 'title' => isset($cat['i18n_key']) ? t('prod.'.$slug.'.1', ($cat['title'] ?? 'محصول').' ۱') : ($cat['title'] ?? 'محصول').' ۱', 'price' => 299000 ],
              [ 'id' => $slug.'-2', 'title' => isset($cat['i18n_key']) ? t('prod.'.$slug.'.2', ($cat['title'] ?? 'محصول').' ۲') : ($cat['title'] ?? 'محصول').' ۲', 'price' => 459000 ],
              [ 'id' => $slug.'-3', 'title' => isset($cat['i18n_key']) ? t('prod.'.$slug.'.3', ($cat['title'] ?? 'محصول').' ۳') : ($cat['title'] ?? 'محصول').' ۳', 'price' => 379000 ],
            ];
          }
          foreach ($rows as $p):
        ?>
            <article class="product-card" data-title="<?php echo htmlspecialchars($p['title']); ?>" data-price="<?php echo (int)$p['price']; ?>">
                <div class="thumb" role="img" aria-label="<?php echo htmlspecialchars($p['title']); ?>"></div>
                <h3><?php echo htmlspecialchars($p['title']); ?></h3>
                <p class="price"><span><?php echo number_format($p['price']); ?></span> <?php echo t('currency.toman','تومان'); ?></p>
                <button class="add-to-cart" data-id="<?php echo htmlspecialchars($p['id']); ?>"><?php echo t('btn.add_to_cart','افزودن به سبد'); ?></button>
            </article>
        <?php endforeach; ?>
        </div>
    </main>

<?php include __DIR__ . '/partials/footer.php'; ?>


