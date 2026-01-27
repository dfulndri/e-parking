# 🚗 E-Parking System

Aplikasi manajemen parkir berbasis web yang dirancang untuk mempermudah pencatatan kendaraan masuk, keluar, hingga pemantauan pendapatan secara real-time.

---

## 📸 Screenshots

![Dashboard Overview](src/assets/dashboard.png)
![Exit & Payment](src/assets/exit_payment.png)
![parking_records](src/assets/parking_records.png)
![Vihicle Entry](src/assets/vehicle_entry.png)
*(Catatan: Buat folder 'assets' di repo kamu, simpan screenshot di sana, dan sesuaikan path ini)*

## ✨ Fitur Utama

* **Dashboard Statistik:** Visualisasi jumlah unit terparkir dan total pendapatan (IDR).
* **Vehicle Type Distribution:** Grafik distribusi jenis kendaraan (Truk, Mobil, Sepeda, Bus, Motor).
* **Monthly Revenue:** Grafik pendapatan bulanan yang informatif.
* **Manajemen Parkir:** * Input kendaraan masuk (Entry).
    * Proses pembayaran kendaraan keluar (Exit & Payment).
    * Riwayat data parkir lengkap.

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