<?php
/** @var array<string, mixed> $booking */
/** @var array<string, mixed>|null $pelanggan */
/** @var array<string, mixed>|null $barber */
/** @var list<string> $status */
/** @var string|null $galat */
$galat = $galat ?? null;
?>
<section class="page" id="page-booking-koreksi">
  <div class="wrap">
    <div class="section-head">
      <h2>Koreksi Status <?= esc($booking['code']) ?></h2>
      <a class="btn ghost sm" href="<?= site_url('booking/detail/' . $booking['id']) ?>">← Kembali ke Detail</a>
    </div>

    <div class="grid g2">
      <div class="card form-card" style="margin:0;max-width:none">
        <h3>Form Koreksi</h3>

        <?php if ($galat) : ?>
          <div class="notice red" role="alert" style="margin:10px 0;font-weight:600"><?= esc($galat) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= site_url('booking/koreksi/' . $booking['id']) ?>" data-confirm="Simpan perubahan status booking ini?">
          <div class="field">
            <label for="statusBaru">Status Baru</label>
            <select id="statusBaru" name="status" required>
              <option value="">— Pilih status —</option>
              <?php foreach ($status as $s) : ?>
                <option value="<?= esc($s) ?>"><?= esc(label_status($s)) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field">
            <label for="alasan">Alasan Koreksi (wajib)</label>
            <textarea id="alasan" name="alasan" rows="3" placeholder="Contoh: pelanggan datang terlambat, slot disesuaikan." required></textarea>
          </div>
          <div style="display:flex;gap:8px;flex-wrap:wrap">
            <button class="btn" type="submit">Simpan Koreksi</button>
            <a class="btn ghost" href="<?= site_url('booking/detail/' . $booking['id']) ?>">Batal</a>
          </div>
        </form>
      </div>

      <div class="card">
        <h3>Ringkasan Pemesanan</h3>
        <table>
          <tr><td class="muted">Pelanggan</td><td><b><?= $pelanggan !== null ? esc($pelanggan['name']) : '-' ?></b></td></tr>
          <tr><td class="muted">Pencukur</td><td><?= $barber !== null ? esc($barber['name']) : '-' ?></td></tr>
          <tr><td class="muted">Waktu</td><td><?= esc(tanggal_indo($booking['date'])) ?>, <?= esc(jam_tampil($booking['time'])) ?></td></tr>
          <tr><td class="muted">Status Saat Ini</td><td><?= tag_status($booking['status']) ?></td></tr>
        </table>
      </div>
    </div>
  </div>
</section>
