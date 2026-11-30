# SiLab — Sistem Informasi Pemeliharaan & Pencatatan Aset Laboratorium Sekolah

[![Laravel 13](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat&logo=php&logoColor=white)](https://php.net)
[![Tailwind CSS 3.4](https://img.shields.io/badge/Tailwind_CSS-3.4-06B6D4?style=flat&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Tests Passing](https://img.shields.io/badge/PHPUnit%20Tests-108%2F108%20PASS-10B981?style=flat)](tests)

**SiLab** adalah aplikasi web berbasis Laravel untuk manajemen inventaris laboratorium sekolah, pencatatan & pelaporan kerusakan aset, pelacakan proses perbaikan teknisi, serta penyusunan laporan audit sarana prasarana resmi.

Siswa, guru, maupun pengguna di laboratorium dapat langsung mengajukan pengaduan kerusakan dari **Formulir Beranda** ataupun memindai stiker **QR Code** yang tertempel pada perangkat fisik menggunakan kamera ponsel **tanpa wajib registrasi atau login (Guest Mode)**. Pendaftaran akun Member bersifat opsional bagi pengguna yang ingin melacak riwayat laporan pribadi di dashboard "Tiket Saya".

---

## Fitur Utama

1. **Lapor Cepat Tanpa Login (Beranda & Scan QR Code)**:
   - Pengunjung dapat langsung mengisi formulir pengaduan kerusakan di halaman utama (`/`) dengan pilihan Lab & Aset terfilter, atau memindai stiker QR fisik menuju `/lapor/{kode_aset}`.
   - Mendukung unggah foto bukti kerusakan (maksimal 3 foto JPG/PNG, maks 2 MB/foto).
   - Tiket terbit otomatis dengan nomor unik `TKT-YYYYMMDD-XXXX` serta halaman konfirmasi sukses yang terproteksi.
2. **Autentikasi Manual, Google OAuth & Manajemen Profil**:
   - Mendukung login/registrasi manual serta **Google OAuth 2.0** dengan alur wajib melengkapi identitas asli (nama lengkap, kelas/jabatan, dan nomor HP).
   - Pengguna dapat mengunggah foto profil dari galeri dengan pratinjau langsung, mengubah biodata, serta memperbarui kata sandi.
3. **Portal Member / Siswa Terdaftar**:
   - Dashboard analitis grafik status tiket milik sendiri.
   - Menu **Tiket Saya** untuk memantau timeline penanganan secara transparan.
   - Fitur konfirmasi penyelesaian (**Setuju & Konfirmasi**) atau membuka kembali tiket (**Buka Kembali**) bila kendala masih ditemukan.
4. **Master Data, Manajemen Pengguna & Cetak Stiker QR Code**:
   - Manajemen Laboratorium, Kategori Aset, Data Aset, dan **Manajemen Pengguna** (CRUD Admin, Teknisi, Member dengan guard keamanan).
   - Otomatisasi penomoran kode aset (`AST-{LAB}-{NOMOR}`).
   - Cetak label stiker QR satuan maupun cetak massal siap tempel di perangkat lab.
5. **Validasi & Disposisi Admin**:
   - Validasi kelayakan aduan (`Pending` → `Diproses` atau `Ditolak`).
   - Penugasan teknisi dan penetapan skala prioritas (`Rendah`, `Sedang`, `Tinggi`).
   - Otomatisasi sinkronisasi kondisi aset menjadi `Dalam Perbaikan` dengan proteksi multi-tiket.
   - Konfirmasi penutupan akhir untuk tiket pengaduan dari pelapor tamu.
6. **Pengerjaan & Log Kronologis Teknisi**:
   - Halaman khusus daftar tugas teknisi yang login.
   - Pembaruan status berkala (`Diproses`, `Menunggu Komponen/Sparepart`, `Selesai`, `Rusak Total`).
   - Form dinamis pencatatan komponen sparepart yang dibutuhkan dan unggah foto bukti perbaikan.
   - Tiket selesai otomatis mengembalikan kondisi aset menjadi `Baik` (jika tidak ada tiket aktif lain pada aset tersebut); `Rusak Total` mengubah kondisi aset menjadi `Tidak Layak Pakai`.
7. **Dashboard Interaktif & Notifikasi Dalam Aplikasi**:
   - 3 Dashboard khusus per role didukung visualisasi grafik **Chart.js** (Line Chart bulanan, Doughnut Chart kondisi aset & tiket, Bar Chart produktivitas teknisi).
   - Widget pantauan beban kerja teknisi dan peringatan dini tiket prioritas tinggi.
   - Lonceng notifikasi interaktif di navigasi atas dengan badge jumlah belum dibaca, alert notifikasi global, dan modal konfirmasi tindakan.
8. **Laporan & Ekspor Dokumen Resmi**:
   - Pratinjau tabel interaktif Laporan Aset dan Laporan Perbaikan dengan multi-filter.
   - Ekspor berkas **PDF A4 Landscape** menggunakan DomPDF ber-KOP surat resmi dan logo SiLab (identitas sekolah & pejabat penanda tangan dapat diubah lewat [`config/silab.php`](config/silab.php) / `.env`).
   - Ekspor berkas **Spreadsheet / Excel (CSV UTF-8 BOM)** yang ringan dan langsung terbuka rapi per kolom di Microsoft Excel.

---

## Tech Stack & Persyaratan Sistem

- **Backend Framework:** Laravel 13.x (PHP 8.3 atau lebih tinggi)
- **Database Engine:** MySQL 8.0+ / MariaDB 10.4+ (SQLite `:memory:` untuk test suite otomatis)
- **Frontend / UI:** Blade Templates, Tailwind CSS 3.4, Alpine.js 3, Chart.js 4, Vite 8
- **Paket Tambahan:**
  - `laravel/socialite`: Autentikasi Google OAuth 2.0 + verifikasi identitas asli pasca-login.
  - `simplesoftwareio/simple-qrcode`: Generasi SVG QR Code per aset.
  - `barryvdh/laravel-dompdf`: Cetak dokumen PDF resmi.
- **Node.js & NPM:** Node.js v18+ dan NPM v9+

---

## Panduan Instalasi & Menjalankan Proyek

### 1. Instalasi Dependensi

```bash
# Instal dependensi backend PHP via Composer
composer install

# Instal dependensi frontend JavaScript & CSS
npm install
```

### 2. Konfigurasi Lingkungan (`.env`)

Salin file contoh konfigurasi dan buat application key:

```bash
copy .env.example .env
php artisan key:generate
```

Sesuaikan konfigurasi database, identitas sekolah (KOP Surat PDF), dan kredensial Google OAuth pada `.env`:

```env
APP_NAME=SiLab
APP_ENV=local
APP_DEBUG=true
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=silab
DB_USERNAME=root
DB_PASSWORD=

# Kustomisasi KOP Surat PDF Resmi
SILAB_INSTANSI="DINAS PENDIDIKAN — PEMERINTAH DAERAH"
SILAB_NAMA_SEKOLAH="SMK NEGERI 1 — LABORATORIUM KOMPUTER TERPADU"
SILAB_ALAMAT="Jl. Pendidikan Terpadu No. 1 | Telp: (021) 7890123 | Email: silab@smkn1.sch.id"
SILAB_KOTA="Indonesia"
SILAB_KEPALA_LAB_NAMA="Kepala Laboratorium"
SILAB_KEPALA_LAB_NIP="NIP. -"
SILAB_KOORDINATOR_TEKNISI_NAMA="Koordinator Teknisi"
SILAB_KOORDINATOR_TEKNISI_NIP="NIP. -"

# Google OAuth 2.0 (Google Cloud Console -> Credentials -> OAuth Client ID)
GOOGLE_CLIENT_ID=your-google-client-id.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

### 3. Storage Link & Migrasi Database

Pastikan layanan **MySQL** sudah aktif (misalnya melalui Laragon / XAMPP), lalu jalankan:

```bash
# Buat symlink public storage untuk foto aset, avatar & bukti perbaikan
php artisan storage:link

# Jalankan migrasi database
php artisan migrate

# (Opsional) Isi data contoh untuk uji coba
php artisan db:seed
```

### 4. Kompilasi Aset & Jalankan Server Lokal

```bash
npm run build
php artisan serve
```

Aplikasi dapat diakses melalui `http://127.0.0.1:8000`.

---

## Pengujian Otomatis (PHPUnit)

Jalankan seluruh rangkaian pengujian fitur otomatis dengan perintah:

```bash
php artisan test
```

### Modul Pengujian:
- `tests/Feature/RoleAccessTest.php`: Autentikasi dan isolasi hak akses RBAC 3 role.
- `tests/Feature/MasterDataTest.php`: CRUD Laboratorium, Kategori, Aset, penomoran otomatis, dan cetak QR Code.
- `tests/Feature/UserManagementTest.php`: CRUD Pengguna oleh Admin beserta guard keamanan penghapusan.
- `tests/Feature/TiketPengaduanTest.php`: Pelaporan cepat dari Beranda & Scan QR tanpa login vs Member login.
- `tests/Feature/TiketPengerjaanTest.php`: Validasi Admin, disposisi teknisi, update status, sparepart, reopen, dan konfirmasi.
- `tests/Feature/DashboardDanNotifikasiTest.php`: Metrik dashboard Chart.js dan notifikasi dalam aplikasi.
- `tests/Feature/LaporanEksporTest.php`: Filter laporan, ekspor PDF ber-KOP resmi, dan ekspor CSV/Excel UTF-8 BOM.
- `tests/Feature/GoogleAuthTest.php`: Google OAuth 2.0 callback dan wajib lengkapi identitas asli.
- `tests/Feature/SecurityDanEdgeCaseTest.php`: Proteksi IDOR, concurrency multi-tiket, deletion guard, privasi halaman sukses, dan validasi upload berkas.

---

## Lisensi & Hak Cipta

Dikembangkan oleh **Aditya Anugrah** untuk proyek **SiLab — Sistem Informasi Pemeliharaan & Pencatatan Aset Laboratorium Sekolah**.  
Hak Cipta &copy; 2026 Aditya Anugrah. Lisensi terbuka di bawah [MIT License](LICENSE).
