<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="color-scheme" content="light" />
    <base href="<?= base_url() ?>" />
    <link rel="icon" href="data:," />
    <title>Jadwal Operasional — ALS Brother</title>
    <link rel="stylesheet" href="assets/css/style.css?v=11" />
  </head>

  <body data-halaman="schedule">
    <header class="topbar" id="topbar">
      <div class="wrap topbar-in">
        <a class="brand" href="home">
          <img class="header-logo" src="assets/Foto/logo.png" alt="Logo ALS Brother" />
          <div class="logo">ALS BROTHER</div>
        </a>
        <nav class="nav" id="mainNav">
          <div class="menu-publik">
            <button onclick="showPage('home')">Home</button>
            <button onclick="showPage('about')">Tentang Kami</button>
            <button onclick="showPage('services')">Layanan</button>
            <button class="active" onclick="showPage('schedule')">Jadwal</button>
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
      <section class="page" id="page-schedule">
        <div class="wrap">
          <div class="section-head">
            <h2>Jadwal Operasional</h2>
          </div>
          <div class="grid g2" id="scheduleTables"></div>
          <div class="notice" style="margin-top: 16px">
            <b>Online</b> berarti pencukur menerima booking, <b>Offline</b> berarti pencukur sedang tidak menerima
            booking. Tidak ada jam istirahat khusus. Jadwal Ari dan Nawawi dikelola terpisah — slot penuh pada Ari tidak
            memengaruhi ketersediaan Nawawi, dan sebaliknya.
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
