<?php
// includes/auth.php

function isLoggedIn(): bool {
  return isset($_SESSION["user"]) && is_array($_SESSION["user"]);
}

function requireLogin() {
  if (!isLoggedIn()) {
    $current = $_SERVER["REQUEST_URI"] ?? (BASE_URL . "/index.php");
    header("Location: " . BASE_URL . "/login.php?return=" . urlencode($current));
    exit;
  }
}


function currentUser() {
  return $_SESSION["user"] ?? null;
}
