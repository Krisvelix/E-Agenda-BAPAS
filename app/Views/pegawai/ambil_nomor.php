<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
  $isTeknisi = ($currentUser['role'] ?? '') === 'teknisi_pk';
  $scopeText = $isTeknisi
      ? 'Akun Anda berstatus <strong>User Teknis (PK)</strong> sehingga dropdown klasifikasi otomatis difilter khusus kode substantif Pemasyarakatan <strong>PK</strong> (PK 01 – PK 11).'
      : 'Akun Anda berstatus <strong>User Umum</strong> sehingga dropdown klasifikasi otomatis difilter khusus kode fasilitatif <strong>Non-PK</strong> (PR, KU, OT, SA, PB, KS, HK, UM, PW, TI).';
?>

<div class="info-callout">
  <?= icon_svg('info', 'icon-svg') ?>
  <div>
    <strong>Panduan Penomoran Otomatis (8 Parameter Wajib):</strong>
    <?= $scopeText ?>
    Nomor urut agenda akan otomatis dihitung berdasarkan tahun &amp; kelompok jenis naskah setelah 8 parameter terisi lengkap. Khusus jenis <strong>Disposisi</strong>, nomor surat otomatis dikosongkan sesuai pedoman Tata Naskah Dinas.
  </div>
</div>

<section class="panel-card gold-top">
  <div class="panel-head">
    <div>
      <h3>Formulir Pengambilan Nomor Register Keluar</h3>
      <p>Lengkapi Bagian A (8 Parameter Penomoran) lalu Bagian B (Rincian Naskah Dinas).</p>
    </div>
    <a href="<?= site_url('pegawai/riwayat') ?>" class="btn btn-sm btn-outline">Lihat Riwayat Saya</a>
  </div>

  <form method="post" action="<?= site_url('pegawai/ambil-nomor') ?>" id="form-ambil-nomor">
    <?= csrf_field() ?>
    <div class="panel-body">
      <h4 style="margin:0 0 0.85rem;font-size:0.84rem;font-weight:800;color:var(--navy-deep);text-transform:uppercase;letter-spacing:0.04em;">
        Bagian A — 8 Parameter Penomoran Otomatis
      </h4>

      <div class="form-grid-4">
        <div class="form-group">
          <label class="form-label" for="fn-tanggal">1. Tanggal Surat <span style="color:var(--red);">*</span></label>
          <input type="date" id="fn-tanggal" name="tanggal_surat" class="form-control" required value="<?= esc(old('tanggal_surat') ?: date('Y-m-d')) ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="fn-kelompok">2. Kelompok Naskah <span style="color:var(--red);">*</span></label>
          <select id="fn-kelompok" name="kelompok" class="form-control scrollable-select" required>
            <option value="">-- Pilih Kelompok --</option>
            <?php foreach ($kelompokList as $kel): ?>
              <option value="<?= esc($kel) ?>"><?= esc($kel) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="fn-jenis">3. Jenis Naskah Dinas <span style="color:var(--red);">*</span></label>
          <select id="fn-jenis" name="jenis_naskah" class="form-control scrollable-select" required disabled>
            <option value="">-- Pilih Kelompok Dahulu --</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="fn-unit">4. Kode Unit Kerja <span style="color:var(--red);">*</span></label>
          <input type="text" id="fn-unit" name="kode_unit" class="form-control font-mono" required value="<?= esc(old('kode_unit') ?: 'WP.9.PAS.17') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="fn-kode-klas">5. Kode Klasifikasi <span style="color:var(--red);">*</span></label>
          <select id="fn-kode-klas" name="kode_klasifikasi" class="form-control scrollable-select" required>
            <option value="">-- Pilih Kode --</option>
            <?php foreach ($kodeList as $k): ?>
              <option value="<?= esc($k['kode_klasifikasi']) ?>">
                <?= esc($k['kode_klasifikasi']) ?> — <?= esc($k['nama_kode']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="fn-nomor-klas">6. Nomor Klasifikasi <span style="color:var(--red);">*</span></label>
          <select id="fn-nomor-klas" name="nomor_klasifikasi" class="form-control scrollable-select" required disabled>
            <option value="">-- Pilih Kode Dahulu --</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="fn-subnomor">7. Subnomor Klasifikasi <span style="color:var(--red);">*</span></label>
          <select id="fn-subnomor" name="subnomor" class="form-control scrollable-select" required disabled>
            <option value="">-- Pilih Nomor Dahulu --</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="fn-keamanan">8. Derajat Keamanan <span style="color:var(--red);">*</span></label>
          <select id="fn-keamanan" name="keamanan" class="form-control scrollable-select" required>
            <option value="">-- Pilih Keamanan --</option>
            <?php foreach ($keamananList as $km): ?>
              <option value="<?= esc($km['kode']) ?>"><?= esc($km['label']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <!-- LIVE PREVIEW NOMOR NASKAH DINAS -->
      <div id="live-preview-box" class="live-preview-box">
        <span>Lengkapi seluruh <strong>8 parameter</strong> di atas untuk menampilkan nomor urut otomatis dan pratinjau nomor naskah dinas.</span>
      </div>

      <hr style="border:none;border-top:1px solid var(--border);margin:1.25rem 0;">

      <h4 style="margin:0 0 0.85rem;font-size:0.84rem;font-weight:800;color:var(--navy-deep);text-transform:uppercase;letter-spacing:0.04em;">
        Bagian B — Rincian Isi Naskah Dinas
      </h4>

      <div class="form-grid-2">
        <div class="form-group span-2">
          <label class="form-label" for="fn-perihal">Perihal / Ringkasan Isi Naskah <span style="color:var(--red);">*</span></label>
          <input type="text" id="fn-perihal" name="perihal" class="form-control" required value="<?= esc(old('perihal') ?? '') ?>" placeholder="Contoh: Pengiriman Laporan Penelitian Kemasyarakatan (Litmas) Klien Dewasa">
        </div>

        <div class="form-group">
          <label class="form-label" for="fn-tujuan">Tujuan / Kepada <span style="color:var(--red);">*</span></label>
          <input type="text" id="fn-tujuan" name="tujuan" class="form-control" required value="<?= esc(old('tujuan') ?? '') ?>" placeholder="Contoh: Kepala Lapas Kelas I Bandar Lampung">
        </div>

        <div class="form-group">
          <label class="form-label" for="fn-ttd">Pejabat Penandatangan</label>
          <input type="text" id="fn-ttd" name="penandatangan" class="form-control" value="<?= esc(old('penandatangan') ?: 'Kepala Balai Pemasyarakatan Kelas I Bandar Lampung') ?>">
        </div>

        <div class="form-group span-2" style="margin-bottom:0;">
          <label class="form-label" for="fn-ket">Keterangan Tambahan (Opsional)</label>
          <textarea id="fn-ket" name="keterangan" rows="2" class="form-control" placeholder="Catatan lampiran, nomor berkas, atau keterangan lainnya..."><?= esc(old('keterangan') ?? '') ?></textarea>
        </div>
      </div>
    </div>

    <div class="panel-foot">
      <a href="<?= site_url('pegawai/dashboard') ?>" class="btn btn-outline">Batal</a>
      <button type="submit" class="btn btn-navy">
        <?= icon_svg('check-circle', 'icon-svg icon-sm') ?>
        <span>Simpan &amp; Terbitkan Nomor</span>
      </button>
    </div>
  </form>
</section>

<?= $this->endSection() ?>
