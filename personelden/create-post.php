<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/auth.php";

requireLogin();

// Ceza kontrolü
$stmtBan = $pdo->prepare("SELECT banned_until FROM users WHERE id = ? LIMIT 1");
$stmtBan->execute([(int)$_SESSION["user"]["id"]]);
$bannedUntil = $stmtBan->fetchColumn();

if ($bannedUntil && strtotime($bannedUntil) > time()) {
  die("Hesabınıza geçici gönderi paylaşma cezası uygulanmıştır. Süre bitince tekrar deneyin.");
}


$pageTitle = "Gönderi Oluştur";

$error = "";
$success = "";

/* slug üretici */
function makeSlug($text) {
  $text = mb_strtolower($text);
  $tr = ['ç'=>'c','ğ'=>'g','ı'=>'i','ö'=>'o','ş'=>'s','ü'=>'u'];
  $text = strtr($text, $tr);
  $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
  $text = preg_replace('/[\s-]+/', '-', trim($text));
  return $text ?: "firma";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $company_name = trim($_POST["company_name"] ?? "");
  $title = trim($_POST["title"] ?? "");
  $content = trim($_POST["content"] ?? "");

  // server-side limit (güvenlik)
  if ($company_name === "" || $title === "" || $content === "") {
    $error = "Lütfen firma, başlık ve açıklama alanlarını doldurun.";
  } elseif (mb_strlen($title) > 60) {
    $error = "Başlık maksimum 60 karakter olabilir.";
  } elseif (mb_strlen($content) > 700) {
    $error = "Açıklama maksimum 700 karakter olabilir.";
  } else {

    // 1) firma var mı?
    $stmt = $pdo->prepare("SELECT id FROM companies WHERE name = ? LIMIT 1");
    $stmt->execute([$company_name]);
    $company = $stmt->fetch();

    // 2) yoksa ekle
    if (!$company) {
      $baseSlug = makeSlug($company_name);
      $slug = $baseSlug;
      $i = 1;

      // slug çakışırsa -2, -3...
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

    // 3) gönderiyi ekle
// 3) gönderiyi ekle
$userId = (int)$_SESSION["user"]["id"];
$authorName = $_SESSION["user"]["full_name"] ?? "Anonim";
$isAnonymous = isset($_POST["is_anonymous"]) ? 1 : 0;

$$imagePath = null; // görsel yoksa boş

$insPost = $pdo->prepare("
  INSERT INTO posts (
    company_id,
    user_id,
    title,
    content,
    author_name,
    image_path,
    views,
    status,
    is_anonymous
  )
  VALUES (?, ?, ?, ?, ?, ?, 0, 'pending', ?)
");


$insPost->execute([
  $company_id,
  $userId,
  $title,
  $content,
  $authorName,
  $imagePath,   // 👈 MUTLAKA BURADA OLACAK
  $isAnonymous
]);



$newId = (int)$pdo->lastInsertId();

// pending gönderiyi direkt göstermiyoruz
header("Location: " . BASE_URL . "/index.php?pending=1");
exit;


  }
}

require_once __DIR__ . "/includes/head.php";
require_once __DIR__ . "/includes/navbar.php";
?>

<script>
  window.BASE_URL = "<?= BASE_URL ?>";
</script>


<main class="p-page">
  <section class="p-create">
    <div class="p-create__inner">
      <div class="p-create__card">
        <h1 class="p-create__title">Gönderi oluştur</h1>
        <p class="p-create__desc">
          Hakaret, asılsız iddia ve kimlik bilgisi ifşa eden içerikler sistem tarafından reddedilebilir.
        </p>

        <?php if($error): ?>
          <div class="p-alert p-alert--err"><?= e($error) ?></div>
        <?php endif; ?>

        <form
  class="p-create__form"
  method="post"
  enctype="multipart/form-data"
  autocomplete="off"
>


		<!-- Firmayı anonimleştirme -->

<div class="p-anonRow" style="margin-bottom:12px;">
  <span class="p-anonRow__text">Firmayı ziyaretçilerden gizle.</span>

  <label class="p-anonRow__check">
    <input type="checkbox" id="hideCompanyCheck">
  </label>
</div>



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
                value="<?= e($_POST["company_name"] ?? ($_GET["company"] ?? "")) ?>"

              >
              <div class="p-autocomplete__list" id="companySuggest"></div>
            </div>
            <div class="p-field2__hint">
              Firma sistemimizde varsa size önerilir. Sistemimizde yoksa sadece firmanın ismini yazın.
            </div>
          </div>

          <!-- Başlık -->
          <div class="p-field2">
            <label>Başlık</label>
            <input
              type="text"
              name="title"
              id="titleInput"
              maxlength="60"
              placeholder="Gönderi başlığınızı girin."
              value="<?= e($_POST["title"] ?? "") ?>"
            >
            <div class="p-field2__count">
              <span id="titleCount">0</span>/60
            </div>
          </div>

          <!-- Açıklama -->
          <div class="p-field2">
            <label>Açıklama</label>
            <textarea
              name="content"
              id="contentInput"
              maxlength="700"
              rows="6"
              placeholder="Hakaret ve itibar zedeleyici gönderiler sistem tarafından otomatik reddedilir."
            ><?= e($_POST["content"] ?? "") ?></textarea>

            <div class="p-field2__count">
              <span id="contentCount">0</span>/700
            </div>
          </div>
		  
	<!-- Görsel yükleme -->
<div class="p-field2">
  <label>Görsel ekle (opsiyonel)</label>

  <input
    type="file"
    id="imageInput"
    accept="image/jpeg,image/png,image/webp"
  >

  <div id="imageProgressWrap" style="display:none;margin-top:8px;">
    <div style="height:8px;background:#e5e7eb;border-radius:999px;overflow:hidden;">
      <div id="imageProgressBar"
           style="height:100%;width:0%;background:#16a34a;"></div>
    </div>
    <div id="imageProgressText"
         style="margin-top:6px;font-weight:800;font-size:12px;color:#065f46">
      %0
    </div>

    <button type="button"
            id="imageClearBtn"
            style="margin-top:8px;background:#fef2f2;color:#991b1b;
                   border:1px solid #fecaca;border-radius:999px;
                   padding:6px 10px;font-weight:900;cursor:pointer;">
      Temizle
    </button>
  </div>

  <input type="hidden" name="uploaded_image" id="uploadedImagePath">
</div>
	  
		  
<div class="p-anonRow">
  <span class="p-anonRow__text">Kimliğimi ziyaretçilerden gizle.</span>

  <label class="p-anonRow__check">
    <input type="checkbox" name="is_anonymous" value="1"
      <?= isset($_POST["is_anonymous"]) ? "checked" : "" ?>>
  </label>
</div>



          <button class="p-create__btn" type="submit" id="submitBtn">
  Gönderiyi Paylaş
</button>

        </form>
      </div>
    </div>
  </section>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
