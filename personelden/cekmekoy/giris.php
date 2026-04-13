<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

$pageTitle = "Yönetici Girişi";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"] ?? "");
  $password = $_POST["password"] ?? "";

  if ($email === "" || $password === "") {
    $error = "E-posta ve şifre girin.";
  } else {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $u = $stmt->fetch();

    if (!$u || !password_verify($password, $u["password_hash"])) {
      $error = "Bilgiler hatalı.";
    } elseif ($u["role"] !== "admin") {
      $error = "Bu hesap yönetici yetkisine sahip değil.";
    } else {
      $_SESSION["user"] = [
        "id" => (int)$u["id"],
        "full_name" => $u["full_name"],
        "email" => $u["email"]
      ];

      header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
      exit;
    }
  }
}

require_once __DIR__ . "/../includes/head.php";
require_once __DIR__ . "/../includes/navbar.php";
?>

<main class="p-page p-auth">
  <div class="p-auth__inner">
    <div class="p-authCard">
      <h1 class="p-authTitle">Yönetici Girişi</h1>
      <div class="p-authSub">Bu alan yalnızca yetkili yöneticiler içindir.</div>

      <?php if($error): ?>
        <div class="p-alert p-alert--err"><?= e($error) ?></div>
      <?php endif; ?>

      <form class="p-authForm" method="post">
        <div class="p-field">
          <label>E-posta</label>
          <input type="email" name="email" placeholder="admin@mail.com">
        </div>

        <div class="p-field">
          <label>Şifre</label>
          <input type="password" name="password" placeholder="••••••••">
        </div>

        <button class="p-authBtn" type="submit">Giriş Yap</button>
      </form>
    </div>
  </div>
</main>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
