<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="info-callout">
  <?= icon_svg('shield', 'icon-svg') ?>
  <div>
    <strong>Kebijakan 1 Pegawai = 1 Akun &amp; Pemisahan Hak Akses:</strong>
    Pegawai <strong>User Teknis (PK)</strong> hanya dapat mengambil kode klasifikasi <strong>PK</strong>, sedangkan <strong>User Umum</strong> hanya dapat mengakses kode klasifikasi <strong>Non-PK</strong> (PR, KU, OT, SA, PB, KS, HK, UM, PW, TI). Reset kata sandi pegawai dikelola penuh oleh Admin Tata Usaha.
  </div>
</div>

<section class="panel-card gold-top">
  <div class="panel-head">
    <div>
      <h3>Daftar Akun Pegawai Terdaftar (<span id="count-kelola-user"><?= count($pegawaiList) ?></span> Akun)</h3>
      <p>Tambah akun pegawai baru, perbarui biodata/role, atau reset kata sandi jika pegawai lupa akses login.</p>
    </div>
    <div style="display:flex;align-items:center;gap:0.65rem;flex-wrap:wrap;">
      <div class="search-box">
        <span class="search-icon"><?= icon_svg('search', 'icon-svg icon-sm') ?></span>
        <input
          type="text"
          placeholder="Cari nama, NIP, username, atau role..."
          autocomplete="off"
          data-live-search="#table-kelola-user"
          data-live-count="#count-kelola-user"
        >
      </div>
      <button type="button" class="btn btn-navy" onclick="openModalById('modal-add-user')">
        <?= icon_svg('user-plus', 'icon-svg icon-sm') ?>
        <span>Tambah Akun Pegawai</span>
      </button>
    </div>
  </div>

  <div class="table-wrap">
    <table class="data-table" id="table-kelola-user">
      <thead>
        <tr>
          <th>Nama &amp; Jabatan</th>
          <th>NIP</th>
          <th>Username</th>
          <th>Role Akses</th>
          <th>Status</th>
          <th style="text-align:right;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($pegawaiList)): ?>
          <tr>
            <td colspan="6" style="text-align:center;padding:2.2rem;color:var(--text-muted);">
              Belum ada akun pegawai yang terdaftar. Klik tombol <strong>Tambah Akun Pegawai</strong> untuk membuat akun baru.
            </td>
          </tr>
        <?php else: ?>
          <?php foreach ($pegawaiList as $u): ?>
            <tr data-search-row>
              <td>
                <div style="display:flex;align-items:center;gap:0.65rem;">
                  <?php if (! empty($u['foto_profil']) && is_file(FCPATH . ltrim($u['foto_profil'], '/'))): ?>
                    <img src="<?= base_url($u['foto_profil']) ?>" alt="<?= esc($u['nama']) ?>" style="width:34px;height:34px;border-radius:999px;object-fit:cover;border:1.5px solid var(--gold);flex-shrink:0;">
                  <?php else: ?>
                    <span style="width:34px;height:34px;border-radius:999px;background:var(--navy-deep);color:#FDE68A;border:1.5px solid var(--gold);display:inline-flex;align-items:center;justify-content:center;font-size:0.72rem;font-weight:800;flex-shrink:0;">
                      <?= esc(user_initials($u['nama'])) ?>
                    </span>
                  <?php endif; ?>
                  <div>
                    <div style="font-weight:700;color:var(--text-main);"><?= esc($u['nama']) ?></div>
                    <div class="cell-sub"><?= esc($u['jabatan']) ?></div>
                  </div>
                </div>
              </td>
              <td class="font-mono" style="font-size:0.76rem;white-space:nowrap;"><?= esc($u['nip']) ?></td>
              <td class="font-mono" style="font-size:0.78rem;font-weight:600;color:var(--text-main);"><?= esc($u['username']) ?></td>
              <td>
                <span class="badge <?= role_badge_class($u['role']) ?>">
                  <?= esc(role_label($u['role'])) ?>
                </span>
              </td>
              <td>
                <?php if ((int) ($u['status_aktif'] ?? 1) === 1): ?>
                  <span class="badge badge-status-selesai">Aktif</span>
                <?php else: ?>
                  <span class="badge badge-status-belum">Nonaktif</span>
                <?php endif; ?>
              </td>
              <td class="cell-actions">
                <button
                  type="button"
                  class="btn btn-sm btn-soft-blue"
                  data-id="<?= (int) $u['id'] ?>"
                  data-nama="<?= esc($u['nama'], 'attr') ?>"
                  data-nip="<?= esc($u['nip'], 'attr') ?>"
                  data-jabatan="<?= esc($u['jabatan'], 'attr') ?>"
                  data-username="<?= esc($u['username'], 'attr') ?>"
                  data-role="<?= esc($u['role'], 'attr') ?>"
                  onclick="openEditUserModal(this)"
                >Edit / Reset Sandi</button>
                <button
                  type="button"
                  class="btn btn-sm btn-soft-red"
                  onclick="confirmDeleteAction('<?= site_url('admin/kelola-user/delete/' . (int) $u['id']) ?>', 'Hapus akun pegawai <?= esc($u['nama'], 'js') ?>? Jika pegawai sudah memiliki riwayat surat, akun akan dinonaktifkan secara aman.')"
                >Hapus</button>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>

