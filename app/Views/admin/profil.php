<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
  $hasCustomPhoto = ! empty($currentUser['foto_profil']) && is_file(FCPATH . ltrim($currentUser['foto_profil'], '/'));
  $photoUrl       = $hasCustomPhoto ? base_url($currentUser['foto_profil']) : '';
  $activeTab      = ($activeTab ?? 'biodata') === 'password' ? 'password' : 'biodata';
?>

<!-- FORM TERSEMBUNYI UNGGAH FOTO PROFIL -->
<form method="post" action="<?= site_url('profil/foto') ?>" enctype="multipart/form-data" id="form-upload-photo" style="display:none;">
  <?= csrf_field() ?>
  <input type="file" id="input-foto-profil" name="foto_profil" accept=".jpg,.jpeg,.png,.webp" onchange="if(this.files.length) document.getElementById('form-upload-photo').submit();">
</form>

<div class="admin-profile-wrap">
  <!-- CARD 1: INFORMASI RINGKAS AKUN (ATAS) -->
  <section class="panel-card profile-summary-card">
    <div class="profile-summary-body">
      <div class="profile-summary-left">
        <button
          type="button"
          onclick="openModalById('modal-photo-lightbox')"
          title="Klik untuk melihat foto profil"
          class="profile-initials-circle"
        >
          <?php if ($hasCustomPhoto): ?>
            <img src="<?= $photoUrl ?>" alt="Foto Profil <?= esc($currentUser['nama']) ?>">
          <?php else: ?>
            <span><?= esc(user_initials($currentUser['nama'])) ?></span>
          <?php endif; ?>
        </button>

        <div>
          <div class="profile-name-row">
            <h2 class="profile-name-heading"><?= esc($currentUser['nama']) ?></h2>
            <span class="badge badge-role-admin"><?= esc(role_label($currentUser['role'])) ?></span>
          </div>
          <div class="profile-job-text"><?= esc($currentUser['jabatan']) ?></div>
          <div class="profile-meta-line font-mono">
            NIP. <?= esc($currentUser['nip']) ?> &bull; Username: @<?= esc($currentUser['username']) ?>
          </div>
        </div>
      </div>

      <div class="profile-summary-actions">
        <button type="button" class="btn btn-outline profile-action-btn" onclick="openModalById('modal-photo-lightbox')">
          Lihat Foto
        </button>
        <button type="button" class="btn btn-blue profile-action-btn" onclick="document.getElementById('input-foto-profil').click()">
          Unggah Foto
        </button>
      </div>
    </div>
  </section>

  <!-- CARD 2: NAVIGASI TAB SEGMENTED CONTROL (TENGAH) -->
  <div class="profile-tabs segmented-bar" role="tablist" aria-label="Pengaturan Akun Admin TU">
    <button
      type="button"
      role="tab"
      id="tab-btn-biodata"
      aria-selected="<?= $activeTab === 'biodata' ? 'true' : 'false' ?>"
      class="profile-tab-btn <?= $activeTab === 'biodata' ? 'active' : '' ?>"
      onclick="switchProfileTab('biodata')"
    >
      Edit Profil &amp; Jabatan
    </button>
    <button
      type="button"
      role="tab"
      id="tab-btn-password"
      aria-selected="<?= $activeTab === 'password' ? 'true' : 'false' ?>"
      class="profile-tab-btn <?= $activeTab === 'password' ? 'active' : '' ?>"
      onclick="switchProfileTab('password')"
    >
      Ubah Kata Sandi Admin
    </button>
  </div>

  <!-- CARD 3A: FORM EDIT BIODATA & IDENTITAS ADMIN TATA USAHA -->
  <section
    class="panel-card gold-top profile-form-card"
    id="tab-panel-biodata"
    role="tabpanel"
    aria-labelledby="tab-btn-biodata"
    style="<?= $activeTab === 'biodata' ? '' : 'display:none;' ?>"
  >
    <form method="post" action="<?= site_url('profil/update') ?>">
      <?= csrf_field() ?>
      <div class="profile-form-inner">
        <div class="profile-form-header">
          <h3>Edit Biodata &amp; Identitas Admin Tata Usaha</h3>
          <p>Perubahan nama, NIP, dan jabatan langsung diperbarui pada blok tanda tangan laporan PDF.</p>
        </div>

        <div class="form-grid-2 profile-input-grid">
          <div class="form-group">
            <label class="form-label" for="pr-nama">Nama Lengkap &amp; Gelar <span style="color:var(--red);">*</span></label>
            <input type="text" id="pr-nama" name="nama" class="form-control" required value="<?= esc($currentUser['nama']) ?>">
          </div>

          <div class="form-group">
            <label class="form-label" for="pr-username">Username Login <span style="color:var(--red);">*</span></label>
            <input type="text" id="pr-username" name="username" class="form-control font-mono" required value="<?= esc($currentUser['username']) ?>">
          </div>

          <div class="form-group">
            <label class="form-label" for="pr-nip">NIP Pegawai <span style="color:var(--red);">*</span></label>
            <input type="text" id="pr-nip" name="nip" class="form-control font-mono" required value="<?= esc($currentUser['nip']) ?>">
          </div>

          <div class="form-group">
            <label class="form-label" for="pr-jabatan">Jabatan Struktural / Tugas <span style="color:var(--red);">*</span></label>
            <input type="text" id="pr-jabatan" name="jabatan" class="form-control" required value="<?= esc($currentUser['jabatan']) ?>">
          </div>
        </div>

        <div class="profile-form-actions">
          <a href="<?= site_url('admin/dashboard') ?>" class="btn btn-outline profile-submit-btn">Kembali ke Dashboard</a>
          <button type="submit" class="btn btn-navy profile-submit-btn">Simpan Perubahan Profil</button>
        </div>
      </div>
    </form>
  </section>

  <!-- CARD 3B: FORM UBAH KATA SANDI ADMIN TATA USAHA -->
  <section
    class="panel-card gold-top profile-form-card"
    id="tab-panel-password"
    role="tabpanel"
    aria-labelledby="tab-btn-password"
    style="<?= $activeTab === 'password' ? '' : 'display:none;' ?>"
  >
    <form method="post" action="<?= site_url('profil/password') ?>">
      <?= csrf_field() ?>
      <div class="profile-form-inner">
        <div class="profile-form-header">
          <h3>Ubah Kata Sandi Admin Tata Usaha</h3>
          <p>Form terpisah untuk memperbarui kata sandi masuk akun Admin TU.</p>
        </div>

        <div class="form-group" style="margin-bottom:1.1rem;">
          <label class="form-label" for="pw-old">Kata Sandi Lama <span style="color:var(--red);">*</span></label>
          <div class="input-wrap">
            <input
              type="password"
              id="pw-old"
              name="old_password"
              class="form-control has-right"
              required
              placeholder="Masukkan kata sandi Admin saat ini"
            >
            <button type="button" class="input-eye-btn" onclick="togglePasswordField('pw-old', this)" aria-label="Tampilkan sandi lama">
              <span class="eye-show"><?= icon_svg('eye', 'icon-svg icon-sm') ?></span>
              <span class="eye-hide" style="display:none;"><?= icon_svg('eye-off', 'icon-svg icon-sm') ?></span>
            </button>
          </div>
        </div>

        <div class="form-grid-2 profile-input-grid">
          <div class="form-group">
            <label class="form-label" for="pw-new">Kata Sandi Baru <span style="color:var(--red);">*</span></label>
            <div class="input-wrap">
              <input
                type="password"
                id="pw-new"
                name="new_password"
                class="form-control has-right"
                required
                minlength="8"
                placeholder="Minimal 8 karakter"
              >
              <button type="button" class="input-eye-btn" onclick="togglePasswordField('pw-new', this)" aria-label="Tampilkan sandi baru">
                <span class="eye-show"><?= icon_svg('eye', 'icon-svg icon-sm') ?></span>
                <span class="eye-hide" style="display:none;"><?= icon_svg('eye-off', 'icon-svg icon-sm') ?></span>
              </button>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="pw-confirm">Konfirmasi Kata Sandi Baru <span style="color:var(--red);">*</span></label>
            <div class="input-wrap">
              <input
                type="password"
                id="pw-confirm"
                name="confirm_password"
                class="form-control has-right"
                required
                minlength="8"
                placeholder="Ulangi kata sandi baru"
              >
              <button type="button" class="input-eye-btn" onclick="togglePasswordField('pw-confirm', this)" aria-label="Tampilkan konfirmasi sandi baru">
                <span class="eye-show"><?= icon_svg('eye', 'icon-svg icon-sm') ?></span>
                <span class="eye-hide" style="display:none;"><?= icon_svg('eye-off', 'icon-svg icon-sm') ?></span>
              </button>
            </div>
          </div>
        </div>

        <div class="profile-form-actions">
          <button type="button" class="btn btn-outline profile-submit-btn" onclick="switchProfileTab('biodata')">Kembali ke Edit Profil</button>
          <button type="submit" class="btn btn-navy profile-submit-btn">Perbarui Kata Sandi</button>
        </div>
      </div>
    </form>
  </section>
