<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";

$pageTitle = "Üye Ol";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $full_name = trim($_POST["full_name"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $password = $_POST["password"] ?? "";
  $password2 = $_POST["password2"] ?? "";

  if ($full_name === "" || $email === "" || $password === "" || $password2 === "") {
    $error = "Lütfen tüm alanları doldurun.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "E-posta formatı geçersiz.";
  } elseif (mb_strlen($password) < 6) {
    $error = "Şifre en az 6 karakter olmalı.";
  } elseif ($password !== $password2) {
    $error = "Şifreler uyuşmuyor.";
  } else {
    // email var mı kontrol
    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->fetch()) {
      $error = "Bu e-posta zaten kayıtlı.";
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);

      $ins = $pdo->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
      $ins->execute([$full_name, $email, $hash]);

      $success = "Kayıt başarılı! Şimdi giriş yapabilirsin.";
      // istersek otomatik login de yaparız ama şimdilik yönlendirme yok.
    }
  }
}

require_once __DIR__ . "/includes/head.php";
require_once __DIR__ . "/includes/navbar.php";
?>

<main class="p-page p-auth">
  <div class="p-auth__inner">
    <div class="p-authCard">
      <h1 class="p-authTitle">Üye Ol</h1>
      <div class="p-authSub">Hızlıca hesap oluştur, gönderi paylaşmaya başla.</div>

      <?php if($error): ?>
        <div class="p-alert p-alert--err"><?= e($error) ?></div>
      <?php endif; ?>

      <?php if($success): ?>
        <div class="p-alert p-alert--ok"><?= e($success) ?></div>
      <?php endif; ?>

      <form class="p-authForm" method="post">
        <div class="p-field">
          <label>Ad Soyad</label>
          <input type="text" name="full_name" value="<?= e($_POST["full_name"] ?? "") ?>" placeholder="Ali Can">
        </div>

        <div class="p-field">
          <label>E-posta</label>
          <input type="email" name="email" value="<?= e($_POST["email"] ?? "") ?>" placeholder="ornek@mail.com">
        </div>

        <div class="p-field">
          <label>Şifre</label>
          <input type="password" name="password" placeholder="••••••••">
        </div>

        <div class="p-field">
          <label>Şifre (Tekrar)</label>
          <input type="password" name="password2" placeholder="••••••••">
        </div>

        <button class="p-authBtn" type="submit">Üye Ol</button>

        <div class="p-authAlt">
          Zaten hesabın var mı? <a href="<?= BASE_URL ?>/login.php">Giriş yap</a>
        </div>
      </form>
    </div>
  </div>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
