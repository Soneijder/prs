<?php
require_once __DIR__ . "/includes/config.php";

header("Content-Type: application/json");

if (!isset($_FILES["image"])) {
  echo json_encode(["ok" => false, "error" => "Dosya yok"]);
  exit;
}

$file = $_FILES["image"];

if ($file["size"] > 2 * 1024 * 1024) {
  echo json_encode(["ok" => false, "error" => "Dosya çok büyük"]);
  exit;
}

$info = getimagesize($file["tmp_name"]);
if (!$info) {
  echo json_encode(["ok" => false, "error" => "Geçersiz görsel"]);
  exit;
}

$uploadDir = __DIR__ . "/uploads/post-images/";
if (!is_dir($uploadDir)) {
  mkdir($uploadDir, 0777, true);
}

$filename = uniqid("post_") . ".jpg";
$target = $uploadDir . $filename;

/* Görseli oku */
$src = match ($info["mime"]) {
  "image/jpeg" => imagecreatefromjpeg($file["tmp_name"]),
  "image/png"  => imagecreatefrompng($file["tmp_name"]),
  "image/webp" => imagecreatefromwebp($file["tmp_name"]),
  default => null
};

if (!$src) {
  echo json_encode(["ok" => false, "error" => "Format desteklenmiyor"]);
  exit;
}

/* JPEG olarak kaydet */
imagejpeg($src, $target, 85);
imagedestroy($src);

/* 70 KB üstündeyse quality düşür */
if (filesize($target) > 70 * 1024) {
  $img = imagecreatefromjpeg($target);
  imagejpeg($img, $target, 55);
  imagedestroy($img);
}

echo json_encode([
  "ok" => true,
  "path" => "uploads/post-images/" . $filename
]);
