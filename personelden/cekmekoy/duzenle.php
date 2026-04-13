<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";
require_once __DIR__ . "/../includes/admin-auth.php";

requireAdmin();

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) die("Geçersiz ID");

$stmt = $pdo->prepare("
  SELECT p.*, c.name AS company_name
  FROM posts p
  JOIN companies c ON c.id = p.company_id
  WHERE p.id = ?
  LIMIT 1
");
$stmt->execute([$id]);
$post = $stmt->fetch();

if(!$post) die("Gönderi bulunamadı.");

$error = "";
$success = "";

if($_SERVER["REQUEST_METHOD"] === "POST"){
  $title = trim($_POST["title"] ?? "");
  $content = trim($_POST["content"] ?? "");

  if($title === "" || $content === ""){
    $error = "Başlık ve içerik boş olamaz.";
  } elseif(mb_strlen($title) > 60){
    $error = "Başlık maksimum 60 karakter olmalı.";
  } elseif(mb_strlen($content) > 700){
    $error = "İçerik maksimum 700 karakter olmalı.";
  } else {
    $upd = $pdo->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
    $upd->execute([$title, $content, $id]);
    $success = "Kaydedildi ✅";

    // tekrar çek
    $stmt->execute([$id]);
    $post = $stmt->fetch();
  }
}

$pageTitle = "Gönderi Düzenle";
require_once __DIR__ . "/../includes/head.php";
?>
<link rel="stylesheet" href="<?= BASE_URL ?>/cekmekoy/admin.css">
<?php require_once __DIR__ . "/../includes/navbar.php"; ?>

<main class="p-page p-admin">
  <div class="p-admin__inner">

    <div class="p-admin__head">
      <div>
        <h1 class="p-admin__title">Gönderi Düzenle</h1>
        <div class="p-admin__sub"><?= e($post["company_name"]) ?> • Durum: <b><?= e($post["status"]) ?></b></div>
      </div>

      <a class="p-nav__link p-nav__link--muted" href="<?= BASE_URL ?>/cekmekoy/dashboard.php">Panele dön</a>
    </div>

    <div class="p-adminCard" style="margin-top:14px;">
      <?php if($error): ?>
        <div class="p-alert p-alert--err"><?= e($error) ?></div>
      <?php endif; ?>

      <?php if($success): ?>
        <div class="p-alert p-alert--ok"><?= e($success) ?></div>
      <?php endif; ?>

      <form method="post" style="display:grid; gap:12px; margin-top:10px;">
        <div class="p-field2">
          <label>Başlık</label>
          <input type="text" name="title" maxlength="60" value="<?= e($post["title"]) ?>">
        </div>

        <div class="p-field2">
          <label>İçerik</label>
          <textarea name="content" maxlength="700" rows="8"><?= e($post["content"]) ?></textarea>
        </div>

        <div class="p-adminActions">
          <button class="p-adminBtn p-adminBtn--edit" type="submit">Kaydet</button>

          <a class="p-adminBtn p-adminBtn--ok"
             href="<?= BASE_URL ?>/cekmekoy/admin-actions.php?action=approve&id=<?= (int)$post["id"] ?>"
             onclick="return confirm('Onaylansın mı?')">Onayla</a>

          <a class="p-adminBtn p-adminBtn--no"
             href="<?= BASE_URL ?>/cekmekoy/admin-actions.php?action=reject&id=<?= (int)$post["id"] ?>"
             onclick="return confirm('Reddedilsin mi?')">Reddet</a>
        </div>

        <div class="p-adminItem__meta" style="margin-top:6px;">
          Maksimum: başlık 60, içerik 700 karakter.
        </div>
      </form>
    </div>

  </div>
</main>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
