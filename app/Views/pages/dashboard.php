<?php
/** @var string $tab */
/** @var array<string, string> $tabs */
/** @var string $peran */
/** @var array<string, mixed> $pengguna */
/** @var list<array<string, mixed>> $daftarSaya */
/** @var list<array<string, mixed>> $daftarSemua */
/** @var list<array<string, mixed>> $penggunaSemua */
/** @var list<array<string, mixed>> $pencukurSemua */
/** @var list<array<string, mixed>> $layananSemua */
/** @var list<string> $kategori */
/** @var array<string, mixed>|null $pencukurSaya */
/** @var int $jumlahSelesai */
/** @var int $pendapatan */

$aktif      = array_values(array_filter(
    $daftarSaya,
    static fn (array $b): bool => in_array($b['status'] ?? '', ['Diterima', 'Hadir', 'Sedang Dilayani'], true)
));
$riwayat    = array_values(array_filter(
    $daftarSaya,
    static fn (array $b): bool => in_array($b['status'] ?? '', ['Selesai', 'Dibatalkan'], true)
));
$hariIni    = date('Y-m-d');
$jumlahHari = count(array_filter($daftarSaya, static fn (array $b): bool => ($b['date'] ?? '') === $hariIni));
$jumlahDiterima = count(array_filter($daftarSaya, static fn (array $b): bool => ($b['status'] ?? '') === 'Diterima'));
$jumlahSelesaiSaya = count(array_filter($daftarSaya, static fn (array $b): bool => ($b['status'] ?? '') === 'Selesai'));
$jumlahBatal = count(array_filter($daftarSaya, static fn (array $b): bool => ($b['status'] ?? '') === 'Dibatalkan'));

