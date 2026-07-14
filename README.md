# Sistem Absensi Karyawan QR Code

Sistem absensi karyawan berbasis PHP Native, QR Code dinamis, validasi lokasi, dan dashboard admin. Aplikasi ini dirancang untuk kebutuhan absensi sederhana di lingkungan kantor/pabrik dengan validasi radius lokasi dan token harian yang ditandatangani menggunakan HMAC.

![Portal Website](docs/screenshots/portal-jaya-abadi.png)

## Tampilan Website

### Portal Utama

![Portal Utama](docs/screenshots/portal-jaya-abadi.png)

### Login Admin

![Login Admin](docs/screenshots/admin-login.png)

### Login Pegawai

![Login Pegawai](docs/screenshots/employee-login.png)

## Fitur Utama

- **Portal multi-role** untuk Admin dan Pegawai.
- **Login Admin dan Pegawai** dengan password hash.
- **QR Code harian dinamis** untuk setiap pegawai.
- **Validasi token QR** menggunakan HMAC SHA-256.
- **Validasi tanggal QR** agar QR lama tidak bisa dipakai.
- **Validasi lokasi admin** menggunakan GPS dan radius lokasi.
- **Dukungan multi-lokasi/pabrik** melalui tabel `settings`.
- **Scanner QR admin** untuk mencatat kehadiran pegawai.
- **Fallback token manual** jika QR tidak muncul atau kamera bermasalah.
- **Laporan absensi admin** lengkap dengan link Google Maps.
- **Riwayat absensi pegawai**.
- **Peta sebaran pabrik** berbasis Leaflet dan GeoJSON.
- **Installer database** melalui `install/setup.php`.
- **Responsive layout** untuk desktop, tablet, dan mobile.

## Teknologi

- PHP Native
- MySQL/MariaDB
- Bootstrap 5
- Bootstrap Icons
- Leaflet.js
- DataTables
- SweetAlert2
- html5-qrcode
- QR Server API untuk generate gambar QR

## Struktur Project

```text
.
├── admin/                  # Halaman admin: dashboard, scanner, laporan, peta, pengaturan
├── api/                    # Endpoint proses absensi
├── assets/img/             # Gambar pabrik
├── data/                   # GeoJSON peta pabrik
├── employee/               # Halaman pegawai: QR harian dan riwayat absensi
├── includes/               # Koneksi database, header, footer
├── install/                # Setup database dan SQL dump
├── docs/screenshots/       # Screenshot website untuk dokumentasi
├── index.php               # Portal utama
├── login.php               # Redirect login
├── logout.php              # Logout session
├── LICENSE                 # Lisensi MIT
└── README.md               # Dokumentasi project
```

## Persyaratan

Pastikan komputer/server sudah memiliki:

- PHP 8.0 atau lebih baru
- MySQL/MariaDB
- Web server Apache/Nginx atau Laragon/XAMPP
- Browser modern dengan izin kamera dan lokasi

Project ini cocok dijalankan di Laragon dengan path:

```text
C:\laragon\www\qrcode_uasig
```

## Instalasi

### 1. Clone repository

```bash
git clone https://github.com/rahmawati6/sistem_absensi_karyawan_qrcode.git
```

Jika memakai Laragon, pindahkan folder hasil clone ke:

```text
C:\laragon\www\qrcode_uasig
```

Atau clone langsung:

```bash
cd C:\laragon\www
git clone https://github.com/rahmawati6/sistem_absensi_karyawan_qrcode.git qrcode_uasig
```

### 2. Konfigurasi database

Sesuaikan file `includes/db.php` jika username/password database berbeda.

Default konfigurasi:

```php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_absensi_aulia';
```

### 3. Buat database

Buka URL berikut di browser:

```text
http://localhost/qrcode_uasig/install/setup.php
```

Installer akan membuat:

- Database `db_absensi_aulia`
- Tabel `users`
- Tabel `settings`
- Tabel `attendance`
- Tabel `factories`
- Data default admin, pegawai, lokasi, dan pabrik

Alternatif lain, import manual:

```text
install/database.sql
```

### 4. Jalankan aplikasi

Buka:

```text
http://localhost/qrcode_uasig/
```

## Akun Default

| Role | Username | Password |
| --- | --- | --- |
| Admin | `admin` | `admin` |
| Pegawai | `karyawan1` | `12345` |
| Pegawai | `karyawan2` | `12345` |
| Pegawai | `karyawan3` | `12345` |

> Setelah aplikasi dipakai sungguhan, sebaiknya ubah password default melalui database atau tambahkan fitur manajemen user.

## Cara Menggunakan

### Admin

1. Buka portal utama.
2. Pilih **Portal Admin**.
3. Login menggunakan akun admin.
4. Buka menu **Pengaturan** untuk memastikan lokasi dan radius absensi sudah benar.
5. Buka menu **Scanner Absensi**.
6. Izinkan akses lokasi dan kamera di browser.
7. Scan QR Code pegawai.
8. Jika kamera bermasalah, gunakan fitur **Input token manual**.
9. Cek hasil absensi di menu **Laporan**.

### Pegawai

1. Buka portal utama.
2. Pilih **Portal Pegawai**.
3. Login menggunakan akun pegawai.
4. Tampilkan QR Code harian ke admin.
5. Jika QR tidak muncul, buka bagian **Token manual** lalu berikan token ke admin.
6. Cek riwayat absensi di menu **Riwayat Absensi**.

## Alur Absensi

1. Pegawai login dan mendapatkan QR/token harian.
2. Token berisi `uid`, `date`, dan `sig`.
3. Admin harus berada di radius lokasi yang valid.
4. Admin memindai QR atau memasukkan token manual.
5. API memvalidasi:
   - Format token
   - Signature HMAC
   - Tanggal token
   - Role pegawai
   - Duplikasi absensi pada hari yang sama
6. Jika valid, data masuk ke tabel `attendance`.

## Catatan Browser

Fitur scanner dan lokasi membutuhkan izin browser:

- Kamera
- Lokasi/GPS

Jika izin tidak muncul:

- Gunakan Chrome/Edge terbaru
- Pastikan website dibuka dari `localhost`
- Klik ikon izin di address bar browser
- Refresh halaman setelah izin diberikan

## Database

Nama database default:

```text
db_absensi_aulia
```

Tabel utama:

- `users` untuk admin dan pegawai
- `settings` untuk titik lokasi absensi
- `attendance` untuk catatan kehadiran
- `factories` untuk metadata peta pabrik

## Keamanan

Beberapa hal yang sudah diterapkan:

- Password default disimpan dalam bentuk hash.
- QR memakai signature HMAC SHA-256.
- QR hanya berlaku pada tanggal yang sama.
- Admin tidak bisa memproses absensi di luar radius lokasi.
- Pegawai tidak bisa menggunakan QR lama.
- Satu pegawai hanya bisa absen satu kali per hari.

Rekomendasi untuk produksi:

- Ganti `RAHASIA_PT_AULIA` dengan secret dari environment variable.
- Tambahkan fitur ubah password.
- Tambahkan CSRF token pada form penting.
- Batasi akses folder `install/` setelah setup selesai.
- Gunakan HTTPS jika aplikasi dipasang di server publik.

## Lisensi

Project ini menggunakan lisensi MIT. Lihat file [LICENSE](LICENSE).
