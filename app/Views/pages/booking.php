<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="color-scheme" content="light" />
    <base href="<?= base_url() ?>" />
    <link rel="icon" href="data:," />
    <title>Booking Online — ALS Brother</title>
    <link rel="stylesheet" href="assets/css/style.css?v=11" />
  </head>

  <body data-halaman="booking">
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
      <section class="page" id="page-booking">
        <div class="wrap">
          <div class="section-head">
            <h2>Booking Online</h2>
            <span class="tag green">Konfirmasi Otomatis</span>
          </div>
          <div class="notice blue" style="margin-bottom: 16px">
            ℹ️ Jam booking adalah <b>estimasi waktu mulai</b>. Jika pencukur sedang melayani pelanggan walk-in, Anda
            mungkin menunggu sebentar. Pembayaran dilakukan <b>di tempat</b>.
          </div>
          <div class="grid g2">
            <div class="card">
              <div class="field">
                <label>1. Pilih Pencukur</label>
                <div class="grid g2" id="bookBarberPick"></div>
              </div>
              <div class="field">
                <label>2. Pilih Layanan (maksimal 3)</label>
                <div id="bookService" class="svc-list"></div>
                <div class="svc-info" id="svcInfo"></div>
              </div>
              <div class="field">
                <label>3. Pilih Tanggal</label><input id="bookDate" type="date" onchange="renderSlots()" />
              </div>
              <div class="field">
                <label>4. Pilih Jam (slot kosong saja yang aktif)</label>
                <div class="slots" id="slotBox">
                  <span class="muted small">Pilih pencukur &amp; tanggal dulu.</span>
                </div>
              </div>
            </div>
            <div class="card">
              <h3>Ringkasan Booking</h3>
              <div id="bookSummary" class="muted">Belum lengkap — pilih pencukur, layanan, tanggal, dan jam.</div>
              <button
                class="btn"
                id="btnConfirmBooking"
                style="width: 100%; justify-content: center; margin-top: 16px"
                onclick="confirmBooking()"
                disabled
              >
                Konfirmasi Booking
              </button>
              <p class="small muted">
                Saat tombol ditekan, sistem memvalidasi ulang ketersediaan slot. Jika masih kosong, booking langsung
                tersimpan dengan status <b>Diterima</b>.
              </p>

              <div class="booking-rules">
                <h4>Aturan Booking</h4>
                <ol>
                  <li>Booking hanya dapat dilakukan setelah <b>login</b> sebagai pelanggan.</li>
                  <li>Satu slot jam hanya untuk <b>satu pelanggan</b> pada pencukur yang sama.</li>
                  <li>Slot yang bertanda <b>Penuh</b> atau <b>Lewat</b> tidak dapat dipilih.</li>
                  <li>Datang maksimal <b>10 menit</b> sebelum jadwal agar tidak tertinggal antrean.</li>
                  <li>Pembatalan mandiri paling lambat <b>20 menit</b> sebelum jam booking.</li>
                  <li>Jam booking adalah <b>estimasi waktu mulai</b>, karena pencukur juga melayani walk-in.</li>
                  <li>Pembayaran dilakukan <b>di tempat</b> setelah layanan selesai.</li>
                </ol>
              </div>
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
