<?php
/** @var array<string, mixed>|null $layanan */
/** @var list<string> $kategori */
/** @var string|null $galat */
$galat   = $galat ?? null;
$edit    = $layanan !== null && !empty($layanan['id']);
$id      = $edit ? (string) $layanan['id'] : '';
$aktif   = $layanan === null ? true : !empty($layanan['active']);
?>
<section class="page" id="page-admin-layanan">
  <div class="wrap">
    <div class="section-head">
      <h2><?= $edit ? 'Edit' : 'Tambah' ?> Layanan</h2>
      <a class="btn ghost sm" href="<?= site_url('dashboard') . '?tab=layanan' ?>">← Kembali</a>
    </div>

    <div class="card form-card" style="margin:0 auto;max-width:640px">
      <?php if ($galat) : ?>
        <div class="notice red" role="alert" style="margin-bottom:12px;font-weight:600"><?= esc($galat) ?></div>
      <?php endif; ?>

      <form method="post" action="<?= site_url('admin/layanan/simpan') ?>">
        <?php if ($edit) : ?>
          <input type="hidden" name="id" value="<?= esc($id) ?>">
        <?php endif; ?>

        <div class="field">
          <label for="sfName">Nama Layanan</label>
          <input id="sfName" name="name" value="<?= esc($layanan['name'] ?? '') ?>" required>
        </div>

        <div class="field">
          <label for="sfCategory">Kategori</label>
          <select id="sfCategory" name="category">
            <?php foreach ($kategori as $c) : ?>
              <option value="<?= esc($c) ?>" <?= ($layanan['category'] ?? '') === $c ? 'selected' : '' ?>><?= esc($c) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field">
          <label for="sfDesc">Deskripsi</label>
          <textarea id="sfDesc" name="desc" rows="2"><?= esc($layanan['desc'] ?? '') ?></textarea>
        </div>

        <div class="grid g2">
          <div class="field">
            <label for="sfPrice">Harga (angka)</label>
            <input id="sfPrice" name="price" type="number" min="0" value="<?= esc((string) ($layanan['price'] ?? '')) ?>">
          </div>
          <div class="field">
            <label for="sfLabel">Label Harga (opsional)</label>
            <input id="sfLabel" name="priceLabel" placeholder="Contoh: 25K" value="<?= esc($layanan['priceLabel'] ?? '') ?>">
          </div>
        </div>

        <div class="field">
          <label style="display:flex;align-items:center;gap:6px">
            <input type="checkbox" name="active" value="1" style="width:auto" <?= $aktif ? 'checked' : '' ?>>
            Aktif (bisa dipilih saat booking)
          </label>
        </div>

        <div style="display:flex;gap:8px">
          <button class="btn" type="submit">Simpan</button>
          <a class="btn ghost" href="<?= site_url('dashboard') . '?tab=layanan' ?>">Batal</a>
        </div>
      </form>
    </div>
  </div>
</section>
