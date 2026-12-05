<?php
/** @var string $email */
/** @var string|null $galat */
$galat = $galat ?? null;
?>
<section class="page" id="page-login">
  <div class="wrap">
    <div class="card form-card">
      <h2 class="bebas" style="font-size: 34px">Login</h2>
      <p class="muted small">Silahkan Login Ke Akun anda</p>

      <?php if ($galat) : ?>
        <div class="notice red" role="alert" data-auth-alert style="margin:10px 0;font-weight:600"><?= esc($galat) ?></div>
      <?php endif; ?>

      <form method="post" action="<?= site_url('login') ?>">
        <div class="field">
          <label for="loginEmail">Email</label>
          <input id="loginEmail" name="email" type="email" placeholder="nama@email.com" value="<?= esc($email ?? '') ?>" autocomplete="email" required>
        </div>
        <div class="field">
          <label for="loginPass">Password</label>
          <div class="password-input">
            <input id="loginPass" name="password" type="password" placeholder="••••••••" autocomplete="current-password" required>
            <button class="password-toggle" type="button" data-password-toggle aria-controls="loginPass" aria-label="Tampilkan password" title="Tampilkan password" aria-pressed="false">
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
        <button class="btn" type="submit" style="width: 100%; justify-content: center">Login</button>
      </form>

      <p class="small muted" style="text-align: center">
        Belum punya akun? <a href="<?= site_url('register') ?>"><b>Daftar di sini</b></a>
      </p>
    </div>
  </div>
</section>
<script src="<?= base_url('assets/js/password-toggle.js') ?>" defer></script>
