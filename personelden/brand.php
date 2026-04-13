<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";

$pageTitle = "Firma Ara";

$q = trim($_GET["q"] ?? "");
$company = null;
$posts = [];

if ($q !== "") {
  // Firma var mı?
  $stmt = $pdo->prepare("SELECT * FROM companies WHERE name = ? LIMIT 1");
  $stmt->execute([$q]);
  $company = $stmt->fetch();

  if ($company) {
    // Sadece ONAYLI gönderiler
    $stmt2 = $pdo->prepare("
      SELECT p.*
      FROM posts p
      WHERE p.company_id = ?
        AND p.status = 'approved'
      ORDER BY p.created_at DESC
      LIMIT 20
    ");
    $stmt2->execute([(int)$company["id"]]);
    $posts = $stmt2->fetchAll();
  }
}

require_once __DIR__ . "/includes/head.php";
require_once __DIR__ . "/includes/navbar.php";
?>

<main class="p-page">
  <div class="p-container" style="padding:20px 0">

    <h1 class="p-sectionTitle">Firma Ara</h1>

    <?php if ($q === ""): ?>

      <p style="color:var(--muted);font-weight:700">
        Bir firma adı yazarak arama yapabilirsiniz.
      </p>

    <?php else: ?>

      <div style="margin-top:12px;background:var(--card);border:1px solid var(--line);border-radius:22px;padding:18px;box-shadow:var(--shadow)">

        <div style="font-weight:950;font-size:18px;letter-spacing:-.4px;">
          <?= e($q) ?>
        </div>

        <?php if (!$company): ?>

          <div style="margin-top:10px;color:var(--muted);font-weight:700;line-height:1.5">
            Bu firma henüz sistemimizde kayıtlı değil.
          </div>

          <a
            href="<?= BASE_URL ?>/create-post.php?company=<?= urlencode($q) ?>"
            style="display:inline-block;margin-top:14px;background:var(--primary2);color:#fff;padding:10px 14px;border-radius:999px;font-weight:950"
          >
            Bu firma için gönderi oluştur
          </a>

        <?php else: ?>

          <!-- ✅ Firma KAYITLI OLSA BİLE CTA HER ZAMAN GÖRÜNÜR -->
          <div style="margin-top:12px;">
            <a
              href="<?= BASE_URL ?>/create-post.php?company=<?= urlencode($company["name"]) ?>"
              style="display:inline-block;background:var(--primary2);color:#fff;padding:10px 14px;border-radius:999px;font-weight:950"
            >
              Bu firma için gönderi oluştur
            </a>
          </div>

          <?php if (empty($posts)): ?>

            <div style="margin-top:12px;color:var(--muted);font-weight:700;line-height:1.5">
              Bu firma hakkında henüz bir gönderi oluşturulmamış.
            </div>

          <?php else: ?>

            <div style="margin-top:12px;color:var(--muted);font-weight:700">
              Son gönderiler:
            </div>

            <div style="margin-top:12px;display:grid;gap:10px;">
              <?php foreach ($posts as $p): ?>
                <a
                  href="<?= BASE_URL ?>/post.php?id=<?= (int)$p["id"] ?>"
                  style="background:var(--card);border:1px solid var(--line);border-radius:18px;padding:14px;box-shadow:var(--shadow);display:block"
                >
                  <div style="font-weight:950"><?= e($p["title"]) ?></div>
                  <div style="margin-top:6px;color:var(--muted);font-weight:700;font-size:12px">
                    <?= timeAgoTR($p["created_at"]) ?> • <?= (int)$p["views"] ?> görüntüleme
                  </div>
                </a>
              <?php endforeach; ?>
            </div>

          <?php endif; ?>

        <?php endif; ?>

      </div>

    <?php endif; ?>

  </div>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
