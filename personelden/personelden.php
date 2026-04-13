<?php
require_once __DIR__ . "/includes/config.php";
require_once __DIR__ . "/includes/functions.php";

$pageTitle = "Personelden Kimdir?";
require_once __DIR__ . "/includes/head.php";
require_once __DIR__ . "/includes/navbar.php";
?>

<main class="p-page p-about">
  <div class="p-about__inner">

    <div class="p-aboutCard">
      <h1 class="p-aboutTitle">Personelden kimdir?</h1>

      <p class="p-aboutText">
        Personelden, bazı kendini bilmez personellerin masum bir girişimidir.
        Genel bağlamda sizsiniz, biziz.
      </p>

      <p class="p-aboutText">
        Ancak “Bu web sitesini kim kurdu yahu?” diyorsanız, elbette onun da bir cevabı var.
        Bu personeller kimliklerini gizlemez ama durduk yere de
        <b>“Personelden.com var ya, işte o bizim girişimimiz!”</b>
        diye bağırmaz.
      </p>

      <p class="p-aboutText">
        Yaşları 30’u geçkin bu ademoğullarının mavi yaka tecrübesi olduğu gibi,
        beyaz yaka tecrübesi de bulunmaktadır.
        Bu sebeple işçinin halinden anlarlar ve
        <b>“bazı sorunları çözmeliyim!”</b> derler.
      </p>

      <p class="p-aboutText">
        Girişimin sürdürülebilir olması adına bağış kabul etmemektedirler.
      </p>

      <p class="p-aboutText">
        Ancak reklam anlaşması yapmak isteyen harika ve kurumsal firmalara da
        hayır diyecek kadar enayi değillerdir.
        Bu kurumsal firmalar
        <b>kurumsal@personelden.com</b>
        mail adresinden bizlere ulaşabilirler.
      </p>

      <div class="p-aboutHighlight">
        Gönderiler elimizden geldiğince, kişilerin hukuken sorun yaşamaması adına
        modere edilmektedir. Küfür, hakaret ve açık kimlik ifşası içeren içerikler
        hem gönderilerde hem de yorumlarda reddedilmektedir.
        <br><br>
        Şşş… sizi koruyoruz. Kimliklerinizi açığa çıkarmayacağız. Söz.
      </div>

      <div class="p-aboutCta">
        <a class="p-nav__btn" href="<?= BASE_URL ?>/create-post.php">
          Başla başla başla!
        </a>
      </div>
    </div>

  </div>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
