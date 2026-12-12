# dimas_mahasiswa2025

Implementasi materi **BAB 7: Implementasi Penghapusan Data dan Sistem Konfirmasi Pengguna** (STMIK Pamitran).

## Struktur Project

```text
dimas_mahasiswa2025/
├── assets/
│   ├── app.js          # Logika Confirmation Alert (Modal UI & confirm() bawaan)
│   └── style.css       # Tampilan responsif, badge, tabel, dan modal konfirmasi
├── config/
│   └── koneksi.php     # Koneksi MySQLi ke database db_kampus
├── sql/
│   └── db_kampus.sql   # Skema tabel mahasiswa + data awal
├── hapus.php           # Prosesor penghapusan data (Hard Delete & Soft Delete + Prepared Statement)
├── index.php           # Daftar mahasiswa aktif, tab arsip, notifikasi status, dan panel uji
├── pulihkan.php        # Memulihkan data dari Soft Delete (status_aktif = 0 -> 1)
├── tambah.php          # Form tambah mahasiswa baru untuk keperluan uji coba
└── README.md
```

## Cara Menjalankan (XAMPP / MySQL Lokal)

1. Jalankan layanan **Apache** dan **MySQL** dari XAMPP Control Panel.
2. Import file [db_kampus.sql](sql/db_kampus.sql) ke phpMyAdmin (atau via CLI MySQL) untuk membuat database `db_kampus` dan tabel `mahasiswa`.
3. Sesuaikan kredensial pada [koneksi.php](config/koneksi.php) jika berbeda dari default (`localhost`, user `root`, password kosong).
4. Akses aplikasi:
   - Jika disalin ke `C:\xampp\htdocs\dimas_mahasiswa2025`, buka `http://localhost/dimas_mahasiswa2025/`
   - Atau jalankan langsung dari folder project dengan built-in PHP server:
     ```powershell
     php -S localhost:8000
     ```
     Lalu buka `http://localhost:8000/`.

## Fitur yang Diimplementasikan

- **Alur Logika Penghapusan (5 Langkah BAB 7)** pada `hapus.php`:
  1. Koneksi database (`config/koneksi.php`)
  2. Menangkap `id` dan `mode` dari URL (`$_GET`)
  3. Validasi integer positif (`filter_var(..., FILTER_VALIDATE_INT)`)
  4. Eksekusi **Prepared Statement** untuk mencegah *SQL Injection*
  5. Pemeriksaan `mysqli_stmt_affected_rows` dan redireksi status (`?pesan=...`)
- **Hard Delete vs Soft Delete**:
  - **Hard Delete** (`mode=hard`): menghapus baris permanen dengan `DELETE FROM mahasiswa WHERE id_mhs = ?`.
  - **Soft Delete** (`mode=soft`): mengubah `status_aktif = 0` dan mengisi `deleted_at = NOW()`. Data muncul di tab **Arsip / Soft Delete** dan dapat dikembalikan lewat `pulihkan.php`.
- **Confirmation Alert (Client-side)**:
  - Menggunakan **Modal Konfirmasi UI** (Latihan Mandiri) secara default, dilengkapi checkbox untuk mencoba dialog `confirm()` bawaan browser.

## Skenario Pengujian BAB 7

1. **Skenario Normal**: Klik **Hapus (Hard)** atau **Arsipkan (Soft)** -> muncul dialog konfirmasi -> klik **Ya** -> data terhapus/terarsip dan notifikasi sukses tampil.
2. **Skenario Pembatalan**: Klik tombol hapus -> muncul dialog konfirmasi -> klik **Batal** -> tidak ada perubahan pada data.
3. **Skenario Manipulasi URL**: Akses `hapus.php?id=abc` -> sistem menolak dan mengalihkan ke `index.php?pesan=id_tidak_valid`.
4. **Skenario Data Kosong**: Akses `hapus.php?id=9999` -> sistem tidak error dan menampilkan pesan `data_tidak_ditemukan`.
