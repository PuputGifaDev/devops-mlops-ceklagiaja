# Sistem Informasi Inspeksi & Kelaikan Bangunan Gedung (CeklagiAja)

Aplikasi web modern berbasis **PHP Native** dan **MySQL/MariaDB** untuk digitalisasi proses audit teknis, pemeriksaan fisik berkala, dokumentasi temuan kerusakan, verifikasi kelaikan fungsi bangunan (SLF), serta penerbitan laporan resmi kelaikan gedung.

---

## 👥 Anggota Kelompok (UNISBANK Semarang)

1. **Dwi Gifa Sefani Putri** — `23.01.53.0005` ([@PuputGifaDev](https://github.com/PuputGifaDev))
2. **Layra Amarsha** — `23.01.53.0007` ([@layraamarsha0007-stack](https://github.com/layraamarsha0007-stack))
3. **Agung Rifandi** — `23.01.53.0015` ([@agungrifandi0015-bit](https://github.com/agungrifandi0015-bit))
4. **Memasya Elsha Julidda** — `23.01.53.0018` ([@elshajulidda](https://github.com/elshajulidda))

---

## 🎯 Tujuan Project

- **Digitalisasi Total**: Menggantikan formulir kertas manual dengan form checklist inspeksi digital interaktif.
- **Transparansi Publik**: Membuka katalog gedung dan sertifikasi kelaikan yang dapat diakses publik tanpa login.
- **Bukti & Dokumentasi Akurat**: Mendukung upload bukti foto kerusakan dengan metadata lokasi dan rekomendasi penanganan.
- **Alur Kerja Bertingkat (Workflow)**: Penjadwalan $\rightarrow$ Pelaksanaan Lapangan $\rightarrow$ Review/Revisi Admin $\rightarrow$ Approval Pengesahan $\rightarrow$ Monitoring Tindak Lanjut.
- **Laporan Resmi Siap Cetak**: Menghasilkan dokumen cetak / PDF berformat standar pengesahan kelaikan gedung lengkap dengan tanda tangan.

---

## 🚀 Fitur Unggulan Sistem

### 1. Portal Publik (Tanpa Login)
- **Katalog Gedung**: Menampilkan gedung terdaftar dengan filter tipe (Perkantoran, Rumah Sakit, Sekolah, dsb.) dan fitur pencarian real-time.
- **Detail Bangunan**: Informasi spesifikasi gedung (jumlah lantai, luas, tahun dibangun, koordinat) dan riwayat inspeksi resmi.
- **Cari & Cetak Laporan Publik**: Warga atau pengelola dapat melihat dan mencetak lembar verifikasi kelaikan secara mandiri.

### 2. Panel Administrator
- **Dashboard Statistik & Visualisasi Chart.js**:
  - Tren frekuensi inspeksi bulanan (Line Chart).
  - Distribusi status penanganan temuan (Doughnut Chart: *Open*, *In Progress*, *Completed*).
  - Metrik utama: Total Bangunan, Jadwal Aktif, Menunggu Review, Temuan Kritis.
  - Tabel inspeksi butuh verifikasi segera dan log aktivitas sistem (*Audit Trail*).
- **Manajemen Bangunan (CRUD)**: Pendataan aset gedung, spesifikasi teknis, status aktif/nonaktif.
- **Manajemen Jadwal & Penugasan**: Penugasan inspektur lapangan dengan otomasi snapshot lembar checklist.
- **Review & Approval Workflow**: Memeriksa lembar kerja petugas, memutuskan **Setujui (Approved)** atau **Minta Revisi (Revision)** disertai catatan evaluasi.
- **Monitoring Temuan Kerusakan**: Filter prioritas (*Critical, High, Medium, Low*) beserta galeri foto bukti.
- **Tindak Lanjut Perbaikan (Follow-ups)**: Pencatatan progres penanganan (*Open* $\rightarrow$ *In Progress* $\rightarrow$ *Completed*), penanggung jawab, dan catatan perbaikan.
- **Arsip & Cetak Laporan Resmi**: Dokumen resmi ber-kop standar dengan pengesahan tanda tangan.
- **Master Kategori & Checklist**: Pengaturan 9 rumpun elemen bangunan (Struktur, Dinding, Atap, Lantai, Plafon, Listrik, Pintu/Jendela, Sanitasi, Proteksi Kebakaran).
- **Manajemen Pengguna (User Management)**: Pengelolaan akun Admin dan Petugas Inspektur.

### 3. Panel Petugas Inspektur Lapangan
- **Dashboard Tugas**: Ringkasan tugas aktif, peringatan revisi dari admin, dan temuan yang dilaporkan.
- **Jadwal Saya**: Daftar penugasan dengan status pengerjaan yang jelas.
- **Formulir Inspeksi Lapangan Interaktif**:
  - Checklist per elemen dengan pilihan kondisi (*Baik*, *Perlu Perhatian*, *Rusak*, *Belum Dicek*).
  - Fitur **Simpan Draft** dan **Kirim Laporan (Submit)**.
- **Form Pencatatan Temuan & Upload Foto**:
  - Penentuan tingkat keparahan/prioritas resiko.
  - Upload file foto dokumentasi lapangan (JPG, PNG, WebP).
  - Rekomendasi perbaikan teknis.
- **Riwayat Kerja**: Arsip seluruh inspeksi yang pernah dikerjakan.

---

## 🔐 Akun Demo Bawaan (Siap Pakai)

Aplikasi dilengkapi tombol **1-Klik Isi Akun Demo** pada halaman login:

| Peran (Role) | Username | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin` | `Admin123!` | Akses penuh manajemen, approval, dan laporan |
| **Petugas Inspektur** | `layra` | `User123!` | Petugas Inspeksi Lapangan |
| **Petugas Inspektur** | `agung` | `User123!` | Petugas Inspeksi Lapangan |
| **Petugas Inspektur** | `puput` | `User123!` | Petugas Inspeksi Lapangan |
| **Petugas Inspektur** | `elsha` | `User123!` | Petugas Inspeksi Lapangan |
| **Petugas Inspektur** | `budi` | `User123!` | Tenaga Ahli / Inspektur Lapangan |

---

## 🛠️ Panduan Instalasi & Menjalankan

1. **Clone atau Letakkan di Direktori Web Server**:
   ```bash
   # Di XAMPP (Windows):
   c:\xampp\htdocs\inspeksi-bangunan
   ```

2. **Nyalakan Apache & MySQL di XAMPP Control Panel**.

3. **Konfigurasi Database**:
   - Buka `http://localhost/phpmyadmin`.
   - Buat database baru dengan nama `inspeksi_bangunan`.
   - Import file `inspeksi_bangunan.sql` yang ada di root direktori project.
   - *Atau jalankan seeder otomatis*:
     ```bash
     php seed.php
     ```

4. **Konfigurasi Environment (`.env`)**:
   Pastikan file `.env` sudah sesuai (default XAMPP tanpa password):
   ```env
   APP_NAME="Sistem Inspeksi Bangunan"
   APP_ENV=local
   BASE_URL="http://localhost/inspeksi-bangunan/"

   DB_HOST=localhost
   DB_NAME=inspeksi_bangunan
   DB_USER=root
   DB_PASS=
   ```

5. **Akses Aplikasi di Browser**:
   - **Portal Publik**: `http://localhost/inspeksi-bangunan/`
   - **Login Petugas/Admin**: `http://localhost/inspeksi-bangunan/login.php`

---

## 📦 Struktur Folder Utama

```text
inspeksi-bangunan/
├── actions/             # Handler aksi CRUD (backend POST processing)
├── admin/               # Halaman modul administrator
│   ├── buildings/       # CRUD data bangunan
│   ├── categories/      # Master kategori checklist
│   ├── checklists/      # Master butir pertanyaan pemeriksaan
│   ├── findings/        # Monitoring temuan kerusakan
│   ├── follow-ups/      # Manajemen progres tindak lanjut
│   ├── inspections/     # Penjadwalan & review inspeksi
│   ├── reports/         # Arsip & cetak laporan resmi
│   ├── users/           # Manajemen pengguna
│   └── dashboard.php    # Dashboard admin dengan Chart.js
├── assets/              # Aset CSS, JS, dan Gambar
├── config/              # Konfigurasi aplikasi, env, dan koneksi PDO
├── includes/            # Komponen layout (Header, Footer, Sidebars, Auth, CSRF)
├── public/              # Halaman terbuka untuk publik
│   ├── buildings/       # Katalog bangunan publik & profil gedung
│   ├── reports/         # Portal cetak sertifikat publik
│   └── uploads/         # Direktori penyimpanan foto bukti
├── user/                # Panel petugas inspektur lapangan
│   ├── dashboard.php    # Dashboard tugas petugas
│   ├── finding-form.php # Form pencatatan temuan + upload foto
│   ├── findings.php     # Galeri temuan per inspeksi
│   ├── inspection-form.php # Lembar kerja checklist interaktif
│   ├── schedule-detail.php # Detail penugasan
│   ├── schedules.php    # Daftar jadwal aktif
│   └── inspection-history.php # Riwayat kerja
├── inspeksi_bangunan.sql # Full database schema & seed dump
├── seed.php             # Script PHP generator data dummy
├── login.php            # Halaman login modern dengan quick demo
├── logout.php           # Logout handler
└── serve-upload.php     # File image streaming handler
```

---

&copy; 2026 **Sistem Inspeksi Bangunan (CeklagiAja)** — Kelompok Mahasiswa Teknik Informatika UNISBANK.
