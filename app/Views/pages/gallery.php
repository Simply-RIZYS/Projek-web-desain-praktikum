<?php
/** @var list<string> $foto */
/** @var list<array<string, mixed>> $models */
/** @var string $kategoriAktif */
/** @var string $modelAwalId */

$models        = $models ?? [];
$kategoriAktif = $kategoriAktif ?? 'Laki-laki';
$modelAwalId   = $modelAwalId ?? '';

$modelsPayload = array_values(array_map(static function (array $m): array {
    return [
        'id'        => (string) ($m['id'] ?? ''),
        'nama'      => (string) ($m['nama'] ?? ''),
        'kategori'  => (string) ($m['kategori'] ?? 'Laki-laki'),
        'fotoUrl'   => resolve_foto_url((string) ($m['foto'] ?? '')),
        'deskripsi' => (string) ($m['deskripsi'] ?? ''),
        'urutan'    => (int) ($m['urutan'] ?? 0),
    ];
}, $models));
?>
<section class="page" id="page-gallery"
  data-models="<?= esc(json_encode($modelsPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]', 'attr') ?>"
  data-kategori-awal="<?= esc($kategoriAktif, 'attr') ?>"
  data-model-awal="<?= esc($modelAwalId, 'attr') ?>"
  data-booking-url="<?= esc(site_url('booking'), 'attr') ?>"
  data-login-url="<?= esc(site_url('login'), 'attr') ?>">
  <div class="wrap">
    <div class="section-head gallery-head">
      <div>
        <h2>Gallery Model Cukuran</h2>
        <p class="muted small">Pilih kategori lalu klik foto model untuk melihat detail lengkap dan langsung booking.</p>
      </div>
      <div class="gallery-filters" id="galleryFilters" role="tablist" aria-label="Filter kategori model cukuran">
        <button type="button" class="filter-btn <?= $kategoriAktif === 'Laki-laki' ? 'active' : '' ?>" data-kategori="Laki-laki">Laki-laki</button>
        <button type="button" class="filter-btn <?= $kategoriAktif === 'Perempuan' ? 'active' : '' ?>" data-kategori="Perempuan">Perempuan</button>
      </div>
    </div>

    <div class="model-grid" id="galleryGrid">
      <?php foreach ($modelsPayload as $m) : ?>
        <?php $sembunyi = $m['kategori'] !== $kategoriAktif; ?>
        <article class="model-card<?= $sembunyi ? ' is-hidden' : '' ?>"
          data-model-id="<?= esc($m['id'], 'attr') ?>"
          data-kategori="<?= esc($m['kategori'], 'attr') ?>"
          tabindex="0"
          role="button"
          aria-label="Lihat detail <?= esc($m['nama'], 'attr') ?>">
          <div class="model-photo">
            <img src="<?= esc($m['fotoUrl'], 'attr') ?>" alt="<?= esc($m['nama'], 'attr') ?>" loading="lazy">
            <span class="model-selected-badge">✓ Dipilih</span>
          </div>
          <div class="model-body">
            <span class="tag model-cat-tag"><?= esc($m['kategori']) ?></span>
            <h3 class="model-title"><?= esc($m['nama']) ?></h3>
            <p class="model-desc"><?= esc($m['deskripsi']) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="empty is-hidden" id="galleryEmpty" style="margin-top:16px">Belum ada model cukuran pada kategori ini.</div>
  </div>
</section>

<div class="gallery-detail" id="galleryDetail" hidden aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="gdNama">
  <header class="gd-topbar">
    <button type="button" class="gd-back" id="gdBack">← Kembali ke Gallery</button>
    <div class="gd-position" id="gdPosition">1 / 1</div>
  </header>

  <div class="gd-container">
    <div class="gd-card">
      <div class="gd-stage">
        <img class="gd-blur-bg" id="gdBlurBg" src="" alt="" aria-hidden="true">
        <img class="gd-main-img" id="gdMainImg" src="" alt="">
      </div>

      <div class="gd-info">
        <div class="gd-badges">
          <span class="tag" id="gdKategori" style="width:fit-content"></span>
          <span class="gd-code" id="gdKode"></span>
        </div>

        <h2 class="bebas gd-title" id="gdNama"></h2>
        <div class="gd-accent"></div>

        <div class="gd-desc-box">
          <p id="gdDeskripsi"></p>
        </div>

        <ul class="gd-meta-list">
          <li>Referensi model ini otomatis terbawa ke barber saat booking.</li>
          <li>Estimasi waktu pengerjaan standar ± 30 menit per slot.</li>
          <li>Dapat ditambahkan catatan khusus pada form booking online.</li>
        </ul>

        <div class="gd-actions">
          <a class="btn" id="gdBookBtn" href="<?= site_url('booking') ?>">📅 Booking Model Ini</a>
          <button class="btn dark" type="button" id="gdSelectBtn">✅ Pilih Model Ini</button>
        </div>

        <div class="gd-nav" id="gdNav">
          <button type="button" class="btn ghost sm" id="gdPrevBtn">← Sebelumnya</button>
          <button type="button" class="btn ghost sm" id="gdNextBtn">Berikutnya →</button>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="<?= base_url('assets/js/gallery-catalog.js?v=1') ?>" defer></script>
