<?php
/** @var int $jumlahNotif */
$jumlahNotif = (int) ($jumlahNotif ?? 0);
?>
<a class="bell" href="<?= site_url('notifikasi') ?>" title="Notifikasi" aria-label="Notifikasi">
  <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"></path>
    <path d="M13.7 21a2 2 0 0 1-3.4 0"></path>
  </svg>
  <?php if ($jumlahNotif > 0) : ?>
    <span class="badge-dot"><?= $jumlahNotif ?></span>
  <?php endif; ?>
</a>
