<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";
require_once __DIR__ . "/../includes/admin-auth.php";

requireAdmin();

$id = (int)($_GET["id"] ?? 0);
if($id <= 0) die("Geçersiz ID");

$stmt = $pdo->prepare("
  SELECT sr.*, c.name AS company_name, u.full_name AS user_name, u.email AS user_email
  FROM smell_reports sr
  JOIN companies c ON c.id = sr.company_id
  JOIN users u ON u.id = sr.user_id
  WHERE sr.id = ?
  LIMIT 1
");
$stmt->execute([$id]);
$r = $stmt->fetch();

if(!$r) die("Kayıt bulunamadı.");

$pageTitle = "Koku Bildirimi Detayı";
require_once __DIR__ . "/../includes/head.php";
?>
<link rel="stylesheet" href="<?= BASE_URL ?>/cekmekoy/admin.css">
<?php require_once __DIR__ . "/../includes/navbar.php"; ?>

<main class="p-page p-admin">
  <div class="p-admin__inner">

    <div class="p-admin__head">
      <div>
        <h1 class="p-admin__title">Koku Bildirimi Detayı</h1>
        <div class="p-admin__sub">#<?= (int)$r["id"] ?> • <?= timeAgoTR($r["created_at"]) ?></div>
      </div>
      <a class="p-nav__link p-nav__link--muted" href="<?= BASE_URL ?>/cekmekoy/dashboard.php">Panele dön</a>
    </div>

    <div class="p-adminCard" style="margin-top:14px;">
      <div class="p-adminItem">
        <div class="p-adminItem__title"><?= e($r["company_name"]) ?></div>
        <div class="p-adminItem__meta">Gönderen: <?= e($r["user_name"]) ?> (<?= e($r["user_email"]) ?>)</div>
      </div>

      <div class="p-adminItem">
        <div class="p-adminItem__title">Kişi İsmi</div>
        <div class="p-adminItem__meta"><?= e($r["target_name"]) ?></div>
      </div>

      <div class="p-adminItem">
        <div class="p-adminItem__title">Departman</div>
        <div class="p-adminItem__meta"><?= e($r["department"]) ?></div>
      </div>

      <div class="p-adminItem">
        <div class="p-adminItem__title">Bildirim Türü</div>
        <div class="p-adminItem__meta"><?= e($r["smell_type"]) ?></div>
      </div>
    </div>

  </div>
</main>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
