<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";

$pageTitle = "Söz şimdi Personelde!";

$companies = $pdo->query("SELECT * FROM companies ORDER BY name ASC")->fetchAll();

$latestPosts = $pdo->query("
  SELECT p.*, c.name AS company_name
  FROM posts p
  JOIN companies c ON c.id = p.company_id
  WHERE p.status = 'approved'
  ORDER BY p.created_at DESC
  LIMIT 10
")->fetchAll();


$mostTalked = $pdo->query("
  SELECT p.*, c.name AS company_name,
  (SELECT COUNT(*) FROM comments cm WHERE cm.post_id = p.id) AS comment_count
  FROM posts p
  JOIN companies c ON c.id = p.company_id
  WHERE p.status = 'approved'
  ORDER BY comment_count DESC, p.views DESC
  LIMIT 10
")->fetchAll();

$mostSupported = $pdo->query("
  SELECT 
    p.id,
    p.title,
    p.created_at,
    COUNT(s.id) AS support_count
  FROM posts p
  LEFT JOIN supports s ON s.post_id = p.id
  WHERE p.status = 'approved'
  GROUP BY p.id
  ORDER BY support_count DESC, p.created_at DESC
  LIMIT 4
")->fetchAll();


// Stats
$statUsers = 14040152; // şimdilik sabit (sonra users tablosu)
$statCompanies = (int)$pdo->query("SELECT COUNT(*) AS c FROM companies")->fetch()["c"];
$statSolved = 4165680; // sonra çözüldü alanı açarız
$statVisitors = 21378240; // sonra analytics bağlarız

require_once __DIR__ . "/includes/head.php";
require_once __DIR__ . "/includes/navbar.php";
?>

<main class="p-page">

<?php if(isset($_GET["pending"])): ?>
  <div class="p-alert p-alert--ok" style="margin:14px auto; width:min(1100px,92%);">
    Gönderiniz incelemeye alındı. Onaylandıktan sonra yayına alınacaktır.
  </div>
<?php endif; ?>


  <?php include __DIR__ . "/sections/hero.php"; ?>
  <?php include __DIR__ . "/sections/seek-rights-cta.php"; ?>

  


  <?php include __DIR__ . "/sections/latest-posts.php"; ?>
    <?php include __DIR__ . "/sections/summary-lists.php"; ?>
	<?php include __DIR__ . "/sections/smell-cta.php"; ?>
  <?php include __DIR__ . "/sections/most-talked.php"; ?>
  
  <?php include __DIR__ . "/sections/brand-cta.php"; ?>
  <?php include __DIR__ . "/sections/stats.php"; ?>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
