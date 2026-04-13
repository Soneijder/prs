<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/auth.php";

requireLogin(); // ✅ en kritik: login zorunlu

$userId = (int)$_SESSION["user"]["id"];

// kullanıcı bilgisi
$stmt = $pdo->prepare("SELECT id, full_name, email, avatar, created_at FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if(!$user){
  die("Kullanıcı bulunamadı.");
}

// pagination
$postsPage = max(1, (int)($_GET["posts_page"] ?? 1));
$commentsPage = max(1, (int)($_GET["comments_page"] ?? 1));
$limit = 10;

$postsOffset = ($postsPage - 1) * $limit;
$commentsOffset = ($commentsPage - 1) * $limit;

// Gönderilerim (count)
$postsCountStmt = $pdo->prepare("SELECT COUNT(*) AS c FROM posts WHERE author_name = ?");
$postsCountStmt->execute([$user["full_name"]]);
$totalPosts = (int)$postsCountStmt->fetch()["c"];
$totalPostsPages = max(1, (int)ceil($totalPosts / $limit));

// Gönderilerim (list)
$postsStmt = $pdo->prepare("
  SELECT p.id, p.title, p.created_at, p.views, c.name AS company_name
  FROM posts p
  JOIN companies c ON c.id = p.company_id
  WHERE p.author_name = ?
  ORDER BY p.created_at DESC
  LIMIT $limit OFFSET $postsOffset
");
$postsStmt->execute([$user["full_name"]]);
$myPosts = $postsStmt->fetchAll();

// Yorumlarım (count)
$commentsCountStmt = $pdo->prepare("SELECT COUNT(*) AS c FROM comments WHERE user_name = ?");
$commentsCountStmt->execute([$user["full_name"]]);
$totalComments = (int)$commentsCountStmt->fetch()["c"];
$totalCommentsPages = max(1, (int)ceil($totalComments / $limit));

// Yorumlarım (list)
$commentsStmt = $pdo->prepare("
  SELECT cm.id, cm.content, cm.created_at, p.id AS post_id, p.title AS post_title
  FROM comments cm
  JOIN posts p ON p.id = cm.post_id
  WHERE cm.user_name = ?
  ORDER BY cm.created_at DESC
  LIMIT $limit OFFSET $commentsOffset
");
$commentsStmt->execute([$user["full_name"]]);
$myComments = $commentsStmt->fetchAll();

// avatar var mı?
$avatarPath = $user["avatar"] ? BASE_URL . "/avatar.php" : null;

$pageTitle = "Profilim";
require_once __DIR__ . "/includes/head.php";
require_once __DIR__ . "/includes/navbar.php";
?>

<main class="p-page">
  <section class="p-profile">
    <div class="p-profile__inner">

      <div class="p-profileCard">
        <div class="p-profileCard__top">
          <?php if($avatarPath): ?>
            <img class="p-profileCard__avatarImg" src="<?= e($avatarPath) ?>?v=<?= time() ?>" alt="Profil Fotoğrafı">
          <?php else: ?>
            <div class="p-profileCard__avatar">
              <?= strtoupper(mb_substr($user["full_name"], 0, 1)) ?>
            </div>
          <?php endif; ?>

          <div class="p-profileCard__meta">
            <div class="p-profileCard__name"><?= e($user["full_name"]) ?></div>
            <div class="p-profileCard__sub"><?= e($user["email"]) ?></div>
          </div>
        </div>

        <!-- Avatar upload -->
        <form class="p-profileUpload" action="<?= BASE_URL ?>/profile-upload.php" method="post" enctype="multipart/form-data">
          <label class="p-profileUpload__label">
            Profil resmi yükle
            <input type="file" name="avatar" accept="image/png, image/jpeg, image/webp">
          </label>
          <button class="p-profileUpload__btn" type="submit">Kaydet</button>
        </form>

        <div class="p-profileCard__note">
          Bu sayfa sadece sana özeldir. Başka kullanıcılar görüntüleyemez.
        </div>
      </div>

      <div class="p-profileGrid">

        <!-- Gönderilerim -->
        <div class="p-box">
          <div class="p-box__head">
            <h2 class="p-box__title">Gönderilerim</h2>
            <div class="p-box__count"><?= $totalPosts ?> gönderi</div>
          </div>

          <?php if(empty($myPosts)): ?>
            <div class="p-box__empty">Henüz gönderin yok.</div>
          <?php else: ?>
            <div class="p-list">
              <?php foreach($myPosts as $p): ?>
                <a class="p-listItem" href="<?= BASE_URL ?>/post.php?id=<?= (int)$p["id"] ?>">
                  <div class="p-listItem__title"><?= e($p["title"]) ?></div>
                  <div class="p-listItem__meta">
                    <?= e($p["company_name"]) ?> • <?= timeAgoTR($p["created_at"]) ?> • <?= (int)$p["views"] ?> görüntüleme
                  </div>
                </a>
              <?php endforeach; ?>
            </div>

            <?php if($totalPostsPages > 1): ?>
              <div class="p-pagination">
                <?php for($i=1; $i <= $totalPostsPages; $i++): ?>
                  <a class="p-pageBtn <?= ($i === $postsPage) ? "is-active" : "" ?>"
                     href="<?= BASE_URL ?>/profile.php?posts_page=<?= $i ?>&comments_page=<?= $commentsPage ?>">
                    <?= $i ?>
                  </a>
                <?php endfor; ?>
              </div>
            <?php endif; ?>
          <?php endif; ?>
        </div>

        <!-- Yorumlarım -->
        <div class="p-box">
          <div class="p-box__head">
            <h2 class="p-box__title">Yorumlarım</h2>
            <div class="p-box__count"><?= $totalComments ?> yorum</div>
          </div>

          <?php if(empty($myComments)): ?>
            <div class="p-box__empty">Henüz yorumun yok.</div>
          <?php else: ?>
            <div class="p-list">
              <?php foreach($myComments as $c): ?>
                <a class="p-listItem" href="<?= BASE_URL ?>/post.php?id=<?= (int)$c["post_id"] ?>">
                  <div class="p-listItem__title"><?= e($c["post_title"]) ?></div>
                  <div class="p-listItem__meta">
                    <?= timeAgoTR($c["created_at"]) ?> • <?= e($c["content"]) ?>
                  </div>
                </a>
              <?php endforeach; ?>
            </div>

            <?php if($totalCommentsPages > 1): ?>
              <div class="p-pagination">
                <?php for($i=1; $i <= $totalCommentsPages; $i++): ?>
                  <a class="p-pageBtn <?= ($i === $commentsPage) ? "is-active" : "" ?>"
                     href="<?= BASE_URL ?>/profile.php?posts_page=<?= $postsPage ?>&comments_page=<?= $i ?>">
                    <?= $i ?>
                  </a>
                <?php endfor; ?>
              </div>
            <?php endif; ?>
          <?php endif; ?>
        </div>

      </div>

    </div>
  </section>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
