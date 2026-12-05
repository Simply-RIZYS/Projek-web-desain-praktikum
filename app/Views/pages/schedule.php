<?php
/** @var list<array<string, mixed>> $pencukur */
?>
<section class="page" id="page-schedule">
  <div class="wrap">
    <div class="section-head">
      <h2>Jadwal Operasional</h2>
    </div>
    <div class="grid g2" id="scheduleTables">
      <?php foreach ($pencukur as $b) : ?>
        <div class="card">
          <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:6px">
            <h3><?= esc($b['emoji'] ?? '') ?> <?= esc($b['name']) ?></h3>
            <span class="tag <?= !empty($b['online']) ? 'green' : 'red' ?>"><?= !empty($b['online']) ? 'Online' : 'Offline' ?></span>
          </div>
          <p class="muted small" style="margin-bottom:12px"><?= esc($b['desc'] ?? '') ?></p>
          <?php foreach (hari_indo() as $hari) : ?>
            <?php $jadwal = $b['schedule'][$hari] ?? null; ?>
            <div style="display:flex;justify-content:space-between" class="small">
              <span><?= esc($hari) ?></span>
              <b><?php if ($jadwal) : ?><?= sprintf('%02d.00–%02d.00', (int) $jadwal[0], (int) $jadwal[1]) ?><?php else : ?><span class="tag red">Libur</span><?php endif; ?></b>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="notice" style="margin-top: 16px">
      <b>Online</b> berarti pencukur menerima booking, <b>Offline</b> berarti pencukur sedang tidak menerima
      booking. Tidak ada jam istirahat khusus. Jadwal Ari dan Nawawi dikelola terpisah — slot penuh pada Ari tidak
      memengaruhi ketersediaan Nawawi, dan sebaliknya.
    </div>
  </div>
</section>
