<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: /آرایشی/admin/login.php'); exit; }
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>پنل مدیریت | زیباآرا</title>
  <link rel="stylesheet" href="/آرایشی/assets/css/style.css">
</head>
<body class="container section">
  <h1 class="section-title">پنل مدیریت</h1>
  <p><a class="button" href="/آرایشی/admin/categories.php">مدیریت دسته‌بندی‌ها</a> <a class="button" href="/آرایشی/admin/products.php">مدیریت محصولات</a> <a class="button" href="/آرایشی/admin/logout.php">خروج</a></p>
</body>
</html>


