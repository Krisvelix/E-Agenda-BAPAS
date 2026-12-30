<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
  $isAdmin   = ($currentUser['role'] ?? '') === 'admin';
  $hasPhoto  = ! empty($currentUser['foto_profil']) && is_file(FCPATH . ltrim($currentUser['foto_profil'], '/'));
  $photoUrl  = $hasPhoto
      ? base_url($currentUser['foto_profil'])
      : ($isAdmin ? base_url('assets/images/avatar-admin-default.jpg') : '');
  $showImg   = $photoUrl !== '';
  $dashUrl   = $isAdmin ? site_url('admin/dashboard') : site_url('pegawai/dashboard');
?>

<!-- FORM TERSEMBUNYI UNGGAH FOTO PROFIL -->
<form method="post" action="<?= site_url('profil/foto') ?>" enctype="multipart/form-data" id="form-upload-photo" style="display:none;">
  <?= csrf_field() ?>
  <input type="file" id="input-foto-profil" name="foto_profil" accept=".jpg,.jpeg,.png,.webp" onchange="if(this.files.length) document.getElementById('form-upload-photo').submit();">
</form>

<?php if ($isAdmin): ?>
  <!-- LAYOUT DUA KOLOM SEJAJAR (KIRI: EDIT PROFIL & JABATAN + FOTO | KANAN: UBAH KATA SANDI) -->
  <div class="profile-two-col">
    <!-- KOLOM KIRI: EDIT PROFIL & JABATAN -->
    <section class="panel-card gold-top" style="margin-bottom:0;">
      <div class="panel-head">
        <div>
          <h3>Edit Profil &amp; Jabatan Admin TU</h3>
          <p>Foto, Nama, NIP, dan Jabatan tampil pada navbar serta blok tanda tangan Cetak PDF.</p>
        </div>
        <span class="badge <?= role_badge_class($currentUser['role']) ?>"><?= esc(role_label($currentUser['role'])) ?></span>
      </div>

      <form method="post" action="<?= site_url('profil/update') ?>">
        <?= csrf_field() ?>
        <div class="panel-body">
          <!-- Foto Profil Ringkas di Kolom Kiri -->
          <div class="profile-avatar-strip">
            <button
              type="button"
              onclick="openModalById('modal-photo-lightbox')"
              title="Klik untuk memperbesar foto profil"
              class="profile-avatar-btn"
            >
              <?php if ($showImg): ?>
                <img src="<?= $photoUrl ?>" alt="Foto Profil <?= esc($currentUser['nama']) ?>">
              <?php else: ?>
                <span><?= esc(user_initials($currentUser['nama'])) ?></span>
              <?php endif; ?>
            </button>

            <div style="flex:1;min-width:180px;">
              <div style="font-size:0.95rem;font-weight:800;color:var(--text-main);"><?= esc($currentUser['nama']) ?></div>
              <div style="font-size:0.76rem;color:var(--text-muted);margin-top:2px;"><?= esc($currentUser['jabatan']) ?></div>
              <div style="display:flex;align-items:center;gap:0.45rem;flex-wrap:wrap;margin-top:0.55rem;">
                <button type="button" class="btn btn-sm btn-outline" onclick="openModalById('modal-photo-lightbox')">
                  <?= icon_svg('zoom-in', 'icon-svg icon-sm') ?>
                  <span>Lihat</span>
                </button>
                <button type="button" class="btn btn-sm btn-navy" onclick="document.getElementById('input-foto-profil').click()">
                  <?= icon_svg('camera', 'icon-svg icon-sm') ?>
                  <span><?= $hasPhoto ? 'Ganti Foto' : 'Unggah Foto' ?></span>
                </button>
                <?php if ($hasPhoto): ?>
                  <button type="button" class="btn btn-sm btn-soft-red" onclick="document.getElementById('form-remove-photo').submit()">
                    <?= icon_svg('trash', 'icon-svg icon-sm') ?>
                    <span>Hapus</span>
                  </button>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <div class="form-grid-2">
            <div class="form-group">
              <label class="form-label" for="pr-nama">Nama Lengkap &amp; Gelar <span style="color:var(--red);">*</span></label>
              <input type="text" id="pr-nama" name="nama" class="form-control" required value="<?= esc($currentUser['nama']) ?>">
            </div>

            <div class="form-group">
              <label class="form-label" for="pr-username">Username Login <span style="color:var(--red);">*</span></label>
              <input type="text" id="pr-username" name="username" class="form-control font-mono" required value="<?= esc($currentUser['username']) ?>">
            </div>

            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" for="pr-nip">NIP <span style="color:var(--red);">*</span></label>
              <input type="text" id="pr-nip" name="nip" class="form-control font-mono" required value="<?= esc($currentUser['nip']) ?>">
            </div>

            <div class="form-group" style="margin-bottom:0;">
              <label class="form-label" for="pr-jabatan">Jabatan Penandatangan <span style="color:var(--red);">*</span></label>
              <input type="text" id="pr-jabatan" name="jabatan" class="form-control" required value="<?= esc($currentUser['jabatan']) ?>">
            </div>
          </div>
        </div>

        <div class="panel-foot">
          <a href="<?= $dashUrl ?>" class="btn btn-outline">Kembali</a>
          <button type="submit" class="btn btn-navy">
            <?= icon_svg('save', 'icon-svg icon-sm') ?>
            <span>Simpan Perubahan Profil</span>
          </button>
        </div>
      </form>
    </section>

    <!-- KOLOM KANAN: UBAH KATA SANDI -->
    <section class="panel-card gold-top" id="ubah-kata-sandi" style="margin-bottom:0;">
      <div class="panel-head">
        <div>
          <h3>Ubah Kata Sandi</h3>
          <p>Perbarui kata sandi akun Admin TU secara berkala untuk menjaga keamanan.</p>
        </div>
        <span class="kpi-icon-badge gold" style="width:32px;height:32px;"><?= icon_svg('key', 'icon-svg icon-sm') ?></span>
      </div>

      <form method="post" action="<?= site_url('profil/password') ?>">
        <?= csrf_field() ?>
        <div class="panel-body">
          <div class="form-group">
            <label class="form-label" for="pw-old">Kata Sandi Lama <span style="color:var(--red);">*</span></label>
            <div class="input-wrap">
              <input type="password" id="pw-old" name="old_password" class="form-control has-right" required placeholder="Masukkan kata sandi saat ini">
              <button type="button" class="input-eye-btn" onclick="togglePasswordField('pw-old', this)" aria-label="Tampilkan sandi lama">
                <span class="eye-show"><?= icon_svg('eye', 'icon-svg icon-sm') ?></span>
                <span class="eye-hide" style="display:none;"><?= icon_svg('eye-off', 'icon-svg icon-sm') ?></span>
              </button>
            </div>
          </div>

          <div class="form-group">
            <label class="form-label" for="pw-new">Kata Sandi Baru <span style="color:var(--red);">*</span></label>
            <div class="input-wrap">
              <input type="password" id="pw-new" name="new_password" class="form-control has-right" required placeholder="Minimal 3 karakter">
              <button type="button" class="input-eye-btn" onclick="togglePasswordField('pw-new', this)" aria-label="Tampilkan sandi baru">
                <span class="eye-show"><?= icon_svg('eye', 'icon-svg icon-sm') ?></span>
                <span class="eye-hide" style="display:none;"><?= icon_svg('eye-off', 'icon-svg icon-sm') ?></span>
              </button>
            </div>
          </div>

          <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" for="pw-confirm">Konfirmasi Kata Sandi Baru <span style="color:var(--red);">*</span></label>
            <div class="input-wrap">
              <input type="password" id="pw-confirm" name="confirm_password" class="form-control has-right" required placeholder="Ulangi kata sandi baru">
              <button type="button" class="input-eye-btn" onclick="togglePasswordField('pw-confirm', this)" aria-label="Tampilkan konfirmasi sandi">
                <span class="eye-show"><?= icon_svg('eye', 'icon-svg icon-sm') ?></span>
                <span class="eye-hide" style="display:none;"><?= icon_svg('eye-off', 'icon-svg icon-sm') ?></span>
              </button>
            </div>
          </div>
        </div>

        <div class="panel-foot">
          <button type="submit" class="btn btn-navy">
            <?= icon_svg('key', 'icon-svg icon-sm') ?>
            <span>Perbarui Kata Sandi</span>
          </button>
        </div>
      </form>
    </section>
  </div>

  <?php if ($hasPhoto): ?>
    <form method="post" action="<?= site_url('profil/foto/hapus') ?>" id="form-remove-photo" style="display:none;">
      <?= csrf_field() ?>
    </form>
  <?php endif; ?>

