# 🚗 E-Parking System

Aplikasi manajemen parkir berbasis web yang dirancang untuk mempermudah pencatatan kendaraan masuk, keluar, hingga pemantauan pendapatan secara real-time.

---

## 📸 Screenshots

![Dashboard Overview](src/assets/dashboard.png)

## ✨ Fitur Utama

### 📊 Dashboard & Statistik
* **Real-time Monitoring**: Menampilkan jumlah kendaraan yang sedang parkir (Currently Parked) secara instan.
* **Financial Summary**: Visualisasi total pendapatan dalam format mata uang IDR.
* **Vehicle Distribution**: Grafik batang yang mengelompokkan jumlah kendaraan berdasarkan tipe (Truk, Mobil, Sepeda, Bus, Motor).
* **Revenue Trends**: Grafik bulanan untuk memantau performa pendapatan dari waktu ke waktu.

### 📥 Manajemen Kendaraan Masuk (Vehicle Entry)
* **Ticket Generation**: Input nomor plat kendaraan dan pemilihan jenis kendaraan melalui dropdown menu.
* **Validation**: Sistem siap mencetak tiket masuk segera setelah tombol "Generate Ticket" ditekan.

### 📤 Manajemen Keluar & Pembayaran (Exit & Payment)
* **Smart Search**: Mencari data kendaraan berdasarkan nomor plat untuk memproses transaksi keluar.
* **Automated Calculation**: Sistem secara otomatis menghitung durasi parkir (dalam jam) dan total biaya (Total Due) yang harus dibayar.
* **Payment Confirmation**: Verifikasi pembayaran sebelum kendaraan dinyatakan keluar dari sistem.

### 📂 Data & Riwayat Parkir (Parking Data)
* **Currently Parked**: Daftar kendaraan yang masih berada di area parkir lengkap dengan Ticket ID, nomor plat, dan waktu masuk.
* **Parking History**: Rekapitulasi data kendaraan yang sudah keluar, mencakup waktu masuk/keluar, durasi total, hingga biaya parkir yang telah dibayar.
* **Management Actions**: Tersedia opsi untuk membatalkan antrean (Cancel) atau menghapus riwayat data jika diperlukan.

## 🛠️ Tech Stack

* **Language:** PHP
* **Server:** Nginx
* **Database:** MySQL
* **Containerization:** Docker & Docker Compose
* **Frontend:** HTML, CSS, Chart.js (untuk visualisasi data)

## 📁 Struktur Folder

Berdasarkan arsitektur proyek:
- `nginx/`: Konfigurasi server Nginx.
- `php/`: Lingkungan PHP dan Dockerfile terkait.
- `src/`: Source code aplikasi.
    - `config/`: Koneksi database.
    - `layout/`: Komponen UI (Header, Sidebar, Footer).
    - `logic/`: Logika backend dan kalkulasi statistik.
    - `index.php`: Halaman Dashboard utama.

## 🚀 Cara Instalasi

Pastikan kamu sudah menginstal **Docker** dan **Docker Compose** di komputermu.

1. Clone repositori ini:
   ```bash
   git clone [https://github.com/dfulndri/e-parking.git](https://github.com/dfulndri/e-parking.git)