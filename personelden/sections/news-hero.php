<section class="p-newsHero">
  <div class="p-newsHero__inner">

    <div class="p-newsHero__slider" id="newsHeroSlider">

      <!-- Slide -->
      <a class="p-newsHero__slide is-active" href="#">
        <div class="p-newsHero__image"
             style="background-image:url('<?= BASE_URL ?>/assets/img/news-placeholder.jpg')">
        </div>

        <div class="p-newsHero__content">
          <div class="p-newsHero__badge">Haber</div>
          <h2 class="p-newsHero__title">
            Personelden’de yeni dönem başlıyor
          </h2>
          <p class="p-newsHero__desc">
            Platformda kullanıcı güvenliğini artıran yeni özellikler yayında.
          </p>
        </div>
      </a>

      <!-- Aynı yapıdan 4–5 tane daha olacak -->
      <a class="p-newsHero__slide" href="#">
        <div class="p-newsHero__image"></div>
        <div class="p-newsHero__content">
          <div class="p-newsHero__badge">Duyuru</div>
          <h2 class="p-newsHero__title">Yeni moderasyon kuralları</h2>
          <p class="p-newsHero__desc">Gönderiler artık daha hızlı inceleniyor.</p>
        </div>
      </a>

    </div>

    <!-- Pagination -->
    <div class="p-newsHero__dots" id="newsHeroDots">
      <button class="is-active"></button>
      <button></button>
      <button></button>
      <button></button>
      <button></button>
    </div>

  </div>
</section>
