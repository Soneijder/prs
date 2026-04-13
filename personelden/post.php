<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/auth.php";

$id = (int)($_GET["id"] ?? 0);

$stmt = $pdo->prepare("
  SELECT p.*, c.name AS company_name, c.slug AS company_slug,
         u.full_name AS user_full_name, u.avatar AS user_avatar
  FROM posts p
  JOIN companies c ON c.id = p.company_id
  LEFT JOIN users u ON u.id = p.user_id
  WHERE p.id = ? AND p.status = 'approved'
");
$stmt->execute([$id]);
$post = $stmt->fetch();


if(!$post){
  die("Gönderi bulunamadı.");
}

$isAnon = ((int)$post["is_anonymous"] === 1);

$fullName = trim($post["user_full_name"] ?? $post["author_name"] ?? "");

$firstName = $fullName !== ""
  ? explode(" ", $fullName)[0]
  : "Kullanıcı";

$displayName = $isAnon
  ? "Anonim"
  : $firstName;


$avatarLetter = strtoupper(mb_substr($displayName, 0, 1));


// view artır
$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$id]);

// yorumlar
$commentsStmt = $pdo->prepare("SELECT *
FROM comments
WHERE post_id = ?
AND status = 'approved'
ORDER BY created_at DESC");
$commentsStmt->execute([$id]);
$comments = $commentsStmt->fetchAll();

// destek sayısı
$voteCountStmt = $pdo->prepare("SELECT COUNT(*) AS c FROM post_votes WHERE post_id = ?");
$voteCountStmt->execute([$id]);
$voteTotal = (int)$voteCountStmt->fetch()["c"];

// kullanıcı desteklemiş mi?
$userVoted = false;
if(isLoggedIn()){
  $uid = (int)$_SESSION["user"]["id"];
  $chk = $pdo->prepare("SELECT id FROM post_votes WHERE post_id = ? AND user_id = ? LIMIT 1");
  $chk->execute([$id, $uid]);
  $userVoted = $chk->fetch() ? true : false;
}

// benzer gönderiler (aynı firma)
$similarStmt = $pdo->prepare("
  SELECT id, title, created_at, views
  FROM posts
  WHERE company_id = ? AND id != ?
  ORDER BY created_at DESC
  LIMIT 6
");

// destek sayısı
$supportCountStmt = $pdo->prepare("
  SELECT COUNT(*) FROM supports WHERE post_id = ?
");
$supportCountStmt->execute([$post["id"]]);
$supportCount = (int)$supportCountStmt->fetchColumn();

// bu IP daha önce destek vermiş mi?
$userIp = $_SERVER["REMOTE_ADDR"] ?? "";
$hasSupported = false;

$chk = $pdo->prepare("
  SELECT 1 FROM supports
  WHERE post_id = ? AND ip_address = ?
  LIMIT 1
");
$chk->execute([$post["id"], $userIp]);
$hasSupported = (bool)$chk->fetchColumn();


$similarStmt->execute([(int)$post["company_id"], $id]);
$similar = $similarStmt->fetchAll();

$pageTitle = $post["title"];
require_once __DIR__ . "/includes/head.php";
require_once __DIR__ . "/includes/navbar.php";
?>

<script>
  window.BASE_URL = "<?= BASE_URL ?>";
</script>

<main class="p-page">
  <div class="p-container" style="padding:20px 0">

    
	<div class="p-postUser">
  <div class="p-postUser__avatar">
    <?= $avatarLetter ?>
  </div>

<div class="p-postUser__meta">
  <div class="p-postUser__name"><?= e($displayName) ?></div>
  <a class="p-postUser__company"
     href="<?= BASE_URL ?>/brand.php?q=<?= urlencode($post["company_name"]) ?>">
    <?= e($post["company_name"]) ?>
  </a>
</div>

</div>

	
	
	<!-- Gönderi Başlığı -->
    <div class="p-postView">
      <h1 class="p-postView__title"><?= e($post["title"]) ?></h1>

      <div class="p-postView__meta">
        
        <span><?= timeAgoTR($post["created_at"]) ?></span>
        <span class="p-postView__dot">•</span>
        <span><?= (int)$post["views"] ?> görüntüleme</span>
      </div>

      <div class="p-postView__body">
        <?= nl2br(e($post["content"])) ?>
      </div>

      <!-- Aksiyonlar -->
      <div class="p-postActions">
        
		<div style="display:flex;align-items:center;gap:14px;margin-top:16px;">

  <div class="p-support">
    <button
      class="p-supportBtn <?= $hasSupported ? 'is-disabled' : '' ?>"
      data-post-id="<?= (int)$post["id"] ?>"
      <?= $hasSupported ? 'disabled' : '' ?>
    >
      +1
    </button>

    <span class="p-supportText">
      <b><?= $supportCount ?></b> kişi destekliyor!
    </span>
  </div>

</div>


        <button
          class="p-postActions__btn p-postActions__btn--danger"
          id="reportBtn"
          data-post-id="<?= (int)$post["id"] ?>"
        >
          Bildir / Şikayet Et
        </button>

        <?php if(!isLoggedIn()): ?>
          <a class="p-postActions__hint" href="<?= BASE_URL ?>/login.php?return=<?= urlencode($_SERVER["REQUEST_URI"]) ?>">
            Desteklemek ve yorum yapmak için giriş yap
          </a>
        <?php endif; ?>
      </div>
    </div>
	
	

    <!-- Yorumlar -->
    <div class="p-comments">
      <div class="p-comments__head">
        <h2 class="p-sectionTitle">Yorumlar</h2>
      </div>

      <?php if(isLoggedIn()): ?>
        <form class="p-commentForm" id="commentForm">
          <input type="hidden" name="post_id" value="<?= (int)$post["id"] ?>">
          <textarea
            name="content"
            id="commentInput"
            maxlength="300"
            rows="3"
            placeholder="Yorum yaz..."
            required
          ></textarea>

          <div class="p-commentForm__bottom">
            <div class="p-commentForm__count"><span id="commentCount">0</span>/300</div>
            <button class="p-commentForm__btn" type="submit">Gönder</button>
          </div>
        </form>
      <?php else: ?>
        <div class="p-commentLogin">
          Yorum yazmak için <a href="<?= BASE_URL ?>/login.php?return=<?= urlencode($_SERVER["REQUEST_URI"]) ?>">giriş yap</a>.
        </div>
      <?php endif; ?>

      <div id="commentList">
        <?php if(empty($comments)): ?>
          <div class="p-commentEmpty">Henüz yorum yok.</div>
        <?php endif; ?>

        <?php foreach($comments as $c): ?>
		<?php
$fullName = trim($c["user_name"] ?? "");
$firstName = $fullName !== "" ? explode(" ", $fullName)[0] : "Anonim";
?>

          <div class="p-commentCard">
            <div class="p-commentCard__top">
              <div class="p-commentCard__user">
  <?= e($firstName) ?>
</div>

              <div class="p-commentCard__time"><?= timeAgoTR($c["created_at"]) ?></div>
            </div>
            <div class="p-commentCard__text"><?= e($c["content"]) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Benzer gönderiler -->
    <div class="p-similar">
      <h2 class="p-sectionTitle">Aynı firmadan benzer gönderiler</h2>

      <?php if(empty($similar)): ?>
        <div class="p-similar__empty">Bu firma için başka gönderi yok.</div>
      <?php else: ?>
        <div class="p-similar__grid">
          <?php foreach($similar as $s): ?>
            <a class="p-similarCard" href="<?= BASE_URL ?>/post.php?id=<?= (int)$s["id"] ?>">
              <div class="p-similarCard__title"><?= e($s["title"]) ?></div>
              <div class="p-similarCard__meta">
                <?= timeAgoTR($s["created_at"]) ?> • <?= (int)$s["views"] ?> görüntüleme
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

  </div>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
