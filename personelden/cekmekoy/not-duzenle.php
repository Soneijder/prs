<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";
require_once __DIR__ . "/../includes/admin-auth.php";

requireAdmin();

$adminId = (int)$_SESSION["user"]["id"];
$id = (int)($_GET["id"] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM admin_notes WHERE id = ? AND admin_user_id = ? LIMIT 1");
$stmt->execute([$id, $adminId]);
$note = $stmt->fetch();

if(!$note) die("Not bulunamadı.");

$error = "";
$success = "";

if($_SERVER["REQUEST_METHOD"] === "POST"){
  $text = trim($_POST["note"] ?? "");
  if($text === ""){
    $error = "Not boş olamaz.";
  } else {
    $upd = $pdo->prepare("UPDATE admin_notes SET note=?, updated_at=NOW() WHERE id=? AND admin_user_id=?");
    $upd->execute([$text, $id, $adminId]);
    header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
    exit;
  }
}

$pageTitle = "Not Düzenle";
require_once __DIR__ . "/../includes/head.php";
?>
<link rel="stylesheet" href="<?= BASE_URL ?>/cekmekoy/admin.css">
<?php require_once __DIR__ . "/../includes/navbar.php"; ?>

<main class="p-page p-admin">
  <div class="p-admin__inner">
    <div class="p-admin__head">
      <div>
        <h1 class="p-admin__title">Not Düzenle</h1>
        <div class="p-admin__sub">#<?= (int)$note["id"] ?></div>
      </div>
      <a class="p-nav__link p-nav__link--muted" href="<?= BASE_URL ?>/cekmekoy/dashboard.php">Panele dön</a>
    </div>

    <div class="p-adminCard" style="margin-top:14px;">
      <?php if($error): ?>
        <div class="p-alert p-alert--err"><?= e($error) ?></div>
      <?php endif; ?>

      <form method="post" style="display:grid; gap:12px;">
        <div class="p-field2">
          <label>Not</label>
          <textarea name="note" rows="6"><?= e($note["note"]) ?></textarea>
        </div>
        <button class="p-adminBtn p-adminBtn--ok" type="submit">Kaydet</button>
      </form>
    </div>
  </div>
</main>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
