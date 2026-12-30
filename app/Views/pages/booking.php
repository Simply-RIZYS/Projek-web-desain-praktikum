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
/** @var list<array<string, mixed>> $models */
/** @var string $modelId */
/** @var array<string, mixed>|null $modelTerpilih */
/** @var string $modeModel */
/** @var string $modelLain */
/** @var string $catatanBarber */
/** @var string|null $galat */

$galat         = $galat ?? null;
$terpilih      = $terpilih ?? [];
$models        = $models ?? [];
$modelId       = $modelId ?? '';
$modelTerpilih = $modelTerpilih ?? null;
$modeModel     = ($modeModel ?? 'gallery') === 'lain' ? 'lain' : 'gallery';
$modelLain     = $modelLain ?? '';
$catatanBarber = $catatanBarber ?? '';

$dipilih = [];
foreach ($layanan as $item) {
    if (in_array((string) $item['id'], $terpilih, true)) {
        $dipilih[] = $item;
    }
}

$modelGrup = [
    'Laki-laki' => [],
    'Perempuan' => [],
];
foreach ($models as $m) {
    $kat = ($m['kategori'] ?? '') === 'Perempuan' ? 'Perempuan' : 'Laki-laki';
    $modelGrup[$kat][] = $m;
}
?>
<section class="page" id="page-booking">
  <div class="wrap">
    <div class="notice blue" style="margin-bottom: 16px">
      ℹ️ Jam booking adalah <b>estimasi waktu mulai</b>. Jika pencukur sedang melayani pelanggan walk-in, Anda
      mungkin menunggu sebentar. Pembayaran dilakukan <b>di tempat</b>.
    </div>

    <?php if ($galat) : ?>
      <div hidden data-flash-alert><?= esc($galat) ?></div>
    <?php endif; ?>

    <?php if ($pencukurOnline === []) : ?>
      <div class="empty">Belum ada pencukur yang online saat ini.</div>
    <?php else : ?>
      <div class="grid g2">
        <div class="card">
          <form id="formBooking" method="post" action="<?= site_url('booking/simpan') ?>" data-booking-url="<?= esc(site_url('booking')) ?>">
            <div class="field">
              <label>1. Pilih Pencukur</label>
              <div class="barber-picks" id="barberPicks">
                <?php foreach ($pencukurOnline as $p) : ?>
                  <?php $aktifBarber = (int) $p['id'] === $barberId; ?>
                  <label class="barber-pick <?= $aktifBarber ? 'sel' : '' ?>">
                    <input type="radio" name="barber" value="<?= (int) $p['id'] ?>" data-barber-name="<?= esc($p['name']) ?>" <?= $aktifBarber ? 'checked' : '' ?> required>
                    <strong><?= esc($p['name']) ?></strong>
                    <span>Online — menerima booking</span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="field">
              <div class="field-head-row">
                <label style="margin:0">2. Pilih Model Cukuran (Opsional)</label>
                <a class="small model-catalog-link" href="<?= site_url('gallery') ?>">Buka Katalog Foto →</a>
              </div>

              <div class="selected-model-card<?= $modelTerpilih === null ? ' is-hidden' : '' ?>" id="selectedModelCard" data-gallery-url="<?= esc(site_url('gallery'), 'attr') ?>">
                <img class="selected-model-thumb" id="selectedModelThumb" src="<?= $modelTerpilih !== null ? esc(resolve_foto_url((string) ($modelTerpilih['foto'] ?? '')), 'attr') : '' ?>" alt="<?= $modelTerpilih !== null ? esc((string) ($modelTerpilih['nama'] ?? ''), 'attr') : '' ?>">
                <div class="selected-model-meta">
                  <span class="tag" id="selectedModelCat" style="width:fit-content"><?= $modelTerpilih !== null ? esc((string) ($modelTerpilih['kategori'] ?? '')) : '' ?></span>
                  <strong id="selectedModelName"><?= $modelTerpilih !== null ? esc((string) ($modelTerpilih['nama'] ?? '')) : '' ?></strong>
                </div>
                <div class="selected-model-actions">
                  <button type="button" class="btn dark sm" id="btnPreviewModel">👁️ Lihat Preview</button>
                  <button type="button" class="btn ghost sm" id="btnClearModel">Ganti / Hapus</button>
                </div>
              </div>

              <div class="notice<?= ($modelTerpilih !== null || $modeModel === 'lain') ? ' is-hidden' : '' ?>" id="emptyModelNotice" style="margin-bottom:10px">
                <p style="margin:0 0 8px">Belum memilih model cukuran. Anda dapat memilih model dari Gallery atau berkonsultasi langsung dengan barber.</p>
                <a class="btn ghost sm" href="<?= site_url('gallery') ?>">Lihat Gallery →</a>
              </div>

              <div class="model-radio-box" id="modelRadioBox">
                <?php foreach ($modelGrup as $kat => $daftarModel) : ?>
                  <?php if ($daftarModel === []) {
                      continue;
                  } ?>
                  <div class="model-group">
                    <div class="svc-cat"><?= esc($kat) ?></div>
                    <?php foreach ($daftarModel as $m) : ?>
                      <?php $cekModel = (string) $m['id'] === $modelId && $modeModel === 'gallery'; ?>
                      <label class="model-radio-item<?= $cekModel ? ' sel' : '' ?>">
                        <input type="radio" name="model_id"
                          value="<?= esc((string) $m['id'], 'attr') ?>"
                          data-model-nama="<?= esc((string) ($m['nama'] ?? ''), 'attr') ?>"
                          data-model-kategori="<?= esc((string) ($m['kategori'] ?? ''), 'attr') ?>"
                          data-model-foto="<?= esc(resolve_foto_url((string) ($m['foto'] ?? '')), 'attr') ?>"
                          data-model-desc="<?= esc((string) ($m['deskripsi'] ?? ''), 'attr') ?>"
                          <?= $cekModel ? 'checked' : '' ?>>
                        <span class="model-radio-name"><?= esc((string) ($m['nama'] ?? '')) ?></span>
                        <span class="muted small"><?= esc((string) $m['id']) ?></span>
                      </label>
                    <?php endforeach; ?>
                  </div>
                <?php endforeach; ?>
              </div>

              <div class="model-alt-box">
                <div class="model-alt-title">TIDAK MENEMUKAN MODEL YANG SESUAI?</div>
                <div class="model-mode-radios">
                  <label class="model-mode-option">
                    <input type="radio" name="mode_model" value="gallery" <?= $modeModel === 'gallery' ? 'checked' : '' ?>>
                    <span>Gunakan model dari Gallery</span>
                  </label>
                  <label class="model-mode-option">
                    <input type="radio" name="mode_model" value="lain" <?= $modeModel === 'lain' ? 'checked' : '' ?>>
                    <span>Ingin model lain di luar Gallery</span>
                  </label>
                </div>

                <div class="field<?= $modeModel === 'lain' ? '' : ' is-hidden' ?>" id="wrapModelLain" style="margin-top:10px">
                  <label for="modelLainInput">Model lain yang diinginkan:</label>
                  <textarea id="modelLainInput" name="model_lain" rows="2" placeholder="Contoh: Saya ingin model Low Taper Fade dengan bagian atas tetap panjang, atau jelaskan model rambut yang Anda inginkan..."><?= esc($modelLain) ?></textarea>
                </div>

                <div class="field" style="margin-top:10px;margin-bottom:0">
                  <label for="catatanBarberInput">Catatan khusus untuk Barber:</label>
                  <textarea id="catatanBarberInput" name="catatan_barber" rows="3" placeholder="Berikan keterangan tambahan kepada barber, seperti panjang rambut yang diinginkan, bagian samping, bagian belakang, bagian atas, tingkat ketipisan, atau detail lainnya..."><?= esc($catatanBarber) ?></textarea>
                </div>
              </div>
            </div>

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
                        <input type="checkbox" name="layanan[]" value="<?= esc($s['id']) ?>"
                          data-category="<?= esc($s['category'] ?? '') ?>"
                          data-name="<?= esc($s['name']) ?>"
                          data-price="<?= (int) ($s['price'] ?? 0) ?>"
                          data-price-label="<?= esc(harga_layanan($s)) ?>"
                          data-mulai="<?= str_starts_with((string) ($s['priceLabel'] ?? ''), 'Mulai') ? '1' : '0' ?>"
                          <?= $dicentang ? 'checked' : '' ?>>
                        <span class="svc-name"><?= esc($s['name']) ?></span>
                        <span class="svc-price"><?= esc(harga_layanan($s)) ?></span>
                        <span class="svc-reason" aria-live="polite"></span>
                      </label>
                    <?php endforeach; ?>
                  </div>
                <?php endforeach; ?>
              </div>
              <div class="svc-info">
                Pilih maksimal 3 layanan. Maksimal satu paket; paket tidak bisa digabung dengan Cukur &amp;
                Perawatan. Dari kategori Warna &amp; Styling Rambut, hanya satu layanan yang dapat dipilih.
                Perming dan Smoothing sudah termasuk cukur gratis. Keramas + Styling tidak bisa digabung dengan Keramas.
              </div>
            </div>

            <div class="field">
              <label for="bookDate">4. Pilih Tanggal</label>
              <input id="bookDate" name="tanggal" type="date" min="<?= date('Y-m-d') ?>" value="<?= esc($tanggal) ?>" required>
            </div>

            <div class="field" style="margin-bottom:0">
              <label>5. Pilih Jam (slot kosong saja yang aktif)</label>
              <?php if ($pesanSlot !== '') : ?>
                <div class="notice red" style="margin-top:8px"><?= esc($pesanSlot) ?></div>
              <?php else : ?>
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
                        <input type="radio" name="jam" value="<?= esc($slot['jam']) ?>" data-jam-tampil="<?= esc($slot['tampil']) ?>" <?= $cek ? 'checked' : '' ?> <?= $nonaktif ? 'disabled' : '' ?>>
                        <?= esc($slot['tampil']) ?><?= $slot['penuh'] ? ' • Penuh' : ($slot['lewat'] ? ' • Lewat' : '') ?>
                      </label>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            </div>
          </form>
        </div>

        <div class="card">
          <h3>Ringkasan Booking</h3>

          <?php $lengkap = $barber !== null && $dipilih !== [] && $tanggal !== '' && $jamTerpilih !== ''; ?>
          <div id="bookingSummary" style="margin-top:8px">
            <?php if ($lengkap) : ?>
              <table>
                <tr><td class="muted">Pencukur</td><td><b><?= esc($barber['name']) ?></b></td></tr>
                <tr>
                  <td class="muted">Model Cukuran</td>
                  <td>
                    <?php if ($modelTerpilih !== null) : ?>
                      <div class="summary-model-row">
                        <img src="<?= esc(resolve_foto_url((string) ($modelTerpilih['foto'] ?? '')), 'attr') ?>" alt="<?= esc((string) ($modelTerpilih['nama'] ?? ''), 'attr') ?>">
                        <div>
                          <b><?= esc((string) ($modelTerpilih['nama'] ?? '')) ?></b><br>
                          <small class="muted"><?= esc((string) ($modelTerpilih['kategori'] ?? '')) ?></small>
                        </div>
                      </div>
                    <?php else : ?>
                      <span class="muted">Tidak memilih model Gallery</span>
                    <?php endif; ?>
                  </td>
                </tr>
                <?php if ($modelLain !== '') : ?>
                  <tr><td class="muted">Model Lain</td><td><b><?= esc($modelLain) ?></b></td></tr>
                <?php endif; ?>
                <tr>
                  <td class="muted">Layanan</td>
                  <td>
                    <b>
                      <?php foreach ($dipilih as $i => $s) : ?>
                        <?= $i > 0 ? '<br>' : '' ?><?= esc($s['name']) ?> — <?= esc(harga_layanan($s)) ?>
                      <?php endforeach; ?>
                    </b>
                  </td>
                </tr>
                <tr><td class="muted">Tanggal</td><td><b><?= esc(tanggal_indo($tanggal)) ?></b></td></tr>
                <tr><td class="muted">Waktu</td><td><b><?= esc(jam_tampil($jamTerpilih)) ?> (30 menit)</b></td></tr>
                <tr><td class="muted">Total</td><td><b><?= esc(total_layanan($dipilih)) ?></b> (Bayar di tempat)</td></tr>
                <?php if ($catatanBarber !== '') : ?>
                  <tr><td class="muted">Catatan Barber</td><td><?= esc($catatanBarber) ?></td></tr>
                <?php endif; ?>
                <tr><td class="muted">Status</td><td><?= tag_status('Diterima') ?> (Otomatis)</td></tr>
              </table>
            <?php else : ?>
              <p class="muted">Belum lengkap — silakan tentukan pencukur, layanan, tanggal, dan jam.</p>
            <?php endif; ?>
          </div>

          <button class="btn" id="btnConfirmBooking" type="submit" form="formBooking" style="width: 100%; justify-content: center; margin-top: 12px" <?= $lengkap ? '' : 'disabled' ?>>
            Konfirmasi Booking
          </button>
          <p class="small muted" style="margin-top: 8px">
            Saat tombol ditekan, sistem memvalidasi ulang ketersediaan slot. Jika masih kosong, booking langsung
            tersimpan dengan status <b>Diterima</b>.
          </p>

          <div class="booking-rules">
            <h4>Aturan Booking</h4>
            <ol>
              <li>Booking hanya dapat dilakukan setelah <b>login</b> sebagai pelanggan.</li>
              <li>Satu slot jam hanya untuk <b>satu pelanggan</b> pada pencukur yang sama.</li>
              <li>Slot yang bertanda <b>Penuh</b> atau <b>Lewat</b> tidak dapat dipilih.</li>
              <li>Pilih maksimal <b>3 layanan</b> dan hanya <b>1 paket</b>; paket tidak dapat digabung dengan Cukur &amp; Perawatan.</li>
              <li>Dari kategori <b>Warna &amp; Styling Rambut</b>, hanya satu layanan yang dapat dipilih.</li>
              <li>Perming dan Smoothing sudah termasuk <b>cukur gratis</b>.</li>
              <li>Pilih <b>Keramas</b> atau <b>Keramas + Styling Produk</b>, bukan keduanya.</li>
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
<div class="modal" id="modalPreviewModel" role="dialog" aria-modal="true" aria-labelledby="pmJudul">
  <div class="modal-box modal-lg">
    <div class="modal-head">
      <h3 id="pmJudul">Preview Model Cukuran</h3>
      <button class="modal-close" type="button" id="pmTutup" aria-label="Tutup">&times;</button>
    </div>
    <div class="pm-stage">
      <img id="pmFoto" src="" alt="">
    </div>
    <div style="margin-top:12px">
      <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:6px">
        <span class="tag" id="pmKategori" style="width:fit-content"></span>
        <span class="small muted" id="pmKode"></span>
      </div>
      <h3 class="bebas" id="pmNama" style="font-size:28px;margin-bottom:6px"></h3>
      <p class="muted small" id="pmDeskripsi"></p>
      <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:14px">
        <a class="btn sm" id="pmGalleryLink" href="<?= site_url('gallery') ?>">Buka Detail di Gallery →</a>
        <button class="btn ghost sm" type="button" id="pmTutupBtn">Tutup</button>
      </div>
    </div>
  </div>
</div>
<script src="<?= base_url('assets/js/booking-services.js?v=2') ?>" defer></script>
