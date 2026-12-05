<?php
/** @var list<array<string, mixed>> $daftar */
/** @var bool $tampilAksi */
/** @var array<string, mixed> $pengguna */
/** @var list<array<string, mixed>> $penggunaSemua */
/** @var list<array<string, mixed>> $pencukurSemua */
/** @var list<array<string, mixed>> $layananSemua */

$tampilAksi = $tampilAksi ?? false;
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
          $c      = cari_pengguna($penggunaSemua, $b['customerId']);
          $barber = cari_pencukur($pencukurSemua, $b['barberId']);
          $boleh  = bisa_batalkan($b, $pengguna, $pencukurSemua);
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

              <a class="btn ghost sm" href="<?= site_url('booking/detail/' . $b['id']) ?>">Detail</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
  </div>
<?php endif; ?>
