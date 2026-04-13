<section class="p-sum">
  <div class="p-sum__inner">
    <div class="p-sum__head">
      <h2 class="p-sectionTitle">Personelden’de neler oluyor?</h2>
      <div class="p-sum__sub">En yeni gönderiler, en yeni yorumlar ve en çok oy alanlar burada.</div>
    </div>

    <div class="p-sum__grid">
      <div class="p-sumBox">
        <div class="p-sumBox__title">En yeni gönderiler</div>
        <?php foreach (array_slice($latestPosts, 0, 4) as $p): ?>
          <a class="p-sumItem" href="<?= BASE_URL ?>/post.php?id=<?= (int)$p["id"] ?>">
            <div class="p-sumItem__main"><?= e($p["title"]) ?></div>
            <div class="p-sumItem__meta"><?= timeAgoTR($p["created_at"]) ?> • <?= (int)$p["views"] ?> okuyucu</div>
          </a>
        <?php endforeach; ?>
        <a class="p-sumMore" href="#">Daha fazla göster</a>
      </div>

      <div class="p-sumBox">
        <div class="p-sumBox__title">En yeni yorumlar</div>
        <?php
        $latestComments = $pdo->query("
  SELECT cm.*, p.title AS post_title
  FROM comments cm
  JOIN posts p ON p.id = cm.post_id
  WHERE p.status = 'approved'
  ORDER BY cm.created_at DESC
  LIMIT 4
")->fetchAll();

        ?>
        <?php foreach ($latestComments as $c): ?>
          <a class="p-sumItem" href="<?= BASE_URL ?>/post.php?id=<?= (int)$c["post_id"] ?>">
            <div class="p-sumItem__main"><?= e($c["post_title"]) ?></div>
            <div class="p-sumItem__meta"><?= timeAgoTR($c["created_at"]) ?> • <?= e($c["user_name"]) ?></div>
          </a>
        <?php endforeach; ?>
        <a class="p-sumMore" href="#">Daha fazla göster</a>
      </div>

      <div class="p-sumBox">
  <div class="p-sumBox__title">En çok oylananlar</div>

  <?php foreach ($mostSupported as $p): ?>
    <a class="p-sumItem" href="<?= BASE_URL ?>/post.php?id=<?= (int)$p["id"] ?>">
      <div class="p-sumItem__main"><?= e($p["title"]) ?></div>
      <div class="p-sumItem__meta">
        <?= (int)$p["support_count"] ?> kişi destekledi • <?= timeAgoTR($p["created_at"]) ?>
      </div>
    </a>
  <?php endforeach; ?>

  <a class="p-sumMore" href="#">Daha fazla göster</a>
</div>

    </div>
  </div>
</section>
