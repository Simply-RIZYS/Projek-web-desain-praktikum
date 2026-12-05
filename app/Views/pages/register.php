<?php
/** @var array{name?: string, phone?: string, email?: string} $lama */
/** @var string|null $galat */
$galat = $galat ?? null;
$lama  = $lama ?? [];
?>
<section class="page" id="page-register">
  <div class="wrap">
    <div class="card form-card">
      <h2 class="bebas" style="font-size: 34px">Daftar Akun Pelanggan</h2>

      <?php if ($galat) : ?>
        <div class="notice red" role="alert" data-auth-alert style="margin:10px 0;font-weight:600"><?= esc($galat) ?></div>
      <?php endif; ?>

      <form method="post" action="<?= site_url('register') ?>">
        <div class="field">
          <label for="regName">Nama Lengkap</label>
          <input id="regName" name="name" placeholder="Nama Anda" value="<?= esc($lama['name'] ?? '') ?>" autocomplete="name" required>
        </div>
        <div class="field">
          <label for="regPhone">Nomor HP / WhatsApp (Hanya Angka)</label>
          <input id="regPhone" name="phone" type="tel" inputmode="numeric" placeholder="Contoh: 081234567890" value="<?= esc($lama['phone'] ?? '') ?>" autocomplete="tel" required>
        </div>
        <div class="field">
          <label for="regEmail">Email</label>
          <input id="regEmail" name="email" type="email" placeholder="nama@email.com" value="<?= esc($lama['email'] ?? '') ?>" autocomplete="email" required>
        </div>
        <div class="field">
          <label for="regPass">Password</label>
          <div class="password-input">
            <input id="regPass" name="password" type="password" placeholder="Minimal 6 karakter" autocomplete="new-password" required>
            <button class="password-toggle" type="button" data-password-toggle aria-controls="regPass" aria-label="Tampilkan password" title="Tampilkan password" aria-pressed="false">
              <svg class="password-icon-show" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path>
                <circle cx="12" cy="12" r="3"></circle>
              </svg>
              <svg class="password-icon-hide" viewBox="0 0 24 24" aria-hidden="true">
                <path d="m3 3 18 18"></path>
                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>
                <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a14.8 14.8 0 0 1-3.1 3.8"></path>
                <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 3-.4"></path>
              </svg>
            </button>
          </div>
        </div>
        <button class="btn" type="submit" style="width: 100%; justify-content: center">
          Daftar &amp; Login
        </button>
      </form>

      <p class="small muted" style="text-align: center">
        Sudah punya akun? <a href="<?= site_url('login') ?>"><b>Login</b></a>
      </p>
    </div>
  </div>
</section>
<script src="<?= base_url('assets/js/password-toggle.js') ?>" defer></script>
