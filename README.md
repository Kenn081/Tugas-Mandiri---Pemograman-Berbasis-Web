# 📦 Aplikasi Stock Gudang Berbasis Web

Aplikasi Stock Gudang Berbasis Web adalah sistem informasi yang digunakan untuk mengelola persediaan barang di gudang secara efektif dan efisien. Aplikasi ini dibangun menggunakan **CodeIgniter 4**, **PHP**, **MySQL**, dan **Bootstrap 5** sehingga memiliki tampilan yang modern, responsif, dan mudah digunakan.

---

## ✨ Fitur Utama

- 🔐 Login & Logout
- 👥 Manajemen Pengguna (Admin, Petugas, Viewer)
- 📂 Manajemen Kategori Barang
- 📏 Manajemen Satuan Barang
- 🏢 Manajemen Supplier
- 📦 Manajemen Data Barang
- 📥 Transaksi Barang Masuk
- 📤 Transaksi Barang Keluar
- 📊 Dashboard Statistik
- 📈 Grafik Barang Masuk & Barang Keluar
- 🥧 Diagram Stok Berdasarkan Kategori
- ⚠️ Notifikasi Barang dengan Stok Minimum
- 📄 Laporan Barang
- 🔍 Pencarian Data
- 📱 Responsive Design

---

## 🛠️ Teknologi yang Digunakan

### Backend
- PHP 8.x
- CodeIgniter 4

### Frontend
- HTML5
- CSS3
- Bootstrap 5
- Bootstrap Icons
- JavaScript
- Chart.js

### Database
- MySQL / MariaDB

### Web Server
- Apache (XAMPP)

---

## 📂 Struktur Folder

```
stock-gudang/
│
├── app/
├── public/
├── writable/
├── vendor/
├── database/
│   └── stock_gudang.sql
├── composer.json
├── env
└── README.md
```

---

## 💻 Persyaratan Sistem

- PHP 8.1 atau lebih baru
- Composer
- MySQL / MariaDB
- Apache (XAMPP)
- Browser Modern (Chrome, Edge, Firefox)

---

## ⚙️ Cara Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username/stock-gudang.git
```

atau download ZIP lalu ekstrak ke folder:

```
xampp/htdocs/
```

---

### 2. Install Dependency

```bash
composer install
```

---

### 3. Buat Database

Masuk ke phpMyAdmin kemudian buat database:

```
stock_gudang
```

Import file:

```
database/stock_gudang.sql
```

---

### 4. Konfigurasi Environment

Copy file

```
env
```

menjadi

```
.env
```

Kemudian ubah konfigurasi database.

```
database.default.hostname = localhost
database.default.database = stock_gudang
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
```

---

### 5. Jalankan Aplikasi

Pastikan Apache dan MySQL telah aktif melalui XAMPP.

Buka browser:

```
http://localhost/stock-gudang/public
```

---

## 👤 Akun Login Default

| Level | Username | Password |
|--------|----------|----------|
| Admin | admin | admin123 |

> Password dapat diubah melalui database atau fitur manajemen pengguna.

---

## 📊 Dashboard

Dashboard menampilkan informasi secara real-time seperti:

- Total Barang
- Total Barang Masuk
- Total Barang Keluar
- Total Stok
- Grafik Barang Masuk
- Grafik Barang Keluar
- Diagram Stok per Kategori
- Daftar Barang dengan Stok Minimum

---

## 🔄 Alur Sistem

```
Login
   │
Dashboard
   │
├── Master Data
│   ├── Kategori
│   ├── Satuan
│   ├── Supplier
│   └── Barang
│
├── Transaksi
│   ├── Barang Masuk
│   └── Barang Keluar
│
├── Laporan
│
└── Logout
```

---

## 📸 Tampilan Aplikasi

- Login
- Dashboard
- Data Barang
- Barang Masuk
- Barang Keluar
- Laporan
- Grafik Dashboard

*(Tambahkan screenshot aplikasi pada bagian ini jika diperlukan.)*

---

## 📌 Keunggulan Aplikasi

- Interface modern menggunakan Bootstrap 5.
- Dashboard informatif dengan grafik.
- Monitoring stok minimum secara otomatis.
- Data barang tersimpan dengan aman di MySQL.
- Mendukung pengelolaan supplier, kategori, dan satuan.
- Responsive sehingga dapat diakses melalui komputer maupun perangkat mobile.

---

## 👨‍💻 Developer

**Kennedy**

Program Studi Sistem Informasi

Universitas Putera Batam

---

## 📄 Lisensi

Aplikasi ini dibuat untuk keperluan pembelajaran, tugas akhir, dan pengembangan sistem informasi pergudangan.

Copyright © 2026 Kennedy. All Rights Reserved.
