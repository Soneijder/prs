<?php
// includes/functions.php

function e($str) {
  return htmlspecialchars($str ?? "", ENT_QUOTES, "UTF-8");
}

function timeAgoTR($datetime) {
  $ts = strtotime($datetime);
  $diff = time() - $ts;

  if ($diff < 60) return "Az önce";
  if ($diff < 3600) return floor($diff/60) . " dk önce";
  if ($diff < 86400) return floor($diff/3600) . " saat önce";
  return floor($diff/86400) . " gün önce";
}
