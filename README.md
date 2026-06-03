Berikut adalah isi lengkap untuk file `README.md`. Anda bisa langsung menyalin seluruh teks di dalam kotak ini dan menyimpannya sebagai file `README.md` di *root folder* proyek Anda:

```markdown
# 📝 Collaborative Notes - Real-time Note Sharing 🚀

Aplikasi catatan kolaboratif berbasis web yang memungkinkan pengguna untuk membuat, mengedit, dan menghapus catatan secara *real-time*. Dibangun dengan fokus pada sinkronisasi instan antar pengguna menggunakan **Laravel Reverb**.

## ✨ Fitur Utama

* **Real-time Collaboration**: Perubahan konten catatan tersinkronisasi secara otomatis ke semua *user* tanpa perlu *refresh* halaman.
* **Presence Cursor & Typing Indicator**: Fitur kursor interaktif yang menunjukkan posisi mouse pengguna lain di area kerja secara *real-time* tanpa macet.
* **Smart Filter & Search**: Pencarian catatan berdasarkan judul/isi dan filter tanggal melalui kalender yang responsif.
* **Instant Note Addition**: Penambahan catatan baru langsung muncul di semua perangkat yang terhubung pada detik itu juga.
* **Responsive Design**: Antarmuka bersih, elegan, dan modern menggunakan Tailwind CSS.

## 🛠️ Spesifikasi Teknis

* **Framework**: Laravel 12.x
* **Bahasa Pemrograman**: PHP 8.2+
* **Database**: MySQL / MariaDB
* **Real-time Server**: Laravel Reverb
* **Frontend**: Blade Templating, Tailwind CSS, Quill.js
* **State Management**: Laravel Echo & Pusher (Reverb Protocol)

## 🚀 Cara Instalasi

1. **Clone Repositori**
```bash
   git clone [https://github.com/tasykiaananda/Project-Collaborative.git](https://github.com/tasykiaananda/Project-Collaborative.git)
   cd Project-Collaborative

```

2. **Instal Dependensi PHP**

```bash
   composer install

```

3. **Instal Dependensi Frontend**

```bash
   npm install

```

4. **Konfigurasi Environment (.env)**
Salin file `.env.example` menjadi `.env`.

```bash
   cp .env.example .env
   php artisan key:generate

```

*(Penting: Pastikan mengatur koneksi database, mengubah `BROADCAST_CONNECTION=reverb`, dan mengatur `REVERB_HOST="0.0.0.0"` di file `.env` agar aplikasi bisa diakses via IP lokal).*

5. **Migrasi Database**

```bash
   php artisan migrate

```

6. **Jalankan Aplikasi (Wajib 3 Terminal)**
Agar fitur *real-time* dapat diakses oleh perangkat lain dalam satu jaringan WiFi, buka tiga terminal berbeda dan jalankan perintah berikut secara bersamaan:
* **Terminal 1 (Menjalankan Web Server Laravel):**



```bash
     php artisan serve --host=0.0.0.0 --port=8000
     ```
* **Terminal 2 (Menjalankan Server WebSocket Reverb):**
```bash
     php artisan reverb:start --host=0.0.0.0 --port=8080
     ```
   * **Terminal 3 (Menjalankan Compiler Asset Frontend):**
```bash
     npm run dev
     ```
   
   Setelah ketiga terminal berjalan, akses aplikasi melalui *browser* menggunakan IP jaringan Anda (contoh: `http://192.168.x.x:8000`).

## 🗄️ Struktur Database

Tabel utama yang digunakan dalam proyek ini adalah `notes` yang menyimpan:
* `user_id`: Identitas pembuat catatan.
* `title`: Judul catatan.
* `content`: Isi detail catatan.
* `timestamps`: Waktu pembuatan dan pembaruan.

--- 
💡 Dikembangkan oleh **Tasykia Ananda** - Prodi Sistem Informasi, Universitas Malikussaleh.

```