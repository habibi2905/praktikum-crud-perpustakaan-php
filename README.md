# Sistem Informasi Perpustakaan (PHP Native)

Project praktikum Basis Data, Studi Kasus 1. Dibangun menggunakan PHP Native, PDO, MySQL/MariaDB, dan Bootstrap 5.

## Fitur
- CRUD data buku: daftar, pencarian, tambah, edit, hapus.
- Modul peminjaman: daftar dengan JOIN anggota dan buku, filter status, catat peminjaman, proses pengembalian, hapus transaksi.
- Validasi input dan prepared statement.
- Transaksi database untuk menjaga konsistensi stok.
- Penolakan penghapusan buku yang sudah memiliki riwayat peminjaman (foreign key).

## Kebutuhan
- XAMPP atau Laragon
- PHP 8.0+ dengan ekstensi `pdo_mysql`
- MySQL/MariaDB
- Browser dan editor kode (misalnya VS Code)

## Instalasi dengan XAMPP
1. Salin folder `perpus-php` ke `C:\xampp\htdocs\`.
2. Buka XAMPP Control Panel, jalankan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, pilih file `database/db_perpustakaan.sql`, lalu klik **Import/Go**. Skrip membuat database `db_perpustakaan` beserta tabel dan data contoh.
5. Periksa `config/config.php`. Konfigurasi bawaan:
   - Host: `localhost`
   - Database: `db_perpustakaan`
   - User: `root`
   - Password: kosong
6. Jika MySQL Anda memakai password, ubah `DB_PASS` pada file tersebut.
7. Buka `http://localhost/perpus-php/`.

## Instalasi dengan Laragon
1. Salin folder `perpus-php` ke `C:\laragon\www\`.
2. Jalankan Apache/Nginx dan MySQL dari Laragon.
3. Import `database/db_perpustakaan.sql` melalui phpMyAdmin atau HeidiSQL.
4. Sesuaikan `config/config.php`, lalu buka `http://localhost/perpus-php/`.

## Struktur Folder
```text
perpus-php/
├── assets/css/style.css
├── buku/
│   ├── _form.php
│   ├── edit.php
│   ├── hapus.php
│   ├── index.php
│   └── tambah.php
├── config/config.php
├── database/db_perpustakaan.sql
├── includes/
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── peminjaman/
│   ├── hapus.php
│   ├── index.php
│   ├── kembalikan.php
│   └── tambah.php
├── .gitignore
├── index.php
└── README.md
```

## Skenario Pengujian
1. **Read:** halaman Buku menampilkan tujuh data buku awal.
2. **Create:** tambah buku dengan ID `B008`, judul `Pemrograman Web Lanjut`, pengarang `Ahmad Fikri`, penerbit `Informatika`, tahun `2025`, stok `5`.
3. **Update:** ubah stok B008 menjadi `8`.
4. **Delete:** hapus B008. Untuk menguji foreign key, coba hapus B001 yang sudah memiliki riwayat peminjaman. Sistem harus menolak.
5. **Create peminjaman:** pinjam buku yang stoknya tersedia untuk anggota yang terdaftar. Stok berkurang satu.
6. **Update peminjaman:** klik Kembalikan. Status berubah menjadi `kembali`, tanggal kembali terisi, dan stok bertambah satu.
7. **Delete peminjaman:** hapus transaksi yang masih dipinjam. Stok harus dikembalikan sebelum transaksi dihapus.

## Screenshot
Simpan tangkapan layar dari aplikasi yang benar-benar dijalankan pada folder `screenshots/`. Sertakan minimal:
- `01-daftar-buku.png`
- `02-form-tambah-buku.png`
- `03-edit-buku.png`
- `04-daftar-peminjaman.png`
- `05-form-peminjaman.png`
- `06-pengembalian.png`

## Upload ke GitHub
1. Buat repository baru bernama `praktikum-crud-perpustakaan-php`.
2. Pilih Public (jika dosen meminta tautan dapat dibuka) dan jangan centang opsi menambahkan README karena README sudah tersedia.
3. Di terminal VS Code pada folder project jalankan:
```bash
git init
git add .
git commit -m "Praktikum CRUD PHP Native - Sistem Informasi Perpustakaan"
git branch -M main
git remote add origin https://github.com/USERNAME/praktikum-crud-perpustakaan-php.git
git push -u origin main
```
4. Ganti `USERNAME` dengan username GitHub Anda.
5. Buka URL repository dan pastikan README, source code, SQL, dan screenshot sudah tampil.

> Catatan: Jangan unggah password database, file konfigurasi rahasia, atau data pribadi nyata. Untuk tugas ini gunakan data contoh dari materi.
