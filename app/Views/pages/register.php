<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="color-scheme" content="light" />
    <base href="<?= base_url() ?>" />
    <link rel="icon" href="data:," />
    <title>Daftar Akun — ALS Brother</title>
    <link rel="stylesheet" href="assets/css/style.css?v=11" />
  </head>

  <body data-halaman="register">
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
      <section class="page" id="page-register">
        <div class="wrap">
          <div class="card form-card">
            <h2 class="bebas" style="font-size: 34px">Daftar Akun Pelanggan</h2>
            <div
              id="regError"
              style="
                display: none;
                color: var(--red);
                background: #fde3e0;
                border: 1px solid #f8b4b4;
                padding: 8px 12px;
                border-radius: 8px;
                font-size: 13px;
                font-weight: 600;
                margin: 10px 0;
              "
            ></div>
            <div class="field"><label>Nama Lengkap</label><input id="regName" placeholder="Nama Anda" /></div>
            <div class="field">
              <label>Nomor HP / WhatsApp (Hanya Angka)</label
              ><input id="regPhone" type="tel" inputmode="numeric" placeholder="Contoh: 081234567890" />
            </div>
            <div class="field">
              <label>Email</label><input id="regEmail" type="email" placeholder="nama@email.com" />
            </div>
            <div class="field">
              <label>Password</label>
              <div class="pass">
                <input id="regPass" type="password" placeholder="Minimal 6 karakter" />
                <button
                  type="button"
                  class="pass-toggle"
                  onclick="togglePass('regPass', this)"
                  aria-label="Tampilkan password"
                >
                  <svg
                    viewBox="0 0 24 24"
                    width="18"
                    height="18"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                  >
                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                    <line class="coretan" x1="3" y1="3" x2="21" y2="21"></line>
                  </svg>
                </button>
              </div>
            </div>
            <button class="btn" style="width: 100%; justify-content: center" onclick="doRegister()">
              Daftar &amp; Login
            </button>
            <p class="small muted" style="text-align: center">
              Sudah punya akun? <a href="login"><b>Login</b></a>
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
