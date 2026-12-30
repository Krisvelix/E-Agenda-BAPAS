<?php
/** @var array $currentUser */
$isAdmin = ($currentUser['role'] ?? '') === 'admin';
$isPK    = ($currentUser['role'] ?? '') === 'teknisi_pk';
$homeUrl = $isAdmin ? site_url('admin/dashboard') : site_url('pegawai/dashboard');

$navItems = $isAdmin
    ? [
        ['id' => 'dashboard',      'label' => 'Dashboard',      'url' => site_url('admin/dashboard'),      'icon' => 'dashboard'],
        ['id' => 'histori-masuk',  'label' => 'Histori Masuk',  'url' => site_url('admin/histori-masuk'),  'icon' => 'inbox'],
        ['id' => 'histori-keluar', 'label' => 'Histori Keluar', 'url' => site_url('admin/histori-keluar'), 'icon' => 'send'],
        ['id' => 'kelola-user',    'label' => 'Kelola User',    'url' => site_url('admin/kelola-user'),    'icon' => 'users'],
        ['id' => 'cetak-pdf',      'label' => 'Cetak PDF',      'url' => site_url('admin/cetak-pdf'),      'icon' => 'printer'],
    ]
    : [
        ['id' => 'dashboard',    'label' => 'Dashboard',              'url' => site_url('pegawai/dashboard'),   'icon' => 'dashboard'],
        ['id' => 'ambil-nomor',  'label' => 'Ambil Nomor Keluar',     'url' => site_url('pegawai/ambil-nomor'), 'icon' => 'file-plus'],
        ['id' => 'riwayat-saya', 'label' => 'Riwayat Pengajuan Saya', 'url' => site_url('pegawai/riwayat'),     'icon' => 'history'],
    ];

$avatarUrl = ! empty($currentUser['foto_profil'])
    ? base_url($currentUser['foto_profil'])
    : ($isAdmin ? base_url('assets/images/avatar-admin-default.jpg') : null);
?>
<!DOCTYPE html>
<html lang="id" data-theme="light" data-font-scale="normal">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($pageTitle ?? 'E-Agenda Naskah Dinas') ?> — Bapas Kelas I Bandar Lampung</title>
  <link rel="stylesheet" href="<?= base_url('assets/css/app.css?v=2.9') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/print.css?v=2.9') ?>" media="print">
