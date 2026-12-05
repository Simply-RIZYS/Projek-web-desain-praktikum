<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="color-scheme" content="light" />
    <base href="<?= base_url() ?>" />
    <link rel="icon" href="data:," />
    <title>Dashboard — ALS Brother</title>
    <link rel="stylesheet" href="assets/css/style.css?v=11" />
  </head>

  <body data-halaman="dashboard">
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
            <button onclick="showPage('schedule')">Jadwal</button>
            <button onclick="showPage('gallery')">Gallery</button>
          </div>
          <div class="menu-akun menu-tamu">
            <button class="btn-nav-login" onclick="showPage('login')">Login</button>
            <button class="btn-nav-register" onclick="showPage('register')">Daftar</button>
          </div>
          <div class="menu-akun menu-pelanggan">
            <button class="btn-nav-register" onclick="goBooking()">Booking</button>
            <button class="active" onclick="openDashboard()">Dashboard</button>
            <span class="userchip"><span class="avatar nav-awal"></span><span class="nav-nama"></span></span>
            <button onclick="doLogout()">Logout</button>
          </div>
          <div class="menu-akun menu-staf">
            <button class="active" onclick="openDashboard()">Dashboard</button>
            <span class="userchip"><span class="avatar nav-awal"></span><span class="nav-nama"></span></span>
            <button onclick="doLogout()">Logout</button>
          </div>
        </nav>
      </div>
      <div class="pole"></div>
    </header>

    <main>
      <section class="page" id="page-dashboard">
        <div class="wrap">
          <div style="display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; align-items: center">
            <div>
              <h2 class="bebas" style="font-size: 38px" id="dashTitle">Dashboard</h2>
              <p class="muted" id="dashSub"></p>
            </div>
            <span class="tag" id="dashRole"></span>
          </div>
          <div class="tabs" id="dashTabs"></div>
          <div id="dashContent"></div>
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
