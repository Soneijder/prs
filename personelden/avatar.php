<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/db.php";
require_once __DIR__ . "/includes/auth.php";

requireLogin(); // ✅ login olmayan görmesin

$userId = (int)$_SESSION["user"]["id"];

// sadece kendi avatarı
$stmt = $pdo->prepare("SELECT avatar FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$userId]);
$avatar = $stmt->fetchColumn();

if (!$avatar) {
  http_response_code(404);
  exit;
}

$fullPath = __DIR__ . "/" . $avatar;

if (!file_exists($fullPath)) {
  http_response_code(404);
  exit;
}

$ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));

$mime = "image/jpeg";
if ($ext === "png") $mime = "image/png";
if ($ext === "webp") $mime = "image/webp";

header("Content-Type: " . $mime);
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");

readfile($fullPath);
exit;
