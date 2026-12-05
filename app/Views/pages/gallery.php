<?php
/** @var list<string> $foto */
?>
<section class="page" id="page-gallery">
  <div class="wrap">
    <div class="section-head">
      <h2>Hasil Cukur</h2>
    </div>
    <div class="photo-grid" id="galleryGrid">
      <?php foreach ($foto as $berkas) : ?>
        <?= kartu_foto($berkas) ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
