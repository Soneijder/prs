<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";

header("Content-Type: application/json; charset=utf-8");

$q = trim($_GET["q"] ?? "");
if ($q === "" || mb_strlen($q) < 2) {
  echo json_encode([]);
  exit;
}

$stmt = $pdo->prepare("
  SELECT id, name
  FROM companies
  WHERE name LIKE ?
  ORDER BY name ASC
  LIMIT 8
");
$stmt->execute(["%{$q}%"]);

echo json_encode($stmt->fetchAll());
