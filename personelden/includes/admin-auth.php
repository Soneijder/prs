<?php
require_once __DIR__ . "/auth.php";

function requireAdmin() {
  requireLogin();

  if (!isset($_SESSION["user"]["id"])) {
    header("Location: " . BASE_URL . "/login.php");
    exit;
  }

  // role DB'den de kontrol edelim (session güvenliği için)
  global $pdo;

  $stmt = $pdo->prepare("SELECT role FROM users WHERE id = ? LIMIT 1");
  $stmt->execute([(int)$_SESSION["user"]["id"]]);
  $role = $stmt->fetchColumn();

  if ($role !== "admin") {
    http_response_code(403);
    die("Bu alana erişim yetkiniz yok.");
  }
}
