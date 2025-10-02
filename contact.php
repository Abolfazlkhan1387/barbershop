<?php
  $title = 'تماس با ما';
  $page = 'contact';
  require_once __DIR__ . '/lib/i18n.php';
  include __DIR__ . '/partials/header.php';
?>

    <main class="container section">
        <h1 class="section-title"><?php echo t('contact.title','تماس با ما'); ?></h1>
        <form id="contactForm" class="contact-form" novalidate>
            <div class="form-row">
                <label for="name"><?php echo t('contact.name','نام و نام خانوادگی'); ?></label>
                <input id="name" name="name" autocomplete="name" required>
            </div>
            <div class="form-row">
                <label for="email"><?php echo t('contact.email','ایمیل'); ?></label>
                <input id="email" name="email" type="email" autocomplete="email" required>
            </div>
            <div class="form-row">
                <label for="message"><?php echo t('contact.message','پیام'); ?></label>
                <textarea id="message" name="message" rows="5" required></textarea>
            </div>
            <button class="button primary" type="submit"><?php echo t('contact.send','ارسال پیام'); ?></button>
            <p class="form-note" id="formNote" role="status" aria-live="polite"></p>
        </form>
    </main>

<?php include __DIR__ . '/partials/footer.php'; ?>