<!-- MODAL TAMBAH AKUN PEGAWAI -->
<div class="modal-backdrop" id="modal-add-user" onclick="if(event.target===this) closeModalById('modal-add-user')">
  <div class="modal-box md">
    <div class="modal-header navy">
      <div>
        <h3>Tambah Akun Pegawai Baru</h3>
        <p>Tentukan biodata pegawai serta hak akses bidang (User Teknis PK atau Bagian Umum).</p>
      </div>
      <button type="button" class="modal-close" onclick="closeModalById('modal-add-user')" aria-label="Tutup">
        <?= icon_svg('x', 'icon-svg icon-sm') ?>
      </button>
    </div>

    <form method="post" action="<?= site_url('admin/kelola-user/store') ?>">
      <?= csrf_field() ?>
      <div class="modal-body">
        <div class="form-grid-2">
          <div class="form-group span-2">
            <label class="form-label" for="au-nama">Nama Lengkap &amp; Gelar <span style="color:var(--red);">*</span></label>
            <input type="text" id="au-nama" name="nama" class="form-control" required placeholder="Contoh: Budi Santoso, S.Psi.">
          </div>

          <div class="form-group">
            <label class="form-label" for="au-nip">NIP (18 Digit) <span style="color:var(--red);">*</span></label>
            <input type="text" id="au-nip" name="nip" class="form-control font-mono" required placeholder="199004122019011002">
          </div>

          <div class="form-group">
            <label class="form-label" for="au-jabatan">Jabatan <span style="color:var(--red);">*</span></label>
            <input type="text" id="au-jabatan" name="jabatan" class="form-control" required placeholder="Pembimbing Kemasyarakatan Ahli Pertama">
          </div>

          <div class="form-group">
            <label class="form-label" for="au-username">Username Login <span style="color:var(--red);">*</span></label>
            <input type="text" id="au-username" name="username" class="form-control font-mono" required placeholder="budi.pk">
          </div>

          <div class="form-group">
            <label class="form-label" for="au-password">Kata Sandi Awal <span style="color:var(--red);">*</span></label>
            <input type="password" id="au-password" name="password" class="form-control" required placeholder="Masukkan kata sandi awal">
          </div>

          <div class="form-group span-2" style="margin-bottom:0;">
            <label class="form-label" for="au-role">Hak Akses Role &amp; Pembatasan Klasifikasi <span style="color:var(--red);">*</span></label>
            <select id="au-role" name="role" class="form-control" required>
              <option value="teknisi_pk">User Teknis (PK) — Khusus Kode Klasifikasi PK</option>
              <option value="umum">User Umum — Khusus Kode Klasifikasi Non-PK (PR, KU, OT, SA, PB, KS, HK, UM, PW, TI)</option>
            </select>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModalById('modal-add-user')">Batal</button>
        <button type="submit" class="btn btn-navy">
          <?= icon_svg('save', 'icon-svg icon-sm') ?>
          <span>Simpan Akun Pegawai</span>
        </button>
      </div>
    </form>
  </div>
</div>

<!-- MODAL EDIT & RESET PASSWORD PEGAWAI -->
<div class="modal-backdrop" id="modal-edit-user" onclick="if(event.target===this) closeModalById('modal-edit-user')">
  <div class="modal-box md">
    <div class="modal-header navy">
      <div>
        <h3>Edit Akun &amp; Reset Kata Sandi Pegawai</h3>
        <p>Kosongkan kolom kata sandi baru jika tidak ingin mengubah kata sandi pegawai.</p>
      </div>
      <button type="button" class="modal-close" onclick="closeModalById('modal-edit-user')" aria-label="Tutup">
        <?= icon_svg('x', 'icon-svg icon-sm') ?>
      </button>
    </div>

    <form method="post" id="form-edit-user" action="">
      <?= csrf_field() ?>
      <div class="modal-body">
        <div class="form-grid-2">
          <div class="form-group span-2">
            <label class="form-label" for="eu-nama">Nama Lengkap &amp; Gelar <span style="color:var(--red);">*</span></label>
            <input type="text" id="eu-nama" name="nama" class="form-control" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="eu-nip">NIP <span style="color:var(--red);">*</span></label>
            <input type="text" id="eu-nip" name="nip" class="form-control font-mono" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="eu-jabatan">Jabatan <span style="color:var(--red);">*</span></label>
            <input type="text" id="eu-jabatan" name="jabatan" class="form-control" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="eu-username">Username Login <span style="color:var(--red);">*</span></label>
            <input type="text" id="eu-username" name="username" class="form-control font-mono" required>
          </div>

          <div class="form-group">
            <label class="form-label" for="eu-password">Reset Kata Sandi Baru (Opsional)</label>
            <input type="password" id="eu-password" name="password" class="form-control" placeholder="Biarkan kosong jika tetap">
          </div>

          <div class="form-group span-2" style="margin-bottom:0;">
            <label class="form-label" for="eu-role">Hak Akses Role <span style="color:var(--red);">*</span></label>
            <select id="eu-role" name="role" class="form-control" required>
              <option value="teknisi_pk">User Teknis (PK) — Khusus Kode Klasifikasi PK</option>
              <option value="umum">User Umum — Khusus Kode Klasifikasi Non-PK</option>
            </select>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModalById('modal-edit-user')">Batal</button>
        <button type="submit" class="btn btn-navy">
          <?= icon_svg('save', 'icon-svg icon-sm') ?>
          <span>Simpan Perubahan</span>
        </button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
