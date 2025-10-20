<?php
$loggedIn = isset($_SESSION['user']);
$userName = $loggedIn ? $_SESSION['user']['name'] : null;
$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>فروشگاه قهوه</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .btn.nav-link {
            padding: 0.625rem 1.5rem !important;
            color: #fff !important;
        }
        .navbar .nav-link.btn:hover::after {
            transform: scaleX(0);
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="/">
            <img src="images/coffee-logo.svg" alt="logo" width="36" height="36" class="me-2">
            <span class="animate-in">قهوه‌خانه</span>
        </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div id="navMain" class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto align-items-center">
        <li class="nav-item mx-1"><a href="index.php" class="nav-link">محصولات</a></li>
        <li class="nav-item mx-1"><a href="index.php?controller=blog&action=index" class="nav-link">بلاگ</a></li>
        <li class="nav-item mx-1"><a href="index.php?controller=cart&action=index" class="nav-link"><i class="bi bi-basket me-1"></i>سبد خرید</a></li>
      </ul>
      <ul class="navbar-nav align-items-center">
        <?php if ($loggedIn): ?>
          <li class="nav-item mx-1"><span class="nav-link"><i class="bi bi-person-circle me-1"></i>سلام، <?= htmlspecialchars($userName) ?></span></li>
          <li class="nav-item mx-1"><a href="index.php?controller=auth&action=logout" class="nav-link">خروج</a></li>
        <?php else: ?>
          <li class="nav-item mx-1"><a href="index.php?controller=auth&action=login" class="nav-link">ورود</a></li>
          <li class="nav-item mx-1"><a href="index.php?controller=auth&action=register" class="btn btn-primary ms-2">ثبت‌نام</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container mt-3">
  <?php if ($flashSuccess): ?><div class="alert alert-success"><?= htmlspecialchars($flashSuccess) ?></div><?php endif; ?>
  <?php if ($flashError): ?><div class="alert alert-danger"><?= htmlspecialchars($flashError) ?></div><?php endif; ?>