function doLogin() {
  const errBox = $('loginError');
  if (errBox) errBox.style.display = 'none';
  const email = $('loginEmail').value.trim().toLowerCase();
  const pass = $('loginPass').value;
  const user = daftarPengguna.find((x) => x.email.toLowerCase() === email && x.pass === pass);
  if (!user) {
    if (errBox) {
      errBox.textContent = 'Email atau password yang Anda masukkan salah.';
      errBox.style.display = 'block';
    }
    return toast('Email atau password salah.');
  }
  penggunaAktif = user;
  simpanData();
  flash(`Login berhasil! Selamat datang, ${user.name}.`);
  location.href = 'dashboard';
}
function doRegister() {
  const errBox = $('regError');
  if (errBox) errBox.style.display = 'none';
  const showError = (msg) => {
    if (errBox) {
      errBox.textContent = msg;
      errBox.style.display = 'block';
    }
    toast(msg);
  };
  const name = $('regName').value.trim();
  const phone = $('regPhone').value.trim();
  const email = $('regEmail').value.trim();
  const pass = $('regPass').value;
  if (!name || !phone || !email || !pass) {
    return showError('Harap isi semua kolom formulir pendaftaran.');
  }
  if (!/^[0-9]+$/.test(phone)) {
    return showError('Nomor HP hanya boleh berisi angka (0-9).');
  }
  if (phone.length < 10 || phone.length > 15) {
    return showError('Nomor HP harus valid (antara 10 sampai 15 digit angka).');
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    return showError('Format email tidak valid (harus menyertakan @ dan domain, contoh: nama@email.com).');
  }
  if (pass.length < 6) {
    return showError('Password minimal harus terdiri dari 6 karakter.');
  }
  if (daftarPengguna.some((x) => x.email.toLowerCase() === email.toLowerCase())) {
    return showError('Email sudah terdaftar. Silakan gunakan email lain atau login.');
  }
  const u = { id: ++penghitungId, name, phone, email, pass, role: 'customer' };
  daftarPengguna.push(u);
  penggunaAktif = u;
  simpanData();
  flash(`Pendaftaran berhasil! Halo ${name}.`);
  location.href = 'dashboard';
}
function doLogout() {
  const nama = penggunaAktif ? penggunaAktif.name : 'pengguna';
  closeModal();
  penggunaAktif = null;
  tabAktif = 'ringkasan';
  simpanData();
  flash(`Anda telah keluar dari akun ${nama}.`);
  location.href = 'home';
}
function togglePass(id, btn) {
  const el = $(id);
  const lihat = el.type === 'password';
  el.type = lihat ? 'text' : 'password';
  btn.classList.toggle('aktif', lihat);
  btn.setAttribute('aria-label', lihat ? 'Sembunyikan password' : 'Tampilkan password');
}

function tabProfil(el) {
  el.innerHTML = `<div class="card form-card" style="margin:0">
    <h3>Informasi Profil</h3>
    <div class="field"><label>Nama Lengkap</label><input id="pfName" value="${esc(penggunaAktif.name)}"></div>
    <div class="field"><label>Nomor HP / WA</label><input id="pfPhone" value="${esc(penggunaAktif.phone)}"></div>
    <div class="field"><label>Email</label><input value="${esc(penggunaAktif.email)}" disabled></div>
    <button class="btn" onclick="saveProfile()">Simpan Perubahan</button>
  </div>`;
}
function saveProfile() {
  const name = $('pfName').value.trim();
  const phone = $('pfPhone').value.trim();
  if (name) penggunaAktif.name = name;
  penggunaAktif.phone = phone;
  const linkedBarber = daftarPencukur.find((b) => b.userId === penggunaAktif.id);
  if (linkedBarber && name) linkedBarber.name = name;
  simpanData();
  toast('Profil berhasil diperbarui.');
  renderDashboard();
}
