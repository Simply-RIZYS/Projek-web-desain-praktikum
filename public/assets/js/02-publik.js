const HALAMAN = {
  home: 'home',
  about: 'about',
  services: 'services',
  gallery: 'gallery',
  schedule: 'schedule',
  login: 'login',
  register: 'register',
  dashboard: 'dashboard',
  booking: 'booking'
};
function showPage(nama) {
  const file = HALAMAN[nama];
  if (!file) return;
  if (location.pathname.endsWith('/' + file)) return;
  location.href = file;
}
function photoCard(src) {
  return `<div class="photo-card"><img src="${encodeURI(src)}" alt="Hasil cukur ALS Brother" loading="lazy"></div>`;
}
function renderHome() {
  const todayName = HARI[new Date().getDay()];
  $('todayLabel').textContent = todayName;
  $('todayHours').innerHTML = daftarPencukur
    .map((b) => {
      const s = b.schedule[todayName];
      const jam = s ? `${pad(s[0])}.00–${pad(s[1])}.00` : '<span style="color:#e07a5f">LIBUR</span>';
      return `<div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #3d332a">
      <span>${b.emoji} <b>${esc(b.name)}</b> <small class="muted">${b.online ? 'Online' : 'Offline'}</small></span><b>${jam}</b>
    </div>`;
    })
    .join('');
  $('homeServices').innerHTML = daftarLayanan.slice(0, 3).map(serviceCard).join('');
  const homeGal = $('homeGallery');
  if (homeGal) homeGal.innerHTML = daftarFoto.slice(0, 4).map(photoCard).join('');
}
function serviceCard(s) {
  return `<div class="card">
    <span class="tag">${s.category}</span>
    <h3 style="margin-top:8px">${s.name}</h3>
    <p class="muted small">${s.desc}</p>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px">
      <span class="price">${priceLabel(s)}</span><span class="muted small">30 menit</span>
    </div>
  </div>`;
}
function renderServices() {
  $('serviceList').innerHTML = KATEGORI_LAYANAN.map((cat) => {
    const items = daftarLayanan.filter((s) => s.category === cat);
    if (!items.length) return '';
    return `<div class="section-head" style="margin-top:22px"><h2 style="font-size:26px">${cat}</h2></div>
      <div class="grid g3">${items
        .map(
          (s) => `
        <div class="card ${s.active ? '' : 'opacity-50'}">
          <span class="tag">${s.category}</span>
          <h3 style="margin-top:8px">${s.name}</h3>
          <p class="muted small">${s.desc}</p>
          <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px">
            <span class="price">${priceLabel(s)}</span><span class="muted small">30 mnt</span>
          </div>
        </div>`
        )
        .join('')}
      </div>`;
  }).join('');
}
function barberCard(b) {
  const rows = HARI.map((d) => {
    const s = b.schedule[d];
    return `<div style="display:flex;justify-content:space-between" class="small"><span>${d}</span><b>${s ? `${pad(s[0])}.00–${pad(s[1])}.00` : '<span class="tag red">Libur</span>'}</b></div>`;
  }).join('');
  return `<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:6px">
      <h3>${b.emoji} ${esc(b.name)}</h3>
      <span class="tag ${b.online ? 'green' : 'red'}">${b.online ? 'Online' : 'Offline'}</span>
    </div>
    <p class="muted small" style="margin-bottom:12px">${esc(b.desc)}</p>
    ${rows}
  </div>`;
}
function renderGallery() {
  const gGrid = $('galleryGrid');
  if (gGrid) gGrid.innerHTML = daftarFoto.map(photoCard).join('');
}
function renderSchedule() {
  $('scheduleTables').innerHTML = daftarPencukur.map(barberCard).join('');
}

function pasangKerangka() {
  const footer = $('appFooter');
  if (footer) {
    footer.innerHTML = `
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
    `;
  }
  siapkanNav();
}
function siapkanNav() {
  const peran = penggunaAktif ? (penggunaAktif.role === 'customer' ? 'pelanggan' : 'staf') : 'tamu';
  document.body.classList.remove('peran-tamu', 'peran-pelanggan', 'peran-staf');
  document.body.classList.add('peran-' + peran);
  const nama = penggunaAktif ? penggunaAktif.name : '';
  document.querySelectorAll('.nav-nama').forEach((el) => {
    el.textContent = nama.split(' ')[0];
  });
  document.querySelectorAll('.nav-awal').forEach((el) => {
    el.textContent = nama ? nama[0] : '';
  });
}
