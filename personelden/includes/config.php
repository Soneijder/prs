<?php
// includes/config.php
if (session_status() === PHP_SESSION_NONE) session_start();

define("SITE_NAME", "Personelden");
define("BASE_URL", "/personelden"); // localde klasör adı neyse onu yaz
