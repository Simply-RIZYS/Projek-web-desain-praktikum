function goBooking() {
  if (!penggunaAktif) {
    toast('Silakan login terlebih dahulu untuk booking.');
    return showPage('login');
  }
  if (penggunaAktif.role !== 'customer') return toast('Hanya akun pelanggan yang dapat memesan slot.');
  if (!daftarPencukur.some((b) => b.online)) return toast('Belum ada pencukur yang online saat ini.');
  location.href = 'booking';
}
function initBookingForm() {
  pilihanBooking = { barberId: null, serviceIds: [], date: '', time: '' };
  const barberOnline = daftarPencukur.filter((b) => b.online);
  $('bookBarberPick').innerHTML = barberOnline.length
    ? barberOnline
        .map(
          (b) => `
      <button type="button" class="card" style="text-align:left;cursor:pointer;padding:20px 16px" id="pick-b${b.id}" onclick="pickBarber(${b.id})">
        <b style="font-size:17px">${esc(b.name)}</b><br>
        <small class="muted">${b.online ? 'Online — menerima booking' : 'Offline'}</small>
      </button>
    `
        )
        .join('')
    : '<div class="empty" style="grid-column:1/-1">Belum ada pencukur yang online.</div>';
  $('bookService').innerHTML = KATEGORI_LAYANAN.map((cat) => {
    const list = daftarLayanan.filter((s) => s.active && s.category === cat);
    if (!list.length) return '';
    return `<div class="svc-group" data-kategori="${cat}">
      <div class="svc-cat">${cat}</div>
      ${list.map((s) => `<label class="svc-item" title="${esc(s.desc)}"><input type="checkbox" value="${s.id}" onchange="toggleService('${s.id}', this)"> <span class="svc-name">${esc(s.name)}</span> <span class="svc-price">${priceLabel(s)}</span></label>`).join('')}
    </div>`;
  }).join('');
  syncServiceChecks();
  const d = $('bookDate');
  d.min = todayISO();
  d.value = todayISO();
  pilihanBooking.date = d.value;
}
function selectedServices() {
  return pilihanBooking.serviceIds.map(getService).filter(Boolean);
}
function syncServiceChecks() {
  const list = selectedServices();
  const adaPaket = list.some((s) => s.category === 'Paket');
  const adaSmoothing = pilihanBooking.serviceIds.includes('L08');
  const adaPewarnaan = list.some((s) => ['L04', 'L10', 'L11'].includes(s.id));
  const penuh = list.length >= 3;
  document.querySelectorAll('#bookService .svc-group').forEach((g) => {
    const cat = g.getAttribute('data-kategori');
    g.classList.toggle('tersembunyi', adaPaket && cat === 'Cukur & Perawatan');
  });
  document.querySelectorAll('#bookService input[type=checkbox]').forEach((el) => {
    const dipilih = pilihanBooking.serviceIds.includes(el.value);
    el.checked = dipilih;
    const kunciSmoothing = adaSmoothing && !dipilih && (el.value === 'L01' || el.value === 'L05');
    const kunciKeramas = pilihanBooking.serviceIds.includes('L14') && !dipilih && el.value === 'L13';
    const gantiWarna = adaPewarnaan && ['L04', 'L10', 'L11'].includes(el.value);
    const gantiSmoothing =
      el.value === 'L08' &&
      (pilihanBooking.serviceIds.includes('L01') || pilihanBooking.serviceIds.includes('L05'));
    const gantiKeramas = el.value === 'L14' && pilihanBooking.serviceIds.includes('L13');
    const kunci =
      !dipilih && ((penuh && !gantiWarna && !gantiSmoothing && !gantiKeramas) || kunciSmoothing || kunciKeramas);
    el.disabled = kunci;
    const label = el.closest('label');
    if (label) {
      label.classList.toggle('sel', dipilih);
      label.classList.toggle('locked', kunci);
    }
  });
  const info = $('svcInfo');
  if (!info) return;
  if (adaPaket)
    info.textContent = 'Paket dipilih: layanan satuan disembunyikan. Warna & Styling masih bisa ditambahkan.';
  else if (adaSmoothing)
    info.textContent = 'Smoothing sudah termasuk cukur gratis, jadi Cukur Saja dan Perming tidak bisa dipilih.';
  else if (penuh) info.textContent = 'Maksimal 3 layanan sudah dipilih.';
  else if (adaPewarnaan)
    info.textContent = 'Hanya satu layanan pewarnaan: Basic Color, Highlight, atau Warna Full.';
  else if (pilihanBooking.serviceIds.includes('L14'))
    info.textContent = 'Keramas + Styling sudah termasuk keramas, jadi Keramas tidak bisa dipilih.';
  else info.textContent = 'Pilih maksimal 3 layanan satuan. Paket tidak bisa digabung dengan Cukur & Perawatan.';
}
function toggleService(id, el) {
  const s = getService(id);
  if (!s) return;
  if (!el.checked) {
    pilihanBooking.serviceIds = pilihanBooking.serviceIds.filter((x) => x !== id);
    syncServiceChecks();
    updateSummary();
    return;
  }
  const pewarnaan = ['L04', 'L10', 'L11'];
  let list = selectedServices();
  if (list.some((x) => x.category === 'Paket') && s.category === 'Cukur & Perawatan') {
    toast('Paket tidak bisa digabung dengan Cukur & Perawatan.');
    syncServiceChecks();
    return;
  }
  if (s.category === 'Paket') {
    list = list.filter((x) => x.category !== 'Paket' && x.category !== 'Cukur & Perawatan');
    if (!list.some((x) => x.id === id)) list.push(s);
    if (list.length > 3) {
      toast('Maksimal 3 layanan dalam satu booking.');
      syncServiceChecks();
      return;
    }
  } else if (id === 'L08') {
    list = list.filter((x) => x.id !== 'L01' && x.id !== 'L05');
    if (!list.some((x) => x.id === id)) {
      if (list.length >= 3) {
        toast('Maksimal 3 layanan dalam satu booking.');
        syncServiceChecks();
        return;
      }
      list.push(s);
    }
  } else if (pewarnaan.includes(id)) {
    const ganti = list.some((x) => pewarnaan.includes(x.id));
    list = list.filter((x) => !pewarnaan.includes(x.id));
    if (list.length >= 3) {
      toast('Maksimal 3 layanan dalam satu booking.');
      syncServiceChecks();
      return;
    }
    list.push(s);
    if (ganti) toast('Hanya satu layanan pewarnaan. Pilihan sebelumnya diganti.');
  } else if (id === 'L14') {
    list = list.filter((x) => x.id !== 'L13');
    if (!list.some((x) => x.id === id)) {
      if (list.length >= 3) {
        toast('Maksimal 3 layanan dalam satu booking.');
        syncServiceChecks();
        return;
      }
      list.push(s);
    }
  } else {
    if (pilihanBooking.serviceIds.includes('L08') && (id === 'L01' || id === 'L05')) {
      toast('Smoothing sudah termasuk cukur gratis.');
      syncServiceChecks();
      return;
    }
    if (pilihanBooking.serviceIds.includes('L14') && id === 'L13') {
      toast('Keramas + Styling sudah termasuk keramas.');
      syncServiceChecks();
      return;
    }
    if (!list.some((x) => x.id === id)) {
      if (list.length >= 3) {
        toast('Maksimal 3 layanan dalam satu booking.');
        syncServiceChecks();
        return;
      }
      list.push(s);
    }
  }
  pilihanBooking.serviceIds = list.map((x) => x.id);
  syncServiceChecks();
  updateSummary();
}
function pickBarber(id) {
  pilihanBooking.barberId = id;
  pilihanBooking.time = '';
  daftarPencukur.forEach((b) => {
    const el = $('pick-b' + b.id);
    if (el) el.style.outline = b.id === id ? '3px solid var(--gold)' : 'none';
  });
  renderSlots();
}
function takenSlots(barberId, iso) {
  return daftarPemesanan
    .filter(
      (b) => b.barberId === barberId && b.date === iso && ['Diterima', 'Hadir', 'Sedang Dilayani'].includes(b.status)
    )
    .map((b) => b.time);
}
function renderSlots() {
  pilihanBooking.date = $('bookDate').value;
  pilihanBooking.time = '';
  const box = $('slotBox');
  if (!pilihanBooking.barberId) {
    box.innerHTML = '<span class="muted small">Pilih pencukur dulu.</span>';
    return updateSummary();
  }
  if (!pilihanBooking.date) {
    box.innerHTML = '<span class="muted small">Pilih tanggal dulu.</span>';
    return updateSummary();
  }
  const b = getBarber(pilihanBooking.barberId);
  const d = new Date(pilihanBooking.date + 'T00:00:00');
  const sched = b.schedule[HARI[d.getDay()]];
  if (!b.online) {
    box.innerHTML = `<span class="tag red">${esc(b.name)} sedang offline</span>`;
    return updateSummary();
  }
  if (!sched) {
    box.innerHTML = `<span class="tag red">${b.name} libur setiap hari ${HARI[d.getDay()]}</span>`;
    return updateSummary();
  }
  const taken = takenSlots(b.id, pilihanBooking.date);
  const now = new Date();
  const isToday = pilihanBooking.date === todayISO();
  let html = '';
  for (let h = sched[0]; h < sched[1]; h++) {
    for (let m = 0; m < 60; m += 30) {
      const t = `${pad(h)}:${pad(m)}`;
      const slotTime = new Date(`${pilihanBooking.date}T${t}:00`);
      const lewat = isToday && slotTime.getTime() <= now.getTime();
      const penuh = taken.includes(t);
      html += `<button type="button" class="slot" ${penuh || lewat ? 'disabled' : ''} onclick="pickSlot(this, '${t}')">
        ${t.replace(':', '.')} ${penuh ? '• Penuh' : lewat ? '• Lewat' : ''}
      </button>`;
    }
  }
  box.innerHTML = html || '<span class="muted small">Tidak ada slot.</span>';
  updateSummary();
}
function pickSlot(el, t) {
  pilihanBooking.time = t;
  document.querySelectorAll('.slot').forEach((s) => s.classList.remove('sel'));
  el.classList.add('sel');
  updateSummary();
}
function updateSummary() {
  const ok = pilihanBooking.barberId && pilihanBooking.serviceIds.length && pilihanBooking.date && pilihanBooking.time;
  $('btnConfirmBooking').disabled = !ok;
  if (!ok) {
    $('bookSummary').innerHTML =
      '<span class="muted">Belum lengkap — silakan tentukan pencukur, layanan, tanggal, dan jam.</span>';
    return;
  }
  const b = getBarber(pilihanBooking.barberId);
  const list = pilihanBooking.serviceIds.map(getService).filter(Boolean);
  $('bookSummary').innerHTML = `<table>
    <tr><td class="muted">Pencukur</td><td><b>${b.name}</b></td></tr>
    <tr><td class="muted">Layanan</td><td><b>${list.map((s) => esc(s.name) + ' — ' + priceLabel(s)).join('<br>')}</b></td></tr>
    ${list.some((s) => s.category === 'Paket') ? `<tr><td class="muted">Termasuk</td><td class="small">${esc(list.find((s) => s.category === 'Paket').desc)}</td></tr>` : ''}
    <tr><td class="muted">Tanggal</td><td><b>${fmtDate(pilihanBooking.date)}</b></td></tr>
    <tr><td class="muted">Waktu</td><td><b>${pilihanBooking.time.replace(':', '.')} (30 menit)</b></td></tr>
    <tr><td class="muted">Total</td><td><b>${bookingTotalLabel(list)}</b> (Bayar di tempat)</td></tr>
    <tr><td class="muted">Status</td><td>${statusTag('Diterima')} (Otomatis)</td></tr>
  </table>`;
}
function confirmBooking() {
  const barber = getBarber(pilihanBooking.barberId);
  if (!barber || !barber.online) {
    toast('Pencukur sedang offline, silakan pilih pencukur lain.');
    return initBookingForm();
  }
  if (takenSlots(pilihanBooking.barberId, pilihanBooking.date).includes(pilihanBooking.time)) {
    toast('Slot waktu ini sudah terisi, silakan pilih jam lain.');
    return renderSlots();
  }
  const list = pilihanBooking.serviceIds.map(getService).filter(Boolean);
  if (!list.length) {
    toast('Pilih minimal satu layanan.');
    return;
  }
  const b = {
    id: ++penghitungId,
    code: 'ALS-' + (1000 + daftarPemesanan.length + 1),
    customerId: penggunaAktif.id,
    barberId: pilihanBooking.barberId,
    serviceId: list[0].id,
    serviceIds: list.map((s) => s.id),
    date: pilihanBooking.date,
    time: pilihanBooking.time,
    status: 'Diterima',
    price: list.reduce((a, s) => a + (s.price || 0), 0),
    priceLabel: bookingTotalLabel(list),
    history: []
  };
  addHistory(b, 'Diterima', 'Sistem', 'Pemesanan terkonfirmasi otomatis');
  daftarPemesanan.push(b);
  tabAktif = 'booking-saya';
  simpanData();
  flash(`Booking sukses! Kode: ${b.code}`);
  location.href = 'dashboard';
}

