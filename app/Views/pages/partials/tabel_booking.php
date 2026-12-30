<?php
/** @var list<array<string, mixed>> $daftar */
/** @var bool $tampilAksi */
/** @var array<string, mixed> $pengguna */
/** @var list<array<string, mixed>> $penggunaSemua */
/** @var list<array<string, mixed>> $pencukurSemua */
/** @var list<array<string, mixed>> $layananSemua */
/** @var list<array<string, mixed>> $modelSemua */

$tampilAksi = $tampilAksi ?? false;
$modelSemua = $modelSemua ?? [];
?>
<?php if ($daftar === []) : ?>
  <div class="empty">Belum ada data pemesanan.</div>
<?php else : ?>
  <div class="card">
    <div class="table-wrap">
      <table>
        <tr>
          <th>Kode</th>
          <th>Pelanggan</th>
          <th>Pencukur</th>
          <th>Layanan</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
        <?php foreach ($daftar as $b) : ?>
          <?php
          $c             = cari_pengguna($penggunaSemua, $b['customerId']);
          $barber        = cari_pencukur($pencukurSemua, $b['barberId']);
          $boleh         = bisa_batalkan($b, $pengguna, $pencukurSemua);
          $modelBooking  = !empty($b['modelId']) ? cari_model($modelSemua, $b['modelId']) : null;
          $modelLain     = trim((string) ($b['modelLain'] ?? ''));
          $catatanBarber = trim((string) ($b['catatanBarber'] ?? ''));
          ?>
          <tr>
            <td>
              <b><?= esc($b['code']) ?></b><br>
              <small class="muted"><?= esc(tanggal_indo($b['date'])) ?> <?= esc(jam_tampil($b['time'])) ?></small>
            </td>
            <td>
              <?= $c !== null ? esc($c['name']) : '-' ?><br>
              <small class="muted"><?= $c !== null ? esc($c['phone'] ?? '') : '' ?></small>
            </td>
            <td><?= $barber !== null ? esc($barber['name']) : '-' ?></td>
            <td>
              <?= nama_layanan_booking($b, $layananSemua) ?><br>
              <small class="muted"><?= esc(harga_booking($b, $layananSemua)) ?></small>
              <?php if ($modelBooking !== null || $modelLain !== '' || $catatanBarber !== '') : ?>
                <div class="booking-mini-tags">
                  <?php if ($modelBooking !== null) : ?>
                    <span class="tag gray">✂ <?= esc((string) ($modelBooking['nama'] ?? '')) ?></span>
                  <?php elseif ($modelLain !== '') : ?>
                    <span class="tag orange">✂ Model Lain</span>
                  <?php endif; ?>
                  <?php if ($catatanBarber !== '') : ?>
                    <span class="tag">📝 Catatan</span>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </td>
            <td><?= tag_status($b['status']) ?></td>
            <td>
              <?php if ($tampilAksi) : ?>
                <?php if ($pengguna['role'] === 'customer' && $b['status'] === 'Diterima') : ?>
                  <?php if ($boleh) : ?>
                    <form class="inline-form" method="post" action="<?= site_url('booking/batal/' . $b['id']) ?>" data-confirm="Yakin ingin membatalkan pemesanan ini?">
                      <button class="btn red sm" type="submit">Batal</button>
                    </form>
                  <?php else : ?>
                    <span class="tag red">Batas batal habis (&lt;20 mnt)</span>
                  <?php endif; ?>
                <?php endif; ?>

                <?php if ($pengguna['role'] === 'barber') : ?>
                  <?php if ($b['status'] === 'Diterima') : ?>
                    <form class="inline-form" method="post" action="<?= site_url('booking/status/' . $b['id']) ?>" data-confirm="Ubah status booking menjadi Hadir?">
                      <input type="hidden" name="status" value="Hadir">
                      <button class="btn green sm" type="submit">Hadir</button>
                    </form>
                  <?php elseif ($b['status'] === 'Hadir') : ?>
                    <form class="inline-form" method="post" action="<?= site_url('booking/status/' . $b['id']) ?>" data-confirm="Mulai melayani booking ini?">
                      <input type="hidden" name="status" value="Sedang Dilayani">
                      <button class="btn sm" type="submit">Mulai Cukur</button>
                    </form>
                  <?php elseif ($b['status'] === 'Sedang Dilayani') : ?>
                    <form class="inline-form" method="post" action="<?= site_url('booking/status/' . $b['id']) ?>" data-confirm="Tandai booking ini selesai?">
                      <input type="hidden" name="status" value="Selesai">
                      <button class="btn green sm" type="submit">Selesai</button>
                    </form>
                  <?php endif; ?>

                  <?php if (in_array($b['status'], ['Diterima', 'Hadir'], true) && $boleh) : ?>
                    <form class="inline-form" method="post" action="<?= site_url('booking/batal/' . $b['id']) ?>" data-confirm="Yakin ingin membatalkan pemesanan ini?">
                      <button class="btn red sm" type="submit">Batal</button>
                    </form>
                  <?php endif; ?>
                <?php endif; ?>

                <?php if ($pengguna['role'] === 'admin') : ?>
                  <?php if (in_array($b['status'], ['Diterima', 'Hadir', 'Sedang Dilayani'], true)) : ?>
                    <a class="btn dark sm" href="<?= site_url('booking/koreksi/' . $b['id']) ?>">Ubah Status</a>
                  <?php endif; ?>
                  <?php if (in_array($b['status'], ['Diterima', 'Hadir'], true) && $boleh) : ?>
                    <form class="inline-form" method="post" action="<?= site_url('booking/batal/' . $b['id']) ?>" data-confirm="Yakin ingin membatalkan pemesanan ini?">
                      <button class="btn red sm" type="submit">Batal</button>
                    </form>
                  <?php endif; ?>
                <?php endif; ?>
              <?php endif; ?>

              <?php
              $warnaStatus = [
                  'Diterima'        => 'blue',
                  'Hadir'           => 'green',
                  'Sedang Dilayani' => 'orange',
                  'Selesai'         => 'green',
                  'Dibatalkan'      => 'red',
              ];
              $statusBooking = (string) ($b['status'] ?? '');
              $riwayatModal  = [];
              foreach ($b['history'] ?? [] as $h) {
                  $st = (string) ($h['status'] ?? '');
                  $riwayatModal[] = [
                      'statusLabel' => label_status($st),
                      'by'          => (string) ($h['by'] ?? '-'),
                      'time'        => !empty($h['time']) ? date('H.i.s', strtotime((string) $h['time'])) : '-',
                      'reason'      => (string) ($h['reason'] ?? ''),
                  ];
              }
              $dataDetail = json_encode([
                  'code'          => (string) ($b['code'] ?? ''),
                  'customerName'  => $c !== null ? (string) ($c['name'] ?? '-') : '-',
                  'customerPhone' => $c !== null ? (string) ($c['phone'] ?? '') : '',
                  'barberName'    => $barber !== null ? (string) ($barber['name'] ?? '-') : '-',
                  'modelId'       => $modelBooking !== null ? (string) ($modelBooking['id'] ?? '') : '',
                  'modelName'     => $modelBooking !== null ? (string) ($modelBooking['nama'] ?? '') : '',
                  'modelCategory' => $modelBooking !== null ? (string) ($modelBooking['kategori'] ?? '') : '',
                  'modelFotoUrl'  => $modelBooking !== null ? resolve_foto_url((string) ($modelBooking['foto'] ?? '')) : '',
                  'modelDesc'     => $modelBooking !== null ? (string) ($modelBooking['deskripsi'] ?? '') : '',
                  'modelLain'     => $modelLain,
                  'catatanBarber' => $catatanBarber,
                  'services'      => array_values(array_map(
                      static fn (array $s): string => (string) ($s['name'] ?? ''),
                      layanan_booking($b, $layananSemua)
                  )),
                  'total'       => (string) harga_booking($b, $layananSemua),
                  'timeLabel'   => tanggal_indo($b['date'] ?? null) . ', ' . jam_tampil((string) ($b['time'] ?? '')),
                  'statusLabel' => label_status($statusBooking),
                  'statusColor' => $warnaStatus[$statusBooking] ?? 'gray',
                  'history'     => $riwayatModal,
              ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
              ?>
              <button class="btn ghost sm" type="button" data-booking-detail="<?= esc($dataDetail ?: '{}') ?>">Detail</button>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
<?php endif; ?>
