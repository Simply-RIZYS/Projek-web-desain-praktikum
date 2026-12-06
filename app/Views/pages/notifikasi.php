<?php
/** @var list<array<string, mixed>> $daftar */
/** @var int $belumDibaca */
?>
<section class="page" id="page-notifikasi">
  <div class="wrap">
    <div class="section-head">
      <h2>Notifikasi</h2>
      <?php if ($belumDibaca > 0) : ?>
        <form method="post" action="<?= site_url('notifikasi/baca') ?>">
          <button class="btn sm" type="submit">Tandai semua dibaca</button>
        </form>
      <?php endif; ?>
    </div>

    <?php if ($daftar === []) : ?>
      <div class="empty">Belum ada notifikasi.</div>
    <?php else : ?>
      <div class="notif-list">
        <?php foreach ($daftar as $n) : ?>
          <div class="card notif-item<?= empty($n['read']) ? ' belum-dibaca' : '' ?>">
            <div class="notif-head">
              <b><?= empty($n['read']) ? '🔔 Notifikasi baru' : 'Notifikasi' ?></b>
              <small class="muted"><?= esc(waktu_indo($n['time'] ?? '')) ?></small>
            </div>
            <p style="margin:6px 0 0"><?= esc($n['text'] ?? '') ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