<?php else: ?>
  <!-- KARTU IDENTITAS & FOTO PROFIL PEGAWAI (USER TEKNIS PK & USER UMUM) -->
  <section class="panel-card gold-top">
    <div class="panel-body" style="display:flex;align-items:center;justify-content:space-between;gap:1.25rem;flex-wrap:wrap;">
      <div style="display:flex;align-items:center;gap:1.15rem;flex-wrap:wrap;">
        <button
          type="button"
          onclick="openModalById('modal-photo-lightbox')"
          title="Klik untuk memperbesar foto profil"
          class="profile-avatar-btn"
        >
          <?php if ($showImg): ?>
            <img src="<?= $photoUrl ?>" alt="Foto Profil <?= esc($currentUser['nama']) ?>">
          <?php else: ?>
            <span><?= esc(user_initials($currentUser['nama'])) ?></span>
          <?php endif; ?>
        </button>

        <div>
          <div style="display:flex;align-items:center;gap:0.55rem;flex-wrap:wrap;">
            <h2 style="margin:0;font-size:1.18rem;font-weight:800;color:var(--text-main);"><?= esc($currentUser['nama']) ?></h2>
            <span class="badge <?= role_badge_class($currentUser['role']) ?>"><?= esc(role_label($currentUser['role'])) ?></span>
          </div>
          <div style="margin-top:0.25rem;font-size:0.82rem;color:var(--text-muted);"><?= esc($currentUser['jabatan']) ?></div>
          <div class="font-mono" style="margin-top:0.2rem;font-size:0.75rem;color:var(--text-faint);">
            NIP: <?= esc($currentUser['nip']) ?> &bull; Username: <?= esc($currentUser['username']) ?>
          </div>
        </div>
      </div>

      <div style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;">
        <button type="button" class="btn btn-sm btn-outline" onclick="openModalById('modal-photo-lightbox')">
          <?= icon_svg('zoom-in', 'icon-svg icon-sm') ?>
          <span>Lihat Foto</span>
        </button>
        <button type="button" class="btn btn-sm btn-navy" onclick="document.getElementById('input-foto-profil').click()">
          <?= icon_svg('camera', 'icon-svg icon-sm') ?>
          <span><?= $hasPhoto ? 'Ganti Foto' : 'Unggah Foto' ?></span>
        </button>
        <?php if ($hasPhoto): ?>
          <form method="post" action="<?= site_url('profil/foto/hapus') ?>" style="display:inline;">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-sm btn-soft-red">
              <?= icon_svg('trash', 'icon-svg icon-sm') ?>
              <span>Hapus Foto</span>
            </button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- IDENTITAS READ-ONLY TERKUNCI UNTUK PEGAWAI (USER TEKNIS PK & UMUM) -->
  <div class="info-callout">
    <?= icon_svg('lock', 'icon-svg') ?>
    <div>
      <strong>Kebijakan Keamanan Biodata Pegawai (Terkunci / Read-Only):</strong>
      Anda dapat memperbarui <strong>Foto Profil</strong> kapan saja melalui tombol di atas. Untuk perubahan Nama, NIP, Jabatan, Hak Akses Bidang, atau Reset Kata Sandi, silakan hubungi <strong>Admin Tata Usaha</strong> agar jejak audit Buku Agenda tetap akurat.
    </div>
  </div>

  <section class="panel-card">
    <div class="panel-head">
      <div>
        <h3>Biodata Kepegawaian Terkunci</h3>
        <p>Data identitas berikut dikelola secara terpusat oleh Admin Tata Usaha Bapas Kelas I Bandar Lampung.</p>
      </div>
      <span class="badge badge-status-belum">
        <?= icon_svg('lock', 'icon-svg icon-sm') ?>
        <span>Terkunci</span>
      </span>
    </div>

    <div class="panel-body">
      <div class="form-grid-2">
        <div class="readonly-field-card">
          <span>Nama Lengkap</span>
          <strong><?= esc($currentUser['nama']) ?></strong>
        </div>
        <div class="readonly-field-card">
          <span>NIP</span>
          <strong class="font-mono"><?= esc($currentUser['nip']) ?></strong>
        </div>
        <div class="readonly-field-card">
          <span>Jabatan</span>
          <strong><?= esc($currentUser['jabatan']) ?></strong>
        </div>
        <div class="readonly-field-card">
          <span>Username &amp; Hak Akses</span>
          <strong class="font-mono"><?= esc($currentUser['username']) ?> &bull; <?= esc(role_label($currentUser['role'])) ?></strong>
        </div>
      </div>
    </div>

    <div class="panel-foot">
      <a href="<?= $dashUrl ?>" class="btn btn-navy">Kembali ke Dashboard</a>
    </div>
  </section>
