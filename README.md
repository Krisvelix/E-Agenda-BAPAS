# E-Agenda Naskah Dinas — Balai Pemasyarakatan Kelas I Bandar Lampung

Aplikasi web **E-Agenda Naskah Dinas** berbasis **CodeIgniter 4 (PHP 8.2+)** dan **MySQL (Laragon)** dengan tema identitas **Tapis Lampung Royal Navy & Gold** serta dukungan **100% Offline / Hosting Lokal** tanpa ketergantungan CDN eksternal.

## Fitur Utama
- **Autentikasi & 3 Hak Akses (RBAC)**:
  - **Admin TU (`admin`)**: Dashboard KPI & aktivitas terbaru, Notifikasi real-time, Histori & Disposisi Register Masuk terpadu (Modal Input 14 Kolom + Edit Disposisi + Filter 4 Status), Histori Register Keluar (Filter Bidang PK / Umum), Kelola Akun Pegawai (Tambah, Edit, Reset Sandi), Cetak Buku Agenda PDF Resmi berkop instansi, serta Edit Biodata & Kata Sandi Admin.
  - **User Teknis PK (`teknisi_pk`)**: Dashboard pegawai, Ambil Nomor Register Keluar otomatis (dibatasi khusus kode klasifikasi `PK`), Riwayat Pengajuan Saya (lihat detail), dan Profil Read-Only (bisa unggah/ganti foto profil).
  - **User Umum (`umum`)**: Dashboard pegawai, Ambil Nomor Register Keluar otomatis (dibatasi khusus kode klasifikasi Non-PK: `PR, KU, OT, SA, PB, KS, HK, UM`), Riwayat Pengajuan Saya, dan Profil Read-Only.
- **Mesin Auto-Numbering 8 Parameter + Aturan Disposisi**:
  - Format otomatis `WP.9.PAS.17/{Keamanan}/{Kode}.{Nomor}.{Subnomor}/{Urut}/{Tahun}` melalui dropdown bertingkat 3-level dan pratinjau langsung.
  - Khusus jenis **Disposisi**, nomor otomatis dikosongkan sesuai pedoman Tata Naskah Dinas.
- **100% Offline & Aksesibilitas**:
  - Seluruh CSS, Vanilla JS, ikon SVG, dan aset grafis Tapis/Siger/Logo tersimpan lokal di `public/assets/`.
  - Mendukung **Light/Dark Mode** dan **Skala Huruf (`A / A+ / A++`)** yang tersimpan di browser, serta **Cetak PDF A4 Landscape** native browser (`window.print()`).

## Cara Menjalankan di Laragon (Localhost)

1. **Aktifkan Laragon**: klik **Start All** agar layanan **MySQL** (port `3306`) aktif.
2. **Buat database MySQL** bernama `e_agenda_bapas` (melalui HeidiSQL / phpMyAdmin, atau otomatis lewat import `database/e_agenda_bapas.sql`).
3. **Jalankan Migrasi & Seeder** dari folder proyek `E-eganda bapas`:
   ```powershell
   php spark migrate
   php spark db:seed DatabaseSeeder
   ```
   *(Alternatif tanpa CLI: import langsung file `database/e_agenda_bapas.sql` melalui phpMyAdmin atau HeidiSQL.)*
4. **Jalankan Server Lokal**:
   ```powershell
   php spark serve
   ```
   Lalu buka browser ke: `http://localhost:8080`

## Akun Demo Bawaan
| Role | Username | Password | Hak Akses |
|---|---|---|---|
| **Admin TU** | `admin` | `123` | Penuh (Register Masuk/Keluar, Disposisi, Kelola User, Cetak PDF) |
| **User Teknis (PK)** | `budi.pk` | `123` | Ambil Nomor Keluar khusus kode `PK` |
| **User Umum** | `siti.umum` | `123` | Ambil Nomor Keluar khusus kode `Non-PK` |
