<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

function i18n_supported_locales() {
  return ['fa' => ['dir' => 'rtl', 'lang' => 'fa'], 'en' => ['dir' => 'ltr', 'lang' => 'en']];
}

function i18n_get_locale() {
  $default = 'fa';
  $supported = i18n_supported_locales();
  $loc = isset($_SESSION['locale']) ? $_SESSION['locale'] : $default;
  return isset($supported[$loc]) ? $loc : $default;
}

function i18n_set_locale($locale) {
  $supported = i18n_supported_locales();
  if (isset($supported[$locale])) { $_SESSION['locale'] = $locale; }
}

function i18n_toggle_locale() {
  $loc = i18n_get_locale();
  i18n_set_locale($loc === 'fa' ? 'en' : 'fa');
}

function i18n_load() {
  $loc = i18n_get_locale();
  $file = __DIR__ . '/../locales/' . $loc . '.php';
  if (is_file($file)) { return include $file; }
  return [];
}

function t($key, $fallback = '') {
  static $dict = null;
  if ($dict === null) { $dict = i18n_load(); }
  return isset($dict[$key]) ? $dict[$key] : ($fallback !== '' ? $fallback : $key);
}

function t_in($locale, $key, $fallback = '') {
  $file = __DIR__ . '/../locales/' . $locale . '.php';
  if (is_file($file)) {
    $dict = include $file;
    return isset($dict[$key]) ? $dict[$key] : ($fallback !== '' ? $fallback : $key);
  }
  return $fallback !== '' ? $fallback : $key;
}


