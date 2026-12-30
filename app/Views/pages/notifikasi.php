<?php
/** @var list<array<string, mixed>> $daftar */
/** @var int $belumDibaca */
?>
<section class="page" id="page-notifikasi">
  <div class="wrap">
    <div class="section-head">
      <h2>Notifikasi</h2>
      <form method="post" action="<?= site_url('notifikasi/baca') ?>">
        <button class="btn ghost sm" type="submit">Tandai semua dibaca</button>
      </form>
    </div>

    <?php if ($daftar === []) : ?>
      <div class="empty">Belum ada notifikasi baru.</div>
    <?php else : ?>
      <div class="notif-list">
        <?php foreach ($daftar as $n) : ?>
          <?php $belum = empty($n['read']); ?>
          <div class="card notif-item<?= $belum ? ' belum-dibaca' : '' ?>">
            <b><?= $belum ? '🔔 Notifikasi' : 'Notifikasi' ?></b>
            <p style="margin:6px 0 4px"><?= esc($n['text'] ?? '') ?></p>
            <small class="muted"><?= esc(date('H.i.s', strtotime((string) ($n['time'] ?? 'now')))) ?></small>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
