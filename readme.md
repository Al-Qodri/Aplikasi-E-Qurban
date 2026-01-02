# 🐄 E-Qurban System (Hybrid App)

**E-Qurban** adalah sistem manajemen ibadah qurban digital yang dirancang untuk memudahkan panitia masjid dan shohibul qurban (pekurban).

Project ini menggunakan arsitektur Hybrid: **Laravel** sebagai backend utama (Core System) dan **Node.js** sebagai microservice untuk menangani notifikasi real-time/WhatsApp Gateway.

## 📸 Screenshots
*(Nanti lu upload screenshot aplikasi lu di sini, biar orang tau tampilannya)*

## 🚀 Fitur Unggulan

### Backend (Laravel)
- **Manajemen Data:** CRUD untuk Hewan Qurban, Shohibul Qurban, dan Panitia.
- **Keuangan:** Rekapitulasi pemasukan dan pengeluaran operasional.
- **Reporting:** Cetak laporan dan kwitansi otomatis (PDF).
- **Dashboard Admin:** Statistik visual data qurban tahunan.

### Services (Node.js)
- **WhatsApp Notification:** Kirim pesan otomatis ke pekurban saat:
  - Pembayaran diterima.
  - Hewan disembelih (disertai foto).
  - Daging mulai didistribusikan.
- **Real-time Monitoring:** Update status pemotongan tanpa refresh halaman.

## 🛠️ Teknologi yang Digunakan

- **Core Backend:** Laravel 10 (PHP)
- **Microservice:** Node.js (Express.js)
- **Database:** MySQL
- **Frontend:** Bootstrap / Tailwind / Blade Templates
- **Lainnya:** WhatsApp Web JS / Baileys (untuk Bot WA)

## 📦 Cara Install (Localhost)

1. **Clone Repository**
   ```bash
   git clone [https://github.com/username-lu/e-qurban.git](https://github.com/username-lu/e-qurban.git)