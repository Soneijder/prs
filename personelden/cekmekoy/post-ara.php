<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";
require_once __DIR__ . "/../includes/admin-auth.php";

requireAdmin();

$q = trim($_GET["q"] ?? "");
if($q === "") {
  header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
  exit;
}

$pageTitle = "Şikayet Ara";
require_once __DIR__ . "/../includes/head.php";
?>
<link rel="stylesheet" href="<?= BASE_URL ?>/cekmekoy/admin.css">
<?php require_once __DIR__ . "/../includes/navbar.php"; ?>

<main class="p-page p-admin">
  <div class="p-admin__inner">

    <div class="p-admin__head">
      <div>
        <h1 class="p-admin__title">Arama Sonuçları</h1>
        <div class="p-admin__sub">Aranan: <?= e($q) ?></div>
      </div>
      <a class="p-nav__link p-nav__link--muted" href="<?= BASE_URL ?>/cekmekoy/dashboard.php">Panele dön</a>
    </div>

    <div class="p-adminCard" style="margin-top:14px;">
      <?php
        if (ctype_digit($q)) {
          $stmt = $pdo->prepare("
            SELECT p.id, p.title, p.status, p.created_at, c.name AS company_name
            FROM posts p
            JOIN companies c ON c.id = p.company_id
            WHERE p.id = ?
            LIMIT 30
          ");
          $stmt->execute([(int)$q]);
        } else {
          $stmt = $pdo->prepare("
            SELECT p.id, p.title, p.status, p.created_at, c.name AS company_name
            FROM posts p
            JOIN companies c ON c.id = p.company_id
            WHERE p.title LIKE ?
            ORDER BY p.created_at DESC
            LIMIT 30
          ");
          $stmt->execute(["%".$q."%"]);
        }

        $rows = $stmt->fetchAll();
      ?>

      <?php if(empty($rows)): ?>
        <div class="p-adminItem__meta">Sonuç bulunamadı.</div>
      <?php else: ?>
        <?php foreach($rows as $r): ?>
          <div class="p-adminItem">
            <div class="p-adminItem__title">
              #<?= (int)$r["id"] ?> — <?= e($r["title"]) ?>
            </div>
            <div class="p-adminItem__meta">
              <?= e($r["company_name"]) ?> • <?= e($r["status"]) ?> • <?= timeAgoTR($r["created_at"]) ?>
            </div>

            <div class="p-adminActions">
              <a class="p-adminBtn p-adminBtn--edit" href="<?= BASE_URL ?>/cekmekoy/duzenle.php?id=<?= (int)$r["id"] ?>">Düzenle</a>
              <a class="p-adminBtn p-adminBtn--ok" href="<?= BASE_URL ?>/cekmekoy/admin-actions.php?action=approve&id=<?= (int)$r["id"] ?>">Onayla</a>
              <a class="p-adminBtn p-adminBtn--no" href="<?= BASE_URL ?>/cekmekoy/admin-actions.php?action=reject&id=<?= (int)$r["id"] ?>">Reddet</a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

  </div>
</main>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
