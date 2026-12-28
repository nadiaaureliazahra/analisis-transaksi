# Analisis Transaksi

Aplikasi **Analisis Transaksi** merupakan aplikasi berbasis web yang dikembangkan untuk membantu pengelolaan produk dan transaksi serta menyediakan analisis data transaksi dengan dukungan kecerdasan buatan (Artificial Intelligence/AI).

Aplikasi ini dirancang untuk memudahkan pengguna dalam mengelola data transaksi, memantau aktivitas, serta memperoleh informasi yang dapat membantu memahami pola transaksi.

## Fitur Utama

- **Manajemen Produk** – Mengelola data produk yang digunakan dalam transaksi.
- **Manajemen Transaksi** – Menambahkan, melihat, mengubah, dan menghapus data transaksi.
- **Riwayat Aktivitas** – Menampilkan catatan aktivitas pengguna dalam aplikasi.
- **Pengaturan** – Mengelola konfigurasi dan preferensi aplikasi.
- **Analisis Transaksi** – Mengolah data transaksi untuk memperoleh informasi dan pola yang relevan.
- **Fitur AI** – Memberikan bantuan analisis dan informasi berdasarkan data transaksi.

## Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| Laravel 12 | Framework pengembangan aplikasi |
| PHP 8.2+ | Bahasa pemrograman backend |
| MySQL | Sistem manajemen basis data |
| HTML | Struktur halaman web |
| CSS | Pengaturan tampilan |
| JavaScript | Interaktivitas antarmuka |
| Composer | Pengelola dependensi PHP |
| Node.js dan NPM | Pengelola dependensi frontend |

## Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

- PHP versi 8.2 atau lebih baru.
- Composer.
- MySQL.
- Node.js dan NPM.
- Web browser.

## Instalasi dan Konfigurasi

### 1. Clone Repository

Unduh kode sumber proyek dari GitHub:

```bash
git clone https://github.com/nadiaaureliazahra/analisis-transaksi.git
```

### 2. Masuk ke Direktori Proyek

```bash
cd analisis-transaksi
```

### 3. Instal Dependensi PHP

```bash
composer install
```

### 4. Instal Dependensi Frontend

```bash
npm install
```

### 5. Buat File Environment

Salin file `.env.example` menjadi `.env`.

```bash
cp .env.example .env
```

Pada Windows, file tersebut juga dapat disalin secara manual melalui File Explorer.

### 6. Generate Application Key

```bash
php artisan key:generate
```

### 7. Konfigurasi Database

Buat database baru melalui MySQL, kemudian sesuaikan konfigurasi database pada file `.env`.

Contoh konfigurasi:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=analisis_transaksi
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan nama database, username, dan password dengan konfigurasi MySQL yang digunakan.

### 8. Konfigurasi API AI

Apabila menggunakan layanan AI eksternal, masukkan API key melalui file `.env` sesuai nama variabel yang digunakan dalam konfigurasi aplikasi.

Jangan membagikan API key atau informasi rahasia ke repositori GitHub.

### 9. Jalankan Migrasi Database

```bash
php artisan migrate
```

### 10. Build Aset Frontend

```bash
npm run build
```

## Menjalankan Aplikasi

Jalankan perintah berikut:

```bash
php artisan serve
```

Aplikasi dapat diakses melalui browser pada alamat:

```text
http://127.0.0.1:8000
```

Untuk menjalankan proses pengembangan frontend secara terpisah, gunakan:

```bash
npm run dev
```

## Struktur Direktori

Struktur utama proyek Laravel:

```text
analisis-transaksi/
├── app/
│   ├── Http/
│   ├── Models/
│   └── ...
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
├── public/
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
├── routes/
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── package.json
└── README.md
```

## Keamanan

- Jangan mengunggah file `.env` ke repositori publik.
- Jangan mencantumkan API key, password, atau kredensial pribadi dalam kode sumber.
- Gunakan `.env.example` sebagai contoh konfigurasi lingkungan.
- Sesuaikan konfigurasi aplikasi dengan lingkungan pengembangan maupun produksi.

## Pengembang

Proyek ini dikembangkan sebagai bagian dari kegiatan akademik Program Studi Informatika.

**Repository:**  
https://github.com/nadiaaureliazahra/analisis-transaksi

---

*Dokumentasi ini disusun untuk memberikan informasi mengenai aplikasi, teknologi, serta panduan instalasi dan penggunaan proyek Analisis Transaksi.*
