# DompetKu - Personal Finance Tracker & Dompi AI WhatsApp

**DompetKu** adalah aplikasi pencatatan keuangan pribadi berbasis web (*multi-user*) dengan antarmuka modern bergaya **Apple HIG (Deep Graphite + Liquid Glass)** yang mendukung **Dark Mode & Light Mode**, fitur **Rekap Keuangan Mingguan & Bulanan**, serta integrasi asisten pintar **Dompi AI via WhatsApp** untuk mencatat transaksi melalui **Teks**, **Foto Struk**, dan **Voice Note (Suara)**.

Live Demo: [https://dompetku.hamumu.my.id](https://dompetku.hamumu.my.id)

---

## Fitur Utama

### Aplikasi Web

- **Multi-User & Autentikasi Aman:** Setiap pengguna memiliki data transaksi, saldo, dan koneksi WhatsApp yang terisolasi secara privat.
- **Ringkasan Saldo Real-Time:** Menampilkan sisa saldo, total pemasukan, total pengeluaran, serta proporsi arus kas secara langsung.
- **Pencatatan Transaksi Cepat:** Tambah, edit, hapus, filter (*Semua / Pemasukan / Pengeluaran*), dan cari transaksi dengan format angka ribuan otomatis (`Rp 2.000.000`).
- **Rekap Keuangan Mingguan & Bulanan:** Pantau arus kas per periode lengkap dengan navigasi periode sebelumnya, grafik batang perbandingan, dan breakdown persentase per kategori.
- **Desain Modern:** Tema *Deep Graphite + Liquid Glass* untuk Dark Mode dan *Apple Clean Light* untuk Light Mode dengan toggle cepat di floating navbar.
- **Pengaturan Profil & Koneksi WhatsApp:** Kelola informasi akun, kata sandi, serta menautkan nomor WhatsApp ke akun DompetKu.

### Dompi AI via WhatsApp

- **Pencatatan via Teks Natural:** Kirim pesan seperti `beli kopi susu 25rb` atau `dapat freelance 500rb`; AI mengekstrak tipe, nominal, judul, dan kategori.
- **Pencatatan via Foto Struk:** Kirim foto struk belanja atau screenshot transfer; Gemini 2.5 Flash membaca Grand Total dan mencatatnya otomatis.
- **Pencatatan via Voice Note:** Kirim suara seperti `tadi makan ayam geprek dua puluh dua ribu` atau `cek saldo sekarang`.
- **Cek Saldo & Ringkasan Instan:** Ketik `cek saldo` atau `rekap` untuk melihat sisa saldo dan ringkasan terbaru.
- **Indikator Sumber Transaksi:** Transaksi dari WhatsApp tampil di dashboard dengan ikon WhatsApp.

---

## Arsitektur Sistem

Backend Laravel menjadi *Single Source of Truth* untuk validasi, relasi multi-user, dan penyimpanan database. n8n bertugas sebagai orchestrator dan Gemini 2.5 Flash sebagai multimodal AI parser.

```text
User (Teks / Foto Struk / Voice Note)
   |
   v
[WhatsApp] --> [WAHA (WhatsApp HTTP API)]
                      | Webhook: event message
                      v
               [n8n Workflow]
                 | 1. Filter dan normalisasi nomor WA
                 | 2. Unduh media untuk foto atau voice note
                 | 3. Gemini 2.5 Flash menghasilkan JSON
                 | 4. HTTP Request dengan X-DOMPI-SECRET
                 v
               [Laravel API DompetKu]
                      |
                      v
               [MySQL Database]
                      |
                      v
               [Balasan ke WAHA --> WhatsApp User]
```

---

## Teknologi

| Lapisan | Teknologi |
| :--- | :--- |
| Backend & Web | Laravel, PHP, MySQL |
| Frontend & UI | Blade, Tailwind CSS, Vite, Apple HIG Liquid Glass |
| AI Multimodal | Google Gemini 2.5 Flash |
| Workflow Orchestrator | n8n (Self-Hosted) |
| WhatsApp Gateway | WAHA (NOWEB Engine) |
| Infrastruktur | VPS Linux + aaPanel + HTTPS/SSL |

---

## Instalasi Lokal

### 1. Clone Repositori

```bash
git clone https://github.com/HayyanUinar/dompetku.git
cd dompetku
```

### 2. Install Dependensi

```bash
composer install
npm install
```

### 3. Konfigurasi Environment

Salin `.env.example` menjadi `.env`, lalu sesuaikan database dan konfigurasi bot Dompi AI:

```bash
cp .env.example .env
php artisan key:generate
```

Tambahkan variabel berikut ke `.env`:

```env
DOMPI_BOT_SECRET=isi_dengan_kode_rahasia_acak_panjang
DOMPI_BOT_NUMBER=6289527250532
```

### 4. Migrasi Database & Build Asset

```bash
php artisan migrate
npm run build
```

### 5. Jalankan Aplikasi

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser.

---

## Dokumentasi API Bot

Seluruh endpoint bot diproteksi menggunakan header `X-DOMPI-SECRET` yang dicocokkan dengan `DOMPI_BOT_SECRET` di `.env`.

### Catat Transaksi Baru

- Endpoint: `POST /api/bot/transactions`
- Headers:
  - `Content-Type: application/json`
  - `Accept: application/json`
  - `X-DOMPI-SECRET: <DOMPI_BOT_SECRET>`

```json
{
  "whatsapp_number": "6282164701532",
  "type": "expense",
  "amount": 25000,
  "title": "Es Kopi Susu",
  "category": "Makanan & Minuman",
  "note": "Dicatat via Dompi AI WhatsApp"
}
```

### Cek Ringkasan Saldo

- Endpoint: `GET /api/bot/summary?whatsapp_number=6282164701532`
- Headers:
  - `Accept: application/json`
  - `X-DOMPI-SECRET: <DOMPI_BOT_SECRET>`

---

## Setup Integrasi WAHA & n8n

1. **WAHA:**
   - Buat dan jalankan sesi WhatsApp, misalnya `sesi_1`, lalu scan QR Code menggunakan nomor WhatsApp bot.
   - Pastikan status sesi menjadi `WORKING`.
   - Arahkan Webhook URL sesi ke Production Webhook URL n8n, misalnya `https://n8n.domainmu.com/webhook/dompi-wa`, dengan event `message`.

2. **n8n:**
   - Import workflow Dompi AI yang digunakan pada deployment.
   - Isi node konfigurasi dengan URL WAHA, API key WAHA jika digunakan, URL DompetKu, secret Dompi, dan API key Gemini.
   - Pastikan nilai `cfg_dompi_secret` sama dengan `DOMPI_BOT_SECRET` di `.env`.
   - Simpan dan aktifkan workflow.

---

## Deploy Update ke Server Produksi

```bash
cd /www/wwwroot/dompetku.hamumu.my.id
git pull origin main
npm run build
php artisan migrate --force
php artisan view:clear
php artisan optimize
```

---

## Lisensi

Proyek ini dikembangkan sebagai bagian dari pengembangan aplikasi web dan integrasi AI. Bebas digunakan dan dikembangkan lebih lanjut untuk kebutuhan pembelajaran.
