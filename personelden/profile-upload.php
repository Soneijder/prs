<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/functions.php";
require_once __DIR__ . "/includes/auth.php";

requireLogin();

$userId = (int)$_SESSION["user"]["id"];

// ✅ Limitler
$MAX_UPLOAD_BYTES = 2 * 1024 * 1024; // 2 MB
$TARGET_MAX_SIDE  = 256;       // en fazla 256px (küçük alan için yeter)
$TARGET_QUALITY   = 55;        // jpeg quality (10kb civarı için iyi)

if (!isset($_FILES["avatar"]) || $_FILES["avatar"]["error"] !== UPLOAD_ERR_OK) {
  header("Location: " . BASE_URL . "/profile.php");
  exit;
}

$file = $_FILES["avatar"];

// ✅ Boyut kontrol (ham dosya)
if ($file["size"] > $MAX_UPLOAD_BYTES) {
  die("Dosya çok büyük. Maksimum 50 KB yükleyebilirsin.");
}

// ✅ MIME doğrula
$allowed = [
  "image/jpeg" => "jpg",
  "image/png"  => "png",
  "image/webp" => "webp"
];

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file["tmp_name"]);
finfo_close($finfo);

if (!isset($allowed[$mime])) {
  die("Sadece JPG/PNG/WebP yükleyebilirsin.");
}

// ✅ Eski avatarı bul (silmek için)
$oldStmt = $pdo->prepare("SELECT avatar FROM users WHERE id = ? LIMIT 1");
$oldStmt->execute([$userId]);
$oldAvatar = $oldStmt->fetchColumn();

// uploads dir
$targetDir = __DIR__ . "/uploads/avatars/";
if (!is_dir($targetDir)) {
  mkdir($targetDir, 0777, true);
}

// ✅ Yeni dosya adı (tek kullanıcı = tek dosya mantığı)
$newFilename = "u{$userId}.jpg"; // her zaman jpg kaydedeceğiz (küçültme için)
$targetPath  = $targetDir . $newFilename;

// ✅ Görseli GD ile küçült + JPG yap
if (!function_exists("imagecreatefromjpeg")) {
  die("Sunucuda GD açık değil. (imagecreatefromjpeg bulunamadı)");
}

$tmp = $file["tmp_name"];
$img = null;

// Kaynak resmi oku
if ($mime === "image/jpeg") {
  $img = @imagecreatefromjpeg($tmp);
} elseif ($mime === "image/png") {
  $img = @imagecreatefrompng($tmp);
} elseif ($mime === "image/webp") {
  if (!function_exists("imagecreatefromwebp")) {
    die("WEBP desteklenmiyor (GD webp kapalı).");
  }
  $img = @imagecreatefromwebp($tmp);
}

if (!$img) {
  die("Görsel okunamadı.");
}

// ✅ Oranlı küçültme
$w = imagesx($img);
$h = imagesy($img);

$maxSide = max($w, $h);
$scale = ($maxSide > $TARGET_MAX_SIDE) ? ($TARGET_MAX_SIDE / $maxSide) : 1;

$newW = (int)floor($w * $scale);
$newH = (int)floor($h * $scale);

// Yeni canvas
$newImg = imagecreatetruecolor($newW, $newH);

// PNG şeffaflık gibi durumlar için beyaz arka plan
$white = imagecolorallocate($newImg, 255, 255, 255);
imagefill($newImg, 0, 0, $white);

// yeniden örnekle
imagecopyresampled($newImg, $img, 0, 0, 0, 0, $newW, $newH, $w, $h);

// ✅ Kaydet (JPEG)
imagejpeg($newImg, $targetPath, $TARGET_QUALITY);

// hafıza temizle
imagedestroy($img);
imagedestroy($newImg);

// ✅ Eğer yine de büyük kaldıysa (çok nadir) quality düşür
$finalSize = filesize($targetPath);
if ($finalSize > (12 * 1024)) { // ~12KB üstü olmasın istiyoruz
  // biraz daha düşür
  $img2 = @imagecreatefromjpeg($targetPath);
  if ($img2) {
    imagejpeg($img2, $targetPath, 40);
    imagedestroy($img2);
  }
}

// ✅ DB path
$relativePath = "uploads/avatars/" . $newFilename;

// ✅ users.avatar güncelle
$upd = $pdo->prepare("UPDATE users SET avatar = ? WHERE id = ?");
$upd->execute([$relativePath, $userId]);

// ✅ Eski avatarı sil (aynı dosyaya yazdığımız için genelde gerek kalmaz)
// ama eski path başka bir şeyse silmeye çalışalım
if ($oldAvatar && $oldAvatar !== $relativePath) {
  $oldFull = __DIR__ . "/" . $oldAvatar;
  if (file_exists($oldFull)) {
    @unlink($oldFull);
  }
}

header("Location: " . BASE_URL . "/profile.php");
exit;
