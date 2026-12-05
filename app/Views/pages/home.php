<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="color-scheme" content="light" />
    <base href="<?= base_url() ?>" />
    <link rel="icon" href="data:," />
    <title>ALS Brother — Barbershop &amp; Online Booking Kadugede</title>
    <link rel="stylesheet" href="assets/css/style.css?v=11" />
  </head>

  <body data-halaman="home">
    <header class="topbar" id="topbar">
      <div class="wrap topbar-in">
        <a class="brand" href="home">
          <img class="header-logo" src="assets/Foto/logo.png" alt="Logo ALS Brother" />
          <div class="logo">ALS BROTHER</div>
        </a>
        <nav class="nav" id="mainNav">
          <div class="menu-publik">
            <button class="active" onclick="showPage('home')">Home</button>
            <button onclick="showPage('about')">Tentang Kami</button>
            <button onclick="showPage('services')">Layanan</button>
            <button onclick="showPage('schedule')">Jadwal</button>
            <button onclick="showPage('gallery')">Gallery</button>
          </div>
          <div class="menu-akun menu-tamu">
            <button class="btn-nav-login" onclick="showPage('login')">Login</button>
            <button class="btn-nav-register" onclick="showPage('register')">Daftar</button>
          </div>
          <div class="menu-akun menu-pelanggan">
            <button class="btn-nav-register" onclick="goBooking()">Booking</button>
            <button onclick="openDashboard()">Dashboard</button>
            <span class="userchip"><span class="avatar nav-awal"></span><span class="nav-nama"></span></span>
            <button onclick="doLogout()">Logout</button>
          </div>
          <div class="menu-akun menu-staf">
            <button onclick="openDashboard()">Dashboard</button>
            <span class="userchip"><span class="avatar nav-awal"></span><span class="nav-nama"></span></span>
            <button onclick="doLogout()">Logout</button>
          </div>
        </nav>
      </div>
      <div class="pole"></div>
    </header>

    <main>
      <section class="page" id="page-home">
        <div class="hero">
          <div class="wrap hero-in">
            <div>
              <span class="tag" style="margin-bottom: 12px">Barbershop • Kadugede, Kuningan</span>
              <h1 style="margin-bottom: 16px">TAMPIL PERCAYA DIRI,<br /><span>JADWAL TEPAT WAKTU.</span></h1>
              <p style="margin-bottom: 22px; line-height: 1.75; font-size: 15px; color: #d8ccbc">
                Nikmati pengalaman potong rambut rapi dan nyaman di <b>ALS Brother Kadugede</b>. Pesan waktu cukur Anda
                secara online tanpa repot mengantre lama di tempat — jadwal langsung terkonfirmasi otomatis.
              </p>
              <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 18px">
                <button class="btn" onclick="goBooking()">✂ Booking Sekarang</button>
                <button class="btn ghost" style="color: #fff; border-color: #4a3f35" onclick="showPage('services')">
                  Lihat Layanan &amp; Harga
                </button>
              </div>
              <p class="small" style="margin-top: 14px">
                💳 Pembayaran di tempat (setelah cukur) • ⏱ 1 booking = 30 menit • ✅ Konfirmasi otomatis
              </p>
            </div>
            <div class="hero-card">
              <h3>🕙 Jam Buka Hari Ini — <span id="todayLabel"></span></h3>
              <div id="todayHours"></div>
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
            <button class="btn ghost sm" onclick="showPage('services')">Semua layanan →</button>
          </div>
          <div class="grid g3" id="homeServices"></div>

          <div class="section-head">
            <h2>Hasil Cukur</h2>
            <button class="btn ghost sm" onclick="showPage('gallery')">Lihat semua →</button>
          </div>
          <div class="photo-grid" id="homeGallery"></div>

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
    </main>

    <footer id="appFooter"></footer>

    <div class="modal" id="modal">
      <div class="modal-box" id="modalBox"></div>
    </div>
    <div class="toast" id="toast"></div>

    <script src="assets/js/01-inti.js?v=11"></script>
    <script src="assets/js/02-publik.js?v=11"></script>
    <script src="assets/js/03-akun.js?v=11"></script>
    <script src="assets/js/04-booking.js?v=11"></script>
    <script src="assets/js/05-dasbor.js?v=11"></script>
    <script src="assets/js/06-admin.js?v=11"></script>
  </body>
</html>
