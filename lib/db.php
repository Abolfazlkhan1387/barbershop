<?php
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/i18n.php';

function db_get_connection() {
  static $pdo = null;
  if ($pdo !== null) return $pdo;
  $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
  try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return $pdo;
  } catch (Throwable $e) {
    return null; // fallback to file-based data
  }
}

// Alias for compatibility with auth.php
function db_connect() {
  return db_get_connection();
}

function db_fetch_categories() {
  $pdo = db_get_connection();
  if (!$pdo) return null;
  try {
    $stmt = $pdo->query('SELECT slug, title_fa, title_en, image_url AS image FROM categories ORDER BY sort_order, id');
    $rows = $stmt->fetchAll();
    $out = [];
    $loc = i18n_get_locale();
    foreach ($rows as $r) {
      $title = ($loc === 'fa') ? ($r['title_fa'] ?? '') : ($r['title_en'] ?? '');
      if ($title === '') { $title = $r['title_fa'] ?: ($r['title_en'] ?: $r['slug']); }
      $out[$r['slug']] = ['title' => $title, 'image' => $r['image']];
    }
    return $out;
  } catch (Throwable $e) {
    return null;
  }
}

function db_fetch_products_by_category($slug) {
  $pdo = db_get_connection();
  if (!$pdo) return null;
  try {
    $stmt = $pdo->prepare('SELECT id, title_fa, title_en, price FROM products WHERE category_slug = ? ORDER BY id DESC');
    $stmt->execute([$slug]);
    $rows = $stmt->fetchAll();
    $loc = i18n_get_locale();
    foreach ($rows as &$r) {
      $title = ($loc === 'fa') ? ($r['title_fa'] ?? '') : ($r['title_en'] ?? '');
      if ($title === '') { $title = $r['title_fa'] ?: ($r['title_en'] ?: 'محصول'); }
      $r = [ 'id' => (string)$r['id'], 'title' => $title, 'price' => (int)$r['price'] ];
    }
    unset($r);
    return $rows;
  } catch (Throwable $e) { return null; }
}


