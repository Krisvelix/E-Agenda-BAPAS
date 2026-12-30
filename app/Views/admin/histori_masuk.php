<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- PAGE TITLE BAR (PERSIS GAMBAR 2.JPEG) -->
<div class="page-title-bar">
  <div>
    <div class="page-title-group">
      <h1>Histori &amp; Disposisi Register Masuk</h1>
      <span class="pill-year-gold">Tahun Buku <?= date('Y') ?></span>
    </div>
    <p class="page-title-sub">
      Halaman terpadu pencatatan 14 kolom surat masuk (sesuai Model Buku Agenda), pemantauan disposisi, dan riwayat agenda — Balai Pemasyarakatan Kelas I Bandar Lampung.
    </p>
  </div>
  <button type="button" class="btn btn-navy" onclick="openModalById('modal-input-masuk')">
    <?= icon_svg('plus', 'icon-svg icon-sm') ?>
    <span>Input Surat Masuk</span>
  </button>
</div>

<!-- KARTU TABEL TERPADU -->
<section class="panel-card gold-top">
  <div class="filter-toolbar">
    <div class="filter-pills">
      <strong style="font-size:0.88rem;margin-right:0.4rem;">Histori Register Masuk (<span id="count-histori-masuk"><?= count($suratMasuk) ?></span>)</strong>
      <?php
        $statuses = [
            'semua'             => 'Semua',
            'Belum Didisposisi' => 'Belum Didisposisi',
            'Didisposisi'       => 'Didisposisi',
            'Selesai'           => 'Selesai',
        ];
      ?>
      <?php foreach ($statuses as $val => $lbl): ?>
        <a
          href="<?= site_url('admin/histori-masuk?status=' . urlencode($val) . ($searchQuery !== '' ? '&q=' . urlencode($searchQuery) : '')) ?>"
          class="filter-pill <?= $filterStatus === $val ? 'active-navy' : '' ?>"
        ><?= esc($lbl) ?></a>
      <?php endforeach; ?>
    </div>

    <form method="get" action="<?= site_url('admin/histori-masuk') ?>" class="search-box" onsubmit="return false;">
      <input type="hidden" name="status" value="<?= esc($filterStatus) ?>">
      <span class="search-icon"><?= icon_svg('search', 'icon-svg icon-sm') ?></span>
      <input
        type="text"
        name="q"
        value="<?= esc($searchQuery) ?>"
        placeholder="Cari nomor surat, pengirim, perihal, disposisi..."
        autocomplete="off"
        data-live-search="#table-histori-masuk"
        data-live-count="#count-histori-masuk"
      >
    </form>
  </div>

  <div class="table-wrap">
    <table class="data-table" id="table-histori-masuk">
      <thead>
        <tr>
          <th>Tgl Terima</th>
          <th>No. Surat Asli &amp; Pengirim</th>
          <th>Perihal</th>
          <th>Disposisi Kepada</th>
          <th>Status Disposisi</th>
          <th style="text-align:right;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($suratMasuk)): ?>
          <tr><td colspan="6" style="text-align:center;padding:2.2rem;color:var(--text-muted);">Tidak ada data register surat masuk yang cocok.</td></tr>
        <?php else: ?>
          <?php foreach ($suratMasuk as $m): ?>
            <tr class="clickable-row" data-search-row onclick="openSuratMasukDetail(<?= (int) $m['id'] ?>)">
              <td style="white-space:nowrap;"><?= esc($m['tanggal_terima']) ?></td>
              <td>
                <div class="cell-nomor"><?= esc($m['nomor_surat_asli']) ?></div>
                <div class="cell-sub"><?= esc($m['pengirim']) ?></div>
              </td>
              <td>
                <div style="font-weight:600;color:var(--text-main);"><?= esc($m['perihal']) ?></div>
                <div class="cell-sub"><?= esc($m['kelompok']) ?> &bull; <?= esc($m['jenis_naskah']) ?> &bull; <?= esc($m['kode_klasifikasi']) ?></div>
              </td>
              <td><?= esc($m['disposisi_kepada'] ?: '-') ?></td>
              <td>
                <span class="badge <?= disposisi_badge_class($m['status_disposisi']) ?>">
                  <?= esc($m['status_disposisi']) ?>
                </span>
              </td>
              <td class="cell-actions" onclick="event.stopPropagation()">
                <button type="button" class="btn btn-sm btn-outline" onclick="openSuratMasukDetail(<?= (int) $m['id'] ?>)">Detail</button>
                <button type="button" class="btn btn-sm btn-soft-blue" onclick="openEditSuratMasuk(<?= (int) $m['id'] ?>)">Edit</button>
                <button type="button" class="btn btn-sm btn-soft-red" onclick="confirmDeleteAction('<?= site_url('admin/surat-masuk/delete/' . $m['id']) ?>', 'Hapus surat masuk <?= esc($m['nomor_surat_asli'], 'js') ?>?')">Hapus</button>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<!-- DATALIST MASTER KODE KLASIFIKASI (78 LEVEL-2 RESMI EXCEL) -->
