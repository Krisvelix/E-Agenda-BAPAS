<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- HERO WELCOME BANNER TAPIS LAMPUNG & SIGER -->
<section class="hero-banner">
  <div class="hero-left">
    <img src="<?= base_url('assets/images/siger-crown-badge.png') ?>" alt="Lencana Siger Lampung" class="hero-siger">
    <div>
      <div style="display:flex;align-items:center;gap:0.55rem;flex-wrap:wrap;">
        <h1 class="hero-title">Selamat Datang, <?= esc($currentUser['nama']) ?></h1>
        <span class="nav-role-pill role-admin">Admin Tata Usaha</span>
      </div>
      <p class="hero-sub1"><?= esc($currentUser['jabatan']) ?> &bull; Balai Pemasyarakatan Kelas I Bandar Lampung</p>
      <p class="hero-sub2">Sistem Penomoran Otomatis &amp; Agenda Naskah Dinas | <?= esc(hari_tanggal_indo()) ?></p>
    </div>
  </div>
  <div class="hero-right">
    <a href="<?= site_url('admin/histori-masuk?status=Belum+Didisposisi') ?>" class="hero-pill-action">
      <?= icon_svg('inbox', 'icon-svg icon-sm') ?>
      <span><?= (int) $belumDisposisi ?> Surat Menunggu Disposisi</span>
    </a>
  </div>
</section>

<!-- 4 KARTU KPI BERAKSEN KIRI (BIRU, UNGU, EMAS, HIJAU) -->
<section class="grid-4">
  <div class="kpi-card accent-blue">
    <div class="kpi-top">
      <span class="kpi-label">Total Register Keluar</span>
      <span class="kpi-icon-badge blue"><?= icon_svg('send', 'icon-svg icon-sm') ?></span>
    </div>
    <div class="kpi-value"><?= (int) $totalKeluar ?></div>
    <div class="kpi-sub"><?= (int) $keluarPK ?> Teknis (PK) &bull; <?= (int) $keluarUmum ?> Umum</div>
  </div>

  <div class="kpi-card accent-purple">
    <div class="kpi-top">
      <span class="kpi-label">Total Register Masuk</span>
      <span class="kpi-icon-badge purple"><?= icon_svg('inbox', 'icon-svg icon-sm') ?></span>
    </div>
    <div class="kpi-value"><?= (int) $totalMasuk ?></div>
    <div class="kpi-sub">Tercatat pada Buku Agenda <?= date('Y') ?></div>
  </div>

  <div class="kpi-card accent-gold">
    <div class="kpi-top">
      <span class="kpi-label">Belum Didisposisi</span>
      <span class="kpi-icon-badge gold"><?= icon_svg('clock', 'icon-svg icon-sm') ?></span>
    </div>
    <div class="kpi-value text-gold"><?= (int) $belumDisposisi ?></div>
    <div class="kpi-sub">Surat masuk menunggu arahan</div>
  </div>

  <div class="kpi-card accent-emerald">
    <div class="kpi-top">
      <span class="kpi-label">Akun Pegawai Aktif</span>
      <span class="kpi-icon-badge emerald"><?= icon_svg('users', 'icon-svg icon-sm') ?></span>
    </div>
    <div class="kpi-value text-emerald"><?= (int) $totalPegawaiAktif ?></div>
    <div class="kpi-sub">Kebijakan 1 Pegawai = 1 Akun</div>
  </div>
</section>

<!-- 3 SHORTCUT AKSI CEPAT -->
<section class="grid-3">
  <a href="<?= site_url('admin/histori-masuk?modal=input') ?>" class="shortcut-card">
    <div class="shortcut-left">
      <span class="shortcut-icon blue"><?= icon_svg('file-plus', 'icon-svg icon-lg') ?></span>
      <div>
        <div class="shortcut-title">Input Register Masuk</div>
        <div class="shortcut-desc">Catat 14 kolom surat masuk &amp; disposisi</div>
      </div>
    </div>
    <span class="shortcut-chevron"><?= icon_svg('chevron-right') ?></span>
  </a>

  <a href="<?= site_url('admin/kelola-user') ?>" class="shortcut-card">
    <div class="shortcut-left">
      <span class="shortcut-icon amber"><?= icon_svg('user-plus', 'icon-svg icon-lg') ?></span>
      <div>
        <div class="shortcut-title">Kelola Akun Pegawai</div>
        <div class="shortcut-desc">Tambah, edit &amp; atur role PK / Umum</div>
      </div>
    </div>
    <span class="shortcut-chevron"><?= icon_svg('chevron-right') ?></span>
  </a>

  <a href="<?= site_url('admin/cetak-pdf') ?>" class="shortcut-card">
    <div class="shortcut-left">
      <span class="shortcut-icon emerald"><?= icon_svg('printer', 'icon-svg icon-lg') ?></span>
      <div>
        <div class="shortcut-title">Cetak Buku Agenda PDF</div>
        <div class="shortcut-desc">Ekspor laporan resmi berkop instansi</div>
      </div>
    </div>
    <span class="shortcut-chevron"><?= icon_svg('chevron-right') ?></span>
  </a>
</section>

<!-- TABEL AKTIVITAS PENERBITAN NOMOR KELUAR TERBARU (LIS ATAS EMAS) -->
<section class="panel-card gold-top">
  <div class="panel-head">
    <div>
      <h3>Aktivitas Penerbitan Nomor Keluar Terbaru</h3>
      <p>Klik baris surat untuk melihat detail lengkap naskah dinas.</p>
    </div>
    <a href="<?= site_url('admin/histori-keluar') ?>" class="link-btn blue" style="font-size:0.8rem;">Lihat Semua &rarr;</a>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Nomor Naskah Dinas</th>
          <th>Tanggal</th>
          <th>Perihal</th>
          <th>Pengambil Nomor</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($recentKeluar)): ?>
          <tr><td colspan="4" style="text-align:center;padding:2rem;color:var(--text-muted);">Belum ada nomor surat keluar yang diterbitkan.</td></tr>
        <?php else: ?>
          <?php foreach ($recentKeluar as $item): ?>
            <tr class="clickable-row" onclick="openSuratKeluarDetail(<?= (int) $item['id'] ?>)">
              <td class="cell-nomor"><?= esc($item['nomor_naskah_jadi'] ?: '— Disposisi (Tanpa Nomor) —') ?></td>
              <td style="white-space:nowrap;"><?= esc($item['tanggal_surat']) ?></td>
              <td><?= esc($item['perihal']) ?></td>
              <td style="white-space:nowrap;">
                <div style="font-weight:700;color:var(--text-main);"><?= esc($item['pemohon_nama'] ?? '-') ?></div>
                <div style="margin-top:3px;">
                  <span class="badge <?= role_badge_class($item['role_pemohon'] ?? 'umum') ?>">
                    <?= esc(role_label($item['role_pemohon'] ?? 'umum')) ?>
                  </span>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<?= $this->endSection() ?>
