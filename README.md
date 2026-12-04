# CampusCare

**Sistem Informasi Pengaduan dan Pelaporan Fasilitas Kampus Berbasis Web**

CampusCare merupakan aplikasi berbasis web yang digunakan untuk membantu mahasiswa menyampaikan pengaduan terkait kerusakan dan permasalahan fasilitas kampus. Admin dapat mengelola pengaduan, memperbarui status, serta memberikan tanggapan kepada mahasiswa.

## Fitur Utama

### Mahasiswa
- Registrasi dan login akun.
- Dashboard mahasiswa.
- Membuat pengaduan fasilitas kampus.
- Memilih kategori pengaduan.
- Mengunggah foto sebagai bukti pengaduan.
- Melihat riwayat dan detail pengaduan.
- Melihat status pengaduan.
- Menerima notifikasi pembaruan pengaduan.

### Admin
- Login sebagai admin.
- Dashboard admin.
- Melihat seluruh pengaduan mahasiswa.
- Mengelola status pengaduan.
- Memberikan tanggapan terhadap pengaduan.
- Mengirim notifikasi pembaruan kepada mahasiswa.

## Teknologi yang Digunakan

- **Backend:** Laravel 13
- **Bahasa Pemrograman:** PHP
- **Database:** MySQL
- **Frontend:** Blade, HTML, CSS, dan JavaScript
- **Dependency Manager:** Composer
- **Version Control:** Git dan GitHub

## Persyaratan Sistem

Pastikan perangkat sudah memiliki:
- PHP 8.3 atau versi yang memenuhi persyaratan Laravel 13.
- Composer.
- MySQL.
- Node.js dan NPM.
- Git.

## Cara Instalasi

1. Clone repository:

```bash
git clone https://github.com/rifqifajrian/CampusCare.git
```

2. Masuk ke folder proyek:

```bash
cd CampusCare
```

3. Install dependency Laravel:

```bash
composer install
```

4. Salin file konfigurasi:

```bash
copy .env.example .env
```

5. Buat application key:

```bash
php artisan key:generate
```

6. Buat database MySQL dengan nama yang akan digunakan pada konfigurasi `.env`.

7. Atur konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan nama database, username, dan password dengan konfigurasi MySQL masing-masing.

8. Jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

9. Buat symbolic link untuk penyimpanan foto:

```bash
php artisan storage:link
```

10. Install dan build aset frontend:

```bash
npm install
npm run build
```

11. Jalankan aplikasi:

```bash
php artisan serve
```

Buka browser dan akses:

```text
http://127.0.0.1:8000
```
## akun demu untuk pengujian

- akun mahasiswa
email : mahasiswa@test.com
pw : 	campuscare123

- akun admin
email : admin@campuscare.test
pw : Admin12345

## Struktur Fitur

```text
CampusCare/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   └── Notifications/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── admin/
│       ├── mahasiswa/
│       └── auth/
├── routes/
│   └── web.php
└── README.md
```

## Tujuan Pengembangan

CampusCare dikembangkan untuk mempermudah proses penyampaian pengaduan fasilitas kampus, membantu admin dalam mengelola laporan, serta meningkatkan komunikasi antara mahasiswa dan pihak pengelola fasilitas kampus.

## Pengembang

**Proyek:** CampusCare  
**Repository:** https://github.com/rifqifajrian/CampusCare

---

*CampusCare — Mempermudah Pelaporan, Meningkatkan Kepedulian terhadap Fasilitas Kampus.*