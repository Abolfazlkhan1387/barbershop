<?php
  $title = 'خانه';
  $page = 'home';
  require_once __DIR__ . '/lib/i18n.php';
  include __DIR__ . '/partials/header.php';
?>

    <main id="content">
        <section class="hero" style="background:
            radial-gradient(800px 480px at 10% 0%, rgba(233,30,99,.25), transparent 60%),
            radial-gradient(800px 560px at 90% 10%, rgba(118,69,217,.25), transparent 60%),
            url('makeup-hero.jpg') center/cover no-repeat;">
            <div class="container hero-inner">
                <div>
                    <h1><?php echo t('hero.title','زیبایی حرفه‌ای، انتخاب هوشمند'); ?></h1>
                    <p><?php echo t('hero.subtitle','منتخب‌ترین لوازم آرایشی و محصولات مراقبت از پوست و مو، با تضمین اصالت و ارسال سریع'); ?></p>
                    <a href="categories.php" class="button primary"><?php echo t('hero.cta','مشاهده محصولات'); ?></a>
                </div>
                
            </div>
        </section>

        <!-- Animated info sections with explicit background images -->
        <section class="section fade-section">
            <div class="fade-bg" style="background:
                radial-gradient(700px 420px at 12% 10%, rgba(233,30,99,.35), transparent 60%),
                radial-gradient(600px 360px at 88% 20%, rgba(118,69,217,.35), transparent 60%),
                url('bg1.jpg') center/cover no-repeat;
            "></div>
            <div class="container">
                <h2 class="section-title fade-item"><?php echo t('home.s1.title','اصالت کالا و ارسال سریع'); ?></h2>
                <p class="fade-item" style="max-width:58ch; color:#8a8fa3"><?php echo t('home.s1.body','تمام محصولات با تضمین اصالت ارائه می‌شوند و سفارش شما در کوتاه‌ترین زمان بسته‌بندی و ارسال خواهد شد.'); ?></p>
            </div>
        </section>

        <section class="section fade-section">
            <div class="fade-bg" style="background:
                radial-gradient(680px 420px at 80% 0%, rgba(31,162,255,.35), transparent 60%),
                radial-gradient(560px 380px at 20% 30%, rgba(233,30,99,.30), transparent 60%),
                url('eyes.jpg') center/cover no-repeat;
            "></div>
            <div class="container">
                <h2 class="section-title fade-item"><?php echo t('home.s2.title','مشاوره تخصصی زیبایی'); ?></h2>
                <p class="fade-item" style="max-width:58ch; color:#8a8fa3"><?php echo t('home.s2.body','با راهنمایی کارشناسان ما، محصول مناسب پوست و سلیقه خود را انتخاب کنید و تجربه خرید لذت‌بخشی داشته باشید.'); ?></p>
            </div>
        </section>

        <section class="section fade-section">
            <div class="fade-bg" style="background:
                radial-gradient(620px 360px at 15% 20%, rgba(118,69,217,.35), transparent 60%),
                radial-gradient(620px 420px at 85% 10%, rgba(255,193,7,.25), transparent 60%),
                url('rozhelab.jpg') center/cover no-repeat;
            "></div>
            <div class="container">
                <h2 class="section-title fade-item"><?php echo t('home.s3.title','تخفیف‌های ویژه و وفاداری'); ?></h2>
                <p class="fade-item" style="max-width:58ch; color:#8a8fa3"><?php echo t('home.s3.body','با عضویت در باشگاه مشتریان، از امتیازها و پیشنهادهای انحصاری بهره‌مند شوید.'); ?></p>
            </div>
        </section>

        

        

        
    </main>

<?php include __DIR__ . '/partials/footer.php'; ?>


