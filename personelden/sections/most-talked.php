<section class="p-talked">
  <div class="p-talked__inner">
    <div class="p-talked__head">
      <h2 class="p-sectionTitle">En çok konuşulanlar</h2>
      <div class="p-talked__note"></div>
    </div>

    <div class="p-talked__row" id="pTalkedRow">
      <?php foreach ($mostTalked as $p): ?>
        <?php
          if ((int)$p["is_anonymous"] === 1) {
            $displayAuthor = "Anonim";
          } else {
            $fullName = trim($p["author_name"] ?? "");
            $parts = explode(" ", $fullName);
            $displayAuthor = $parts[0] ?? $fullName;
          }
        ?>

        <a class="p-talkCard" href="<?= BASE_URL ?>/post.php?id=<?= (int)$p["id"] ?>">
          <div class="p-talkCard__top">
            <div class="p-talkCard__avatar">
              <?= strtoupper(mb_substr($displayAuthor, 0, 1)) ?>
            </div>

            <div class="p-talkCard__meta">
              <div class="p-talkCard__author"><?= e($displayAuthor) ?></div>
              <div class="p-talkCard__company"><?= e($p["company_name"]) ?></div>
            </div>

            <div class="p-talkCard__badge">
              💬 <?= (int)$p["comment_count"] ?>
            </div>
          </div>

          <div class="p-talkCard__title"><?= e($p["title"]) ?></div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