$dataTabel = [
    'pengguna'      => $pengguna,
    'penggunaSemua' => $penggunaSemua,
    'pencukurSemua' => $pencukurSemua,
    'layananSemua'  => $layananSemua,
];
?>
<section class="page" id="page-dashboard">
  <div class="wrap">
    <div style="display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; align-items: center">
      <div>
        <h2 class="bebas" style="font-size: 38px" id="dashTitle">Dashboard</h2>
        <p class="muted" id="dashSub">Masuk sebagai: <?= esc($pengguna['email']) ?></p>
      </div>
      <span class="tag" id="dashRole"><?= esc(label_peran($peran)) ?></span>
    </div>

    <div class="tabs" id="dashTabs">
      <?php foreach ($tabs as $id => $label) : ?>
        <a class="<?= $tab === $id ? 'active' : '' ?>" href="<?= site_url('dashboard') . '?tab=' . rawurlencode($id) ?>"><?= esc($label) ?></a>
      <?php endforeach; ?>
    </div>

    <div id="dashContent">
      <?php if ($tab === 'ringkasan') : ?>
        <?php if ($peran === 'barber' && $pencukurSaya !== null) : ?>
          <div class="card" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px">
            <div>
              <b>Status Anda:</b>
              <span class="tag <?= !empty($pencukurSaya['online']) ? 'green' : 'red' ?>"><?= !empty($pencukurSaya['online']) ? 'Online' : 'Offline' ?></span>
              <p class="muted small" style="margin:4px 0 0">
                <?= !empty($pencukurSaya['online']) ? 'Anda menerima booking online.' : 'Anda tidak menerima booking online saat ini.' ?>
              </p>
            </div>
            <form method="post" action="<?= site_url('dashboard/online') ?>" data-confirm="<?= !empty($pencukurSaya['online']) ? 'Ubah status Anda menjadi offline?' : 'Ubah status Anda menjadi online?' ?>">
              <button class="btn sm <?= !empty($pencukurSaya['online']) ? 'red' : 'green' ?>" type="submit">
                <?= !empty($pencukurSaya['online']) ? 'Set Offline (Tidak Hadir)' : 'Set Online (Hadir)' ?>
              </button>
            </form>
          </div>
        <?php endif; ?>

        <div class="grid g4">
          <div class="card stat"><b><?= $jumlahHari ?></b><span>Hari ini</span></div>
          <div class="card stat"><b><?= $jumlahDiterima ?></b><span>Aktif (Diterima)</span></div>
          <div class="card stat"><b><?= $jumlahSelesaiSaya ?></b><span>Selesai</span></div>
          <div class="card stat"><b><?= $jumlahBatal ?></b><span>Batal</span></div>
        </div>

        <?php if ($peran === 'customer') : ?>
          <div style="margin:16px 0">
            <a class="btn" href="<?= site_url('booking') ?>">+ Booking Baru</a>
          </div>
        <?php endif; ?>

        <h3 style="margin:18px 0 10px">Booking Aktif / Berlangsung</h3>
        <?= view('pages/partials/tabel_booking', array_merge($dataTabel, ['daftar' => $aktif, 'tampilAksi' => true])) ?>

      <?php elseif ($tab === 'booking-saya') : ?>
        <h3 style="margin-bottom:10px">Daftar Booking Aktif</h3>
        <?= view('pages/partials/tabel_booking', array_merge($dataTabel, ['daftar' => $aktif, 'tampilAksi' => true])) ?>

      <?php elseif ($tab === 'riwayat') : ?>
        <h3 style="margin-bottom:10px">Riwayat Pemesanan Selesai / Batal</h3>
        <?= view('pages/partials/tabel_booking', array_merge($dataTabel, ['daftar' => $riwayat, 'tampilAksi' => false])) ?>

      <?php elseif ($tab === 'profil') : ?>
        <div class="card form-card" style="margin:0">
          <h3>Informasi Profil</h3>
          <form method="post" action="<?= site_url('dashboard/profil') ?>">
            <div class="field">
              <label for="pfName">Nama Lengkap</label>
              <input id="pfName" name="name" value="<?= esc($pengguna['name']) ?>">
            </div>
            <div class="field">
              <label for="pfPhone">Nomor HP / WA</label>
              <input id="pfPhone" name="phone" value="<?= esc($pengguna['phone'] ?? '') ?>">
            </div>
            <div class="field">
              <label for="pfEmail">Email</label>
              <input id="pfEmail" value="<?= esc($pengguna['email']) ?>" disabled>
            </div>
            <button class="btn" type="submit">Simpan Perubahan</button>
          </form>
        </div>

      <?php elseif ($tab === 'semua-booking') : ?>
        <h3 style="margin-bottom:10px">Semua Pemesanan</h3>
        <?= view('pages/partials/tabel_booking', array_merge($dataTabel, ['daftar' => $daftarSemua, 'tampilAksi' => true])) ?>

      <?php elseif ($tab === 'pencukur') : ?>
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px">
          <h3>Data Pencukur</h3>
          <a class="btn sm" href="<?= site_url('admin/pencukur/baru') ?>">+ Tambah Pencukur</a>
        </div>
        <div class="grid g2">
          <?php foreach ($pencukurSemua as $b) : ?>
            <div class="card">
              <div style="display:flex;justify-content:space-between;align-items:center;gap:8px">
                <h3><?= esc($b['emoji'] ?? '') ?> <?= esc($b['name']) ?></h3>
                <span class="tag <?= !empty($b['online']) ? 'green' : 'red' ?>"><?= !empty($b['online']) ? 'Online' : 'Offline' ?></span>
              </div>
              <p class="muted small" style="margin-top:8px"><?= esc($b['desc'] ?? '') ?></p>
              <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px">
                <form class="inline-form" method="post" action="<?= site_url('admin/pencukur/online/' . $b['id']) ?>" data-confirm="<?= !empty($b['online']) ? 'Ubah pencukur ini menjadi offline?' : 'Ubah pencukur ini menjadi online?' ?>">
                  <button class="btn sm <?= !empty($b['online']) ? 'red' : 'green' ?>" type="submit"><?= !empty($b['online']) ? 'Set Offline' : 'Set Online' ?></button>
                </form>
                <a class="btn dark sm" href="<?= site_url('admin/pencukur/edit/' . $b['id']) ?>">Edit</a>
                <form class="inline-form" method="post" action="<?= site_url('admin/pencukur/hapus/' . $b['id']) ?>" data-confirm="Yakin ingin menghapus data pencukur ini?">
                  <button class="btn red sm" type="submit">Hapus</button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

      <?php elseif ($tab === 'layanan') : ?>
        <div class="card">
          <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:10px">
            <h3>Katalog Layanan &amp; Tarif Resmi</h3>
            <a class="btn sm" href="<?= site_url('admin/layanan/baru') ?>">+ Tambah Layanan</a>
          </div>
          <div class="table-wrap">
            <table>
              <tr><th>ID</th><th>Layanan</th><th>Kategori</th><th>Tarif</th><th>Status</th><th>Aksi</th></tr>
              <?php foreach ($layananSemua as $s) : ?>
                <tr>
                  <td><b><?= esc($s['id']) ?></b></td>
                  <td><?= esc($s['name']) ?><br><small class="muted"><?= esc($s['desc']) ?></small></td>
                  <td><span class="small muted"><?= esc($s['category']) ?></span></td>
                  <td><?= esc(harga_layanan($s)) ?></td>
                  <td><span class="tag <?= !empty($s['active']) ? 'green' : 'red' ?>"><?= !empty($s['active']) ? 'Aktif' : 'Nonaktif' ?></span></td>
                  <td>
                    <a class="btn dark sm" href="<?= site_url('admin/layanan/edit/' . rawurlencode((string) $s['id'])) ?>">Edit</a>
                    <form class="inline-form" method="post" action="<?= site_url('admin/layanan/hapus/' . rawurlencode((string) $s['id'])) ?>" data-confirm="Yakin ingin menghapus layanan ini?">
                      <button class="btn red sm" type="submit">Hapus</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </table>
          </div>
        </div>

      <?php elseif ($tab === 'laporan') : ?>
        <div class="grid g4">
          <div class="card stat"><b><?= $jumlahHari ?></b><span>Hari ini</span></div>
          <div class="card stat"><b><?= $jumlahDiterima ?></b><span>Aktif (Diterima)</span></div>
          <div class="card stat"><b><?= $jumlahSelesaiSaya ?></b><span>Selesai</span></div>
          <div class="card stat"><b><?= $jumlahBatal ?></b><span>Batal</span></div>
        </div>
        <div class="card" style="margin-top:16px">
          <h3>Ringkasan Pendapatan</h3>
          <p>Total transaksi selesai: <b><?= $jumlahSelesai ?> booking</b></p>
          <p class="price" style="font-size:26px;margin:8px 0"><?= rupiah($pendapatan) ?></p>
          <div style="margin-top:14px">
            <?= view('pages/partials/tabel_booking', array_merge($dataTabel, ['daftar' => $daftarSemua, 'tampilAksi' => false])) ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>