<datalist id="datalist-klasifikasi-masuk">
  <?php foreach ($klasifikasiOptions as $opt): ?>
    <option value="<?= esc($opt['kode_klasifikasi'] . '.' . $opt['nomor_klasifikasi']) ?>">
      <?= esc($opt['kode_klasifikasi'] . ' ' . $opt['nomor_klasifikasi'] . ' — ' . $opt['nama_nomor'] . ' (' . $opt['nama_kode'] . ')') ?>
    </option>
  <?php endforeach; ?>
</datalist>

<!-- MODAL INPUT REGISTER MASUK 14 KOLOM (SESUAI SHEET REGISTRASI MASUK EXCEL) -->
<div id="modal-input-masuk" class="modal-backdrop <?= ! empty($openModal) ? 'open' : '' ?>" onclick="if(event.target===this) closeModalById('modal-input-masuk')">
  <div class="modal-box">
    <div class="modal-header navy">
      <div>
        <h3>Input Register Naskah Dinas Masuk (14 Kolom)</h3>
        <p>Dropdown Jenis Naskah otomatis terfilter sesuai Kelompok Naskah (6 Arahan, 5 Korespondensi, 15 Khusus).</p>
      </div>
      <button type="button" class="modal-close" onclick="closeModalById('modal-input-masuk')"><?= icon_svg('x', 'icon-svg icon-sm') ?></button>
    </div>

    <form method="post" action="<?= site_url('admin/surat-masuk/store') ?>">
      <?= csrf_field() ?>
      <div class="modal-body">
        <div class="form-grid-3">
          <div>
            <label class="form-label" for="im-tgl-terima">1. Tanggal Diterima *</label>
            <input type="date" id="im-tgl-terima" name="tanggal_terima" class="form-control" value="<?= date('Y-m-d') ?>" required>
          </div>
          <div>
            <label class="form-label" for="im-kelompok">2. Kelompok Naskah *</label>
            <select id="im-kelompok" name="kelompok" class="form-control scrollable-select" data-cascade-jenis="#im-jenis" required>
              <option value="">-- Pilih Kelompok --</option>
              <?php foreach ($kelompokList as $kel): ?>
                <option value="<?= esc($kel) ?>" <?= $kel === 'Korespondensi' ? 'selected' : '' ?>><?= esc($kel) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="form-label" for="im-jenis">3. Jenis Naskah Dinas *</label>
            <select id="im-jenis" name="jenis_naskah" class="form-control scrollable-select" required>
              <?php foreach (($jenisByKelompok['Korespondensi'] ?? []) as $jn): ?>
                <option value="<?= esc($jn) ?>" <?= $jn === 'Surat Dinas' ? 'selected' : '' ?>><?= esc($jn) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="span-2">
            <label class="form-label" for="im-pengirim">4. Asal / Pengirim Surat *</label>
            <input type="text" id="im-pengirim" name="pengirim" class="form-control" placeholder="Contoh: Kantor Wilayah Ditjenpas Lampung" required>
          </div>
          <div>
            <label class="form-label" for="im-no-asli">5. Nomor Surat Pengirim *</label>
            <input type="text" id="im-no-asli" name="nomor_surat_asli" class="form-control font-mono" placeholder="W.9-UM.01.01-212" required>
          </div>

          <div>
            <label class="form-label" for="im-tgl-surat">6. Tanggal Surat *</label>
            <input type="date" id="im-tgl-surat" name="tanggal_surat" class="form-control" value="<?= date('Y-m-d') ?>" required>
          </div>
          <div>
            <label class="form-label" for="im-klas">8. Kode Klasifikasi *</label>
            <input type="text" id="im-klas" name="kode_klasifikasi" list="datalist-klasifikasi-masuk" class="form-control font-mono" value="UM.01" placeholder="Pilih atau ketik (mis. PK.07 / UM.01)" required>
          </div>
          <div>
            <label class="form-label" for="im-keamanan">9. Sifat / Keamanan *</label>
            <select id="im-keamanan" name="keamanan" class="form-control scrollable-select" required>
              <option value="B">B — Biasa</option>
              <option value="S">S — Segera</option>
              <option value="SS">SS — Sangat Segera</option>
              <option value="R">R — Rahasia</option>
              <option value="SR">SR — Sangat Rahasia</option>
            </select>
          </div>

          <div class="span-3">
            <label class="form-label" for="im-perihal">7. Perihal Surat Masuk *</label>
            <input type="text" id="im-perihal" name="perihal" class="form-control" placeholder="Ringkasan isi pokok surat masuk" required>
          </div>

          <div>
            <label class="form-label" for="im-disposisi">10. Disposisi Kepada *</label>
            <input type="text" id="im-disposisi" name="disposisi_kepada" class="form-control" placeholder="Contoh: Kasi Bimbingan Klien Dewasa" required>
          </div>
          <div>
            <label class="form-label" for="im-tindak">11. Tindak Lanjut *</label>
            <input type="text" id="im-tindak" name="tindak_lanjut" class="form-control" placeholder="Instruksi tindak lanjut pimpinan" required>
          </div>
          <div>
            <label class="form-label" for="im-status">12. Status *</label>
            <select id="im-status" name="status_disposisi" class="form-control scrollable-select" required>
              <option value="Belum Didisposisi">Belum Didisposisi</option>
              <option value="Didisposisi">Didisposisi</option>
              <option value="Selesai">Selesai</option>
            </select>
          </div>

          <div class="span-2">
            <label class="form-label" for="im-tautan">13. Tautan / File Dokumen (Opsional)</label>
            <input type="text" id="im-tautan" name="tautan_dokumen" class="form-control" placeholder="Nama berkas arsip digital atau lokasi folder lokal">
          </div>
          <div>
            <label class="form-label" for="im-keterangan">14. Keterangan (Opsional)</label>
            <input type="text" id="im-keterangan" name="keterangan" class="form-control" placeholder="Catatan tambahan / lampiran">
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModalById('modal-input-masuk')">Batal</button>
        <button type="submit" class="btn btn-navy">Simpan Register Masuk</button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL EDIT REGISTER MASUK & PEMBARUAN DISPOSISI (14 KOLOM) -->
