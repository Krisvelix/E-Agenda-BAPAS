<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="panel-card gold-top">
  <div class="panel-head">
    <div>
      <h3>Daftar Riwayat Pengajuan Nomor Saya (<span id="count-riwayat-saya"><?= count($myList) ?></span> Naskah)</h3>
      <p>Halaman ini menampilkan naskah dinas keluar yang diajukan oleh akun Anda. Penghapusan data hanya dapat dilakukan oleh Admin Tata Usaha.</p>
    </div>
    <div style="display:flex;align-items:center;gap:0.65rem;flex-wrap:wrap;">
      <div class="search-box">
        <span class="search-icon"><?= icon_svg('search', 'icon-svg icon-sm') ?></span>
        <input
          type="text"
          placeholder="Cari nomor, tanggal, jenis, atau perihal..."
          autocomplete="off"
          data-live-search="#table-riwayat-saya"
          data-live-count="#count-riwayat-saya"
        >
      </div>
      <a href="<?= site_url('pegawai/ambil-nomor') ?>" class="btn btn-navy">
        <?= icon_svg('plus', 'icon-svg icon-sm') ?>
        <span>Ambil Nomor Baru</span>
      </a>
    </div>
  </div>

  <div class="table-wrap">
    <table class="data-table" id="table-riwayat-saya">
      <thead>
        <tr>
          <th>Nomor Naskah Dinas</th>
          <th>Tanggal</th>
          <th>Jenis Naskah</th>
          <th>Perihal &amp; Tujuan</th>
          <th style="text-align:right;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($myList)): ?>
          <tr>
            <td colspan="5" style="text-align:center;padding:2.2rem;color:var(--text-muted);">
              Belum ada riwayat pengajuan nomor keluar. Klik <strong>Ambil Nomor Baru</strong> untuk menerbitkan nomor resmi.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($myList as $item): ?>
            <tr class="clickable-row" data-search-row onclick="openSuratKeluarDetail(<?= (int) $item['id'] ?>)">
              <td class="cell-nomor"><?= esc($item['nomor_naskah_jadi'] ?: '— Disposisi (Tanpa Nomor) —') ?></td>
              <td style="white-space:nowrap;"><?= esc($item['tanggal_surat']) ?></td>
              <td><span class="badge badge-jenis"><?= esc($item['jenis_naskah']) ?></span></td>
              <td>
                <div style="font-weight:600;color:var(--text-main);"><?= esc($item['perihal']) ?></div>
                <div class="cell-sub">Kepada: <?= esc($item['tujuan']) ?></div>
              </td>
              <td class="cell-actions" onclick="event.stopPropagation()">
                <button type="button" class="btn btn-sm btn-outline" onclick="openSuratKeluarDetail(<?= (int) $item['id'] ?>)">Detail</button>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<?= $this->endSection() ?>