function detailBooking(id) {
  const b = daftarPemesanan.find((x) => x.id === Number(id));
  if (!b) return;
  const c = getUser(b.customerId);
  const hist = b.history
    .map(
      (h) => `
    <div><b>${labelStatus(h.status)}</b> — oleh ${esc(h.by)}<br>
    <small class="muted">${new Date(h.time).toLocaleTimeString('id-ID')} ${h.reason ? '(' + esc(h.reason) + ')' : ''}</small></div>
  `
    )
    .join('');
  openModal(`<h3>Detail Pemesanan ${b.code}</h3>
    <table>
      <tr><td class="muted">Pelanggan</td><td><b>${c ? esc(c.name) : '-'}</b> (${c ? esc(c.phone) : '-'})</td></tr>
      <tr><td class="muted">Pencukur</td><td>${getBarber(b.barberId)?.name}</td></tr>
      <tr><td class="muted">Layanan</td><td><b>${bookingServiceNames(b)}</b></td></tr>
      <tr><td class="muted">Total</td><td>${bookingPrice(b)}</td></tr>
      <tr><td class="muted">Waktu</td><td>${fmtDate(b.date)}, ${b.time.replace(':', '.')}</td></tr>
      <tr><td class="muted">Status</td><td>${statusTag(b.status)}</td></tr>
    </table>
    <h4 style="margin:14px 0 8px">Riwayat Status</h4>
    <div class="timeline">${hist}</div>
    <button class="btn ghost" style="width:100%;margin-top:10px" onclick="closeModal()">Tutup</button>`);
}
function cancelBooking(id) {
  const b = daftarPemesanan.find((x) => x.id === Number(id));
  if (!b) return;
  if (!['Diterima', 'Hadir'].includes(b.status)) {
    return toast('Booking ini tidak dapat dibatalkan.');
  }
  if (penggunaAktif.role === 'customer' && !canCustomerCancel(b)) {
    return toast('Kurang dari 20 menit sebelum jadwal, pembatalan mandiri tidak dapat dilakukan.');
  }
  if (!confirm(`Batal pemesanan ${b.code}? Slot akan tersedia kembali untuk pelanggan lain.`)) return;
  changeStatus(b, 'Dibatalkan', penggunaAktif.name, 'Dibatalkan');
  simpanData();
  toast(`Pemesanan ${b.code} berhasil dibatalkan.`);
  renderDashboard();
}
function barberSet(id, status) {
  const b = daftarPemesanan.find((x) => x.id === Number(id));
  changeStatus(b, status, penggunaAktif.name, 'Pembaruan pencukur');
  simpanData();
  toast(`Status ${b.code} -> ${labelStatus(status)}`);
  renderDashboard();
}
function adminChangeStatus(id) {
  const b = daftarPemesanan.find((x) => x.id === Number(id));
  const opts = ['Hadir', 'Sedang Dilayani', 'Selesai', 'Dibatalkan', 'Diterima'].filter((s) => s !== b.status);
  const pilihan = prompt(`Koreksi status ${b.code}. Ketik salah satu:\n${opts.join(', ')}`);
  if (pilihan === null) return;
  const status = opts.find((o) => o.toLowerCase() === pilihan.trim().toLowerCase());
  if (!status) return toast('Status tidak dikenali.');
  const reason = prompt('Alasan koreksi (wajib):');
  if (reason === null) return;
  if (!reason.trim()) return toast('Harap isi alasan koreksi status.');
  changeStatus(b, status, penggunaAktif.name, reason.trim());
  simpanData();
  toast(`Status ${b.code} berhasil dikoreksi.`);
  renderDashboard();
}