<div id="modal-edit-masuk" class="modal-backdrop" onclick="if(event.target===this) closeModalById('modal-edit-masuk')">
  <div class="modal-box">
    <div class="modal-header navy">
      <div>
        <h3>Edit Register Masuk &amp; Pembaruan Disposisi (14 Kolom)</h3>
        <p>Perbarui metadata 14 kolom dan status tindak lanjut disposisi.</p>
      </div>
      <button type="button" class="modal-close" onclick="closeModalById('modal-edit-masuk')"><?= icon_svg('x', 'icon-svg icon-sm') ?></button>
    </div>

    <form id="form-edit-masuk" method="post" action="">
      <?= csrf_field() ?>
      <div class="modal-body">
        <div class="form-grid-3">
          <div>
            <label class="form-label" for="em-tgl-terima">1. Tanggal Diterima *</label>
            <input type="date" id="em-tgl-terima" name="tanggal_terima" class="form-control" required>
          </div>
          <div>
            <label class="form-label" for="em-kelompok">2. Kelompok Naskah *</label>
            <select id="em-kelompok" name="kelompok" class="form-control scrollable-select" data-cascade-jenis="#em-jenis" required>
              <?php foreach ($kelompokList as $kel): ?>
                <option value="<?= esc($kel) ?>"><?= esc($kel) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label class="form-label" for="em-jenis">3. Jenis Naskah Dinas *</label>
            <select id="em-jenis" name="jenis_naskah" class="form-control scrollable-select" required></select>
          </div>

          <div class="span-2">
            <label class="form-label" for="em-pengirim">4. Asal / Pengirim *</label>
            <input type="text" id="em-pengirim" name="pengirim" class="form-control" required>
          </div>
          <div>
            <label class="form-label" for="em-no-asli">5. Nomor Surat Pengirim *</label>
            <input type="text" id="em-no-asli" name="nomor_surat_asli" class="form-control font-mono" required>
          </div>

          <div>
            <label class="form-label" for="em-tgl-surat">6. Tanggal Surat *</label>
            <input type="date" id="em-tgl-surat" name="tanggal_surat" class="form-control" required>
          </div>
          <div>
            <label class="form-label" for="em-klas">8. Kode Klasifikasi *</label>
            <input type="text" id="em-klas" name="kode_klasifikasi" list="datalist-klasifikasi-masuk" class="form-control font-mono" required>
          </div>
          <div>
            <label class="form-label" for="em-keamanan">9. Sifat / Keamanan *</label>
            <select id="em-keamanan" name="keamanan" class="form-control scrollable-select" required>
              <option value="B">B — Biasa</option>
              <option value="S">S — Segera</option>
              <option value="SS">SS — Sangat Segera</option>
              <option value="R">R — Rahasia</option>
              <option value="SR">SR — Sangat Rahasia</option>
            </select>
          </div>

          <div class="span-3">
            <label class="form-label" for="em-perihal">7. Perihal Surat Masuk *</label>
            <input type="text" id="em-perihal" name="perihal" class="form-control" required>
          </div>

          <div>
            <label class="form-label" for="em-disposisi">10. Disposisi Kepada *</label>
            <input type="text" id="em-disposisi" name="disposisi_kepada" class="form-control" required>
          </div>
          <div>
            <label class="form-label" for="em-tindak">11. Tindak Lanjut *</label>
            <input type="text" id="em-tindak" name="tindak_lanjut" class="form-control" required>
          </div>
          <div>
            <label class="form-label" for="em-status">12. Status *</label>
            <select id="em-status" name="status_disposisi" class="form-control scrollable-select" required>
              <option value="Belum Didisposisi">Belum Didisposisi</option>
              <option value="Didisposisi">Didisposisi</option>
              <option value="Selesai">Selesai</option>
            </select>
          </div>

          <div class="span-2">
            <label class="form-label" for="em-tautan">13. Tautan / File Dokumen</label>
            <input type="text" id="em-tautan" name="tautan_dokumen" class="form-control">
          </div>
          <div>
            <label class="form-label" for="em-keterangan">14. Keterangan</label>
            <input type="text" id="em-keterangan" name="keterangan" class="form-control">
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModalById('modal-edit-masuk')">Batal</button>
        <button type="submit" class="btn btn-navy">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  window.EAGENDA_JENIS_MAP = <?= json_encode($jenisByKelompok, JSON_UNESCAPED_UNICODE) ?>;
</script>
<?= $this->endSection() ?>
