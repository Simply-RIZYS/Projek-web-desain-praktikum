<?php
/** @var array<string, mixed> $booking */
/** @var array<string, mixed>|null $pelanggan */
/** @var array<string, mixed>|null $barber */
/** @var list<array<string, mixed>> $layananBooking */
/** @var list<array<string, mixed>> $layananSemua */
/** @var list<array<string, mixed>> $pencukurSemua */
/** @var bool $bisaBatal */
/** @var array<string, mixed> $pengguna */
?>
<section class="page" id="page-booking-detail">
  <div class="wrap">
    <div class="section-head">
      <h2>Detail Pemesanan <?= esc($booking['code']) ?></h2>
      <a class="btn ghost sm" href="<?= site_url('dashboard') ?>">← Kembali</a>
    </div>

    <div class="grid g2">
      <div class="card">
        <table>
          <tr><td class="muted">Pelanggan</td><td><b><?= $pelanggan !== null ? esc($pelanggan['name']) : '-' ?></b> (<?= $pelanggan !== null ? esc($pelanggan['phone'] ?? '-') : '-' ?>)</td></tr>
          <tr><td class="muted">Pencukur</td><td><?= $barber !== null ? esc($barber['name']) : '-' ?></td></tr>
          <tr>
            <td class="muted">Layanan</td>
            <td>
              <b>
                <?php foreach ($layananBooking as $i => $s) : ?>
                  <?= $i > 0 ? '<br>' : '' ?><?= esc($s['name']) ?> — <?= esc(harga_layanan($s)) ?>
                <?php endforeach; ?>
              </b>
            </td>
          </tr>
          <tr><td class="muted">Total</td><td><?= esc(harga_booking($booking, $layananSemua)) ?></td></tr>
          <tr><td class="muted">Waktu</td><td><?= esc(tanggal_indo($booking['date'])) ?>, <?= esc(jam_tampil($booking['time'])) ?></td></tr>
          <tr><td class="muted">Status</td><td><?= tag_status($booking['status']) ?></td></tr>
        </table>

        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:16px">
          <?php if ($bisaBatal) : ?>
            <form class="inline-form" method="post" action="<?= site_url('booking/batal/' . $booking['id']) ?>" data-confirm="Yakin ingin membatalkan pemesanan ini?">
              <button class="btn red" type="submit">Batalkan Pemesanan</button>
            </form>
          <?php endif; ?>

          <?php if ($pengguna['role'] === 'barber') : ?>
            <?php if ($booking['status'] === 'Diterima') : ?>
              <form class="inline-form" method="post" action="<?= site_url('booking/status/' . $booking['id']) ?>" data-confirm="Ubah status booking menjadi Hadir?">
                <input type="hidden" name="status" value="Hadir">
                <button class="btn green" type="submit">Tandai Hadir</button>
              </form>
            <?php elseif ($booking['status'] === 'Hadir') : ?>
              <form class="inline-form" method="post" action="<?= site_url('booking/status/' . $booking['id']) ?>" data-confirm="Mulai melayani booking ini?">
                <input type="hidden" name="status" value="Sedang Dilayani">
                <button class="btn" type="submit">Mulai Cukur</button>
              </form>
            <?php elseif ($booking['status'] === 'Sedang Dilayani') : ?>
              <form class="inline-form" method="post" action="<?= site_url('booking/status/' . $booking['id']) ?>" data-confirm="Tandai booking ini selesai?">
                <input type="hidden" name="status" value="Selesai">
                <button class="btn green" type="submit">Selesai</button>
              </form>
            <?php endif; ?>
          <?php endif; ?>

          <?php if ($pengguna['role'] === 'admin') : ?>
            <a class="btn dark" href="<?= site_url('booking/koreksi/' . $booking['id']) ?>">Ubah Status</a>
          <?php endif; ?>
        </div>
      </div>

      <div class="card">
        <h3 style="margin-bottom:10px">Riwayat Status</h3>
        <div class="timeline">
          <?php foreach ($booking['history'] ?? [] as $h) : ?>
            <div>
              <b><?= esc(label_status($h['status'] ?? '')) ?></b> — oleh <?= esc($h['by'] ?? '-') ?><br>
              <small class="muted">
                <?= esc(date('H:i', strtotime((string) ($h['time'] ?? 'now')))) ?>
                <?= !empty($h['reason']) ? '(' . esc($h['reason']) . ')' : '' ?>
              </small>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
