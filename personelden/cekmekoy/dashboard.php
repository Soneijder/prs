<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";
require_once __DIR__ . "/../includes/admin-auth.php";

requireAdmin();

$pageTitle = "Admin Panel";

// sayfalama
$pPending   = max(1, (int)($_GET["pPending"] ?? 1));
$pApproved  = max(1, (int)($_GET["pApproved"] ?? 1));
$pRejected  = max(1, (int)($_GET["pRejected"] ?? 1));
$pUsers     = max(1, (int)($_GET["pUsers"] ?? 1));
$pCompanies = max(1, (int)($_GET["pCompanies"] ?? 1));

$limit = 10;

$offPending   = ($pPending - 1) * $limit;
$offApproved  = ($pApproved - 1) * $limit;
$offRejected  = ($pRejected - 1) * $limit;
$offUsers     = ($pUsers - 1) * $limit;
$offCompanies = ($pCompanies - 1) * $limit;

$commentStmt = $pdo->query("
  SELECT c.id, c.content, c.created_at, c.status,
         c.user_name,
         p.title AS post_title
  FROM comments c
  JOIN posts p ON p.id = c.post_id
  WHERE c.status = 'pending'
  ORDER BY c.created_at DESC
  LIMIT 20
");
$pendingComments = $commentStmt->fetchAll();


/* ✅ POSTS - gerekli fonksiyonlar */
function fetchPostsByStatus($pdo, $status, $limit, $offset){
  $stmt = $pdo->prepare("
    SELECT p.id, p.title, p.created_at, p.author_name,
           c.name AS company_name,
           u.full_name AS user_full_name, u.email AS user_email
    FROM posts p
    JOIN companies c ON c.id = p.company_id
    LEFT JOIN users u ON u.id = p.user_id
    WHERE p.status = ?
    ORDER BY p.created_at DESC
    LIMIT $limit OFFSET $offset
  ");
  $stmt->execute([$status]);
  return $stmt->fetchAll();
}

function countPostsByStatus($pdo, $status){
  $stmt = $pdo->prepare("SELECT COUNT(*) AS c FROM posts WHERE status = ?");
  $stmt->execute([$status]);
  return (int)$stmt->fetch()["c"];
}

// post listeleri
$pendingPosts  = fetchPostsByStatus($pdo, "pending",  $limit, $offPending);
$approvedPosts = fetchPostsByStatus($pdo, "approved", $limit, $offApproved);
$rejectedPosts = fetchPostsByStatus($pdo, "rejected", $limit, $offRejected);

// post sayıları
$totalPending  = countPostsByStatus($pdo, "pending");
$totalApproved = countPostsByStatus($pdo, "approved");
$totalRejected = countPostsByStatus($pdo, "rejected");

// ✅ smell reports
$smellStmt = $pdo->query("
  SELECT sr.id, sr.created_at, sr.smell_type, sr.target_name,
         c.name AS company_name,
         u.full_name AS user_name, u.email AS user_email
  FROM smell_reports sr
  JOIN companies c ON c.id = sr.company_id
  JOIN users u ON u.id = sr.user_id
  ORDER BY sr.created_at DESC
  LIMIT 12
");
$smellReports = $smellStmt->fetchAll();

// ✅ admin notları
$adminId = (int)$_SESSION["user"]["id"];

$notesStmt = $pdo->prepare("
  SELECT id, note, created_at, updated_at
  FROM admin_notes
  WHERE admin_user_id = ?
  ORDER BY updated_at DESC, created_at DESC
  LIMIT 20
");
$notesStmt->execute([$adminId]);
$notes = $notesStmt->fetchAll();

// ✅ users
$usersCount = (int)$pdo->query("SELECT COUNT(*) AS c FROM users")->fetch()["c"];
$usersStmt = $pdo->query("
  SELECT id, full_name, email, role, banned_until, created_at
  FROM users
  ORDER BY created_at DESC
  LIMIT $limit OFFSET $offUsers
");
$users = $usersStmt->fetchAll();

// ✅ companies
$companiesCount = (int)$pdo->query("SELECT COUNT(*) AS c FROM companies")->fetch()["c"];
$companiesStmt = $pdo->query("
  SELECT id, name, slug
  FROM companies
  ORDER BY id DESC
  LIMIT $limit OFFSET $offCompanies
");
$companies = $companiesStmt->fetchAll();

$pendingComments = $pdo->query("
  SELECT cm.id, cm.content, cm.created_at,
         cm.user_name, p.title AS post_title
  FROM comments cm
  JOIN posts p ON p.id = cm.post_id
  WHERE cm.status = 'pending'
  ORDER BY cm.created_at DESC
  LIMIT 20
")->fetchAll();



// sayfa sayıları
$pagesPending   = max(1, (int)ceil($totalPending / $limit));
$pagesApproved  = max(1, (int)ceil($totalApproved / $limit));
$pagesRejected  = max(1, (int)ceil($totalRejected / $limit));
$pagesUsers     = max(1, (int)ceil($usersCount / $limit));
$pagesCompanies = max(1, (int)ceil($companiesCount / $limit));

require_once __DIR__ . "/../includes/head.php";
?>

<link rel="stylesheet" href="<?= BASE_URL ?>/cekmekoy/admin.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/cekmekoy/admin-v2.css">
<?php require_once __DIR__ . "/../includes/navbar.php"; ?>

<main class="p-page p-admin">
  <div class="p-admin__inner">

    <div class="p-admin__head">
	<div class="p-adminSearchCard p-adminSearchCard--full">
  <form class="p-adminSearchForm" action="<?= BASE_URL ?>/cekmekoy/post-ara.php" method="get">
    <div class="p-adminSearchForm__inner">
      <input
        type="text"
        name="q"
        placeholder="Şikayet ara... (Post ID veya başlık yaz)"
        required
      >
      <button type="submit">Ara</button>
    </div>
  </form>
</div>
    </div>


<div class="p-adminStats">

  <div class="p-adminStat p-adminStat--warn">
    <div class="p-adminStat__label">Bekleyen Şikayet</div>
    <div class="p-adminStat__value"><?= $totalPending ?></div>
  </div>

  <div class="p-adminStat p-adminStat--info">
    <div class="p-adminStat__label">Koku Bildirimi</div>
    <div class="p-adminStat__value"><?= count($smellReports) ?></div>
  </div>

  <div class="p-adminStat p-adminStat--ok">
    <div class="p-adminStat__label">Onaylanan Şikayet</div>
    <div class="p-adminStat__value"><?= $totalApproved ?></div>
  </div>

  <div class="p-adminStat p-adminStat--danger">
    <div class="p-adminStat__label">Toplam Üye</div>
    <div class="p-adminStat__value"><?= $usersCount ?></div>
  </div>

</div>



    <div class="p-adminGrid">
	
	      <!-- Son gelen (pending) -->
      <div class="p-adminCard">
        <div class="p-adminCard__head">
          <h2 class="p-adminCard__title">Son gelen şikayetler</h2>
          <div class="p-adminCard__count"><?= $totalPending ?> kayıt</div>
        </div>

        <?php foreach($pendingPosts as $p): ?>
          <div class="p-adminItem">
            <div class="p-adminItem__title"><?= e($p["title"]) ?></div>
            <?php
  $fromName = $p["user_full_name"] ?: $p["author_name"] ?: "Bilinmiyor";
  $fromMail = $p["user_email"] ?: "-";
?>
<div class="p-adminItem__meta">
  <?= e($p["company_name"]) ?> • <?= timeAgoTR($p["created_at"]) ?> • Gönderen: <?= e($fromName) ?> (<?= e($fromMail) ?>)
</div>


            <div class="p-adminActions">
              <a class="p-adminBtn p-adminBtn--edit" href="<?= BASE_URL ?>/cekmekoy/duzenle.php?id=<?= (int)$p["id"] ?>">Düzenle</a>

              <a class="p-adminBtn p-adminBtn--ok"
                 href="<?= BASE_URL ?>/cekmekoy/admin-actions.php?action=approve&id=<?= (int)$p["id"] ?>"
                 onclick="return confirm('Onaylamak istiyor musun?')">Onayla</a>

              <a class="p-adminBtn p-adminBtn--no"
                 href="<?= BASE_URL ?>/cekmekoy/admin-actions.php?action=reject&id=<?= (int)$p["id"] ?>"
                 onclick="return confirm('Reddetmek istiyor musun?')">Reddet</a>
            </div>
          </div>
        <?php endforeach; ?>

        <?php if($pagesPending > 1): ?>
          <div class="p-pagination">
            <?php for($i=1;$i<=$pagesPending;$i++): ?>
              <a class="p-pageBtn <?= ($i===$pPending)?"is-active":"" ?>"
                 href="<?= BASE_URL ?>/cekmekoy/dashboard.php?pPending=<?= $i ?>">
                <?= $i ?>
              </a>
            <?php endfor; ?>
          </div>
        <?php endif; ?>
      </div>


<div class="p-adminCard">
  <div class="p-adminCard__head">
    <h2 class="p-adminCard__title">Bekleyen Yorumlar</h2>
    <div class="p-adminCard__count"><?= count($pendingComments) ?> adet</div>
  </div>

  <?php foreach($pendingComments as $c): ?>
    <div class="p-adminItem">
      <div class="p-adminItem__title">
        <?= e($c["user_name"]) ?> → <?= e($c["post_title"]) ?>
      </div>

      <div class="p-adminItem__meta">
        <?= e($c["content"]) ?><br>
        <?= timeAgoTR($c["created_at"]) ?>
      </div>

<div class="p-adminActions">

  <a class="p-adminBtn p-adminBtn--edit"
     href="<?= BASE_URL ?>/cekmekoy/comment-duzenle.php?id=<?= (int)$c["id"] ?>">
    Düzenle
  </a>

  <a class="p-adminBtn p-adminBtn--ok"
     href="<?= BASE_URL ?>/cekmekoy/comment-action.php?action=approve&id=<?= (int)$c["id"] ?>">
    Onayla
  </a>

  <a class="p-adminBtn p-adminBtn--no"
     href="<?= BASE_URL ?>/cekmekoy/comment-action.php?action=reject&id=<?= (int)$c["id"] ?>">
    Reddet
  </a>

  <!-- ✅ YENİ: KALICI SİL -->
  <a class="p-adminBtn p-adminBtn--no"
     href="<?= BASE_URL ?>/cekmekoy/comment-action.php?action=delete&id=<?= (int)$c["id"] ?>"
     onclick="return confirm('Bu yorum kalıcı olarak silinecek. Emin misin?')">
    Sil
  </a>

</div>
    </div>
  <?php endforeach; ?>
</div>

      <!-- Koku bildirimleri -->
      <div class="p-adminCard">
        <div class="p-adminCard__head">
          <h2 class="p-adminCard__title">Koku bildirimleri</h2>
          <div class="p-adminCard__count">Son 12 kayıt</div>
        </div>

        <?php foreach($smellReports as $s): ?>
		
          <a class="p-adminItem" style="display:block;"
   href="<?= BASE_URL ?>/cekmekoy/koku-detay.php?id=<?= (int)$s["id"] ?>">

            <div class="p-adminItem__title">
              <?= e($s["company_name"]) ?> #<?= e($s["user_name"]) ?> #<?= (int)$s["id"] ?>
            </div>
            <div class="p-adminItem__meta">
              <?= e($s["target_name"]) ?> • <?= e($s["smell_type"]) ?> • <?= timeAgoTR($s["created_at"]) ?>
            </div>
          </a>
		  
        <?php endforeach; ?>
		
      </div>

      <!-- Onaylanan -->
      <div class="p-adminCard">
        <div class="p-adminCard__head">
          <h2 class="p-adminCard__title">Onaylanan şikayetler</h2>
          <div class="p-adminCard__count"><?= $totalApproved ?> kayıt</div>
        </div>

        <?php foreach($approvedPosts as $p): ?>
          <div class="p-adminItem">
            <div class="p-adminItem__title"><?= e($p["title"]) ?></div>
            <div class="p-adminItem__meta"><?= e($p["company_name"]) ?> • <?= timeAgoTR($p["created_at"]) ?></div>
          </div>
		  <div class="p-adminActions">
  <a class="p-adminBtn p-adminBtn--edit" href="<?= BASE_URL ?>/cekmekoy/duzenle.php?id=<?= (int)$p["id"] ?>">Düzenle</a>

  <a class="p-adminBtn p-adminBtn--ok"
     href="<?= BASE_URL ?>/cekmekoy/admin-actions.php?action=approve&id=<?= (int)$p["id"] ?>"
     onclick="return confirm('Zaten onaylı. Tekrar onaylansın mı?')">Onayla</a>

  <a class="p-adminBtn p-adminBtn--no"
     href="<?= BASE_URL ?>/cekmekoy/admin-actions.php?action=reject&id=<?= (int)$p["id"] ?>"
     onclick="return confirm('Reddetmek istiyor musun?')">Reddet</a>
</div>

        <?php endforeach; ?>

        <?php if($pagesApproved > 1): ?>
          <div class="p-pagination">
            <?php for($i=1;$i<=$pagesApproved;$i++): ?>
              <a class="p-pageBtn <?= ($i===$pApproved)?"is-active":"" ?>"
                 href="<?= BASE_URL ?>/cekmekoy/dashboard.php?pApproved=<?= $i ?>">
                <?= $i ?>
              </a>
            <?php endfor; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Reddedilen -->
      <div class="p-adminCard">
        <div class="p-adminCard__head">
          <h2 class="p-adminCard__title">Reddedilen şikayetler</h2>
          <div class="p-adminCard__count"><?= $totalRejected ?> kayıt</div>
        </div>

        <?php foreach($rejectedPosts as $p): ?>
          <div class="p-adminItem">
            <div class="p-adminItem__title"><?= e($p["title"]) ?></div>
            <div class="p-adminItem__meta"><?= e($p["company_name"]) ?> • <?= timeAgoTR($p["created_at"]) ?></div>
          </div>
		  <div class="p-adminActions">
  <a class="p-adminBtn p-adminBtn--edit" href="<?= BASE_URL ?>/cekmekoy/duzenle.php?id=<?= (int)$p["id"] ?>">Düzenle</a>

  <a class="p-adminBtn p-adminBtn--ok"
     href="<?= BASE_URL ?>/cekmekoy/admin-actions.php?action=approve&id=<?= (int)$p["id"] ?>"
     onclick="return confirm('Zaten onaylı. Tekrar onaylansın mı?')">Onayla</a>

<a class="p-adminBtn p-adminBtn--no"
     href="<?= BASE_URL ?>/cekmekoy/admin-actions.php?action=delete_post&id=<?= (int)$p["id"] ?>"
     onclick="return confirm('Bu şikayet kalıcı olarak silinsin mi?')">
    Sil
  </a>
</div>

        <?php endforeach; ?>

        <?php if($pagesRejected > 1): ?>
          <div class="p-pagination">
            <?php for($i=1;$i<=$pagesRejected;$i++): ?>
              <a class="p-pageBtn <?= ($i===$pRejected)?"is-active":"" ?>"
                 href="<?= BASE_URL ?>/cekmekoy/dashboard.php?pRejected=<?= $i ?>">
                <?= $i ?>
              </a>
            <?php endfor; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Üye listesi -->
      <div class="p-adminCard">
        <div class="p-adminCard__head">
          <h2 class="p-adminCard__title">Üye Listesi</h2>
          <div class="p-adminCard__count"><?= $usersCount ?> üye</div>
        </div>

        <?php foreach($users as $u): ?>
          <div class="p-adminItem">
            <div class="p-adminItem__title">
              <?= e($u["full_name"]) ?> (<?= e($u["role"]) ?>)
            </div>
            <div class="p-adminItem__meta"><?= e($u["email"]) ?></div>

            <div class="p-adminActions">
              <a class="p-adminBtn p-adminBtn--no"
                 href="<?= BASE_URL ?>/cekmekoy/admin-actions.php?action=delete_user&id=<?= (int)$u["id"] ?>"
                 onclick="return confirm('Bu hesabı silmek istiyor musun?')">Hesabı Sil</a>

              <a class="p-adminBtn p-adminBtn--muted"
                 href="<?= BASE_URL ?>/cekmekoy/admin-actions.php?action=ban10&id=<?= (int)$u["id"] ?>"
                 onclick="return confirm('10 gün ceza verilsin mi?')">Ceza ver (10 gün)</a>

              <a class="p-adminBtn p-adminBtn--ok"
                 href="<?= BASE_URL ?>/cekmekoy/admin-actions.php?action=make_admin&id=<?= (int)$u["id"] ?>"
                 onclick="return confirm('Yönetici yapılsın mı?')">Yönetici yap</a>
            </div>
          </div>
        <?php endforeach; ?>

        <?php if($pagesUsers > 1): ?>
          <div class="p-pagination">
            <?php for($i=1;$i<=$pagesUsers;$i++): ?>
              <a class="p-pageBtn <?= ($i===$pUsers)?"is-active":"" ?>"
                 href="<?= BASE_URL ?>/cekmekoy/dashboard.php?pUsers=<?= $i ?>">
                <?= $i ?>
              </a>
            <?php endfor; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Firma listesi + yeni firma -->
      <div class="p-adminCard">
        <div class="p-adminCard__head">
          <h2 class="p-adminCard__title">Firma Listesi</h2>
          <div class="p-adminCard__count"><?= $companiesCount ?> firma</div>
        </div>

        <?php foreach($companies as $c): ?>
          <div class="p-adminItem">
            <div class="p-adminItem__title"><?= e($c["name"]) ?></div>
            <div class="p-adminItem__meta">slug: <?= e($c["slug"]) ?></div>

            <div class="p-adminActions">
              <a class="p-adminBtn p-adminBtn--no"
                 href="<?= BASE_URL ?>/cekmekoy/admin-actions.php?action=delete_company&id=<?= (int)$c["id"] ?>"
                 onclick="return confirm('Firma silinsin mi? Tüm gönderiler de silinir!')">
                Firmayı sil + gönderilerini kaldır
              </a>
            </div>
          </div>
        <?php endforeach; ?>

        <?php if($pagesCompanies > 1): ?>
          <div class="p-pagination">
            <?php for($i=1;$i<=$pagesCompanies;$i++): ?>
              <a class="p-pageBtn <?= ($i===$pCompanies)?"is-active":"" ?>"
                 href="<?= BASE_URL ?>/cekmekoy/dashboard.php?pCompanies=<?= $i ?>">
                <?= $i ?>
              </a>
            <?php endfor; ?>
          </div>
        <?php endif; ?>

        <div class="p-adminItem" style="margin-top:14px;">
          <div class="p-adminItem__title">Yeni Firma</div>

          <form class="p-adminFormRow" action="<?= BASE_URL ?>/cekmekoy/admin-actions.php" method="post">
            <input type="hidden" name="action" value="add_company">
            <input type="text" name="company_name" placeholder="Firma adı girin..." required>
            <button class="p-adminBtn p-adminBtn--ok" type="submit">Ekle</button>
          </form>
        </div>
		

		
      </div>

    </div>

  </div>
</main>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
