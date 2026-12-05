function openDashboard() {
  if (!penggunaAktif) return showPage('login');
  tabAktif = 'ringkasan';
  showPage('dashboard');
}
function myBookingsAll() {
  if (penggunaAktif.role === 'customer') return daftarPemesanan.filter((b) => b.customerId === penggunaAktif.id);
  if (penggunaAktif.role === 'barber') {
    const me = daftarPencukur.find((b) => b.userId === penggunaAktif.id);
    return daftarPemesanan.filter((b) => b.barberId === me?.id);
  }
  return daftarPemesanan.slice();
}
function tabsForRole() {
  if (penggunaAktif.role === 'customer') {
    return [
      ['ringkasan', '🏠 Ringkasan'],
      ['booking-saya', '📅 Booking Saya'],
      ['riwayat', '🕘 Riwayat'],
      ['profil', '👤 Profil Saya']
    ];
  }
  if (penggunaAktif.role === 'barber') {
    return [
      ['ringkasan', '🏠 Ringkasan'],
      ['booking-saya', '📅 Booking Saya'],
      ['riwayat', '🕘 Riwayat'],
      ['profil', '👤 Profil Saya']
    ];
  }
  return [
    ['ringkasan', '🏠 Ringkasan'],
    ['semua-booking', '📋 Kelola Booking'],
    ['pencukur', '💈 Kelola Pencukur'],
    ['layanan', '🧾 Layanan & Tarif'],
    ['laporan', '📊 Laporan Pemesanan'],
    ['profil', '👤 Profil Saya']
  ];
}
function renderDashboard() {
  if (!tabsForRole().some(([id]) => id === tabAktif)) tabAktif = 'ringkasan';
  $('dashTitle').textContent = 'Dashboard';
  $('dashSub').textContent = 'Masuk sebagai: ' + penggunaAktif.email;
  $('dashRole').textContent = labelPeran(penggunaAktif.role);
  $('dashTabs').innerHTML = tabsForRole()
    .map(
      ([id, label]) => `
    <button class="${tabAktif === id ? 'active' : ''}" onclick="tabAktif='${id}';renderDashboard()">${label}</button>
  `
    )
    .join('');
  const renderers = {
    ringkasan: tabRingkasan,
    'booking-saya': tabBookingSaya,
    riwayat: tabRiwayat,
    profil: tabProfil,
    'semua-booking': tabSemuaBooking,
    pencukur: tabPencukur,
    layanan: tabLayanan,
    laporan: tabLaporan
  };
  $('dashContent').innerHTML = '';
  if (renderers[tabAktif]) renderers[tabAktif]($('dashContent'));
  siapkanNav();
}
function statCards(list) {
  const count = (st) => list.filter((b) => b.status === st).length;
  const today = list.filter((b) => b.date === todayISO()).length;
  return `<div class="grid g4">
    <div class="card stat"><b>${today}</b><span>Hari ini</span></div>
    <div class="card stat"><b>${count('Diterima')}</b><span>Aktif (Diterima)</span></div>
    <div class="card stat"><b>${count('Selesai')}</b><span>Selesai</span></div>
    <div class="card stat"><b>${count('Dibatalkan')}</b><span>Batal</span></div>
  </div>`;
}
function canCustomerCancel(b) {
  if (b.status !== 'Diterima') return false;
  return bookingDateTime(b).getTime() - new Date().getTime() >= 20 * 60000;
}
function actionButtons(b) {
  const role = penggunaAktif.role;
  let h = '';
  if (role === 'customer' && b.status === 'Diterima') {
    h += canCustomerCancel(b)
      ? `<button class="btn red sm" onclick="cancelBooking(${b.id})">Batal</button>`
      : '<span class="tag red">Batas batal habis (&lt;20 mnt)</span>';
  }
  if (role === 'admin') {
    if (['Diterima', 'Hadir', 'Sedang Dilayani'].includes(b.status)) {
      h += `<button class="btn dark sm" onclick="adminChangeStatus(${b.id})">Ubah Status</button> `;
    }
    if (['Diterima', 'Hadir'].includes(b.status)) {
      h += `<button class="btn red sm" onclick="cancelBooking(${b.id})">Batal</button>`;
    }
  }
  if (role === 'barber') {
    if (b.status === 'Diterima')
      h += `<button class="btn green sm" onclick="barberSet(${b.id}, 'Hadir')">Hadir</button>`;
    if (b.status === 'Hadir')
      h += `<button class="btn sm" onclick="barberSet(${b.id}, 'Sedang Dilayani')">Mulai Cukur</button>`;
    if (b.status === 'Sedang Dilayani')
      h += `<button class="btn green sm" onclick="barberSet(${b.id}, 'Selesai')">Selesai</button>`;
    if (['Diterima', 'Hadir'].includes(b.status))
      h += ` <button class="btn red sm" onclick="cancelBooking(${b.id})">Batal</button>`;
  }
  return h;
}
function bookingTable(list, showActions) {
  if (!list.length) return '<div class="empty">Belum ada data pemesanan.</div>';
  const rows = list
    .map((b) => {
      const c = getUser(b.customerId);
      return `<tr>
      <td><b>${b.code}</b><br><small class="muted">${fmtDate(b.date)} ${b.time.replace(':', '.')}</small></td>
      <td>${c ? esc(c.name) : '-'}<br><small class="muted">${c ? esc(c.phone) : ''}</small></td>
      <td>${getBarber(b.barberId)?.name}</td>
      <td>${bookingServiceNames(b)}<br><small class="muted">${bookingPrice(b)}</small></td>
      <td>${statusTag(b.status)}</td>
      <td>${showActions ? actionButtons(b) : ''} <button class="btn ghost sm" onclick="detailBooking(${b.id})">Detail</button></td>
    </tr>`;
    })
    .join('');
  return `<div class="card"><div class="table-wrap"><table>
    <tr><th>Kode</th><th>Pelanggan</th><th>Pencukur</th><th>Layanan</th><th>Status</th><th>Aksi</th></tr>
    ${rows}
  </table></div></div>`;
}
function barberOnlineCard() {
  if (penggunaAktif.role !== 'barber') return '';
  const me = daftarPencukur.find((b) => b.userId === penggunaAktif.id);
  if (!me) return '';
  return `<div class="card" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px">
    <div>
      <b>Status Anda:</b> <span class="tag ${me.online ? 'green' : 'red'}">${me.online ? 'Online' : 'Offline'}</span>
      <p class="muted small" style="margin:4px 0 0">${me.online ? 'Anda menerima booking online.' : 'Anda tidak menerima booking online saat ini.'}</p>
    </div>
    <button class="btn sm ${me.online ? 'red' : 'green'}" onclick="toggleMyOnline()">${me.online ? 'Set Offline (Tidak Hadir)' : 'Set Online (Hadir)'}</button>
  </div>`;
}
function toggleMyOnline() {
  if (penggunaAktif.role !== 'barber') return;
  const me = daftarPencukur.find((b) => b.userId === penggunaAktif.id);
  if (!me) return;
  me.online = !me.online;
  toast(`Status Anda sekarang ${me.online ? 'Online' : 'Offline'}.`);
  renderDashboard();
}
function tabRingkasan(el) {
  const list = myBookingsAll();
  const upcoming = list.filter((b) => ['Diterima', 'Hadir', 'Sedang Dilayani'].includes(b.status));
  let html = barberOnlineCard();
  html += statCards(list);
  if (penggunaAktif.role === 'customer')
    html += '<div style="margin:16px 0"><button class="btn" onclick="goBooking()">+ Booking Baru</button></div>';
  html += '<h3 style="margin:18px 0 10px">Booking Aktif / Berlangsung</h3>' + bookingTable(upcoming, true);
  el.innerHTML = html;
}
function tabBookingSaya(el) {
  const list = myBookingsAll().filter((b) => ['Diterima', 'Hadir', 'Sedang Dilayani'].includes(b.status));
  el.innerHTML = `<h3 style="margin-bottom:10px">Daftar Booking Aktif</h3>${bookingTable(list, true)}`;
}
function tabRiwayat(el) {
  const list = myBookingsAll().filter((b) => ['Selesai', 'Dibatalkan'].includes(b.status));
  el.innerHTML = `<h3 style="margin-bottom:10px">Riwayat Pemesanan Selesai / Batal</h3>${bookingTable(list, false)}`;
}
function tabSemuaBooking(el) {
  el.innerHTML = bookingTable(daftarPemesanan.slice(), true);
}
function tabLaporan(el) {
  const selesai = daftarPemesanan.filter((b) => b.status === 'Selesai');
  const total = selesai.reduce((a, b) => a + (b.price || 0), 0);
  el.innerHTML = `${statCards(daftarPemesanan.slice())}
    <div class="card" style="margin-top:16px">
      <h3>Ringkasan Pendapatan</h3>
      <p>Total transaksi selesai: <b>${selesai.length} booking</b></p>
      <p class="price" style="font-size:26px;margin:8px 0">${rupiah(total)}</p>
      <div style="margin-top:14px">${bookingTable(daftarPemesanan.slice(), false)}</div>
    </div>`;
}
