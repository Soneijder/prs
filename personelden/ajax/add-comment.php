<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";
require_once __DIR__ . "/../includes/auth.php";

header("Content-Type: application/json; charset=utf-8");

if (!isLoggedIn()) {
  echo json_encode(["ok" => false, "error" => "Giriş yapmalısın."]);
  exit;
}

$post_id = (int)($_POST["post_id"] ?? 0);
$content = trim($_POST["content"] ?? "");

if ($post_id <= 0 || $content === "") {
  echo json_encode(["ok" => false, "error" => "Yorum boş olamaz."]);
  exit;
}

if (mb_strlen($content) > 300) {
  echo json_encode(["ok" => false, "error" => "Yorum maksimum 300 karakter olabilir."]);
  exit;
}

$user_name = $_SESSION["user"]["full_name"] ?? "Anonim";

try {
  $stmt = $pdo->prepare("
    INSERT INTO comments (post_id, user_name, content, status)
VALUES (?, ?, ?, 'pending')

  ");
  $stmt->execute([$post_id, $user_name, $content]);

  echo json_encode([
    "ok" => true,
    "comment" => [
      "user_name" => $user_name,
      "content" => $content
    ]
  ]);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode([
    "ok" => false,
    "error" => "Sunucu hatası"
  ]);
}
