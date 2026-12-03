# Morrissey Hotel Residences: Sistem Reservasi Hotel/Homestay

Projek Akhir **Pemrograman Web 2 (22TIF0433)**, Universitas Pamulang. Judul nomor 13: *Sistem Reservasi Hotel/Homestay*.
Dibangun dengan PHP 8.x, Laravel, MySQL/MariaDB, Blade + Tailwind CSS, dan Git.

Repositori GitHub: https://github.com/daffaardinsyah12/morrissey-hotel-residences

## Identitas pembuat

| Keterangan | Isi |
|---|---|
| Nama | Daffa Ardinsyah Putra |
| NIM | 231011400935 |
| Program studi | S1 Teknik Informatika, Universitas Pamulang |
| Kelas | 07TPLP023 |
| Mata kuliah | Pemrograman Web 2 (22TIF0433), dosen pengampu Jaka Sutresna, S.Kom., M.Kom. |

## Deskripsi

Aplikasi web untuk mengelola reservasi kamar penginapan. Tamu dapat mengecek ketersediaan kamar per tanggal,
memesan, dan mengunggah bukti bayar. Resepsionis memverifikasi pembayaran, mengelola check-in dan check-out,
serta membuat reservasi walk-in. Admin mengelola data kamar, tipe kamar, pengguna, dan melihat laporan okupansi
yang bisa dicetak ke PDF atau diekspor ke Excel.

## Akun login contoh (kata sandi semua: `password`)

| Role | Email | Akses |
|---|---|---|
| Admin | admin@hotel.test | Semua fitur + kelola tipe kamar, kamar, pengguna |
| Resepsionis | resepsionis@hotel.test | Reservasi, verifikasi bayar, check-in/out, walk-in, laporan |
| Tamu | tamu@hotel.test | Cek kamar, pesan, bayar, lihat reservasi sendiri |

## Instalasi dengan XAMPP (Windows)

Prasyarat: XAMPP dengan **PHP 8.2 atau lebih baru**, [Composer](https://getcomposer.org), dan [Git](https://git-scm.com). Perlu koneksi internet (Composer, font, dan Tailwind CDN).

1. Nyalakan **Apache** dan **MySQL** di XAMPP Control Panel.
2. Di `C:\xampp\php\php.ini`, pastikan baris ini aktif (tanpa titik koma di depan): `extension=gd`, `extension=zip`, `extension=mbstring`, `extension=fileinfo`, `extension=intl`. Restart Apache setelah mengubah.
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`) lalu buat database kosong bernama **`morrissey_hotel`** (collation `utf8mb4_unicode_ci`).
4. Ekstrak projek, buka terminal di folder projek, lalu jalankan:
   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   php artisan serve
   ```
   Di Linux/macOS ganti `copy` dengan `cp`.
5. Buka `http://localhost:8000`.

Jika kata sandi MySQL Anda tidak kosong, ubah `DB_PASSWORD` di file `.env`.

Mengulang dari awal (data kembali ke contoh): `php artisan migrate:fresh --seed`.

## Fitur

- **Tamu**: daftar dan masuk, cek ketersediaan per rentang tanggal, pesan kamar, unggah bukti bayar (transfer/QRIS), lihat riwayat dan batalkan reservasi.
- **Resepsionis**: dashboard hari ini, verifikasi atau tolak bukti bayar, konfirmasi, check-in, check-out (diblokir bila masih ada tagihan), catat pembayaran tunai, reservasi walk-in, cari dan filter reservasi.
- **Admin**: semua fitur resepsionis + CRUD tipe kamar, CRUD kamar (termasuk status perawatan), CRUD pengguna.
- **Laporan okupansi**: filter periode, okupansi per hari dan per tipe kamar, pendapatan, cetak **PDF** (DomPDF), ekspor **Excel** (Laravel Excel).
- **Anti bentrok jadwal**: kamar dianggap bentrok jika `check_in < tanggal_keluar` dan `check_out > tanggal_masuk` pada reservasi aktif; pemilihan kamar memakai transaksi + `lockForUpdate`.

## Keamanan (materi pertemuan 19)

- Validasi di sisi server untuk semua form (`$request->validate`).
- Proteksi CSRF (`@csrf`) di setiap form POST.
- Kata sandi di-hash (cast `hashed`), session di-regenerate saat login, batas percobaan login (`throttle`).
- Otorisasi per role lewat middleware `role:` dan pengecekan kepemilikan reservasi (cegah IDOR).
- Peran pendaftaran mandiri dipaksa `tamu` (tidak dari input pengguna) agar tidak bisa eskalasi hak akses.
- Validasi unggahan: hanya JPG/PNG/PDF, maksimal 2 MB, disimpan di storage dengan nama acak.
- Output Blade `{{ }}` otomatis di-escape (cegah XSS); query lewat Eloquent (cegah SQL injection).
- Halaman error kustom: 403, 404, 419, 429, 500.

## Struktur tabel

| Tabel | Kolom utama |
|---|---|
| `users` | id, name, email (unik), phone, role (admin/resepsionis/tamu), password |
| `room_types` | id, nama, deskripsi, harga_per_malam, kapasitas, fasilitas |
| `rooms` | id, room_type_id (FK), nomor (unik), lantai, status (tersedia/perawatan) |
| `reservations` | id, kode (unik), user_id (FK), room_id (FK), dibuat_oleh (FK users, null), check_in, check_out, jumlah_tamu, malam, total_harga, status (pending/confirmed/checked_in/checked_out/cancelled), catatan, checked_in_at, checked_out_at |
| `payments` | id, reservation_id (FK), jumlah, metode (transfer/qris/tunai), bukti, status (menunggu/terverifikasi/ditolak), catatan, diverifikasi_oleh (FK users, null) |

Relasi: `room_types 1—N rooms`, `rooms 1—N reservations`, `users 1—N reservations`, `reservations 1—N payments`.

```mermaid
erDiagram
    users ||--o{ reservations : "memesan"
    room_types ||--o{ rooms : "memiliki"
    rooms ||--o{ reservations : "dipesan"
    reservations ||--o{ payments : "dibayar"
    users ||--o{ payments : "memverifikasi"
```

Tempel kode Mermaid di https://mermaid.live untuk membuat gambar ERD bagi laporan.

## Alur status reservasi

`pending` (menunggu bayar) → bukti bayar diverifikasi → `confirmed` → check-in → `checked_in` → lunas + check-out → `checked_out`.
Reservasi `pending` atau `confirmed` dapat dibatalkan (`cancelled`).

## Catatan pengembangan

Tampilan memakai Tailwind CSS lewat CDN sehingga tidak butuh `npm`. Konsekuensinya halaman butuh internet saat dibuka.
Penggunaan AI dalam pembuatan kode awal projek ini wajib dicantumkan di laporan (bagian kesimpulan dan referensi).
