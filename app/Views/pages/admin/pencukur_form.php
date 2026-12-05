<?php
/** @var array<string, mixed>|null $barber */
/** @var array<string, array{0:int,1:int}|null> $jadwal */
/** @var string|null $galat */
$galat = $galat ?? null;
$edit  = $barber !== null && !empty($barber['id']);
$id    = $edit ? (string) $barber['id'] : '';
$online = $barber === null ? true : !empty($barber['online']);
?>
<section class="page" id="page-admin-pencukur">
  <div class="wrap">
    <div class="section-head">
      <h2><?= $edit ? 'Edit' : 'Tambah' ?> Pencukur</h2>
      <a class="btn ghost sm" href="<?= site_url('dashboard') . '?tab=pencukur' ?>">← Kembali</a>
    </div>

    <div class="card" style="max-width:720px;margin:0 auto">
      <?php if ($galat) : ?>
        <div class="notice red" role="alert" style="margin-bottom:12px;font-weight:600"><?= esc($galat) ?></div>
      <?php endif; ?>

      <form method="post" action="<?= site_url('admin/pencukur/simpan') ?>">
        <?php if ($edit) : ?>
          <input type="hidden" name="id" value="<?= esc($id) ?>">
        <?php endif; ?>

        <div class="field">
          <label for="bfName">Nama Pencukur</label>
          <input id="bfName" name="name" value="<?= esc($barber['name'] ?? '') ?>" required>
        </div>

        <div class="field">
          <label for="bfDesc">Deskripsi</label>
          <textarea id="bfDesc" name="desc" rows="2"><?= esc($barber['desc'] ?? '') ?></textarea>
        </div>

        <div class="field">
          <label style="display:flex;align-items:center;gap:6px">
            <input type="checkbox" name="online" value="1" style="width:auto" <?= $online ? 'checked' : '' ?>>
            Online (menerima booking)
          </label>
        </div>

        <h4 style="margin:10px 0 8px">Jadwal Mingguan</h4>

        <?php foreach (hari_indo() as $hari) : ?>
          <?php $jam = $jadwal[$hari] ?? null; ?>
          <div class="field" style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;align-items:end">
            <label style="display:flex;align-items:center;gap:6px;margin:0">
              <input type="checkbox" name="buka[<?= esc($hari) ?>]" value="1" style="width:auto" <?= $jam !== null ? 'checked' : '' ?>>
              <?= esc($hari) ?>
            </label>
            <input type="time" name="mulai[<?= esc($hari) ?>]" value="<?= $jam !== null ? sprintf('%02d:00', (int) $jam[0]) : '' ?>">
            <input type="time" name="selesai[<?= esc($hari) ?>]" value="<?= $jam !== null ? sprintf('%02d:00', (int) $jam[1]) : '' ?>">
          </div>
        <?php endforeach; ?>

        <div style="display:flex;gap:8px;margin-top:12px">
          <button class="btn" type="submit">Simpan</button>
          <a class="btn ghost" href="<?= site_url('dashboard') . '?tab=pencukur' ?>">Batal</a>
        </div>
      </form>
    </div>
  </div>
</section>
