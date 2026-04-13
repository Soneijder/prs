<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";
require_once __DIR__ . "/../includes/admin-auth.php";

requireAdmin();

$id = (int)($_GET["id"] ?? 0);
$action = $_GET["action"] ?? "";

if ($id <= 0) die("Geçersiz");

if ($action === "approve") {
  $pdo->prepare("UPDATE comments SET status='approved' WHERE id=?")->execute([$id]);
}

if ($action === "reject") {
  $pdo->prepare("UPDATE comments SET status='rejected' WHERE id=?")->execute([$id]);
}

elseif ($action === "delete") {
  $pdo->prepare("DELETE FROM comments WHERE id=?")->execute([$id]);
}

header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
exit;

if ($action === "delete" && $id > 0) {
  $pdo->prepare("DELETE FROM comments WHERE id = ?")->execute([$id]);
  header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
  exit;
}
