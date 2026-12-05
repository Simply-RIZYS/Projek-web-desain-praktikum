<?php
/** @var int $langkah */
/** @var list<array<string, mixed>> $pencukurOnline */
/** @var list<array<string, mixed>> $layanan */
/** @var list<string> $kategori */
/** @var array<string, mixed>|null $barber */
/** @var int $barberId */
/** @var string $tanggal */
/** @var list<array{jam: string, tampil: string, penuh: bool, lewat: bool}> $slots */
/** @var string $pesanSlot */
/** @var list<string> $terpilih */
/** @var string $jamTerpilih */
/** @var string|null $galat */

$galat    = $galat ?? null;
$terpilih = $terpilih ?? [];

$dipilih = [];
foreach ($layanan as $item) {
    if (in_array((string) $item['id'], $terpilih, true)) {
        $dipilih[] = $item;
    }
}
?>
<section class="page" id="page-booking">
  <div class="wrap">
    <div class="section-head">
      <h2>Booking Online</h2>
      <span class="tag green">Konfirmasi Otomatis</span>
    </div>
    <div class="notice blue" style="margin-bottom: 16px">
      ℹ️ Jam booking adalah <b>estimasi waktu mulai</b>. Jika pencukur sedang melayani pelanggan walk-in, Anda
      mungkin menunggu sebentar. Pembayaran dilakukan <b>di tempat</b>.
    </div>

    <?php if ($galat) : ?>
      <div class="notice red" role="alert" style="margin-bottom:16px;font-weight:600"><?= esc($galat) ?></div>
    <?php endif; ?>

    <?php if ($pencukurOnline === []) : ?>
      <div class="empty">Belum ada pencukur yang online saat ini.</div>
    <?php else : ?>
      <div class="grid g2">
        <div class="card">
          <form method="get" action="<?= site_url('booking') ?>">
            <div class="field">
              <label for="bookBarber">1. Pilih Pencukur</label>
              <select id="bookBarber" name="barber" required>
                <option value="">— Pilih pencukur online —</option>
                <?php foreach ($pencukurOnline as $p) : ?>
                  <option value="<?= (int) $p['id'] ?>" <?= (int) $p['id'] === $barberId ? 'selected' : '' ?>>
                    <?= esc($p['name']) ?> — Online
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="field">
              <label for="bookDate">2. Pilih Tanggal</label>
              <input id="bookDate" name="tanggal" type="date" min="<?= date('Y-m-d') ?>" value="<?= esc($tanggal) ?>" required>
            </div>
            <button class="btn" type="submit" style="width:100%;justify-content:center">Tampilkan Jadwal</button>
          </form>

          <?php if ($pesanSlot !== '') : ?>
            <div class="notice red" style="margin-top:14px"><?= esc($pesanSlot) ?></div>
          <?php endif; ?>

          <?php if ($langkah === 2 && $barber !== null) : ?>
            <hr style="border:0;border-top:1px solid var(--line);margin:18px 0">
            <form method="post" action="<?= site_url('booking/simpan') ?>">
              <input type="hidden" name="barber" value="<?= (int) $barber['id'] ?>">
              <input type="hidden" name="tanggal" value="<?= esc($tanggal) ?>">

              <div class="field">
                <label>3. Pilih Layanan (maksimal 3)</label>
                <div id="bookService" class="svc-list">
                  <?php foreach ($kategori as $cat) : ?>
                    <?php
                    $items = array_values(array_filter(
                        $layanan,
                        static fn (array $s): bool => !empty($s['active']) && ($s['category'] ?? '') === $cat
                    ));
                    if ($items === []) {
                        continue;
                    }
                    ?>
                    <div class="svc-group">
                      <div class="svc-cat"><?= esc($cat) ?></div>
                      <?php foreach ($items as $s) : ?>
                        <?php $dicentang = in_array((string) $s['id'], $terpilih, true); ?>
                        <label class="svc-item <?= $dicentang ? 'sel' : '' ?>" title="<?= esc($s['desc']) ?>">
                          <input type="checkbox" name="layanan[]" value="<?= esc($s['id']) ?>" <?= $dicentang ? 'checked' : '' ?>>
                          <span class="svc-name"><?= esc($s['name']) ?></span>
                          <span class="svc-price"><?= esc(harga_layanan($s)) ?></span>
                        </label>
                      <?php endforeach; ?>
                    </div>
                  <?php endforeach; ?>
                </div>
                <div class="svc-info">
                  Pilih maksimal 3 layanan. Paket tidak bisa digabung dengan Cukur &amp; Perawatan. Hanya satu
                  pewarnaan (Basic Color, Highlight, atau Warna Full). Smoothing tidak bisa digabung dengan Cukur
                  Saja / Perming. Keramas + Styling tidak bisa digabung dengan Keramas.
                </div>
              </div>

              <div class="field">
                <label>4. Pilih Jam (slot kosong saja yang aktif)</label>
                <div class="slots" id="slotBox">
                  <?php if ($slots === []) : ?>
                    <span class="muted small">Tidak ada slot.</span>
                  <?php else : ?>
                    <?php foreach ($slots as $slot) : ?>
                      <?php
                      $nonaktif = $slot['penuh'] || $slot['lewat'];
                      $cek      = $slot['jam'] === $jamTerpilih;
                      ?>
                      <label class="slot <?= $cek ? 'sel' : '' ?> <?= $nonaktif ? 'disabled' : '' ?>">
                        <input type="radio" name="jam" value="<?= esc($slot['jam']) ?>" <?= $cek ? 'checked' : '' ?> <?= $nonaktif ? 'disabled' : '' ?>>
                        <?= esc($slot['tampil']) ?><?= $slot['penuh'] ? ' • Penuh' : ($slot['lewat'] ? ' • Lewat' : '') ?>
                      </label>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
              </div>

              <button class="btn" type="submit" style="width: 100%; justify-content: center; margin-top: 8px">
                Konfirmasi Booking
              </button>
              <p class="small muted">
                Saat tombol ditekan, sistem memvalidasi ulang ketersediaan slot. Jika masih kosong, booking langsung
                tersimpan dengan status <b>Diterima</b>.
              </p>
            </form>
          <?php endif; ?>
        </div>

        <div class="card">
          <h3>Ringkasan Booking</h3>

          <?php if ($langkah === 2 && $barber !== null) : ?>
            <table>
              <tr><td class="muted">Pencukur</td><td><b><?= esc($barber['name']) ?></b></td></tr>
              <tr>
                <td class="muted">Layanan</td>
                <td>
                  <?php if ($dipilih === []) : ?>
                    <span class="muted small">Belum ada layanan dipilih.</span>
                  <?php else : ?>
                    <b>
                      <?php foreach ($dipilih as $i => $s) : ?>
                        <?= $i > 0 ? '<br>' : '' ?><?= esc($s['name']) ?> — <?= esc(harga_layanan($s)) ?>
                      <?php endforeach; ?>
                    </b>
                  <?php endif; ?>
                </td>
              </tr>
              <tr><td class="muted">Tanggal</td><td><b><?= esc(tanggal_indo($tanggal)) ?></b></td></tr>
              <tr>
                <td class="muted">Waktu</td>
                <td><b><?= $jamTerpilih !== '' ? esc(jam_tampil($jamTerpilih)) . ' (30 menit)' : '<span class="muted small">Belum dipilih</span>' ?></b></td>
              </tr>
              <tr>
                <td class="muted">Total</td>
                <td><b><?= esc(total_layanan($dipilih)) ?></b> (Bayar di tempat)</td>
              </tr>
              <tr><td class="muted">Status</td><td><?= tag_status('Diterima') ?> (Otomatis)</td></tr>
            </table>
          <?php else : ?>
            <p class="muted">Belum lengkap — pilih pencukur dan tanggal, lalu tekan <b>Tampilkan Jadwal</b>.</p>
          <?php endif; ?>

          <div class="booking-rules">
            <h4>Aturan Booking</h4>
            <ol>
              <li>Booking hanya dapat dilakukan setelah <b>login</b> sebagai pelanggan.</li>
              <li>Satu slot jam hanya untuk <b>satu pelanggan</b> pada pencukur yang sama.</li>
              <li>Slot yang bertanda <b>Penuh</b> atau <b>Lewat</b> tidak dapat dipilih.</li>
              <li>Datang maksimal <b>10 menit</b> sebelum jadwal agar tidak tertinggal antrean.</li>
              <li>Pembatalan mandiri paling lambat <b>20 menit</b> sebelum jam booking.</li>
              <li>Jam booking adalah <b>estimasi waktu mulai</b>, karena pencukur juga melayani walk-in.</li>
              <li>Pembayaran dilakukan <b>di tempat</b> setelah layanan selesai.</li>
            </ol>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