</head>
<body>

  <!-- UNIFIED TAPIS LAMPUNG TOP HEADER -->
  <header class="top-header no-print">
    <div class="tapis-strip-top"></div>
    <nav class="top-navbar">
      <div class="nav-left">
        <a href="<?= $homeUrl ?>" class="brand-link">
          <img src="<?= base_url('assets/images/logo-kemenkumham.png') ?>" alt="Logo Resmi Bapas" class="brand-logo">
          <div>
            <div class="brand-title">BAPAS KELAS I</div>
            <div class="brand-sub">Bandar Lampung</div>
          </div>
        </a>

        <div class="nav-links">
          <?php foreach ($navItems as $item): ?>
            <a href="<?= $item['url'] ?>" class="nav-item <?= ($activeNav ?? '') === $item['id'] ? 'active' : '' ?>">
              <?= icon_svg($item['icon'], 'icon-svg icon-sm') ?>
              <span><?= esc($item['label']) ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="nav-right">
        <!-- Font Scale Switcher (A / A+ / A++) -->
        <div class="font-scale-group" title="Atur Ukuran Huruf Tampilan">
          <button type="button" class="scale-btn" data-scale-btn="normal" onclick="setFontScale('normal')">A</button>
          <button type="button" class="scale-btn" data-scale-btn="lg" onclick="setFontScale('lg')">A+</button>
          <button type="button" class="scale-btn" data-scale-btn="xl" onclick="setFontScale('xl')">A++</button>
        </div>

        <!-- Theme Toggle (Light / Dark) -->
        <button type="button" class="nav-icon-btn theme-toggle-btn" onclick="toggleThemeMode()" title="Beralih Tema Terang / Gelap" aria-label="Toggle Tema">
          <span id="icon-theme-moon"><?= icon_svg('moon', 'icon-svg icon-sm') ?></span>
          <span id="icon-theme-sun" style="display:none;"><?= icon_svg('sun', 'icon-svg icon-sm') ?></span>
        </button>

        <!-- Role Badge -->
        <span class="nav-role-pill <?= $isAdmin ? 'role-admin' : ($isPK ? 'role-pk' : 'role-umum') ?>">
          <?= esc(role_label($currentUser['role'] ?? 'umum')) ?>
        </span>

        <?php if ($isAdmin): ?>
          <!-- Admin Notification Bell + Popover -->
          <div class="dropdown-wrap">
            <button
              type="button"
              id="btn-notif-trigger"
              class="nav-icon-btn"
              data-popover-toggle="popover-notif"
              aria-expanded="false"
              aria-controls="popover-notif"
              title="Notifikasi Register Keluar"
              aria-label="Notifikasi"
            >
              <?= icon_svg('bell', 'icon-svg icon-sm') ?>
              <span class="notif-badge" id="notif-badge-count" style="<?= ($unreadNotif ?? 0) > 0 ? '' : 'display:none;' ?>"><?= (int) ($unreadNotif ?? 0) ?></span>
            </button>

            <div id="popover-notif" class="popover-menu popover-notif">
              <div class="popover-head">
                <span class="popover-head-title" id="notif-head-title">Notifikasi Masuk (<?= (int) ($unreadNotif ?? 0) ?> baru)</span>
                <form method="post" action="<?= site_url('admin/notifikasi/read-all') ?>" id="form-notif-read-all" style="margin:0;<?= ($unreadNotif ?? 0) > 0 ? '' : 'display:none;' ?>">
                  <?= csrf_field() ?>
                  <button type="button" class="link-btn blue" data-notif-action="read-all">Tandai semua dibaca</button>
                </form>
              </div>
              <div class="notif-list" id="notif-list-body">
                <?php if (empty($notifList)): ?>
                  <div style="padding:1.5rem;text-align:center;color:var(--text-muted);font-size:0.78rem;">
                    Tidak ada pemberitahuan saat ini.
                  </div>
                <?php else: ?>
                  <?php foreach ($notifList as $n): ?>
                    <?php $isUnread = empty($n['is_read']); ?>
                    <div class="notif-item <?= $isUnread ? 'unread' : '' ?>" data-notif-id="<?= (int) $n['id'] ?>">
                      <div style="display:flex;justify-content:space-between;align-items:center;gap:0.5rem;">
                        <strong style="color:var(--text-main);"><?= esc($n['judul']) ?></strong>
                        <span class="notif-status-pill <?= $isUnread ? 'is-unread' : 'is-read' ?>">
                          <?= $isUnread ? 'Belum dibaca' : 'Sudah dibaca' ?>
                        </span>
                      </div>
                      <div style="display:flex;justify-content:space-between;align-items:center;gap:0.5rem;margin-top:3px;">
                        <?php if (! empty($n['surat_keluar_id'])): ?>
                          <button type="button" class="link-btn blue font-mono" style="font-size:0.72rem;font-weight:700;text-align:left;" onclick="openSuratKeluarDetail(<?= (int) $n['surat_keluar_id'] ?>)">
                            <?= esc($n['nomor_surat']) ?>
                          </button>
                        <?php else: ?>
                          <span class="font-mono" style="font-size:0.72rem;font-weight:700;color:var(--blue-act);"><?= esc($n['nomor_surat']) ?></span>
                        <?php endif; ?>
                        <span style="font-size:0.65rem;color:var(--text-muted);white-space:nowrap;"><?= esc(substr((string) $n['created_at'], 0, 16)) ?></span>
                      </div>
                      <div style="color:var(--text-muted);margin-top:3px;"><?= esc($n['pesan']) ?></div>
                      <div class="notif-actions">
                        <?php if ($isUnread): ?>
                          <form method="post" action="<?= site_url('admin/notifikasi/read/' . (int) $n['id']) ?>" style="margin:0;">
                            <?= csrf_field() ?>
                            <button type="button" class="link-btn green" data-notif-action="read" data-notif-id="<?= (int) $n['id'] ?>">Tandai dibaca</button>
                          </form>
                        <?php endif; ?>
                        <form method="post" action="<?= site_url('admin/notifikasi/delete/' . (int) $n['id']) ?>" style="margin:0;">
                          <?= csrf_field() ?>
                          <button type="button" class="link-btn red" data-notif-action="delete" data-notif-id="<?= (int) $n['id'] ?>">Hapus</button>
                        </form>
                      </div>
                    </div>
                  <?php endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <!-- Account Dropdown Trigger -->
        <div class="dropdown-wrap">
          <button
            type="button"
            id="btn-account-trigger"
            class="account-trigger"
            data-popover-toggle="popover-account"
            aria-expanded="false"
            aria-controls="popover-account"
          >
            <span class="avatar-circle">
              <?php if ($avatarUrl): ?>
                <img src="<?= esc($avatarUrl) ?>" alt="Foto <?= esc($currentUser['nama']) ?>">
              <?php else: ?>
                <?= esc(user_initials($currentUser['nama'] ?? 'BP')) ?>
              <?php endif; ?>
            </span>
            <span><?= esc($currentUser['nama'] ?? 'Pengguna') ?></span>
            <?= icon_svg('chevron-down', 'icon-svg icon-sm') ?>
          </button>

          <div id="popover-account" class="popover-menu popover-account">
            <div class="account-profile-card">
              <div class="account-profile-top">
                <span class="avatar-circle md">
                  <?php if ($avatarUrl): ?>
                    <img src="<?= esc($avatarUrl) ?>" alt="Foto <?= esc($currentUser['nama']) ?>">
                  <?php else: ?>
                    <?= esc(user_initials($currentUser['nama'] ?? 'BP')) ?>
                  <?php endif; ?>
                </span>
                <div style="min-width:0;">
                  <div class="popover-head-title" style="color:var(--text-main);word-break:break-word;"><?= esc($currentUser['nama'] ?? '-') ?></div>
                  <div style="margin-top:3px;">
                    <span class="badge <?= role_badge_class($currentUser['role'] ?? 'umum') ?>">
                      <?= esc(role_label($currentUser['role'] ?? 'umum')) ?>
                    </span>
                  </div>
                </div>
              </div>
              <div class="account-profile-meta">
                <div><span>Jabatan</span><strong><?= esc($currentUser['jabatan'] ?? '-') ?></strong></div>
                <div><span>NIP</span><strong class="font-mono"><?= esc($currentUser['nip'] ?? '-') ?></strong></div>
                <div><span>Username</span><strong class="font-mono">@<?= esc($currentUser['username'] ?? '-') ?></strong></div>
              </div>
            </div>
            <div class="account-menu-list">
              <a href="<?= site_url('profil') ?>" class="account-menu-item">
                <?= icon_svg('user', 'icon-svg icon-sm') ?>
                <span><?= $isAdmin ? 'Profil Saya &amp; Kata Sandi' : 'Profil Saya &amp; Foto' ?></span>
              </a>
              <button type="button" class="account-menu-item danger" onclick="openModalById('modal-logout-confirm')">
                <?= icon_svg('logout', 'icon-svg icon-sm') ?>
                <span>Keluar (Logout)</span>
              </button>
            </div>
          </div>
        </div>

        <!-- Mobile Menu Toggle -->
        <button type="button" class="nav-icon-btn mobile-menu-btn" onclick="toggleMobileDrawer()" aria-label="Menu">
          <?= icon_svg('menu', 'icon-svg icon-sm') ?>
        </button>
      </div>
    </nav>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-drawer" class="mobile-drawer">
      <?php foreach ($navItems as $item): ?>
        <a href="<?= $item['url'] ?>" class="nav-item <?= ($activeNav ?? '') === $item['id'] ? 'active' : '' ?>">
          <?= icon_svg($item['icon'], 'icon-svg icon-sm') ?>
          <span><?= esc($item['label']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>

    <div class="tapis-strip-bottom"></div>
  </header>

  <?php if (! empty($showSubHeader)): ?>
    <div class="sub-header no-print">
      <div class="sub-header-inner">
        <div>
          <h2><?= esc($pageTitle ?? 'E-Agenda Naskah Dinas') ?></h2>
          <p>Sistem Penomoran Otomatis &amp; Agenda Naskah Dinas — Balai Pemasyarakatan Kelas I Bandar Lampung</p>
        </div>
        <span class="year-chip font-mono">
          <?= icon_svg('calendar', 'icon-svg icon-sm') ?>
          <span>Tahun Buku <?= date('Y') ?></span>
        </span>
      </div>
    </div>
  <?php endif; ?>

  <!-- MAIN WORKSPACE -->
  <main class="main-container">
    <?= $this->renderSection('content') ?>
  </main>

  <!-- FOOTER DENGAN ORNAMEN TAPIS -->
  <footer class="app-footer no-print">
    <div class="footer-ornament-row">
      <span class="footer-gold-line"></span>
      <img src="<?= base_url('assets/images/footer-tapis-center.png') ?>" alt="" class="footer-tapis">
      <span class="footer-gold-line"></span>
    </div>
    <div>&copy; Balai Pemasyarakatan Kelas I Bandar Lampung &bull; Setia Diva Erlandi &bull; Krisvelix William &bull; unila2026 v1.0</div>
  </footer>

  <!-- GLOBAL MODAL: DETAIL SURAT KELUAR -->
  <div id="modal-detail-keluar" class="modal-backdrop" onclick="if(event.target===this) closeModalById('modal-detail-keluar')">
    <div class="modal-box md">
      <div class="modal-header">
        <div><h3>Detail Lengkap Register Naskah Dinas Keluar</h3></div>
        <button type="button" class="modal-close" onclick="closeModalById('modal-detail-keluar')"><?= icon_svg('x', 'icon-svg icon-sm') ?></button>
      </div>
      <div id="detail-keluar-body" class="modal-body"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-navy" onclick="closeModalById('modal-detail-keluar')">Tutup</button>
      </div>
    </div>
  </div>

  <!-- GLOBAL MODAL: DETAIL SURAT MASUK (14 KOLOM) -->
  <div id="modal-detail-masuk" class="modal-backdrop" onclick="if(event.target===this) closeModalById('modal-detail-masuk')">
    <div class="modal-box md">
      <div class="modal-header">
        <div><h3>Detail Register Naskah Dinas Masuk (14 Kolom)</h3></div>
        <button type="button" class="modal-close" onclick="closeModalById('modal-detail-masuk')"><?= icon_svg('x', 'icon-svg icon-sm') ?></button>
      </div>
      <div id="detail-masuk-body" class="modal-body"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-navy" onclick="closeModalById('modal-detail-masuk')">Tutup</button>
      </div>
    </div>
  </div>

  <!-- GLOBAL MODAL: KONFIRMASI HAPUS -->
  <div id="modal-global-delete" class="modal-backdrop" onclick="if(event.target===this) closeModalById('modal-global-delete')">
    <div class="modal-box sm">
      <div class="modal-header">
        <div><h3>Konfirmasi Hapus Data</h3></div>
        <button type="button" class="modal-close" onclick="closeModalById('modal-global-delete')"><?= icon_svg('x', 'icon-svg icon-sm') ?></button>
      </div>
      <div class="modal-body">
        <p id="global-delete-msg" style="margin:0;font-size:0.84rem;color:var(--text-body);">Apakah Anda yakin ingin menghapus data ini?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModalById('modal-global-delete')">Batal</button>
        <form id="form-global-delete" method="post" action="" style="margin:0;">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-danger">Ya, Hapus</button>
        </form>
      </div>
    </div>
  </div>

  <!-- GLOBAL MODAL: KONFIRMASI LOGOUT -->
  <div id="modal-logout-confirm" class="modal-backdrop" onclick="if(event.target===this) closeModalById('modal-logout-confirm')">
    <div class="modal-box sm">
      <div class="modal-header">
        <div><h3>Konfirmasi Keluar Akun</h3></div>
        <button type="button" class="modal-close" onclick="closeModalById('modal-logout-confirm')"><?= icon_svg('x', 'icon-svg icon-sm') ?></button>
      </div>
      <div class="modal-body">
        <p style="margin:0;font-size:0.84rem;color:var(--text-body);">
          Apakah Anda yakin ingin keluar dari sesi aplikasi <strong>E-Agenda Naskah Dinas</strong> Bapas Kelas I Bandar Lampung?
        </p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModalById('modal-logout-confirm')">Batal</button>
        <form method="post" action="<?= site_url('logout') ?>" style="margin:0;">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-danger">Ya, Keluar</button>
        </form>
      </div>
    </div>
  </div>

  <!-- TOAST STACK -->
  <div id="toast-stack" class="toast-stack no-print">
    <?php foreach (['toast_success' => 'success', 'toast_error' => 'error', 'toast_info' => 'info'] as $key => $cls): ?>
      <?php if (session()->getFlashdata($key)): ?>
        <div class="toast-item <?= $cls ?>">
          <span><?= esc(session()->getFlashdata($key)) ?></span>
          <button type="button" class="toast-close" onclick="this.parentElement.remove()">&times;</button>
        </div>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>

  <script>
    window.EAGENDA_CONFIG = {
      baseUrl: <?= json_encode(rtrim(site_url('/'), '/') . '/') ?>,
      csrfName: <?= json_encode(csrf_token()) ?>,
      csrfHash: <?= json_encode(csrf_hash()) ?>
    };
  </script>
  <script src="<?= base_url('assets/js/app.js?v=2.9') ?>"></script>
  <?= $this->renderSection('scripts') ?>
</body>
</html>
