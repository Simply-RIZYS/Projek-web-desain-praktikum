<?php
/** @var array<string, mixed>|null $pengguna */
/** @var string $judul */
/** @var string $halaman */
/** @var string $konten */

$peranKelas = 'peran-tamu';
if ($pengguna !== null) {
    $peranKelas = $pengguna['role'] === 'customer' ? 'peran-pelanggan' : 'peran-staf';
}

$namaDepan = $pengguna !== null ? explode(' ', trim((string) $pengguna['name']))[0] : '';
$awalNama  = $pengguna !== null ? mb_substr((string) $pengguna['name'], 0, 1) : '';
$pesan     = session()->getFlashdata('pesan');
$galat     = session()->getFlashdata('galat');
$authAlert = session()->getFlashdata('auth_alert');
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="light">
  <link rel="icon" href="data:,">
  <title><?= esc($judul) ?></title>
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css?v=15') ?>">
</head>

<body class="<?= $peranKelas ?>" data-halaman="<?= esc($halaman) ?>">
  <header class="topbar" id="topbar">
    <div class="wrap topbar-in">
      <a class="brand" href="<?= site_url('home') ?>">
        <img class="header-logo" src="<?= base_url('assets/Foto/logo.png') ?>" alt="Logo ALS Brother">
        <div class="logo">ALS BROTHER</div>
      </a>
      <nav class="nav" id="mainNav">
        <div class="menu-publik">
          <a class="<?= $halaman === 'home' ? 'active' : '' ?>" href="<?= site_url('home') ?>">Home</a>
          <a class="<?= $halaman === 'about' ? 'active' : '' ?>" href="<?= site_url('about') ?>">Tentang Kami</a>
          <a class="<?= $halaman === 'services' ? 'active' : '' ?>" href="<?= site_url('services') ?>">Layanan</a>
          <a class="<?= $halaman === 'schedule' ? 'active' : '' ?>" href="<?= site_url('schedule') ?>">Jadwal</a>
          <a class="<?= $halaman === 'gallery' ? 'active' : '' ?>" href="<?= site_url('gallery') ?>">Gallery</a>
        </div>

        <div class="menu-akun menu-tamu">
          <a class="btn-nav-login" href="<?= site_url('login') ?>">Login</a>
          <a class="btn-nav-register" href="<?= site_url('register') ?>">Daftar</a>
        </div>

        <div class="menu-akun menu-pelanggan">
          <a class="btn-nav-register" href="<?= site_url('booking') ?>">Booking</a>
          <a class="<?= $halaman === 'dashboard' ? 'active' : '' ?>" href="<?= site_url('dashboard') ?>">Dashboard</a>
          <?= view('pages/partials/lonceng', ['jumlahNotif' => $jumlahNotif ?? 0]) ?>
          <span class="userchip"><span class="avatar"><?= esc($awalNama) ?></span><span><?= esc($namaDepan) ?></span></span>
          <form method="post" action="<?= site_url('logout') ?>" data-confirm="Yakin ingin keluar dari akun ini?">
            <button type="submit">Logout</button>
          </form>
        </div>

        <div class="menu-akun menu-staf">
          <a class="<?= $halaman === 'dashboard' ? 'active' : '' ?>" href="<?= site_url('dashboard') ?>">Dashboard</a>
          <?= view('pages/partials/lonceng', ['jumlahNotif' => $jumlahNotif ?? 0]) ?>
          <span class="userchip"><span class="avatar"><?= esc($awalNama) ?></span><span><?= esc($namaDepan) ?></span></span>
          <form method="post" action="<?= site_url('logout') ?>" data-confirm="Yakin ingin keluar dari akun ini?">
            <button type="submit">Logout</button>
          </form>
        </div>
      </nav>
    </div>
    <div class="pole"></div>
  </header>

  <main>
    <?php if ($pesan) : ?>
      <div class="wrap">
        <div class="notice green" role="status" <?= $authAlert ? 'data-auth-alert' : '' ?> style="margin-top:16px"><?= esc($pesan) ?></div>
      </div>
    <?php endif; ?>
    <?php if ($galat) : ?>
      <div class="wrap">
        <div class="notice red" role="alert" style="margin-top:16px"><?= esc($galat) ?></div>
      </div>
    <?php endif; ?>

    <?= $konten ?>
  </main>

  <footer id="appFooter">
    <div class="wrap footer-grid">
      <div class="footer-brand">
        <b>ALS BROTHER</b>
        <p>Barbershop Management &amp; Online Booking System</p>
        <p class="footer-note">Pembayaran di tempat • Durasi 30 menit/booking</p>
        <p class="footer-note">Ari: Selasa–Minggu 10.00–17.00 (Senin libur)<br>Nawawi: Senin &amp; Rabu–Minggu 10.00–22.00 (Selasa libur)</p>
      </div>
      <div class="footer-col">
        <h4>ALAMAT KAMI</h4>
        <div class="footer-item">
          <span class="footer-icon">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M21 10c0 7-9 12-9 12S3 17 3 10a9 9 0 1 1 18 0z"></path>
              <circle cx="12" cy="10" r="3"></circle>
            </svg>
          </span>
          <p>Desa Kadugede, Kec. Kadugede,<br>Kab. Kuningan, Jawa Barat</p>
        </div>
      </div>
      <div class="footer-col">
        <h4>HUBUNGI KAMI</h4>
        <div class="footer-item">
          <span class="footer-icon">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.7a2 2 0 0 1-.5 2.1L8 9.7a16 16 0 0 0 6.3 6.3l1.2-1.2a2 2 0 0 1 2.1-.5c.9.3 1.8.5 2.7.6a2 2 0 0 1 1.7 2z"></path>
            </svg>
          </span>
          <div>
            <span class="footer-label">WHATSAPP</span>
            <a class="footer-link" href="https://wa.me/6283160817854" target="_blank" rel="noopener" aria-label="WhatsApp ALS Brother">+62 831-6081-7854</a>
          </div>
        </div>
      </div>
      <div class="footer-col">
        <h4>SOSIAL MEDIA</h4>
        <div class="footer-item">
          <span class="footer-icon">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <rect x="2" y="2" width="20" height="20" rx="5"></rect>
              <circle cx="12" cy="12" r="4"></circle>
              <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"></circle>
            </svg>
          </span>
          <div>
            <span class="footer-label">INSTAGRAM</span>
            <a class="footer-link" href="https://instagram.com/alsthe_barber" target="_blank" rel="noopener" aria-label="Instagram ALS Brother">@alsthe_barber</a>
          </div>
        </div>
        <div class="footer-item">
          <span class="footer-icon">
            <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">
              <path d="M16.5 3c.3 1.7 1.4 3.1 3 3.7v2.6c-1.1 0-2.1-.3-3-.9v6.2c0 3.4-2.8 6.2-6.2 6.2S4.1 18 4.1 14.6c0-3.3 2.6-6 5.9-6.2v2.7c-1.8.2-3.2 1.7-3.2 3.5 0 1.9 1.6 3.5 3.5 3.5s3.5-1.6 3.5-3.5V3h2.7z"></path>
            </svg>
          </span>
          <div>
            <span class="footer-label">TIKTOK</span>
            <a class="footer-link" href="https://www.tiktok.com/@alsthe_barber" target="_blank" rel="noopener" aria-label="TikTok ALS Brother">@alsthe_barber</a>
          </div>
        </div>
      </div>
    </div>
  </footer>
  <script src="<?= base_url('assets/js/confirm-actions.js') ?>" defer></script>
  <script src="<?= base_url('assets/js/auth-alert.js') ?>" defer></script>
</body>

</html>
