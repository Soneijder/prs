<?php
require_once __DIR__ . "/../includes/config.php";
require_once __DIR__ . "/../includes/db.php";
require_once __DIR__ . "/../includes/functions.php";
require_once __DIR__ . "/../includes/admin-auth.php";

requireAdmin();

function makeSlug($text) {
  $text = mb_strtolower($text);
  $tr = ['ç'=>'c','ğ'=>'g','ı'=>'i','ö'=>'o','ş'=>'s','ü'=>'u'];
  $text = strtr($text, $tr);
  $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
  $text = preg_replace('/[\s-]+/', '-', trim($text));
  return $text ?: "firma";
}

$action = $_GET["action"] ?? ($_POST["action"] ?? "");
$id = (int)($_GET["id"] ?? ($_POST["id"] ?? 0));

if ($action === "approve" && $id > 0) {
  $pdo->prepare("UPDATE posts SET status='approved' WHERE id=?")->execute([$id]);
  header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
  exit;
}

if ($action === "reject" && $id > 0) {
  $pdo->prepare("UPDATE posts SET status='rejected' WHERE id=?")->execute([$id]);
  header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
  exit;
}

if ($action === "delete_user" && $id > 0) {
  $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
  header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
  exit;
}

if ($action === "ban10" && $id > 0) {
  $pdo->prepare("UPDATE users SET banned_until = DATE_ADD(NOW(), INTERVAL 10 DAY) WHERE id=?")->execute([$id]);
  header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
  exit;
}

if ($action === "make_admin" && $id > 0) {
  $pdo->prepare("UPDATE users SET role='admin' WHERE id=?")->execute([$id]);
  header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
  exit;
}

if ($action === "delete_company" && $id > 0) {
  // posts company_id ile bağlı → foreign key cascade yoksa önce posts sileriz
  $pdo->prepare("DELETE FROM posts WHERE company_id=?")->execute([$id]);
  $pdo->prepare("DELETE FROM companies WHERE id=?")->execute([$id]);

  header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
  exit;
}

if ($action === "add_company") {
  $name = trim($_POST["company_name"] ?? "");
  if ($name === "") {
    header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
    exit;
  }

  $baseSlug = makeSlug($name);
  $slug = $baseSlug;
  $i = 1;
  while (true) {
    $chk = $pdo->prepare("SELECT id FROM companies WHERE slug = ? LIMIT 1");
    $chk->execute([$slug]);
    if (!$chk->fetch()) break;
    $i++;
    $slug = $baseSlug . "-" . $i;
  }

  $pdo->prepare("INSERT INTO companies (name, slug, sector, logo_color) VALUES (?, ?, NULL, '#5B7CFF')")
      ->execute([$name, $slug]);

  header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
  exit;
}

// edit şimdilik yok (sonraki adımda edit ekranını ekleriz)
http_response_code(400);
die("Geçersiz işlem.");

if ($action === "add_note") {
  $adminId = (int)$_SESSION["user"]["id"];
  $note = trim($_POST["note"] ?? "");

  if ($note !== "") {
    $stmt = $pdo->prepare("INSERT INTO admin_notes (admin_user_id, note) VALUES (?, ?)");
    $stmt->execute([$adminId, $note]);
  }

  header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
  exit;
}

if ($action === "delete_note" && $id > 0) {
  $adminId = (int)$_SESSION["user"]["id"];
  $pdo->prepare("DELETE FROM admin_notes WHERE id=? AND admin_user_id=?")->execute([$id, $adminId]);
  header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
  exit;
}

if ($action === "approve_comment" && $id > 0) {
  $pdo->prepare("UPDATE comments SET status='approved' WHERE id=?")->execute([$id]);
  header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
  exit;
}

if ($action === "reject_comment" && $id > 0) {
  $pdo->prepare("DELETE FROM comments WHERE id = ?")->execute([$id]);
  header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
  exit;
}

if ($action === "approve_comment" && $id > 0) {
  $pdo->prepare("UPDATE comments SET status='approved' WHERE id=?")->execute([$id]);
  header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
  exit;
}

if ($action === "reject_comment" && $id > 0) {
  $pdo->prepare("UPDATE comments SET status='rejected' WHERE id=?")->execute([$id]);
  header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
  exit;
}

if ($action === "delete_post" && $id > 0) {
  $pdo->prepare("DELETE FROM posts WHERE id=?")->execute([$id]);
  header("Location: " . BASE_URL . "/cekmekoy/dashboard.php");
  exit;
}
