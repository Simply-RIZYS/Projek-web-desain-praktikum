<?php
/** @var list<string> $kategori */
/** @var list<array<string, mixed>> $layanan */
?>
<section class="page" id="page-services">
  <div class="wrap">
    <div class="section-head">
      <h2>Layanan &amp; Harga</h2>
      <span class="tag">ALS Brother's Barbershop • ESTD 2019</span>
    </div>
    <div id="serviceList">
      <?php foreach ($kategori as $cat) : ?>
        <?php
        $items = array_values(array_filter(
            $layanan,
            static fn (array $s): bool => ($s['category'] ?? '') === $cat
        ));
        if ($items === []) {
            continue;
        }
        ?>
        <div class="section-head" style="margin-top:22px">
          <h2 style="font-size:26px"><?= esc($cat) ?></h2>
        </div>
        <div class="grid g3">
          <?php foreach ($items as $s) : ?>
            <div class="card <?= !empty($s['active']) ? '' : 'opacity-50' ?>">
              <span class="tag"><?= esc($s['category']) ?></span>
              <h3 style="margin-top:8px"><?= esc($s['name']) ?></h3>
              <p class="muted small"><?= esc($s['desc']) ?></p>
              <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px">
                <span class="price"><?= esc(harga_layanan($s)) ?></span><span class="muted small">30 mnt</span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="notice" style="margin-top: 16px">
      Semua layanan berdurasi <b>30 menit</b> per booking dan dibayar <b>di tempat</b>. Layanan bertanda tidak
      aktif tidak dapat dipilih saat booking.
    </div>
  </div>
</section>