</div>

<!-- MODAL LIGHTBOX PRATINJAU FOTO PROFIL -->
<div class="modal-backdrop" id="modal-photo-lightbox" onclick="if(event.target===this) closeModalById('modal-photo-lightbox')">
  <div class="modal-box sm">
    <div class="modal-header navy">
      <div>
        <h3>Foto Profil Admin TU</h3>
        <p><?= esc($currentUser['nama']) ?></p>
      </div>
      <button type="button" class="modal-close" onclick="closeModalById('modal-photo-lightbox')" aria-label="Tutup">
        <?= icon_svg('x', 'icon-svg icon-sm') ?>
      </button>
    </div>
    <div class="modal-body" style="text-align:center;padding:1.75rem;">
      <?php if ($hasCustomPhoto): ?>
        <img src="<?= $photoUrl ?>" alt="<?= esc($currentUser['nama']) ?>" style="max-width:100%;max-height:320px;border-radius:14px;border:2px solid var(--gold);object-fit:contain;">
      <?php else: ?>
        <div style="width:140px;height:140px;border-radius:999px;margin:0 auto;background:#0D2440;color:#FFFFFF;border:3px solid var(--gold);display:flex;align-items:center;justify-content:center;font-size:2.8rem;font-weight:800;">
          <?= esc(user_initials($currentUser['nama'])) ?>
        </div>
        <p style="margin:1rem 0 0;font-size:0.8rem;color:var(--text-muted);">Belum ada foto profil kustom yang diunggah. Klik <strong>Unggah Foto</strong> untuk memilih foto baru.</p>
      <?php endif; ?>
    </div>
    <div class="modal-footer">
      <?php if ($hasCustomPhoto): ?>
        <form method="post" action="<?= site_url('profil/foto/hapus') ?>" style="margin:0;margin-right:auto;">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-soft-red">Hapus Foto</button>
        </form>
      <?php endif; ?>
      <button type="button" class="btn btn-blue" onclick="closeModalById('modal-photo-lightbox'); document.getElementById('input-foto-profil').click();">Unggah Foto</button>
      <button type="button" class="btn btn-outline" onclick="closeModalById('modal-photo-lightbox')">Tutup</button>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
