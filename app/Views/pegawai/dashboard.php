<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
  $isTeknisi = ($currentUser['role'] ?? '') === 'teknisi_pk';
  $bidangDesc = $isTeknisi
      ? 'Bidang Teknis Pemasyarakatan (Khusus Kode Klasifikasi PK)'
      : 'Bagian Administrasi Umum (Khusus Kode Klasifikasi Non-PK)';
  $aksesKodeLabel = $isTeknisi ? 'Khusus Kode PK' : 'Kode Non-PK';
  $aksesKodeSub   = $isTeknisi ? 'PK 01 — PK 11 (Substantif PK)' : 'PR, KU, OT, SA, PB, KS, HK, UM, PW, TI';
?>

<!-- HERO WELCOME BANNER PEGAWAI -->
<section class="hero-banner">
  <div class="hero-left">
    <img src="<?= base_url('assets/images/siger-crown-badge.png') ?>" alt="Lencana Siger Lampung" class="hero-siger">
    <div>
      <h1 class="hero-title">Selamat Datang, <?= esc($currentUser['nama']) ?></h1>
      <p class="hero-sub1"><?= esc($currentUser['jabatan']) ?> &bull; <?= esc($bidangDesc) ?></p>
      <p class="hero-sub2">Sistem Penomoran Otomatis &amp; Agenda Naskah Dinas | <?= esc(hari_tanggal_indo()) ?></p>
    </div>
  </div>
  <div class="hero-right">
    <a href="<?= site_url('pegawai/ambil-nomor') ?>" class="hero-pill-action">
      <?= icon_svg('plus', 'icon-svg icon-sm') ?>
      <span>Ambil Nomor Surat Keluar</span>
    </a>
  </div>
</section>

<!-- 3 KARTU KPI PEGAWAI -->
<section class="grid-3">
  <div class="kpi-card accent-blue">
    <div class="kpi-top">
      <span class="kpi-label">Total Nomor Saya</span>
      <span class="kpi-icon-badge blue"><?= icon_svg('send', 'icon-svg icon-sm') ?></span>
    </div>
    <div class="kpi-value"><?= (int) $totalSaya ?></div>
    <div class="kpi-sub">Naskah dinas keluar yang telah Anda ajukan</div>
  </div>

  <div class="kpi-card accent-gold">
    <div class="kpi-top">
      <span class="kpi-label">Akses Kode Klasifikasi</span>
      <span class="kpi-icon-badge gold"><?= icon_svg('shield', 'icon-svg icon-sm') ?></span>
    </div>
    <div class="kpi-value sm text-gold" style="margin-top:0.65rem;"><?= esc($aksesKodeLabel) ?></div>
    <div class="kpi-sub" style="margin-top:0.45rem;"><?= esc($aksesKodeSub) ?></div>
  </div>

  <div class="kpi-card accent-emerald">
    <div class="kpi-top">
      <span class="kpi-label">Status Penerbitan Nomor</span>
      <span class="kpi-icon-badge emerald"><?= icon_svg('check-circle', 'icon-svg icon-sm') ?></span>
    </div>
    <div class="kpi-value sm text-emerald" style="margin-top:0.65rem;">Otomatis &amp; Langsung Terbit</div>
    <div class="kpi-sub" style="margin-top:0.45rem;">Terhubung langsung ke notifikasi Admin TU</div>
  </div>
</section>

<!-- 2 SHORTCUT AKSI CEPAT -->
<section class="grid-2">
  <a href="<?= site_url('pegawai/ambil-nomor') ?>" class="shortcut-card">
    <div class="shortcut-left">
      <span class="shortcut-icon blue"><?= icon_svg('file-plus', 'icon-svg icon-lg') ?></span>
      <div>
        <div class="shortcut-title">Ambil Nomor Surat Keluar</div>
        <div class="shortcut-desc">Isi 8 parameter klasifikasi untuk menerbitkan nomor resmi otomatis</div>
      </div>
    </div>
    <span class="shortcut-chevron"><?= icon_svg('chevron-right') ?></span>
  </a>

  <a href="<?= site_url('pegawai/riwayat') ?>" class="shortcut-card">
    <div class="shortcut-left">
      <span class="shortcut-icon emerald"><?= icon_svg('history', 'icon-svg icon-lg') ?></span>
      <div>
        <div class="shortcut-title">Riwayat Pengajuan Saya</div>
        <div class="shortcut-desc">Lihat detail daftar nomor surat yang telah Anda terbitkan</div>
      </div>
    </div>
    <span class="shortcut-chevron"><?= icon_svg('chevron-right') ?></span>
  </a>
</section>

<!-- TABEL RIWAYAT PENGAJUAN TERAKHIR -->
<section class="panel-card gold-top">
  <div class="panel-head">
    <div>
      <h3>Riwayat Pengajuan Nomor Terakhir Anda</h3>
      <p>Klik baris surat untuk melihat rincian lengkap naskah dinas keluar.</p>
    </div>
    <a href="<?= site_url('pegawai/riwayat') ?>" class="link-btn blue" style="font-size:0.8rem;">Lihat Semua &rarr;</a>
  </div>

  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Nomor Naskah Dinas</th>
          <th>Tanggal</th>
          <th>Jenis Naskah</th>
          <th>Perihal &amp; Tujuan</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($recentRecords)): ?>
          <tr>
            <td colspan="4" style="text-align:center;padding:2.2rem;color:var(--text-muted);">
              Anda belum mengambil nomor surat keluar. Klik <strong>Ambil Nomor Surat Keluar</strong> untuk memulai.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($recentRecords as $item): ?>
            <tr class="clickable-row" onclick="openSuratKeluarDetail(<?= (int) $item['id'] ?>)">
              <td class="cell-nomor"><?= esc($item['nomor_naskah_jadi'] ?: '— Disposisi (Tanpa Nomor) —') ?></td>
              <td style="white-space:nowrap;"><?= esc($item['tanggal_surat']) ?></td>
              <td><span class="badge badge-jenis"><?= esc($item['jenis_naskah']) ?></span></td>
              <td>
                <div style="font-weight:600;color:var(--text-main);"><?= esc($item['perihal']) ?></div>
                <div class="cell-sub">Kepada: <?= esc($item['tujuan']) ?></div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<?= $this->endSection() ?>
