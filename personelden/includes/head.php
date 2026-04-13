<?php
// includes/head.php
?>
<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= e($pageTitle ?? SITE_NAME) ?></title>

  <!-- Font (tek font, her yerde aynı) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Base -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/base.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/pages.css">

  <!-- Bölüm css -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/navbar.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/hero.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/latest-posts.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/most-talked.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/stats.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/summary-lists.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/brand-cta.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/footer.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/seek-rights-cta.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/auth.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/create-post.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/post-view.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/profile.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/smell-cta.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/koku.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/personelden.css">









</head>
<body>
<script>
  window.BASE_URL = "<?= BASE_URL ?>";
</script>
<script defer src="<?= BASE_URL ?>/assets/js/base.js"></script>
<script defer src="<?= BASE_URL ?>/assets/js/navbar.js"></script>
<script defer src="<?= BASE_URL ?>/assets/js/latest-posts.js"></script>
<script defer src="<?= BASE_URL ?>/assets/js/most-talked.js"></script>
<script defer src="<?= BASE_URL ?>/assets/js/drag-scroll.js"></script>
<script defer src="<?= BASE_URL ?>/assets/js/create-post.js"></script>
<script defer src="<?= BASE_URL ?>/assets/js/post-view.js"></script>
<script defer src="<?= BASE_URL ?>/assets/js/koku.js"></script>






<script defer src="<?= BASE_URL ?>/assets/js/hero-search.js"></script>

