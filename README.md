# Lab10Web - PHP OOP dan Framework Modular

**Nama:** Astuti  
**NIM:** 312510320  
**Kelas:** I252A  
**Mata Kuliah:** Pemrograman Web - Praktikum 10

## Deskripsi Project
Aplikasi CRUD **Artikel** dan **Kategori** yang dibangun dengan PHP OOP dan struktur modular:
class library (`Form`, `Database`), module per fitur, template bersama (header/sidebar/footer),
front controller `index.php` dengan **routing whitelist**, halaman **404**, dan URL rewrite `.htaccess`.
Semua query yang menerima input memakai **prepared statement**, dan semua output di-escape dengan `htmlspecialchars`.

## Kebutuhan Perangkat
- PHP 7.4+ (disarankan 8.x) dengan ekstensi `mysqli` (mysqlnd)
- Apache dengan `mod_rewrite` aktif dan `AllowOverride All` (XAMPP / Laragon)
- MySQL / MariaDB
- Browser dan Visual Studio Code

## Instalasi
1. Salin folder project ke docroot dengan nama `lab10_php_oop`  
   (XAMPP: `C:\xampp\htdocs\lab10_php_oop`).
2. Jalankan Apache dan MySQL.
3. Import database: buka phpMyAdmin -> tab **Import** -> pilih `database.sql`  
   (atau `mysql -u root < database.sql`).
4. Sesuaikan `config.php` (host, username, password, db_name, base_url).
5. Sesuaikan `RewriteBase` di `.htaccess` bila nama folder berbeda.
6. Buka `http://localhost/lab10_php_oop/`.

## Konfigurasi Database
Database `latihan_oop` berisi tabel `users`, `kategori`, dan `artikel`
(`artikel.kategori_id` -> `kategori.id`, `ON DELETE SET NULL`). Lihat `database.sql`.

## Struktur Folder
```
lab10_php_oop/
├── .htaccess
├── config.php
├── index.php                 # front controller + router
├── database.sql
├── class/
│   ├── Database.php
│   └── Form.php
├── module/
│   ├── artikel/  (index, tambah, ubah, hapus, _form, _helper)
│   └── kategori/ (index, tambah, ubah, hapus)
├── template/     (header, sidebar, footer)
├── assets/style.css
├── mobil.php  mahasiswa.php  produk.php        # latihan class & object
├── form_input.php  proses_form.php             # latihan form
├── test_koneksi.php  user_tambah.php           # latihan database & integrasi
```

## Daftar Route
| URL | File | Keterangan |
|---|---|---|
| `/artikel/index` (default `/`) | module/artikel/index.php | Daftar artikel |
| `/artikel/tambah` | module/artikel/tambah.php | Form tambah |
| `/artikel/ubah?id=N` | module/artikel/ubah.php | Form ubah |
| `/artikel/hapus` (POST) | module/artikel/hapus.php | Hapus |
| `/kategori/index` | module/kategori/index.php | Daftar kategori |
| `/kategori/tambah` | module/kategori/tambah.php | Tambah kategori |
| `/kategori/ubah?id=N` | module/kategori/ubah.php | Ubah kategori |
| `/kategori/hapus` (POST) | module/kategori/hapus.php | Hapus kategori |
| selain di atas | - | HTTP 404 |

## Langkah Pengujian
1. `/lab10_php_oop/mobil.php`, `mahasiswa.php`, `produk.php` -> output class & object tampil.
2. `/lab10_php_oop/form_input.php` -> isi semua tipe input (centang beberapa hobi) -> cek `proses_form.php`.
3. `/lab10_php_oop/test_koneksi.php` -> "Koneksi database berhasil" dan data uji (dengan tanda kutip) tersimpan.
4. `/lab10_php_oop/user_tambah.php` -> uji data valid dan email tidak valid.
5. `/lab10_php_oop/artikel/index` dan `/artikel/tambah` -> tambah artikel; kosongkan field untuk melihat error tanpa data hilang.
6. Ubah dan hapus artikel; ulangi untuk kategori.
7. Uji judul berisi `O'Brien "tes" <b>` -> tersimpan aman dan tampil sebagai teks.
8. `/lab10_php_oop/admin/rahasia` -> halaman **404**.
