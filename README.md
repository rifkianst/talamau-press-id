# Talamau Press.id

> **"Berani Menguji, Jujur Menyampaikan."**

**Talamau Press.id** adalah portal berita digital independen berbasis web yang dibangun menggunakan **Laravel 13**, **PHP 8.5**, **MySQL**, dan **Blade**. Aplikasi ini dirancang untuk menyajikan berita, liputan mendalam, opini, dan sorotan rubrik secara cepat, jernih, dan terstruktur, dilengkapi panel manajemen berita serta manajemen akun admin berbasis role.

---

## Fitur Utama

- **Halaman Publik & Navigasi Kategori/Rubrik**
  - Tampilan beranda dengan *Breaking News Ticker*, Headline Utama (*Featured*), daftar Berita Terbaru, Sorotan Rubrik, serta widget Berita Terpopuler berdasarkan jumlah pembaca (`views`).
  - Filter kategori & rubrik yang ketat untuk:
    - **Menu Utama:** `Beranda`, `Info Tuahbasamo`, `Ekonomi`, `Hukum`, `Politik`, `Sastra`, `Opini`, `Tokoh`
    - **Rubrik & Fitur:** `Politik`, `Investigasi`, `Hukum`, `Ekonomi`, `Lingkungan`, `Humaniora`, `Perspektif`, `Sastra`
  - Pencarian berita (`?q=`) dan modal baca artikel lengkap dengan fitur salin tautan artikel.

- **CRUD Artikel & Unggah Gambar Sampul**
  - Tambah, edit, dan hapus berita langsung melalui modal **Kelola Berita** khusus admin.
  - Mendukung unggah gambar sampul lokal (`JPG`, `PNG`, `WebP`, maks. 2 MB) ke disk `public` (`storage/app/public/articles`), input URL gambar eksternal, atau gambar default otomatis bila dikosongkan.
  - Pembersihan otomatis file gambar lokal lama saat gambar diganti atau artikel dihapus.

- **Autentikasi Admin Berbasis Role Middleware**
  - Halaman login & logout khusus redaksi (`/login`, `/logout`).
  - Proteksi rute mutasi artikel (`POST`, `PUT`, `DELETE`) dan rute manajemen admin menggunakan middleware `auth` dan `admin` (`EnsureUserIsAdmin`) yang mengembalikan `403 Forbidden` bagi pengguna non-admin.

- **Manajemen Akun Admin**
  - Penambahan akun admin baru (`role = 'admin'`) dengan validasi email unik dan password minimal 8 karakter.
  - Fitur ganti kata sandi untuk akun admin yang sedang login dengan verifikasi kata sandi saat ini.

---

## Tech Stack

- **Backend Framework:** Laravel 13
- **Bahasa Pemrograman:** PHP 8.5
- **Database:** MySQL
- **Templating Engine:** Blade
- **Styling:** CSS kustom (`public/css/style.css`)

---

## Panduan Instalasi Lokal (Laragon)

Pastikan **Laragon** sudah terpasang dengan **PHP 8.5**, **Composer**, **Apache**, dan **MySQL**.

### 1. Clone Repositori
Buka terminal di direktori `C:\laragon\www` lalu jalankan:
```bash
git clone <url-repositori-anda> sunshine-news
cd sunshine-news
```

### 2. Instal Dependensi PHP
```bash
composer install
```

### 3. Salin dan Konfigurasi `.env`
```bash
cp .env.example .env
```
Sesuaikan konfigurasi database MySQL di file `.env`:
```env
APP_NAME="Talamau Press.id"
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sunshine_news
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Jalankan Apache & MySQL di Laragon
Buka aplikasi **Laragon**, klik **Start All** agar layanan **Apache** dan **MySQL** aktif, lalu buat database kosong bernama `sunshine_news` di MySQL (misalnya melalui HeidiSQL atau phpMyAdmin).

### 6. Jalankan Migrasi & Seeder
```bash
php artisan migrate --seed
```
Perintah ini akan membuat seluruh tabel yang diperlukan beserta 1 akun admin default:
- **Email:** `admin@sunshine.local`
- **Password:** `password123`

*(Disarankan segera mengganti kata sandi melalui menu **Kelola Admin** setelah login pertama kali.)*

### 7. Hubungkan Storage Publik
```bash
php artisan storage:link
```
Langkah ini menghubungkan `public/storage` ke `storage/app/public` agar gambar sampul berita yang diunggah dapat ditampilkan di browser.

### 8. Akses Aplikasi
Buka aplikasi melalui virtual host Laragon (misalnya `http://sunshine-news.test`) atau jalankan server pengembangan bawaan Laravel:
```bash
php artisan serve
```
Lalu akses di `http://127.0.0.1:8000`.

---

## Pengembang

- **Rifki Ananda** (`rifkianst`)
