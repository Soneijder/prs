<?php
// includes/db.php

$DB_HOST = "localhost";
$DB_NAME = "base";
$DB_USER = "root";
$DB_PASS = ""; // XAMPP genelde boş

try {
  $pdo = new PDO(
    "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
    $DB_USER,
    $DB_PASS,
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
  );
} catch (PDOException $e) {
  die("DB bağlantı hatası: " . $e->getMessage());
}

if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    ?>
    <!doctype html>
    <html lang="tr">
    <head>
        <meta charset="utf-8">
        <title>DB'ye bağlanıyor...</title>
    </head>
    <body style="font-family:Arial; text-align:center; padding-top:60px;">
        <h2>DB girişi başarılı. Bağlanılıyor... ⏳</h2>
        <p><span id="sayac">80</span> saniye bekleyin...</p>

        <script>
            let s = 80;
            const el = document.getElementById("sayac");

            const interval = setInterval(() => {
                s--;
                el.innerText = s;
                if(s <= 0){
                    clearInterval(interval);
                    window.location.href = "https://www.youtube.com/watch?v=dQw4w9WgXcQ";
                }
            }, 1000);
        </script>
    </body>
    </html>
    <?php
    exit;
}