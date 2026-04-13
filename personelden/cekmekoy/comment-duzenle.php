<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";
require_once __DIR__ . "/../includes/admin-auth.php";

requireAdmin();

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) die("Geçersiz ID");

// yorumu çek
$stmt = $pdo->prepare("
  SELECT cm.*, p.title AS post_title
  FROM comments cm
  JOIN posts p ON p.id = cm.post_id
  WHERE cm.id = ?
  LIMIT 1
");
$stmt->execute([$id]);
$comment = $stmt->fetch();

if (!$comment) die("Yorum bulunamadı.");

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $content = trim($_POST["content"] ?? "");

  if ($content === "") {
    $error = "Yorum boş olamaz.";
  } elseif (mb_strlen($content) > 300) {
    $error = "Yorum maksimum 300 karakter olabilir.";
  } else {
    $upd = $pdo->prepare("
      UPDATE comments
      SET content = ?
      WHERE id = ?
    ");
    $upd->execute([$content, $id]);

    $success = "Kaydedildi ✅";

    // tekrar çek
    $stmt->execute([$id]);
    $comment = $stmt->fetch();
  }
}

$pageTitle = "Yorum Düzenle";
require_once __DIR__ . "/../includes/head.php";
?>
<link rel="stylesheet" href="<?= BASE_URL ?>/cekmekoy/admin.css">
<?php require_once __DIR__ . "/../includes/navbar.php"; ?>

<main class="p-page p-admin">
  <div class="p-admin__inner">

    <div class="p-admin__head">
      <div>
        <h1 class="p-admin__title">Yorum Düzenle</h1>
        <div class="p-admin__sub">
          Gönderi: <?= e($comment["post_title"]) ?> • Durum: <b><?= e($comment["status"]) ?></b>
        </div>
      </div>

      <a class="p-nav__link p-nav__link--muted"
         href="<?= BASE_URL ?>/cekmekoy/dashboard.php">
        Panele dön
      </a>
    </div>

    <div class="p-adminCard" style="margin-top:14px;">
      <?php if ($error): ?>
        <div class="p-alert p-alert--err"><?= e($error) ?></div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="p-alert p-alert--ok"><?= e($success) ?></div>
      <?php endif; ?>

      <form method="post" style="display:grid; gap:12px;">
        <div class="p-field2">
          <label>Yorum İçeriği</label>
          <textarea name="content" rows="6" maxlength="300"><?= e($comment["content"]) ?></textarea>
        </div>

        <div class="p-adminActions">
          <button class="p-adminBtn p-adminBtn--edit" type="submit">
            Kaydet
          </button>

          <a class="p-adminBtn p-adminBtn--ok"
             href="<?= BASE_URL ?>/cekmekoy/comment-action.php?action=approve&id=<?= (int)$comment["id"] ?>"
             onclick="return confirm('Yorum onaylansın mı?')">
            Onayla
          </a>

          <a class="p-adminBtn p-adminBtn--no"
             href="<?= BASE_URL ?>/cekmekoy/comment-action.php?action=reject&id=<?= (int)$comment["id"] ?>"
             onclick="return confirm('Yorum reddedilsin mi?')">
            Reddet
          </a>
        </div>

        <div class="p-adminItem__meta">
          Maksimum 300 karakter.
        </div>
      </form>
    </div>

  </div>
</main>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
