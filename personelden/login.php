<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";

$pageTitle = "Giriş Yap";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"] ?? "");
  $password = $_POST["password"] ?? "";

  if ($email === "" || $password === "") {
    $error = "Lütfen e-posta ve şifre girin.";
  } else {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
      $error = "E-posta veya şifre hatalı.";
    } else {
      if (!password_verify($password, $user["password_hash"])) {
        $error = "E-posta veya şifre hatalı.";
      } else {
        // login başarılı
        $_SESSION["user"] = [
          "id" => (int)$user["id"],
          "full_name" => $user["full_name"],
          "email" => $user["email"]
        ];

        $return = $_GET["return"] ?? (BASE_URL . "/index.php");

/* Güvenlik: sadece site içi yönlendirme */
if (strpos($return, BASE_URL) !== 0) {
  $return = BASE_URL . "/index.php";
}

header("Location: " . $return);
exit;

      }
    }
  }
}

require_once __DIR__ . "/includes/head.php";
require_once __DIR__ . "/includes/navbar.php";

$latestPosts = $pdo->query("
  SELECT p.*, c.name AS company_name, c.slug AS company_slug
  FROM posts p
  JOIN companies c ON c.id = p.company_id
  ORDER BY p.created_at DESC
  LIMIT 6
")->fetchAll();

$mostTalked = $pdo->query("
  SELECT p.*, c.name AS company_name,
  (SELECT COUNT(*) FROM comments cm WHERE cm.post_id = p.id) AS comment_count
  FROM posts p
  JOIN companies c ON c.id = p.company_id
  ORDER BY comment_count DESC, p.views DESC
  LIMIT 10
")->fetchAll();

?>

<main class="p-page p-auth">
  <div class="p-auth__inner">
    <div class="p-authCard">
      <h1 class="p-authTitle">Giriş Yap</h1>
      <div class="p-authSub">Hesabına giriş yap ve gönderileri yönet.</div>

      <?php if($error): ?>
        <div class="p-alert p-alert--err"><?= e($error) ?></div>
      <?php endif; ?>

      <form class="p-authForm" method="post">
        <div class="p-field">
          <label>E-posta</label>
          <input type="email" name="email" value="<?= e($_POST["email"] ?? "") ?>" placeholder="ornek@mail.com">
        </div>

        <div class="p-field">
          <label>Şifre</label>
          <input type="password" name="password" placeholder="••••••••">
        </div>

        <button class="p-authBtn" type="submit">Giriş Yap</button>

        <div class="p-authAlt">
          Hesabın yok mu? <a href="<?= BASE_URL ?>/register.php">Üye ol</a>
        </div>
      </form>
    </div>
  </div>
</main>
<?php include __DIR__ . "/sections/summary-lists.php"; ?>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
