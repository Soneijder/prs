<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/auth.php";

requireLogin(); // ✅ üye olmayan göremez

$pageTitle = "Koku Bildirimi";

$userId = (int)$_SESSION["user"]["id"];
$error = "";
$success = "";

/* slug üretici (create-post ile aynı mantık) */
function makeSlug($text) {
  $text = mb_strtolower($text);
  $tr = ['ç'=>'c','ğ'=>'g','ı'=>'i','ö'=>'o','ş'=>'s','ü'=>'u'];
  $text = strtr($text, $tr);
  $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
  $text = preg_replace('/[\s-]+/', '-', trim($text));
  return $text ?: "firma";
}

/* ✅ Aylık limit: son 30 günde 2 kez */
$limitStmt = $pdo->prepare("
  SELECT COUNT(*) AS c
  FROM smell_reports
  WHERE user_id = ?
    AND created_at >= (NOW() - INTERVAL 30 DAY)
");
$limitStmt->execute([$userId]);
$usedCount = (int)$limitStmt->fetch()["c"];

$canSend = ($usedCount < 2);

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  if (!$canSend) {
    $error = "Spam ve tacizi önlemek adına aylık 2 bildirim krediniz bulunmaktadır. Bu alan, üyelik tarihiniz ve aktifliğiniz göz önünde bulundurularak azalabilir veya artabilir.";
  } else {

    $company_name = trim($_POST["company_name"] ?? "");
    $target_name  = trim($_POST["target_name"] ?? "");
    $department   = trim($_POST["department"] ?? "");
    $smell_type   = $_POST["smell_type"] ?? "";

    if ($company_name === "" || $target_name === "" || $department === "" || $smell_type === "") {
      $error = "Lütfen tüm alanları doldurun.";
    } elseif (mb_strlen($target_name) > 60) {
      $error = "İsim çok uzun.";
    } elseif (mb_strlen($department) > 80) {
      $error = "Departman çok uzun.";
    } elseif (!in_array($smell_type, ["good", "bad"], true)) {
      $error = "Geçersiz koku seçimi.";
    } else {

      // Firma var mı?
      $stmt = $pdo->prepare("SELECT id FROM companies WHERE name = ? LIMIT 1");
      $stmt->execute([$company_name]);
      $company = $stmt->fetch();

      if (!$company) {
        // Firma ekle
        $baseSlug = makeSlug($company_name);
        $slug = $baseSlug;
        $i = 1;

        while (true) {
          $chk = $pdo->prepare("SELECT id FROM companies WHERE slug = ? LIMIT 1");
          $chk->execute([$slug]);
          if (!$chk->fetch()) break;
          $i++;
          $slug = $baseSlug . "-" . $i;
        }

        $ins = $pdo->prepare("INSERT INTO companies (name, slug, sector, logo_color) VALUES (?, ?, NULL, '#5B7CFF')");
        $ins->execute([$company_name, $slug]);

        $company_id = (int)$pdo->lastInsertId();
      } else {
        $company_id = (int)$company["id"];
      }

      // Report ekle
      $insR = $pdo->prepare("
        INSERT INTO smell_reports (user_id, company_id, target_name, department, smell_type)
        VALUES (?, ?, ?, ?, ?)
      ");
      $insR->execute([$userId, $company_id, $target_name, $department, $smell_type]);

      $success = "Bildirim gönderildi. Anasayfaya yönlendiriliyorsunuz...";

      header("Refresh:2; url=" . BASE_URL . "/index.php");
    }
  }
}

require_once __DIR__ . "/includes/head.php";
require_once __DIR__ . "/includes/navbar.php";
?>

<script>
  window.BASE_URL = "<?= BASE_URL ?>";
</script>

<main class="p-page">
  <section class="p-smell">
    <div class="p-smell__inner">

      <div class="p-smellCard">
        <h1 class="p-smellCard__title">Koku bildirimi gönder</h1>
        <div class="p-smellCard__desc">
          Bu bildirimler HR süreçlerine yardımcı olmak amacıyla kaydedilir. Gönderen kişi anonim kalır.
        </div>

        <?php if(!$canSend && !$error): ?>
          <div class="p-alert p-alert--err">
            Kredilerinizi tükettiniz. Bu alanı kullanabilmek için kredi satın almalısınız.
            
          </div>
        <?php endif; ?>

        <?php if($error): ?>
          <div class="p-alert p-alert--err"><?= e($error) ?></div>
        <?php endif; ?>

        <?php if($success): ?>
          <div class="p-alert p-alert--ok"><?= e($success) ?></div>
        <?php endif; ?>

        <form class="p-smellForm" method="post" autocomplete="off">

          <!-- Firma seç -->
          <div class="p-field2">
            <label>Firma Seç</label>
            <div class="p-autocomplete">
              <input
                type="text"
                name="company_name"
                id="companyInput"
                maxlength="150"
                placeholder="Firma adını yazın..."
                value="<?= e($_POST["company_name"] ?? "") ?>"
                <?= $canSend ? "" : "disabled" ?>
              >
              <div class="p-autocomplete__list" id="companySuggest"></div>
            </div>
            <div class="p-field2__hint">
              Firma varsa önerilir, yoksa yeni firma olarak eklenir.
            </div>
          </div>

          <!-- İsim -->
          <div class="p-field2">
            <label>İsim</label>
            <input
              type="text"
              name="target_name"
              maxlength="60"
              placeholder="Soy ismini girmeyin. Sadece isim"
              value="<?= e($_POST["target_name"] ?? "") ?>"
              <?= $canSend ? "" : "disabled" ?>
            >
          </div>

          <!-- Departman -->
          <div class="p-field2">
            <label>Departman</label>
            <input
              type="text"
              name="department"
              maxlength="80"
              placeholder="Bildirimde bulunacağınız kişinin departmanını girin"
              value="<?= e($_POST["department"] ?? "") ?>"
              <?= $canSend ? "" : "disabled" ?>
            >
          </div>

          <!-- Koku seçimi -->
          <div class="p-field2">
            <label>Bildirim tipi</label>
            <div class="p-radioRow">
              <label class="p-radio">
                <input type="radio" name="smell_type" value="good" <?= (($_POST["smell_type"] ?? "") === "good") ? "checked" : "" ?> <?= $canSend ? "" : "disabled" ?>>
                <span>İyi kokuyor</span>
              </label>

              <label class="p-radio">
                <input type="radio" name="smell_type" value="bad" <?= (($_POST["smell_type"] ?? "") === "bad") ? "checked" : "" ?> <?= $canSend ? "" : "disabled" ?>>
                <span>Kötü kokuyor</span>
              </label>
            </div>
          </div>

          <button class="p-smellForm__btn" type="submit" <?= $canSend ? "" : "disabled" ?>>
            Bildirim gönder
          </button>

        </form>
      </div>

    </div>
  </section>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
