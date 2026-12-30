<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- FILTER PANEL (DISEMBUNYIKAN SAAT PRINT PDF) -->
<section class="panel-card gold-top no-print">
  <div class="panel-head">
    <div>
      <h3>Filter Buku Agenda Resmi</h3>
      <p>Pilih jenis buku agenda, bidang (untuk Register Keluar), dan tahun buku sebelum mencetak atau menyimpan sebagai PDF.</p>
    </div>
    <button type="button" class="btn btn-navy" onclick="window.print()">
      <?= icon_svg('printer', 'icon-svg icon-sm') ?>
      <span>Cetak / Simpan PDF</span>
    </button>
  </div>

  <div class="panel-body">
    <form method="get" action="<?= site_url('admin/cetak-pdf') ?>" class="form-grid-3">
      <div class="form-group" style="margin-bottom:0;">
        <label class="form-label" for="cp-jenis">Jenis Buku Agenda</label>
        <select id="cp-jenis" name="jenis" class="form-control" onchange="this.form.submit()">
          <option value="keluar" <?= $printType === 'keluar' ? 'selected' : '' ?>>Register Naskah Dinas Keluar</option>
          <option value="masuk" <?= $printType === 'masuk' ? 'selected' : '' ?>>Register Naskah Dinas Masuk</option>
        </select>
      </div>

      <?php if ($printType === 'keluar'): ?>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label" for="cp-bidang">Filter Bidang</label>
          <select id="cp-bidang" name="bidang" class="form-control" onchange="this.form.submit()">
            <option value="semua" <?= $printBidang === 'semua' ? 'selected' : '' ?>>Semua Bidang (PK &amp; Umum)</option>
            <option value="teknisi_pk" <?= $printBidang === 'teknisi_pk' ? 'selected' : '' ?>>Bidang Teknis Pemasyarakatan (PK)</option>
            <option value="umum" <?= $printBidang === 'umum' ? 'selected' : '' ?>>Bagian Administrasi Umum (Non-PK)</option>
          </select>
        </div>
      <?php else: ?>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Cakupan Data</label>
          <input type="text" class="form-control" value="Seluruh Register Surat Masuk" readonly>
        </div>
      <?php endif; ?>

      <div class="form-group" style="margin-bottom:0;">
        <label class="form-label" for="cp-tahun">Tahun Buku Agenda</label>
        <?php $curYear = (int) date('Y'); ?>
        <select id="cp-tahun" name="tahun" class="form-control" onchange="this.form.submit()">
          <?php for ($y = $curYear + 1; $y >= $curYear - 2; $y--): ?>
            <option value="<?= $y ?>" <?= (string) $printYear === (string) $y ? 'selected' : '' ?>>Tahun <?= $y ?></option>
          <?php endfor; ?>
        </select>
      </div>
    </form>
  </div>
</section>

<!-- LEMBAR PRATINJAU A4 RESMI BERKOP INSTANSI & PITA TAPIS -->
<?php
  $judulBidang = '';
  if ($printType === 'keluar') {
      if ($printBidang === 'teknisi_pk') {
          $judulBidang = ' — BIDANG TEKNIS (PK)';
      } elseif ($printBidang === 'umum') {
          $judulBidang = ' — BAGIAN UMUM (NON-PK)';
      }
  }
  $judulBuku = $printType === 'keluar'
      ? 'BUKU AGENDA REGISTER NASKAH DINAS KELUAR' . $judulBidang . ' TAHUN ' . $printYear
      : 'BUKU AGENDA REGISTER NASKAH DINAS MASUK TAHUN ' . $printYear;
?>
<article class="print-sheet">
  <div class="print-tapis-ribbon"></div>
  <div class="print-sheet-body">
    <header class="print-kop">
      <div class="k1">KEMENTERIAN IMIGRASI DAN PEMASYARAKATAN REPUBLIK INDONESIA</div>
      <div class="k2">KANTOR WILAYAH DIREKTORAT JENDERAL PEMASYARAKATAN LAMPUNG</div>
      <div class="k3">BALAI PEMASYARAKATAN KELAS I BANDAR LAMPUNG</div>
      <div class="k4">Jl. Pramuka No. 12, Rajabasa, Kota Bandar Lampung, Lampung 35144 &bull; Laman: bapasbandarlampung.kemenimipas.go.id</div>
    </header>

    <h2 class="print-title"><?= esc($judulBuku) ?></h2>

    <div class="table-wrap">
      <?php if ($printType === 'keluar'): ?>
        <table class="print-table">
          <thead>
            <tr>
              <th style="width:5%;text-align:center;">No</th>
              <th style="width:22%;">Nomor Naskah Dinas</th>
              <th style="width:11%;">Tanggal</th>
              <th style="width:14%;">Jenis Naskah</th>
              <th style="width:28%;">Perihal</th>
              <th style="width:20%;">Tujuan</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($rows)): ?>
              <tr>
                <td colspan="6" style="text-align:center;padding:1.5rem;color:#64748B;">
                  Tidak ada data agenda untuk filter yang dipilih.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($rows as $idx => $r): ?>
                <tr>
                  <td style="text-align:center;"><?= $idx + 1 ?></td>
                  <td class="font-mono" style="font-weight:700;"><?= esc($r['nomor_naskah_jadi'] ?: '— Disposisi —') ?></td>
                  <td style="white-space:nowrap;"><?= esc($r['tanggal_surat']) ?></td>
                  <td><?= esc($r['jenis_naskah']) ?></td>
                  <td><?= esc($r['perihal']) ?></td>
                  <td><?= esc($r['tujuan']) ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      <?php else: ?>
        <table class="print-table">
          <thead>
            <tr>
              <th style="width:5%;text-align:center;">No</th>
              <th style="width:12%;">Tanggal Terima</th>
              <th style="width:18%;">Nomor Surat Asal</th>
              <th style="width:18%;">Pengirim</th>
              <th style="width:29%;">Perihal</th>
              <th style="width:18%;">Disposisi Kepada</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($rows)): ?>
              <tr>
                <td colspan="6" style="text-align:center;padding:1.5rem;color:#64748B;">
                  Tidak ada data agenda untuk filter yang dipilih.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($rows as $idx => $r): ?>
                <tr>
                  <td style="text-align:center;"><?= $idx + 1 ?></td>
                  <td style="white-space:nowrap;"><?= esc($r['tanggal_terima']) ?></td>
                  <td class="font-mono" style="font-weight:700;"><?= esc($r['nomor_surat_asli']) ?></td>
                  <td><?= esc($r['pengirim']) ?></td>
                  <td><?= esc($r['perihal']) ?></td>
                  <td><?= esc($r['disposisi_kepada'] ?: '-') ?></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>

    <div class="print-sign">
      <div class="print-sign-box">
        <div>Bandar Lampung, <?= esc(format_tgl_indo(date('Y-m-d'))) ?></div>
        <div style="margin-top:3px;font-weight:700;"><?= esc($adminSigner['jabatan'] ?? 'Kepala Urusan Tata Usaha') ?></div>
        <div class="print-sign-space"></div>
        <div style="font-weight:800;text-decoration:underline;"><?= esc($adminSigner['nama'] ?? '-') ?></div>
        <div class="font-mono" style="font-size:0.72rem;margin-top:2px;">NIP. <?= esc($adminSigner['nip'] ?? '-') ?></div>
      </div>
    </div>
  </div>
</article>

<?= $this->endSection() ?>
