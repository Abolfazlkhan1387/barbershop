<?php
  if (!isset($page)) { $page = ''; }
  require_once __DIR__ . '/../lib/i18n.php';
  require_once __DIR__ . '/../lib/auth.php';
  if (isset($_GET['toggle_lang'])) { i18n_toggle_locale(); header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?')); exit; }
  $loc = i18n_get_locale();
  $meta = i18n_supported_locales()[$loc];
  $is_admin = auth_is_admin();
  $is_logged_in = auth_is_logged_in();
  $current_user = auth_get_current_user();
?>
<!DOCTYPE html>
<html lang="<?php echo htmlspecialchars($meta['lang']); ?>" dir="<?php echo htmlspecialchars($meta['dir']); ?>">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?php echo isset($title) ? htmlspecialchars($title) . ' | ' : ''; ?><?php echo t('site.brand','زیباآرا'); ?></title>
    <meta name="description" content="<?php echo t('meta.description','خرید آنلاین لوازم آرایشی، مراقبت پوست و مو با ارسال سریع و تضمین اصالت کالا.'); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Ccircle cx='32' cy='32' r='32' fill='%23e91e63'/%3E%3Cpath d='M20 36c6-2 8-10 12-10s6 8 12 10c-4 6-10 10-12 10s-8-4-12-10z' fill='white'/%3E%3C/svg%3E">
</head>
<body>
    <header class="site-header">
        <div class="topbar container">
            <div class="brand">
                <a class="logo" href="index.php" aria-label="<?php echo t('nav.home','خانه'); ?>">
                    <svg width="28" height="28" viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="32" fill="#e91e63"/><path d="M20 36c6-2 8-10 12-10s6 8 12 10c-4 6-10 10-12 10s-8-4-12-10z" fill="#fff"/></svg>
                    <span><?php echo t('site.brand','زیباآرا'); ?></span>
                </a>
            </div>
            <div class="search">
                <input id="searchInput" type="search" placeholder="<?php echo t('search.placeholder','جستجوی محصول...'); ?>" aria-label="<?php echo t('search.placeholder','جستجوی محصول...'); ?>">
                <div id="searchResults" class="search-results" role="listbox" aria-label="<?php echo t('search.results_label','نتایج جستجو'); ?>"></div>
            </div>
            <button id="cartButton" class="cart-button" aria-haspopup="dialog" aria-controls="miniCart" aria-label="<?php echo t('cart.button_label','سبد خرید'); ?>">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23ececf1' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01'/%3E%3C/svg%3E" alt="سبد خرید" class="cart-icon">
                <span id="cartCount" class="badge">0</span>
            </button>
        </div>
        <nav class="nav container" aria-label="<?php echo t('nav.aria_label','دسته‌بندی‌ها'); ?>">
            <button class="nav-toggle" id="navToggle" aria-expanded="false" aria-controls="navMenu">☰</button>
            <ul class="nav-menu" id="navMenu">
                <?php if (!$is_logged_in): ?>
                <li class="auth-buttons">
                    <a href="auth/login.php" class="auth-btn login-btn"><?php echo t('auth.login','ورود'); ?></a>
                    <a href="auth/register.php" class="auth-btn register-btn"><?php echo t('auth.register','ثبت نام'); ?></a>
                </li>
                <?php else: ?>
                <li class="user-menu">
                    <div class="user-dropdown">
                        <button class="user-avatar" id="userAvatar" aria-haspopup="true" aria-expanded="false" aria-label="<?php echo t('auth.user_menu','منوی کاربر'); ?>">
                            <div class="avatar-circle">
                                <span class="avatar-initial"><?php echo strtoupper(substr($current_user['username'], 0, 1)); ?></span>
                            </div>
                        </button>
                        <div class="user-dropdown-menu" id="userDropdownMenu" role="menu" aria-labelledby="userAvatar">
                            <a href="profile.php" class="dropdown-item" role="menuitem">
                                <span class="dropdown-icon">👤</span>
                                <?php echo t('auth.view_profile','مشاهده پروفایل'); ?>
                            </a>
                            <a href="auth/logout.php" class="dropdown-item" role="menuitem">
                                <span class="dropdown-icon">🚪</span>
                                <?php echo t('auth.logout','خروج'); ?>
                            </a>
                        </div>
                    </div>
                </li>
                <?php endif; ?>
                <li><a href="index.php" <?php echo $page==='home'? 'aria-current="page"':''; ?>><?php echo t('nav.home','خانه'); ?></a></li>
                <li><a href="categories.php" <?php echo $page==='categories'? 'aria-current="page"':''; ?>><?php echo t('nav.products','محصولات'); ?></a></li>
                <li><a href="contact.php" <?php echo $page==='contact'? 'aria-current="page"':''; ?>><?php echo t('nav.contact','تماس با ما'); ?></a></li>
                <?php if ($is_admin): ?>
                <li><a href="admin/dashboard.php" <?php echo $page==='admin'? 'aria-current="page"':''; ?>><?php echo t('nav.admin','پنل مدیریت'); ?></a></li>
                <?php endif; ?>
                <?php $isFa = (strpos($loc, 'fa') === 0); ?>
                <li class="lang-dropdown">
                    <button class="lang-toggle" aria-haspopup="true" aria-expanded="false" aria-label="<?php echo t('lang.switch_label','Switch language'); ?>">
                        <span class="lang-trigger-label"><?php echo $isFa ? 'زبان / Language' : 'Language / زبان'; ?></span>
                        <span class="caret" aria-hidden="true"></span>
                    </button>
                    <ul class="lang-menu" role="menu" aria-label="<?php echo t('lang.menu_label','Languages'); ?>">
                        <li role="none">
                            <?php if ($isFa) { ?>
                                <span role="menuitem" aria-current="true" class="lang-item active"><span class="flag flag-fa" aria-hidden="true"></span>FA — فارسی</span>
                            <?php } else { ?>
                                <a role="menuitem" class="lang-item" href="?toggle_lang=1"><span class="flag flag-fa" aria-hidden="true"></span>FA — فارسی</a>
                            <?php } ?>
                        </li>
                        <li role="none">
                            <?php if (!$isFa) { ?>
                                <span role="menuitem" aria-current="true" class="lang-item active"><span class="flag flag-en" aria-hidden="true"></span>EN — English</span>
                            <?php } else { ?>
                                <a role="menuitem" class="lang-item" href="?toggle_lang=1"><span class="flag flag-en" aria-hidden="true"></span>EN — English</a>
                            <?php } ?>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </header>


