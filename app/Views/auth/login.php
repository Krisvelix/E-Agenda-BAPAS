<!DOCTYPE html>
<html lang="id" data-theme="light" data-font-scale="normal">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk — E-Agenda Naskah Dinas Bapas Kelas I Bandar Lampung</title>
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css?v=2.8') ?>">
</head>
<body>
  <div class="login-shell">
    <!-- PANEL KIRI (50%): HERO BRANDING, BACKGROUND TAPIS LAMPUNG & KARAKTER DEBBI - NILAU -->
    <section class="login-left" aria-label="Selamat Datang di E-Agenda dan Portal Layanan Balai Pemasyarakatan Kelas I Bandar Lampung">
      <div class="login-brand-bar">
        <div class="login-brand-logos">
          <img src="<?= base_url('assets/images/logo-pengayoman.png') ?>" alt="Logo Pengayoman Kemenkumham RI" class="login-logo-img">
          <img src="<?= base_url('assets/images/logo-pemasyarakatan.png') ?>" alt="Logo Pemasyarakatan" class="login-logo-img">
        </div>
        <div class="login-brand-text">
          <div class="login-brand-line1">KEMENTERIAN HUKUM DAN HAK ASASI MANUSIA RI</div>
          <div class="login-brand-line2">BALAI PEMASYARAKATAN KELAS I BANDAR LAMPUNG</div>
        </div>
      </div>

      <div class="login-mascot-stage">
        <img
          src="<?= base_url('assets/images/login-mascot-debbi-nilau.png') ?>"
          alt="Karakter Pegawai Bapas Debbi dan Nilau mengenakan Tapis dan Siger Lampung"
          class="login-mascot-img"
        >
      </div>

      <div class="login-welcome-copy">
        <h2 class="login-welcome-title">
          Selamat Datang di<br>
          E-Agenda &amp; Portal Layanan
        </h2>
        <p class="login-welcome-sub">Balai Pemasyarakatan Kelas I Bandar Lampung</p>
        <p class="login-welcome-tagline">Membimbing dengan Hati, Membangun Kemandirian</p>
      </div>
    </section>

    <!-- PANEL KANAN (50%): BANNER KUTIPAN EMAS-PERAK & FORM LOGIN -->
    <section class="login-right">
      <div class="login-card">
        <div class="login-quote-banner">
          <div class="login-quote-title">Arsip Rapi Kerja jadi Lebih Cepat !!</div>
          <p class="login-quote-text">
            setiap dokumen adalah aset berharga kantor kita sedikit ketelitian hari ini akan menghemat waktu kita saat mencarinya di kemudian hari
          </p>
        </div>

        <div class="login-card-body">
          <h1>Masuk ke Sistem E-Agenda</h1>
          <p class="login-sub">Gunakan akun pegawai resmi yang didaftarkan oleh Admin Tata Usaha.</p>

          <form method="post" action="<?= site_url('login') ?>">
            <?= csrf_field() ?>

            <div class="form-group">
              <label class="form-label" for="login-username">Username atau NIP Pegawai</label>
              <div class="input-wrap">
                <span class="input-icon-left"><?= icon_svg('user') ?></span>
                <input
                  type="text"
                  id="login-username"
                  name="username"
                  class="form-control has-left"
                  value="<?= esc(old('username')) ?>"
                  placeholder="Masukkan username atau NIP pegawai"
                  autocomplete="username"
                  required
                  autofocus
                >
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="login-password">Kata Sandi</label>
              <div class="input-wrap">
                <span class="input-icon-left"><?= icon_svg('lock') ?></span>
                <input
                  type="password"
                  id="login-password"
                  name="password"
                  class="form-control has-left has-right"
                  placeholder="Masukkan kata sandi"
                  autocomplete="current-password"
                  required
                >
                <button
                  type="button"
                  class="input-eye-btn"
                  onclick="togglePasswordField('login-password', this)"
                  title="Tampilkan / Sembunyikan Kata Sandi"
                  aria-label="Tampilkan Kata Sandi"
                >
                  <span class="eye-show"><?= icon_svg('eye') ?></span>
                  <span class="eye-hide" style="display:none;"><?= icon_svg('eye-off') ?></span>
                </button>
              </div>
            </div>

            <button type="submit" class="login-btn">
              <span>Masuk</span>
              <?= icon_svg('arrow-right') ?>
            </button>
          </form>

          <div class="login-help">
            Lupa kata sandi atau terkendala masuk? Silakan hubungi Admin Tata Usaha / Tim IT Bapas Kelas I Bandar Lampung.
          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- Toast Stack -->
  <div id="toast-stack" class="toast-stack">
    <?php if (session()->getFlashdata('toast_error')): ?>
      <div class="toast-item error">
        <span><?= esc(session()->getFlashdata('toast_error')) ?></span>
        <button type="button" class="toast-close" onclick="this.parentElement.remove()">&times;</button>
      </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('toast_info') || ! empty($loggedOutMsg)): ?>
      <div class="toast-item info">
        <span><?= esc(session()->getFlashdata('toast_info') ?: $loggedOutMsg) ?></span>
        <button type="button" class="toast-close" onclick="this.parentElement.remove()">&times;</button>
      </div>
    <?php endif; ?>
  </div>

  <script src="<?= base_url('assets/js/app.js?v=2.8') ?>"></script>
</body>
</html>
