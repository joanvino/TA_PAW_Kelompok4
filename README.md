# TA_PAW_Kelompok4

# 🎟️ TiketWar – Aplikasi Pemesanan Tiket Konser

TiketWar merupakan aplikasi berbasis web untuk melakukan pemesanan tiket konser secara online. Aplikasi ini dikembangkan menggunakan Laravel, MySQL, dan React sebagai bagian dari Tugas Akhir mata kuliah Pemrograman Aplikasi Web.

## 👥 Identitas Kelompok

Kelompok 4

| No. | Nama Anggota | NPM |
|---|---|---|
| 1 | Joan Antonio Vino Palebangan | 240712928 |
| 2 | Tabita Adventina Omegasari| 240712832 |
| 3 | Alegra Bone Fasia Samosir | 240712962 |
| 4 | Berlin Lukita | 230712517 |

## 🚀 Teknologi yang Digunakan

- Backend: Laravel 13
- Frontend: React
- Database: MySQL
- Bahasa Pemrograman:** PHP, JavaScript
- Styling: CSS
- Development Tools:** Visual Studio Code, XAMPP, Git, GitHub
- API: Laravel API dan Sanctum

## ✨ Fitur Pengembangan

Berikut fitur tambahan yang dikembangkan oleh Kelompok 4:

| Kode | Nama Fitur | Penanggung Jawab |
|---|---|---|
| E | Tiket Elektronik | Alegra Bone Fasia Samosir |
| K | Ulasan Konser | Berlin Lukita |
| J | Log Aktivitas Admin | Tabita Adventina Omegasari |
| I | Pembatasan Pembelian | Joan Antonio Vino Palebangan |

### Fitur E – Tiket Elektronik
- Menghasilkan kode tiket unik setelah pesanan dibayar.
- Pembeli dapat melihat kode tiket elektronik.
- Admin atau petugas dapat melakukan pemeriksaan tiket.
- Tiket hanya dapat digunakan satu kali.
- Mencatat waktu check-in.

### Fitur K – Ulasan Konser
- Pembeli dengan pesanan berstatus lunas dapat memberikan ulasan.
- Rating menggunakan skala 1–5 bintang.
- Pembeli dapat memberikan komentar terhadap konser.
- Satu pesanan hanya dapat memberikan satu ulasan.
- Menampilkan rata-rata rating dan jumlah ulasan.
- Admin dapat melihat dan menghapus ulasan.

### Fitur J – Log Aktivitas Admin
- Mencatat aktivitas penting yang dilakukan admin.
- Menyimpan informasi admin, aktivitas, objek yang diubah, dan waktu.
- Menampilkan riwayat aktivitas pada halaman admin.

### Fitur I – Pembatasan Pembelian
- Membatasi maksimal pembelian 10 tiket dalam satu pesanan.
- Validasi batas pembelian dilakukan pada sisi server.
- Mencegah satu aksi pemesanan menghasilkan pesanan ganda.
- Memastikan stok hanya berkurang satu kali untuk satu aksi pemesanan.

## 📋 Kebijakan Aplikasi

1. Maksimal pembelian tiket adalah 10 tiket dalam satu pesanan.
2. Harga dan total pesanan dihitung oleh sistem.
3. Pembeli hanya dapat memberikan ulasan menggunakan kode pesanan yang valid dan berstatus lunas.
4. Satu pesanan hanya dapat memberikan satu ulasan.
5. Rating ulasan berada pada rentang 1–5.
6. Tiket elektronik hanya diterbitkan untuk pesanan yang telah lunas.
7. Setiap tiket elektronik hanya dapat digunakan satu kali untuk check-in.
8. Aktivitas penting admin dicatat dalam sistem.

## ⚙️ Instalasi dan Cara Menjalankan Proyek

### 1. Persyaratan

Pastikan perangkat sudah memiliki:
- PHP dan Composer.
- Node.js dan npm.
- MySQL atau XAMPP.
- Git.

### 2. Clone Repository

```bash
git clone https://github.com/joanvino/TA_PAW_Kelompok4.git
cd TA_PAW_Kelompok4
```

### 3. Menjalankan Backend Laravel

Masuk ke folder Laravel:

```bash
cd tiketwar
```

Install dependency:

```bash
composer install
```

Salin file konfigurasi:

```bash
copy .env.example .env
```

Buat application key:

```bash
php artisan key:generate
```

Sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tiketwar-tugasakhir
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan MySQL sudah berjalan melalui XAMPP dan database `tiketwar-tugasakhir` sudah dibuat melalui phpMyAdmin.

Jalankan migration dan seeder:

```bash
php artisan migrate:fresh --seed
```

Jalankan server Laravel:

```bash
php artisan serve
```

Backend dapat diakses melalui:

`http://127.0.0.1:8000`

### 4. Menjalankan Frontend React

Buka terminal baru dan masuk ke folder React:

```bash
cd tiketwar-react
```

Install dependency:

```bash
npm install
```

Pastikan file `.env` React berisi:

```env
VITE_API_URL=http://127.0.0.1:8000/api
```

Jalankan React:

```bash
npm run dev
```

Frontend dapat diakses melalui:

`http://localhost:5173`

Catatan: Backend Laravel dan frontend React harus dijalankan secara bersamaan.

## 🔐 Cara Membuat Akun Admin

Akun admin dibuat melalui konfigurasi dan seeder Laravel.

1. Buka file `.env` pada folder `tiketwar`.
2. Isi konfigurasi `ADMIN_EMAIL` dan `ADMIN_PASSWORD` sesuai akun admin yang ingin dibuat.
3. Jalankan perintah:

```bash
php artisan db:seed --class=AdminSeeder
```

4. Buka halaman login admin:

`http://127.0.0.1:8000/login`

5. Masukkan email dan password admin yang telah dikonfigurasi.

Catatan: Email dan password admin tidak dicantumkan dalam repository demi keamanan.

## 🌐 Link Aplikasi

- GitHub Repository: https://github.com/joanvino/TA_PAW_Kelompok4

## 📝 Kolaborasi Pengembangan

Pengembangan aplikasi dilakukan secara berkelompok menggunakan Git dan GitHub.

- Setiap fitur dikembangkan pada branch masing-masing.
- Perubahan dikirim melalui Pull Request.
- Setiap Pull Request harus ditinjau minimal satu anggota lain sebelum di-merge.
- Branch `main` digunakan untuk kode yang telah ditinjau dan disetujui.

---

Universitas Atma Jaya Yogyakarta**  
Program Studi Informatika  
Mata Kuliah Pemrograman Aplikasi Web

TiketWar – Kelompok 4