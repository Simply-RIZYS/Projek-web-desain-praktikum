function tabLayanan(el) {
  const rows = daftarLayanan
    .map(
      (s) => `
    <tr>
      <td><b>${s.id}</b></td>
      <td>${esc(s.name)}<br><small class="muted">${esc(s.desc)}</small></td>
      <td><span class="small muted">${s.category}</span></td>
      <td>${priceLabel(s)}</td>
      <td><span class="tag ${s.active ? 'green' : 'red'}">${s.active ? 'Aktif' : 'Nonaktif'}</span></td>
      <td>
        <button class="btn dark sm" onclick="openServiceForm('${s.id}')">Edit</button>
        <button class="btn red sm" onclick="deleteService('${s.id}')">Hapus</button>
      </td>
    </tr>
  `
    )
    .join('');
  el.innerHTML = `<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:10px">
      <h3>Katalog Layanan & Tarif Resmi</h3>
      <button class="btn sm" onclick="openServiceForm()">+ Tambah Layanan</button>
    </div>
    <div class="table-wrap"><table>
      <tr><th>ID</th><th>Layanan</th><th>Kategori</th><th>Tarif</th><th>Status</th><th>Aksi</th></tr>
      ${rows}
    </table></div>
  </div>`;
}
function openServiceForm(id) {
  const s = id ? getService(id) : null;
  openModal(`<h3>${s ? 'Edit' : 'Tambah'} Layanan</h3>
    <div class="field"><label>Nama Layanan</label><input id="sfName" value="${s ? esc(s.name) : ''}"></div>
    <div class="field"><label>Kategori</label><select id="sfCategory">
      ${KATEGORI_LAYANAN.map((c) => `<option ${s && s.category === c ? 'selected' : ''}>${c}</option>`).join('')}
    </select></div>
    <div class="field"><label>Deskripsi</label><textarea id="sfDesc" rows="2">${s ? esc(s.desc) : ''}</textarea></div>
    <div class="grid g2">
      <div class="field"><label>Harga (angka)</label><input id="sfPrice" type="number" min="0" value="${s ? s.price : ''}"></div>
      <div class="field"><label>Label Harga (opsional)</label><input id="sfLabel" placeholder="Contoh: 25K" value="${s ? esc(s.priceLabel || '') : ''}"></div>
    </div>
    <div class="field"><label style="display:flex;align-items:center;gap:6px"><input type="checkbox" id="sfActive" style="width:auto" ${!s || s.active ? 'checked' : ''}> Aktif (bisa dipilih saat booking)</label></div>
    <div style="display:flex;gap:8px">
      <button class="btn" onclick="saveService(${s ? `'${s.id}'` : 'null'})">Simpan</button>
      <button class="btn ghost" onclick="closeModal()">Batal</button>
    </div>`);
}
function saveService(id) {
  const name = $('sfName').value.trim();
  if (!name) return toast('Nama layanan wajib diisi.');
  const price = parseInt($('sfPrice').value, 10) || 0;
  const priceLabelBaru = $('sfLabel').value.trim();
  const desc = $('sfDesc').value.trim();
  const category = $('sfCategory').value;
  const active = $('sfActive').checked;
  if (id) {
    const s = getService(id);
    if (!s) return;
    Object.assign(s, { name, desc, price, priceLabel: priceLabelBaru, category, active });
    toast('Layanan berhasil diperbarui.');
  } else {
    const maxId = Math.max(...daftarLayanan.map((x) => parseInt(x.id.replace(/\D/g, ''), 10) || 0), 0);
    const idBaru = 'L' + String(maxId + 1).padStart(2, '0');
    daftarLayanan.push({ id: idBaru, name, desc, price, priceLabel: priceLabelBaru, category, active });
    toast('Layanan baru ditambahkan.');
  }
  simpanData();
  closeModal();
  renderDashboard();
}
function deleteService(id) {
  const s = getService(id);
  if (!s) return;
  if (daftarPemesanan.some((b) => bookingServiceIds(b).includes(id)))
    return toast('Layanan sudah dipakai pada booking sehingga tidak dapat dihapus.');
  openModal(`<h3>Hapus Layanan ${esc(s.name)}?</h3>
    <p class="muted small">Layanan akan dihapus dari katalog.</p>
    <div style="display:flex;gap:8px">
      <button class="btn red" onclick="doDeleteService('${id}')">Hapus</button>
      <button class="btn ghost" onclick="closeModal()">Batal</button>
    </div>`);
}
function doDeleteService(id) {
  const idx = daftarLayanan.findIndex((s) => s.id === id);
  if (idx === -1) return;
  const nama = daftarLayanan[idx].name;
  daftarLayanan.splice(idx, 1);
  simpanData();
  closeModal();
  toast(`${nama} berhasil dihapus.`);
  renderDashboard();
}

