<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="color-scheme" content="light" />
    <base href="<?= base_url() ?>" />
    <link rel="icon" href="data:," />
    <title>Tentang Kami — ALS Brother</title>
    <link rel="stylesheet" href="assets/css/style.css?v=11" />
  </head>

  <body data-halaman="about">
    <header class="topbar" id="topbar">
      <div class="wrap topbar-in">
        <a class="brand" href="home">
          <img class="header-logo" src="assets/Foto/logo.png" alt="Logo ALS Brother" />
          <div class="logo">ALS BROTHER</div>
        </a>
        <nav class="nav" id="mainNav">
          <div class="menu-publik">
            <button onclick="showPage('home')">Home</button>
            <button class="active" onclick="showPage('about')">Tentang Kami</button>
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
      <section class="page" id="page-about">
        <div class="wrap">
          <div class="section-head">
            <h2>Tentang ALS Brother</h2>
          </div>
          <div class="grid g2">
            <div class="card">
              <h3>Cerita Kami</h3>
              <p>
                ALS Brother adalah usaha barbershop yang berlokasi di
                <b>Desa Kadugede, Kecamatan Kadugede, Kabupaten Kuningan, Jawa Barat</b>. Website ini sebagai media
                informasi sekaligus solusi pengelolaan pemesanan jadwal cukur, agar pelanggan tidak perlu datang
                langsung hanya untuk mendaftar antrean.
              </p>
              <p>
                Melalui website ini pelanggan dapat melihat layanan dan harga, mengenal pencukur, melihat jadwal
                operasional, dan melakukan booking online yang langsung terkonfirmasi secara otomatis.
              </p>
            </div>
            <div class="card">
              <h3>Kenapa Booking Online?</h3>
              <p>
                • Tidak bentrok jadwal — satu slot hanya untuk satu pelanggan per pencukur.<br />• Slot yang dibatalkan
                otomatis bisa dipakai pelanggan lain.<br />• Ada riwayat booking &amp; perubahan status.<br />•
                Pelanggan walk-in tetap dilayani seperti biasa.
              </p>
            </div>
          </div>
          <div class="grid g3" style="margin-top: 16px">
            <div class="card stat"><b>2</b><span>Pencukur (Ari &amp; Nawawi)</span></div>
            <div class="card stat"><b>30 mnt</b><span>Durasi setiap booking</span></div>
            <div class="card stat"><b>7 hari</b><span>Ada pencukur yang buka setiap hari</span></div>
          </div>
          <div class="card" style="margin-top: 16px">
            <h3>📍 Lokasi</h3>
            <p class="muted">
              Desa Kadugede, Kecamatan Kadugede, Kabupaten Kuningan, Jawa Barat. Pembayaran dilakukan langsung di tempat
              setelah pelayanan selesai.
            </p>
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
