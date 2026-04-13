<section class="p-latest">
  <div class="p-latest__inner">
    <div class="p-latest__head">
      <h2 class="p-sectionTitle">En yeni gönderiler</h2>
      <div class="p-latest__actions">
        <button class="p-latest__arrow" id="pLatestPrev">‹</button>
        <button class="p-latest__arrow" id="pLatestNext">›</button>
      </div>
    </div>

    <div class="p-latest__slider" id="pLatestSlider">
      <?php foreach ($latestPosts as $p): ?>
        <a class="p-postCard" href="<?= BASE_URL ?>/post.php?id=<?= (int)$p["id"] ?>">
          <div class="p-postCard__top">
            <?php
              if ((int)$p["is_anonymous"] === 1) {
                $displayAuthor = "Anonim";
              } else {
                $fullName = trim($p["author_name"] ?? "");
                $parts = explode(" ", $fullName);
                $displayAuthor = $parts[0] ?? $fullName; // sadece ad
              }
            ?>
            <div class="p-postCard__avatar">
              <?= strtoupper(mb_substr($displayAuthor, 0, 1)) ?>
            </div>

            <div class="p-postCard__meta">
              <div class="p-postCard__author"><?= e($displayAuthor) ?></div>
              <div class="p-postCard__company"><?= e($p["company_name"]) ?></div>
            </div>
          </div>
          <div class="p-postCard__title"><?= e($p["title"]) ?></div>
          <div class="p-postCard__sub">
            <?= timeAgoTR($p["created_at"]) ?> • <?= (int)$p["views"] ?> görüntüleme
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
