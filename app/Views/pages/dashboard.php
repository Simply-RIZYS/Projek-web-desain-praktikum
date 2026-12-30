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
/** @var list<array<string, mixed>> $modelSemua */
/** @var list<string> $fotoFolder */
/** @var list<string> $kategori */
/** @var array<string, mixed>|null $pencukurSaya */
/** @var int $jumlahSelesai */
/** @var int $pendapatan */

$modelSemua = $modelSemua ?? [];
$fotoFolder = $fotoFolder ?? [];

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
    'modelSemua'    => $modelSemua,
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
          <button class="btn sm" type="button" data-pencukur-tambah>+ Tambah Pencukur</button>
        </div>
        <div class="grid g2">
          <?php foreach ($pencukurSemua as $b) : ?>
            <?php
            $dataPencukur = json_encode([
                'id'       => (int) $b['id'],
                'name'     => (string) ($b['name'] ?? ''),
                'desc'     => (string) ($b['desc'] ?? ''),
                'online'   => !empty($b['online']),
                'schedule' => $b['schedule'] ?? [],
            ], JSON_UNESCAPED_UNICODE);
            ?>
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
                <button class="btn dark sm" type="button" data-pencukur-edit="<?= esc($dataPencukur ?: '{}') ?>">Edit</button>
                <form class="inline-form" method="post" action="<?= site_url('admin/pencukur/hapus/' . $b['id']) ?>" data-confirm="Yakin ingin menghapus data pencukur ini?">
                  <button class="btn red sm" type="submit">Hapus</button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="modal" id="modalPencukur" role="dialog" aria-modal="true" aria-labelledby="modalPencukurJudul">
          <div class="modal-box modal-lg">
            <div class="modal-head">
              <h3 id="modalPencukurJudul">Tambah Pencukur</h3>
              <button class="modal-close" type="button" data-modal-tutup aria-label="Tutup">&times;</button>
            </div>
            <form method="post" action="<?= site_url('admin/pencukur/simpan') ?>" id="formPencukur">
              <input type="hidden" name="id" id="bfId" value="">

              <div class="field">
                <label for="bfName">Nama Pencukur</label>
                <input id="bfName" name="name" value="" required>
              </div>

              <div class="field">
                <label for="bfDesc">Deskripsi</label>
                <textarea id="bfDesc" name="desc" rows="2"></textarea>
              </div>

              <div class="field">
                <label style="display:flex;align-items:center;gap:6px">
                  <input type="checkbox" id="bfOnline" name="online" value="1" style="width:auto" checked>
                  Online (menerima booking)
                </label>
              </div>

              <h4 style="margin:10px 0 8px">Jadwal Mingguan</h4>

              <?php foreach (hari_indo() as $hari) : ?>
                <div class="field schedule-row" data-hari="<?= esc($hari) ?>">
                  <label style="display:flex;align-items:center;gap:6px;margin:0">
                    <input type="checkbox" name="buka[<?= esc($hari) ?>]" value="1" style="width:auto" data-jadwal-buka checked>
                    <?= esc($hari) ?>
                  </label>
                  <input type="time" name="mulai[<?= esc($hari) ?>]" value="10:00" data-jadwal-mulai>
                  <input type="time" name="selesai[<?= esc($hari) ?>]" value="22:00" data-jadwal-selesai>
                </div>
              <?php endforeach; ?>

              <div style="display:flex;gap:8px;margin-top:12px">
                <button class="btn" type="submit">Simpan</button>
                <button class="btn ghost" type="button" data-modal-tutup>Batal</button>
              </div>
            </form>
          </div>
        </div>

      <?php elseif ($tab === 'layanan') : ?>
        <div class="card">
          <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:10px">
            <h3>Katalog Layanan &amp; Tarif Resmi</h3>
            <button class="btn sm" type="button" data-layanan-tambah>+ Tambah Layanan</button>
          </div>
          <div class="table-wrap">
            <table>
              <tr><th>ID</th><th>Layanan</th><th>Kategori</th><th>Tarif</th><th>Status</th><th>Aksi</th></tr>
              <?php foreach ($layananSemua as $s) : ?>
                <?php
                $dataLayanan = json_encode([
                    'id'         => (string) ($s['id'] ?? ''),
                    'name'       => (string) ($s['name'] ?? ''),
                    'category'   => (string) ($s['category'] ?? ''),
                    'desc'       => (string) ($s['desc'] ?? ''),
                    'price'      => (int) ($s['price'] ?? 0),
                    'priceLabel' => (string) ($s['priceLabel'] ?? ''),
                    'active'     => !empty($s['active']),
                ], JSON_UNESCAPED_UNICODE);
                ?>
                <tr>
                  <td><b><?= esc($s['id']) ?></b></td>
                  <td><?= esc($s['name']) ?><br><small class="muted"><?= esc($s['desc']) ?></small></td>
                  <td><span class="small muted"><?= esc($s['category']) ?></span></td>
                  <td><?= esc(harga_layanan($s)) ?></td>
                  <td><span class="tag <?= !empty($s['active']) ? 'green' : 'red' ?>"><?= !empty($s['active']) ? 'Aktif' : 'Nonaktif' ?></span></td>
                  <td>
                    <button class="btn dark sm" type="button" data-layanan-edit="<?= esc($dataLayanan ?: '{}') ?>">Edit</button>
                    <form class="inline-form" method="post" action="<?= site_url('admin/layanan/hapus/' . rawurlencode((string) $s['id'])) ?>" data-confirm="Yakin ingin menghapus layanan ini?">
                      <button class="btn red sm" type="submit">Hapus</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </table>
          </div>
        </div>

        <div class="modal" id="modalLayanan" role="dialog" aria-modal="true" aria-labelledby="modalLayananJudul">
          <div class="modal-box modal-lg">
            <div class="modal-head">
              <h3 id="modalLayananJudul">Tambah Layanan</h3>
              <button class="modal-close" type="button" data-modal-tutup aria-label="Tutup">&times;</button>
            </div>
            <form method="post" action="<?= site_url('admin/layanan/simpan') ?>" id="formLayanan">
              <input type="hidden" name="id" id="sfId" value="">

              <div class="field">
                <label for="sfName">Nama Layanan</label>
                <input id="sfName" name="name" value="" required>
              </div>

              <div class="field">
                <label for="sfCategory">Kategori</label>
                <select id="sfCategory" name="category">
                  <?php foreach ($kategori as $c) : ?>
                    <option value="<?= esc($c) ?>"><?= esc($c) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="field">
                <label for="sfDesc">Deskripsi</label>
                <textarea id="sfDesc" name="desc" rows="2"></textarea>
              </div>

              <div class="grid g2">
                <div class="field">
                  <label for="sfPrice">Harga (angka)</label>
                  <input id="sfPrice" name="price" type="number" min="0" value="">
                </div>
                <div class="field">
                  <label for="sfLabel">Label Harga (opsional)</label>
                  <input id="sfLabel" name="priceLabel" placeholder="Contoh: 25K" value="">
                </div>
              </div>

              <div class="field">
                <label style="display:flex;align-items:center;gap:6px">
                  <input type="checkbox" id="sfActive" name="active" value="1" style="width:auto" checked>
                  Aktif (bisa dipilih saat booking)
                </label>
              </div>

              <div style="display:flex;gap:8px">
                <button class="btn" type="submit">Simpan</button>
                <button class="btn ghost" type="button" data-modal-tutup>Batal</button>
              </div>
            </form>
          </div>
        </div>

      <?php elseif ($tab === 'gallery') : ?>
        <div class="card">
          <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:12px">
            <div>
              <h3>Kelola Gallery Model Cukuran</h3>
              <p class="muted small" style="margin:2px 0 0">Atur foto, kategori, deskripsi, urutan tampil, dan status aktif model di Gallery &amp; Booking.</p>
            </div>
            <button class="btn sm" type="button" data-model-tambah>+ Tambah Model</button>
          </div>

          <?php if ($modelSemua === []) : ?>
            <div class="empty">Belum ada model cukuran terdaftar.</div>
          <?php else : ?>
            <div class="table-wrap">
              <table>
                <tr>
                  <th>Urutan</th>
                  <th>Foto</th>
                  <th>Model</th>
                  <th>Kategori</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
                <?php $totalModel = count($modelSemua); ?>
                <?php foreach ($modelSemua as $idx => $m) : ?>
                  <?php
                  $fotoUrl   = resolve_foto_url((string) ($m['foto'] ?? ''));
                  $dataModel = json_encode([
                      'id'        => (string) ($m['id'] ?? ''),
                      'nama'      => (string) ($m['nama'] ?? ''),
                      'kategori'  => (string) ($m['kategori'] ?? 'Laki-laki'),
                      'foto'      => (string) ($m['foto'] ?? ''),
                      'fotoUrl'   => $fotoUrl,
                      'deskripsi' => (string) ($m['deskripsi'] ?? ''),
                      'urutan'    => (int) ($m['urutan'] ?? ($idx + 1)),
                      'aktif'     => !empty($m['aktif']),
                  ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                  ?>
                  <tr>
                    <td style="white-space:nowrap">
                      <b>#<?= (int) ($m['urutan'] ?? ($idx + 1)) ?></b>
                      <div class="urutan-btns">
                        <form class="inline-form" method="post" action="<?= site_url('admin/model/urutan/' . rawurlencode((string) $m['id'])) ?>">
                          <input type="hidden" name="arah" value="naik">
                          <button class="btn ghost sm" type="submit" title="Naikkan urutan" <?= $idx === 0 ? 'disabled' : '' ?>>▲</button>
                        </form>
                        <form class="inline-form" method="post" action="<?= site_url('admin/model/urutan/' . rawurlencode((string) $m['id'])) ?>">
                          <input type="hidden" name="arah" value="turun">
                          <button class="btn ghost sm" type="submit" title="Turunkan urutan" <?= $idx === ($totalModel - 1) ? 'disabled' : '' ?>>▼</button>
                        </form>
                      </div>
                    </td>
                    <td>
                      <img class="admin-model-thumb" src="<?= esc($fotoUrl, 'attr') ?>" alt="<?= esc((string) ($m['nama'] ?? ''), 'attr') ?>">
                    </td>
                    <td>
                      <span class="small muted"><?= esc((string) ($m['id'] ?? '')) ?></span><br>
                      <b><?= esc((string) ($m['nama'] ?? '')) ?></b><br>
                      <small class="muted"><?= esc((string) ($m['deskripsi'] ?? '')) ?></small>
                    </td>
                    <td><span class="tag" style="width:fit-content"><?= esc((string) ($m['kategori'] ?? '')) ?></span></td>
                    <td><span class="tag <?= !empty($m['aktif']) ? 'green' : 'red' ?>"><?= !empty($m['aktif']) ? 'Aktif' : 'Nonaktif' ?></span></td>
                    <td>
                      <div style="display:flex;gap:6px;flex-wrap:wrap">
                        <button class="btn dark sm" type="button" data-model-edit="<?= esc($dataModel ?: '{}', 'attr') ?>">Edit</button>
                        <form class="inline-form" method="post" action="<?= site_url('admin/model/aktif/' . rawurlencode((string) $m['id'])) ?>">
                          <button class="btn sm <?= !empty($m['aktif']) ? 'ghost' : 'green' ?>" type="submit"><?= !empty($m['aktif']) ? 'Nonaktifkan' : 'Aktifkan' ?></button>
                        </form>
                        <form class="inline-form" method="post" action="<?= site_url('admin/model/hapus/' . rawurlencode((string) $m['id'])) ?>" data-confirm="Yakin ingin menghapus model ini? Jika sudah dipakai booking, gunakan Nonaktifkan.">
                          <button class="btn red sm" type="submit">Hapus</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </table>
            </div>
          <?php endif; ?>
        </div>

        <div class="modal" id="modalModel" role="dialog" aria-modal="true" aria-labelledby="modalModelJudul">
          <div class="modal-box modal-lg">
            <div class="modal-head">
              <h3 id="modalModelJudul">Tambah Model Cukuran</h3>
              <button class="modal-close" type="button" data-modal-tutup aria-label="Tutup">&times;</button>
            </div>
            <form method="post" action="<?= site_url('admin/model/simpan') ?>" id="formModel" data-foto-base="<?= esc(base_url('assets/Foto/'), 'attr') ?>">
              <input type="hidden" name="id" id="mfId" value="">
              <input type="hidden" name="foto_upload_data" id="mfFotoUploadData" value="">

              <div class="grid g2">
                <div class="field">
                  <label for="mfNama">Nama Model</label>
                  <input id="mfNama" name="nama" value="" required>
                </div>
                <div class="field">
                  <label for="mfKategori">Kategori</label>
                  <select id="mfKategori" name="kategori">
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                  </select>
                </div>
              </div>

              <div class="grid g2">
                <div class="field">
                  <label for="mfFotoPilih">Pilih Foto dari Folder Foto/</label>
                  <select id="mfFotoPilih" name="foto">
                    <option value="">— Pilih file foto —</option>
                    <?php foreach ($fotoFolder as $fileFoto) : ?>
                      <option value="<?= esc($fileFoto, 'attr') ?>"><?= esc($fileFoto) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="field">
                  <label for="mfUrutan">Urutan Tampil</label>
                  <input id="mfUrutan" name="urutan" type="number" min="1" value="1">
                </div>
              </div>

              <div class="field">
                <label for="mfFotoUpload">Atau Unggah Foto Baru dari Perangkat (otomatis di-resize)</label>
                <input id="mfFotoUpload" type="file" accept="image/*">
              </div>

              <div class="field is-hidden" id="mfFotoPreviewWrap">
                <label>Preview Foto</label>
                <div class="admin-model-preview-box">
                  <img id="mfFotoPreview" src="" alt="Preview model cukuran">
                </div>
              </div>

              <div class="field">
                <label for="mfDeskripsi">Deskripsi Singkat</label>
                <textarea id="mfDeskripsi" name="deskripsi" rows="2"></textarea>
              </div>

              <div class="field">
                <label style="display:flex;align-items:center;gap:6px">
                  <input type="checkbox" id="mfAktif" name="aktif" value="1" style="width:auto" checked>
                  Aktif (tampil di Gallery dan pilihan Booking)
                </label>
              </div>

              <div style="display:flex;gap:8px">
                <button class="btn" type="submit">Simpan</button>
                <button class="btn ghost" type="button" data-modal-tutup>Batal</button>
              </div>
            </form>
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

    <div class="modal" id="modalDetailBooking" role="dialog" aria-modal="true" aria-labelledby="modalDetailJudul">
      <div class="modal-box">
        <div class="modal-head">
          <h3 id="modalDetailJudul">Detail Pemesanan</h3>
          <button class="modal-close" type="button" data-modal-tutup aria-label="Tutup">&times;</button>
        </div>

        <table class="detail-table">
          <tr>
            <td class="muted">Pelanggan</td>
            <td><b id="mdPelangganNama"></b> <span id="mdPelangganTelp"></span></td>
          </tr>
          <tr>
            <td class="muted">Pencukur</td>
            <td id="mdPencukur"></td>
          </tr>
          <tr>
            <td class="muted">Model Cukuran</td>
            <td>
              <div class="detail-model-wrap is-hidden" id="mdModelWrap">
                <div class="detail-model-photo">
                  <img id="mdModelFoto" src="" alt="">
                </div>
                <div>
                  <span class="tag" id="mdModelKategori" style="width:fit-content;margin-bottom:4px"></span><br>
                  <b id="mdModelNama"></b>
                  <p class="muted small" id="mdModelDesc" style="margin-top:4px"></p>
                </div>
              </div>
              <span class="muted" id="mdModelEmpty">Tidak memilih model Gallery</span>
            </td>
          </tr>
          <tr class="is-hidden" id="mdModelLainRow">
            <td class="muted">Model Lain</td>
            <td><b id="mdModelLain"></b></td>
          </tr>
          <tr>
            <td class="muted">Layanan</td>
            <td><b id="mdLayanan"></b></td>
          </tr>
          <tr>
            <td class="muted">Total</td>
            <td id="mdTotal"></td>
          </tr>
          <tr>
            <td class="muted">Waktu</td>
            <td id="mdWaktu"></td>
          </tr>
          <tr>
            <td class="muted">Status</td>
            <td><span class="tag" id="mdStatus"></span></td>
          </tr>
        </table>

        <div class="catatan-barber-box is-hidden" id="mdCatatanBox" style="margin-top:12px">
          <strong>📝 Catatan Khusus untuk Barber</strong>
          <p id="mdCatatan"></p>
        </div>

        <h4 style="margin:14px 0 10px">Riwayat Status</h4>
        <div class="timeline" id="mdRiwayat"></div>

        <button class="btn ghost" type="button" data-modal-tutup style="width:100%;justify-content:center;margin-top:14px">Tutup</button>
      </div>
    </div>
  </div>
</section>
<script src="<?= base_url('assets/js/admin-modals.js?v=2') ?>" defer></script>
