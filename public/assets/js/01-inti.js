const HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
const BASE_DATA = 'assets/data/';
const FOTO_BASE = 'assets/Foto/';
let VERSI_DATA = 0;
let KATEGORI_LAYANAN = [];
let daftarPengguna = [];
let daftarPencukur = [];
let daftarLayanan = [];
let daftarLiburKhusus = [];
let daftarPemesanan = [];
let daftarNotifikasi = [];
let penggunaAktif = null;
let pilihanBooking = { barberId: null, serviceIds: [], date: '', time: '' };
let tabAktif = 'ringkasan';
let penghitungId = 104;
let daftarFoto = [];
let dataSiap = false;
let janjiData = null;
function ambilJSON(nama) {
  return fetch(BASE_DATA + nama, { cache: 'no-store' }).then((r) => {
    if (!r.ok) throw new Error(nama + ': HTTP ' + r.status);
    return r.json();
  });
}
function muatDataJSON() {
  if (janjiData) return janjiData;
  janjiData = Promise.all([
    ambilJSON('pengaturan.json'),
    ambilJSON('kategori-layanan.json'),
    ambilJSON('pengguna.json'),
    ambilJSON('pencukur.json'),
    ambilJSON('layanan.json'),
    ambilJSON('libur-khusus.json'),
    ambilJSON('pemesanan.json'),
    ambilJSON('notifikasi.json'),
    ambilJSON('foto.json')
  ])
    .then((hasil) => {
      const pengaturan = hasil[0];
      VERSI_DATA = pengaturan.versi || 1;
      KATEGORI_LAYANAN = hasil[1] || [];
      daftarPengguna = hasil[2] || [];
      daftarPencukur = hasil[3] || [];
      daftarLayanan = hasil[4] || [];
      daftarLiburKhusus = hasil[5] || [];
      daftarPemesanan = hasil[6] || [];
      daftarNotifikasi = hasil[7] || [];
      daftarFoto = (hasil[8] || []).map((f) => FOTO_BASE + f);
      if (typeof pengaturan.penghitungId === 'number') penghitungId = pengaturan.penghitungId;
      muatData();
      dataSiap = true;
    })
    .catch((e) => {
      console.warn('Gagal memuat data JSON:', e);
      dataSiap = false;
    });
  return janjiData;
}

const KUNCI_SIMPAN = 'als-brother-data';
function simpanData() {
  try {
    localStorage.setItem(
      KUNCI_SIMPAN,
      JSON.stringify({
        versi: VERSI_DATA,
        pengguna: daftarPengguna,
        pencukur: daftarPencukur,
        layanan: daftarLayanan,
        pemesanan: daftarPemesanan,
        notifikasi: daftarNotifikasi,
        aktifId: penggunaAktif ? penggunaAktif.id : null,
        penghitungId: penghitungId,
        tabAktif: tabAktif
      })
    );
  } catch (e) {
    console.warn('Gagal menyimpan data ke localStorage:', e);
  }
}
function muatData() {
  let mentah = null;
  try {
    mentah = localStorage.getItem(KUNCI_SIMPAN);
  } catch (e) {
    return;
  }
  if (!mentah) return;
  try {
    const d = JSON.parse(mentah);
    if (d.versi !== VERSI_DATA) {
      localStorage.removeItem(KUNCI_SIMPAN);
      return;
    }
    if (Array.isArray(d.pengguna)) daftarPengguna = d.pengguna;
    if (Array.isArray(d.pencukur)) daftarPencukur = d.pencukur;
    if (Array.isArray(d.layanan)) daftarLayanan = d.layanan;
    if (Array.isArray(d.pemesanan)) daftarPemesanan = d.pemesanan;
    if (Array.isArray(d.notifikasi)) daftarNotifikasi = d.notifikasi;
    if (typeof d.penghitungId === 'number') penghitungId = d.penghitungId;
    if (d.tabAktif) tabAktif = d.tabAktif;
    if (d.aktifId) penggunaAktif = daftarPengguna.find((u) => u.id === d.aktifId) || null;
  } catch (e) {
    console.warn('Data simpanan rusak, memakai data awal:', e);
  }
}
function resetData() {
  localStorage.removeItem(KUNCI_SIMPAN);
  location.reload();
}

const $ = (id) => document.getElementById(id);
const rupiah = (n) => 'Rp ' + (n || 0).toLocaleString('id-ID');
const pad = (n) => (n < 10 ? '0' : '') + n;
const toISO = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
const todayISO = () => toISO(new Date());
const esc = (v) =>
  String(v == null ? '' : v)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
const fmtDate = (iso) => {
  if (!iso) return '-';
  const d = new Date(iso + 'T00:00:00');
  const bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
  return `${HARI[d.getDay()]}, ${d.getDate()} ${bulan[d.getMonth()]} ${d.getFullYear()}`;
};
const getBarber = (id) => daftarPencukur.find((b) => b.id === Number(id));
const getService = (id) => daftarLayanan.find((s) => s.id === id);
const getUser = (id) => daftarPengguna.find((u) => u.id === Number(id));
const priceLabel = (s) => (s ? s.priceLabel || rupiah(s.price) : '-');
const bookingServiceIds = (b) => (Array.isArray(b.serviceIds) && b.serviceIds.length ? b.serviceIds : b.serviceId ? [b.serviceId] : []);
const bookingServices = (b) => bookingServiceIds(b).map(getService).filter(Boolean);
const bookingServiceNames = (b) => bookingServices(b).map((s) => esc(s.name)).join(', ') || '-';
const bookingTotalLabel = (list) => {
  const total = list.reduce((a, s) => a + (s.price || 0), 0);
  const mulai = list.some((s) => String(s.priceLabel || '').startsWith('Mulai'));
  return (mulai ? 'Mulai ' : '') + rupiah(total);
};
const bookingPrice = (b) => b.priceLabel || (b.price != null ? rupiah(b.price) : bookingTotalLabel(bookingServices(b)));
const bookingDateTime = (b) => new Date(`${b.date}T${b.time}:00`);
function toast(msg) {
  alert('ALS Brother\n\n' + msg);
  const t = $('toast');
  t.textContent = msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 3000);
}
function flash(msg) {
  sessionStorage.setItem('als_flash', msg);
}
function tampilkanFlash() {
  const msg = sessionStorage.getItem('als_flash');
  if (!msg) return;
  sessionStorage.removeItem('als_flash');
  toast(msg);
}
function openModal(html) {
  $('modalBox').innerHTML = html;
  $('modal').classList.add('open');
}
function closeModal() {
  $('modal').classList.remove('open');
}
$('modal').addEventListener('click', (e) => {
  if (e.target.id === 'modal') closeModal();
});
const STATUS_LABEL = { Dibatalkan: 'Batal' };
const labelStatus = (st) => STATUS_LABEL[st] || st;
const PERAN_LABEL = { customer: 'Pelanggan', barber: 'Barber', admin: 'Pemilik' };
const labelPeran = (r) => PERAN_LABEL[r] || r;
function statusTag(st) {
  const map = { Diterima: 'blue', Hadir: 'green', 'Sedang Dilayani': 'orange', Selesai: 'green', Dibatalkan: 'red' };
  return `<span class="tag ${map[st] || 'gray'}">${labelStatus(st)}</span>`;
}
function addHistory(b, status, by, reason = '') {
  b.history.push({ time: new Date(), status, by, reason });
}
function changeStatus(b, status, byName, reason = '') {
  b.status = status;
  addHistory(b, status, byName, reason);
}