<?php endif; ?>

<!-- MODAL LIGHTBOX PRATINJAU FOTO PROFIL -->
<div class="modal-backdrop" id="modal-photo-lightbox" onclick="if(event.target===this) closeModalById('modal-photo-lightbox')">
  <div class="modal-box sm">
    <div class="modal-header navy">
      <div>
        <h3>Foto Profil Pegawai</h3>
        <p><?= esc($currentUser['nama']) ?></p>
      </div>
      <button type="button" class="modal-close" onclick="closeModalById('modal-photo-lightbox')" aria-label="Tutup">
        <?= icon_svg('x', 'icon-svg icon-sm') ?>
      </button>
    </div>
    <div class="modal-body" style="text-align:center;padding:1.75rem;">
      <?php if ($showImg): ?>
        <img src="<?= $photoUrl ?>" alt="<?= esc($currentUser['nama']) ?>" style="max-width:100%;max-height:320px;border-radius:14px;border:2px solid var(--gold);object-fit:contain;">
      <?php else: ?>
        <div style="width:140px;height:140px;border-radius:999px;margin:0 auto;background:var(--navy-deep);color:#FDE68A;border:3px solid var(--gold);display:flex;align-items:center;justify-content:center;font-size:2.8rem;font-weight:800;">
          <?= esc(user_initials($currentUser['nama'])) ?>
        </div>
        <p style="margin:1rem 0 0;font-size:0.8rem;color:var(--text-muted);">Belum ada foto profil yang diunggah. Klik tombol <strong>Unggah Foto</strong> untuk menambahkan foto Anda.</p>
      <?php endif; ?>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-outline" onclick="closeModalById('modal-photo-lightbox')">Tutup</button>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
