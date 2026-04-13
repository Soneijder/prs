<section class="p-stats">
  <div class="p-stats__inner">
    <h2 class="p-sectionTitle">Personelden istatistik</h2>

    <div class="p-stats__grid">
      <div class="p-statBox">
        <div class="p-statBox__icon">👤</div>
        <div class="p-statBox__label">Bireysel Üye Sayısı</div>
        <div class="p-statBox__value"><?= number_format($statUsers, 0, ",", ".") ?></div>
      </div>

      <div class="p-statBox">
        <div class="p-statBox__icon">🛡️</div>
        <div class="p-statBox__label">Kayıtlı Marka</div>
        <div class="p-statBox__value"><?= number_format($statCompanies, 0, ",", ".") ?></div>
      </div>

      <div class="p-statBox">
        <div class="p-statBox__icon">✅</div>
        <div class="p-statBox__label">Çözülen Şikayet</div>
        <div class="p-statBox__value"><?= number_format($statSolved, 0, ",", ".") ?></div>
      </div>

      <div class="p-statBox">
        <div class="p-statBox__icon">👁️</div>
        <div class="p-statBox__label">Son 30 Günde Ziyaretçi</div>
        <div class="p-statBox__value"><?= number_format($statVisitors, 0, ",", ".") ?></div>
      </div>
    </div>
  </div>
</section>
