<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";
require_once __DIR__ . "/../includes/auth.php";

header("Content-Type: application/json; charset=utf-8");

if (!isLoggedIn()) {
  echo json_encode(["ok" => false, "error" => "Bildirmek için giriş yapmalısın."]);
  exit;
}

$post_id = (int)($_POST["post_id"] ?? 0);
$reason = trim($_POST["reason"] ?? "");

if ($post_id <= 0 || $reason === "") {
  echo json_encode(["ok" => false, "error" => "Sebep seçmelisin."]);
  exit;
}

if (mb_strlen($reason) > 200) {
  echo json_encode(["ok" => false, "error" => "Sebep çok uzun."]);
  exit;
}

$user_id = (int)$_SESSION["user"]["id"];

$ins = $pdo->prepare("INSERT INTO post_reports (post_id, user_id, reason) VALUES (?, ?, ?)");
$ins->execute([$post_id, $user_id, $reason]);

echo json_encode(["ok" => true, "message" => "Bildirimin alındı. İncelenecek."]);
