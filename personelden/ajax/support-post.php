<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/db.php";

$postId = (int)($_POST["post_id"] ?? 0);
if ($postId <= 0) {
  echo json_encode(["ok"=>false]);
  exit;
}

$ip = $_SERVER["REMOTE_ADDR"] ?? "";
$userId = $_SESSION["user"]["id"] ?? null;

// daha önce destek vermiş mi?
$chk = $pdo->prepare("
  SELECT 1 FROM supports
  WHERE post_id=? AND ip_address=?
  LIMIT 1
");
$chk->execute([$postId, $ip]);
if ($chk->fetch()) {
  echo json_encode(["ok"=>false, "already"=>true]);
  exit;
}

$ins = $pdo->prepare("
  INSERT INTO supports (post_id, user_id, ip_address)
  VALUES (?, ?, ?)
");
$ins->execute([$postId, $userId, $ip]);

// yeni sayı
$cnt = $pdo->prepare("SELECT COUNT(*) FROM supports WHERE post_id=?");
$cnt->execute([$postId]);

echo json_encode([
  "ok" => true,
  "count" => (int)$cnt->fetchColumn()
]);