function tabPencukur(el) {
  el.innerHTML = `<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px">
      <h3>Data Pencukur</h3>
      <button class="btn sm" onclick="openBarberForm()">+ Tambah Pencukur</button>
    </div>
    <div class="grid g2">${daftarPencukur
      .map(
        (b) => `
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:8px">
        <h3>${b.emoji} ${esc(b.name)}</h3>
        <span class="tag ${b.online ? 'green' : 'red'}">${b.online ? 'Online' : 'Offline'}</span>
      </div>
      <p class="muted small" style="margin-top:8px">${esc(b.desc)}</p>
      <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px">
        <button class="btn sm ${b.online ? 'red' : 'green'}" onclick="toggleBarber(${b.id})">${b.online ? 'Set Offline' : 'Set Online'}</button>
        <button class="btn red sm" onclick="deleteBarber(${b.id})">Hapus</button>
      </div>
    </div>
  `
      )
      .join('')}</div>`;
}
function toggleBarber(id) {
  const b = getBarber(id);
  if (!b) return;
  b.online = !b.online;
  simpanData();
  toast(`${b.name} sekarang ${b.online ? 'Online' : 'Offline'}.`);
  renderDashboard();
}
function openBarberForm(id) {
  const b = id ? getBarber(id) : null;
  const defaultSchedule = {
    Minggu: [10, 22],
    Senin: [10, 22],
    Selasa: [10, 22],
    Rabu: [10, 22],
    Kamis: [10, 22],
    Jumat: [10, 22],
    Sabtu: [10, 22]
  };
  const data = b || { name: '', desc: '', online: true, schedule: defaultSchedule };
  openModal(`<h3>${b ? 'Edit' : 'Tambah'} Pencukur</h3>
    <div class="field"><label>Nama Pencukur</label><input id="bfName" value="${esc(data.name)}"></div>
    <div class="field"><label>Deskripsi</label><textarea id="bfDesc" rows="2">${esc(data.desc)}</textarea></div>
    <div class="field"><label style="display:flex;align-items:center;gap:6px"><input type="checkbox" id="bfOnline" style="width:auto" ${data.online ? 'checked' : ''}> Online (menerima booking)</label></div>
    <h4 style="margin:10px 0 8px">Jadwal Mingguan</h4>
    ${HARI.map((d) => {
      const s = data.schedule[d];
      return `<div class="field" style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;align-items:end">
        <label style="display:flex;align-items:center;gap:6px;margin:0"><input type="checkbox" id="bfOpen${d}" style="width:auto" ${s ? 'checked' : ''}> ${d}</label>
        <input type="time" id="bfStart${d}" value="${s ? `${pad(s[0])}:00` : ''}">
        <input type="time" id="bfEnd${d}" value="${s ? `${pad(s[1])}:00` : ''}">
      </div>`;
    }).join('')}
    <div style="display:flex;gap:8px;margin-top:12px">
      <button class="btn" onclick="saveBarber(${b ? b.id : 'null'})">Simpan</button>
      <button class="btn ghost" onclick="closeModal()">Batal</button>
    </div>`);
}
function saveBarber(id) {
  const name = $('bfName').value.trim();
  if (!name) return toast('Nama pencukur wajib diisi.');
  const schedule = {};
  for (const d of HARI) {
    if (!$('bfOpen' + d).checked) {
      schedule[d] = null;
      continue;
    }
    const start = $('bfStart' + d).value;
    const end = $('bfEnd' + d).value;
    if (!start || !end) return toast(`Lengkapi jam buka dan tutup hari ${d}.`);
    const sh = parseInt(start.split(':')[0], 10);
    const eh = parseInt(end.split(':')[0], 10);
    if (eh <= sh) return toast(`Jam tutup hari ${d} harus lebih besar dari jam buka.`);
    schedule[d] = [sh, eh];
  }
  const online = $('bfOnline').checked;
  const desc = $('bfDesc').value.trim();
  if (id) {
    const b = getBarber(id);
    if (!b) return;
    b.name = name;
    b.desc = desc;
    b.online = online;
    b.schedule = schedule;
    if (b.userId) {
      const u = getUser(b.userId);
      if (u) u.name = name;
    }
    toast('Data pencukur diperbarui.');
  } else {
    const newId = Math.max(...daftarPencukur.map((x) => x.id), 0) + 1;
    daftarPencukur.push({ id: newId, name, desc, online, userId: null, color: '#5b4a36', emoji: '✂️', schedule });
    toast('Pencukur baru ditambahkan.');
  }
  simpanData();
  closeModal();
  renderDashboard();
}
function deleteBarber(id) {
  const b = getBarber(id);
  if (!b) return;
  if (b.userId === penggunaAktif.id) return toast('Tidak dapat menghapus data pencukur yang sedang Anda gunakan.');
  if (daftarPemesanan.some((x) => x.barberId === id)) return toast('Pencukur masih memiliki riwayat booking.');
  openModal(`<h3>Hapus Pencukur ${esc(b.name)}?</h3>
    <p class="muted small">Data pencukur${b.userId ? ' beserta akun loginnya' : ''} akan dihapus dari sistem.</p>
    <div style="display:flex;gap:8px">
      <button class="btn red" onclick="doDeleteBarber(${id})">Hapus</button>
      <button class="btn ghost" onclick="closeModal()">Batal</button>
    </div>`);
}
function doDeleteBarber(id) {
  const idx = daftarPencukur.findIndex((b) => b.id === id);
  if (idx === -1) return;
  const b = daftarPencukur[idx];
  if (b.userId) {
    const uIdx = daftarPengguna.findIndex((u) => u.id === b.userId);
    if (uIdx >= 0) daftarPengguna.splice(uIdx, 1);
  }
  daftarPencukur.splice(idx, 1);
  simpanData();
  closeModal();
  toast(`${b.name} berhasil dihapus.`);
  renderDashboard();
}

