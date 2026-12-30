<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<section class="panel-card gold-top">
  <div class="filter-toolbar">
    <div class="filter-pills">
      <span style="font-size:0.78rem;font-weight:700;color:var(--text-muted);margin-right:0.25rem;">Filter Bidang:</span>
      <a href="<?= site_url('admin/histori-keluar?bidang=semua' . ($searchQuery !== '' ? '&q=' . urlencode($searchQuery) : '')) ?>"
         class="filter-pill <?= $filterBidang === 'semua' ? 'active-navy' : '' ?>">Semua (<?= (int) $totalSemua ?>)</a>
      <a href="<?= site_url('admin/histori-keluar?bidang=teknisi_pk' . ($searchQuery !== '' ? '&q=' . urlencode($searchQuery) : '')) ?>"
         class="filter-pill <?= $filterBidang === 'teknisi_pk' ? 'active-blue' : '' ?>">Teknis (PK)</a>
      <a href="<?= site_url('admin/histori-keluar?bidang=umum' . ($searchQuery !== '' ? '&q=' . urlencode($searchQuery) : '')) ?>"
         class="filter-pill <?= $filterBidang === 'umum' ? 'active-emerald' : '' ?>">Bagian Umum</a>
    </div>

    <form method="get" action="<?= site_url('admin/histori-keluar') ?>" class="search-box" onsubmit="return false;">
      <input type="hidden" name="bidang" value="<?= esc($filterBidang) ?>">
      <span class="search-icon"><?= icon_svg('search', 'icon-svg icon-sm') ?></span>
      <input
        type="text"
        name="q"
        value="<?= esc($searchQuery) ?>"
        placeholder="Cari nomor, perihal, tujuan, atau pengambil..."
        autocomplete="off"
        data-live-search="#table-histori-keluar"
      >
    </form>
  </div>

  <div class="table-wrap">
    <table class="data-table" id="table-histori-keluar">
      <thead>
        <tr>
          <th>Nomor Naskah Dinas</th>
          <th>Tanggal</th>
          <th>Perihal &amp; Tujuan</th>
          <th>Pengambil Nomor</th>
          <th style="text-align:right;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($suratKeluar)): ?>
          <tr><td colspan="5" style="text-align:center;padding:2.2rem;color:var(--text-muted);">Belum ada data register surat keluar untuk filter ini.</td></tr>
        <?php else: ?>
          <?php foreach ($suratKeluar as $item): ?>
            <tr class="clickable-row" data-search-row onclick="openSuratKeluarDetail(<?= (int) $item['id'] ?>)">
              <td class="cell-nomor"><?= esc($item['nomor_naskah_jadi'] ?: '— Disposisi —') ?></td>
              <td style="white-space:nowrap;"><?= esc($item['tanggal_surat']) ?></td>
              <td>
                <div style="font-weight:600;color:var(--text-main);"><?= esc($item['perihal']) ?></div>
                <div class="cell-sub">Kepada: <?= esc($item['tujuan']) ?></div>
              </td>
              <td style="white-space:nowrap;">
                <div style="font-weight:600;color:var(--text-main);"><?= esc($item['pemohon_nama'] ?? '-') ?></div>
                <div style="margin-top:3px;">
                  <span class="badge <?= role_badge_class($item['role_pemohon'] ?? 'umum') ?>">
                    <?= esc(role_label($item['role_pemohon'] ?? 'umum')) ?>
                  </span>
                </div>
              </td>
              <td class="cell-actions" onclick="event.stopPropagation()">
                <button type="button" class="btn btn-sm btn-outline" onclick="openSuratKeluarDetail(<?= (int) $item['id'] ?>)">Detail</button>
                <button type="button" class="btn btn-sm btn-soft-red" onclick="confirmDeleteAction('<?= site_url('admin/surat-keluar/delete/' . $item['id']) ?>', 'Apakah Anda yakin ingin menghapus register keluar <?= esc($item['nomor_naskah_jadi'] ?: 'Disposisi', 'js') ?>?')">Hapus</button>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<?= $this->endSection() ?>
