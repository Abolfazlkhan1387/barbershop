<?php
  $title = 'محصولات';
  $page = 'products';
  require_once __DIR__ . '/lib/i18n.php';
  include __DIR__ . '/partials/header.php';
?>

    <main class="container section">
        <h1 class="section-title"><?php echo t('products.title','همه محصولات'); ?></h1>
        <div class="grid-3" id="productGrid">
            <article class="product-card" data-title="<?php echo t('prod.lips.1','رژ لب مایع مات'); ?>" data-price="289000">
                <div class="thumb" role="img" aria-label="<?php echo t('prod.lips.1','رژ لب مایع مات'); ?>"></div>
                <h3><?php echo t('prod.lips.1','رژ لب مایع مات'); ?></h3>
                <p class="price"><span>289,000</span> <?php echo t('currency.toman','تومان'); ?></p>
                <button class="add-to-cart" data-id="p1"><?php echo t('btn.add_to_cart','افزودن به سبد'); ?></button>
            </article>
            <article class="product-card" data-title="<?php echo t('prod.eyes.1','ریمل حجم‌دهنده'); ?>" data-price="349000">
                <div class="thumb" role="img" aria-label="<?php echo t('prod.eyes.1','ریمل حجم‌دهنده'); ?>"></div>
                <h3><?php echo t('prod.eyes.1','ریمل حجم‌دهنده'); ?></h3>
                <p class="price"><span>349,000</span> <?php echo t('currency.toman','تومان'); ?></p>
                <button class="add-to-cart" data-id="p2"><?php echo t('btn.add_to_cart','افزودن به سبد'); ?></button>
            </article>
            <article class="product-card" data-title="<?php echo t('prod.face.1','کرم پودر سبک'); ?>" data-price="519000">
                <div class="thumb" role="img" aria-label="<?php echo t('prod.face.1','کرم پودر سبک'); ?>"></div>
                <h3><?php echo t('prod.face.1','کرم پودر سبک'); ?></h3>
                <p class="price"><span>519,000</span> <?php echo t('currency.toman','تومان'); ?></p>
                <button class="add-to-cart" data-id="p3"><?php echo t('btn.add_to_cart','افزودن به سبد'); ?></button>
            </article>
            <article class="product-card" data-title="<?php echo t('prod.skin.1','سرم ویتامین C'); ?>" data-price="689000">
                <div class="thumb" role="img" aria-label="<?php echo t('prod.skin.1','سرم ویتامین C'); ?>"></div>
                <h3><?php echo t('prod.skin.1','سرم ویتامین C'); ?></h3>
                <p class="price"><span>689,000</span> <?php echo t('currency.toman','تومان'); ?></p>
                <button class="add-to-cart" data-id="p4"><?php echo t('btn.add_to_cart','افزودن به سبد'); ?></button>
            </article>
        </div>
    </main>

<?php include __DIR__ . '/partials/footer.php'; ?>


