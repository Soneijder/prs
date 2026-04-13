<?php
// includes/navbar.php
?>

<header class="p-nav">
  <div class="p-nav__inner">
    <a class="p-nav__logo" href="<?= BASE_URL ?>/index.php"><?= SITE_NAME ?></a>

    <nav class="p-nav__links">
      <a href="<?= BASE_URL ?>/index.php" class="p-nav__link">Gönderiler</a>
      <a href="<?= BASE_URL ?>/personelden.php" class="p-nav__link">Kimiz?</a>
    </nav>

    <div class="p-nav__actions">
      <?php if(isset($_SESSION["user"])): ?>
        <span class="p-nav__user">👋 <?= e($_SESSION["user"]["full_name"]) ?></span>
        <a class="p-nav__link p-nav__link--muted" href="<?= BASE_URL ?>/profile.php">Profilim</a>
        <a class="p-nav__link p-nav__link--muted" href="<?= BASE_URL ?>/logout.php">Çıkış</a>
      <?php else: ?>
        <a class="p-nav__link p-nav__link--muted" href="<?= BASE_URL ?>/login.php">Giriş Yap / Üye Ol</a>
      <?php endif; ?>

      <a class="p-nav__btn" href="<?= BASE_URL ?>/create-post.php">+ Gönderi</a>

      <button class="p-nav__burger" id="pNavBurger" aria-label="Menü">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>

  <div class="p-nav__mobile" id="pNavMobile">
    <a href="<?= BASE_URL ?>/index.php" class="p-nav__mLink">Gönderiler</a>
    <a href="<?= BASE_URL ?>/personelden.php" class="p-nav__mLink">Kimiz?</a>

    <?php if(isset($_SESSION["user"])): ?>
      <a href="<?= BASE_URL ?>/profile.php" class="p-nav__mLink">Profilim</a>
      <a href="<?= BASE_URL ?>/logout.php" class="p-nav__mLink">Çıkış</a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>/login.php" class="p-nav__mLink">Giriş Yap / Üye Ol</a>
    <?php endif; ?>

    <a href="<?= BASE_URL ?>/create-post.php" class="p-nav__mBtn">+ Gönderi</a>
  </div>
</header>