const halamanAktif = document.body.dataset.halaman || 'home';
function mulaiHalaman() {
  pasangKerangka(halamanAktif);
  tampilkanFlash();
  if (halamanAktif === 'dashboard') {
    if (!penggunaAktif) {
      location.replace('login');
    } else {
      renderDashboard();
    }
  } else if (halamanAktif === 'booking') {
    if (!penggunaAktif) {
      location.replace('login');
    } else if (penggunaAktif.role !== 'customer') {
      toast('Hanya akun pelanggan yang dapat memesan slot.');
      setTimeout(() => showPage('dashboard'), 1200);
    } else {
      initBookingForm();
    }
  } else if (halamanAktif === 'home') {
    renderHome();
  } else if (halamanAktif === 'services') {
    renderServices();
  } else if (halamanAktif === 'gallery') {
    renderGallery();
  } else if (halamanAktif === 'schedule') {
    renderSchedule();
  }
}
muatDataJSON().then(function () {
  if (!dataSiap) {
    document.body.innerHTML = '<div style="max-width:680px;margin:80px auto;padding:24px;font-family:sans-serif;line-height:1.6"><b>Data gagal dimuat.</b><br>Periksa file public/assets/data/als-data.json.</div>';
    return;
  }
  mulaiHalaman();
});
