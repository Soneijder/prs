<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";
require_once __DIR__ . "/../includes/auth.php";

header("Content-Type: application/json; charset=utf-8");

if (!isLoggedIn()) {
  echo json_encode(["ok" => false, "error" => "Desteklemek için giriş yapmalısın."]);
  exit;
}

$post_id = (int)($_POST["post_id"] ?? 0);
$user_id = (int)$_SESSION["user"]["id"];

if ($post_id <= 0) {
  echo json_encode(["ok" => false, "error" => "Geçersiz gönderi."]);
  exit;
}

// daha önce desteklemiş mi?
$chk = $pdo->prepare("SELECT id FROM post_votes WHERE post_id = ? AND user_id = ? LIMIT 1");
$chk->execute([$post_id, $user_id]);
$exists = $chk->fetch();

if ($exists) {
  // geri al
  $del = $pdo->prepare("DELETE FROM post_votes WHERE post_id = ? AND user_id = ?");
  $del->execute([$post_id, $user_id]);
  $voted = false;
} else {
  // destekle
  $ins = $pdo->prepare("INSERT INTO post_votes (post_id, user_id) VALUES (?, ?)");
  $ins->execute([$post_id, $user_id]);
  $voted = true;
}

$count = $pdo->prepare("SELECT COUNT(*) AS c FROM post_votes WHERE post_id = ?");
$count->execute([$post_id]);
$total = (int)$count->fetch()["c"];

echo json_encode(["ok" => true, "voted" => $voted, "total" => $total]);
