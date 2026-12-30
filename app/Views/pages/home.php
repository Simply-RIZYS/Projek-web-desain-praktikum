<?php
/** @var list<array<string, mixed>> $pencukur */
/** @var list<array<string, mixed>> $layanan */
/** @var list<string> $foto */
/** @var list<array<string, mixed>> $models */
/** @var string $hariIni */
$models = $models ?? [];
?>
<section class="page" id="page-home">
  <div class="hero">
    <div class="wrap hero-in">
      <div>
        <span class="tag" style="margin-bottom: 12px">Barbershop • Kadugede, Kuningan</span>
        <h1 style="margin-bottom: 16px">TAMPIL PERCAYA DIRI,<br><span>JADWAL TEPAT WAKTU.</span></h1>
        <p style="margin-bottom: 22px; line-height: 1.75; font-size: 15px; color: #d8ccbc">
          Nikmati pengalaman potong rambut rapi dan nyaman di <b>ALS Brother Kadugede</b>. Pesan waktu cukur Anda
          secara online tanpa repot mengantre lama di tempat — jadwal langsung terkonfirmasi otomatis.
        </p>
        <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 18px">
          <a class="btn" href="<?= site_url('booking') ?>">✂ Booking Sekarang</a>
          <a class="btn ghost" style="color: #fff; border-color: #4a3f35" href="<?= site_url('services') ?>">
            Lihat Layanan &amp; Harga
          </a>
        </div>
        <p class="small" style="margin-top: 14px">
          💳 Pembayaran di tempat (setelah cukur) • ⏱ 1 booking = 30 menit • ✅ Konfirmasi otomatis
        </p>
      </div>
      <div class="hero-card">
        <h3>🕙 Jam Buka Hari Ini — <?= esc($hariIni) ?></h3>
        <div id="todayHours">
          <?php foreach ($pencukur as $barber) : ?>
            <?php $jadwal = $barber['schedule'][$hariIni] ?? null; ?>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #3d332a">
              <span><?= esc($barber['emoji'] ?? '') ?> <b><?= esc($barber['name']) ?></b> <small class="muted"><?= !empty($barber['online']) ? 'Online' : 'Offline' ?></small></span>
              <b><?php if ($jadwal) : ?><?= sprintf('%02d.00–%02d.00', (int) $jadwal[0], (int) $jadwal[1]) ?><?php else : ?><span style="color:#e07a5f">LIBUR</span><?php endif; ?></b>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="notice" style="margin-top: 14px; background: #2b231d; border-color: #4a3f35; color: #e8dcc8">
          ⏰ <b>Catatan walk-in:</b> pencukur juga melayani pelanggan yang datang langsung. Jika pencukur sedang
          melayani walk-in, pelanggan booking menunggu sampai selesai — jadi jam booking adalah
          <b>estimasi waktu mulai</b>, bukan jaminan tepat pada menitnya.
        </div>
      </div>
    </div>
  </div>
  <div class="wrap">
    <div class="section-head">
      <h2>Layanan Populer</h2>
      <a class="btn ghost sm" href="<?= site_url('services') ?>">Semua layanan →</a>
    </div>
    <div class="grid g3" id="homeServices">
      <?php foreach (array_slice($layanan, 0, 3) as $s) : ?>
        <div class="card">
          <span class="tag"><?= esc($s['category']) ?></span>
          <h3 style="margin-top:8px"><?= esc($s['name']) ?></h3>
          <p class="muted small"><?= esc($s['desc']) ?></p>
          <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px">
            <span class="price"><?= esc(harga_layanan($s)) ?></span><span class="muted small">30 menit</span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="section-head">
      <h2>Hasil Cukur</h2>
      <a class="btn ghost sm" href="<?= site_url('gallery') ?>">Lihat semua →</a>
    </div>
    <div class="photo-grid home-model-grid" id="homeGallery">
      <?php if ($models !== []) : ?>
        <?php foreach (array_slice($models, 0, 4) as $m) : ?>
          <a class="photo-card home-model-card" href="<?= site_url('gallery') . '?model=' . rawurlencode((string) $m['id']) ?>">
            <img src="<?= esc(resolve_foto_url((string) ($m['foto'] ?? '')), 'attr') ?>" alt="<?= esc((string) ($m['nama'] ?? 'Hasil cukur ALS Brother')) ?>" loading="lazy">
            <span class="home-model-caption">
              <small><?= esc((string) ($m['kategori'] ?? '')) ?></small>
              <b><?= esc((string) ($m['nama'] ?? '')) ?></b>
            </span>
          </a>
        <?php endforeach; ?>
      <?php else : ?>
        <?php foreach (array_slice($foto, 0, 4) as $berkas) : ?>
          <?= kartu_foto($berkas) ?>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div class="section-head">
      <h2>Cara Booking (4 Langkah)</h2>
    </div>
    <div class="grid g4">
      <div class="card">
        <b>1. Login / Daftar</b>
        <p class="muted small">Buat akun pelanggan gratis, lalu login.</p>
      </div>
      <div class="card">
        <b>2. Pilih Pencukur &amp; Layanan</b>
        <p class="muted small">Ari atau Nawawi, dan layanan yang diinginkan.</p>
      </div>
      <div class="card">
        <b>3. Pilih Tanggal &amp; Jam</b>
        <p class="muted small">Sistem hanya menampilkan slot yang masih kosong.</p>
      </div>
      <div class="card">
        <b>4. Konfirmasi</b>
        <p class="muted small">Booking langsung <b>Diterima</b>. Selesai!</p>
      </div>
    </div>
  </div>
</section>
