# Laporan Praktikum 10 - PHP OOP dan Framework Modular

**Nama:** Astuti | **NIM:** 312510320 | **Kelas:** I252A

> Tempelkan screenshot pada bagian bertanda 📷 setelah project dijalankan di komputer Anda.

## 1. Ringkasan Pekerjaan
| No | Kegiatan | File | Screenshot |
|---|---|---|---|
| 1 | Class & object Mobil | mobil.php | 📷 |
| 2 | Latihan 1: class Mahasiswa | mahasiswa.php | 📷 |
| 3 | Class Form & penggunaan Form | class/Form.php, form_input.php | 📷 |
| 4 | Latihan 2: date, required, default, penerima POST | form_input.php, proses_form.php | 📷 |
| 5 | Koneksi Database & Latihan 3 | class/Database.php, test_koneksi.php | 📷 |
| 6 | Integrasi Form + Database | user_tambah.php | 📷 |
| 7 | Struktur direktori | (tampilan folder di VS Code) | 📷 |
| 8 | Template | template/*.php | 📷 |
| 9 | Routing & 404 | index.php, .htaccess | 📷 |
| 10 | Hasil CRUD artikel & kategori | module/* | 📷 |

## 2. Jawaban Latihan 3 No. 6
Input tidak boleh digabung langsung ke string SQL karena penyerang dapat menyisipkan sintaks SQL (**SQL injection**),
misalnya `' OR '1'='1`, sehingga struktur query berubah: data bocor, diubah, atau dihapus. Dengan prepared statement,
struktur query dikirim terlebih dahulu dan nilai dikirim terpisah sebagai data, sehingga tidak pernah ditafsirkan sebagai perintah SQL.

## 3. Jawaban Pertanyaan Pemahaman
1. **Class vs object:** class adalah cetak biru (mis. `Mobil`), object adalah instance nyata dari class (`$mobilA = new Mobil()`). Satu class dapat menghasilkan banyak object dengan data berbeda.
2. **Constructor:** method `__construct()` untuk menginisialisasi property; dijalankan otomatis saat object dibuat dengan `new`.
3. **Visibility:** `public` dapat diakses dari mana saja; `private` hanya dari class yang mendeklarasikannya; `protected` dari class itu dan turunannya.
4. **`$this`:** referensi ke object yang sedang menjalankan method, dipakai untuk mengakses property/method milik object itu (`$this->warna`).
5. File class hanya berisi deklarasi (cetak biru), tidak ada kode yang dieksekusi/ditampilkan. Output baru muncul ketika file dimuat dan object dibuat serta methodnya dipanggil.
6. Alur Form: `require_once` Form.php -> `new Form(action, label_submit)` -> `addField()` untuk tiap field -> `displayForm()` mencetak HTML form.
7. **Database:** mengelola koneksi (MySQLi) dan operasi data (query, baca, insert, update, delete), sehingga halaman tidak mengulang kode koneksi/SQL.
8. Konfigurasi dipisah agar mudah diganti per lingkungan (lokal/produksi) tanpa mengubah class, dan kredensial tidak tersebar di banyak file/tidak ikut di-commit.
9. **Module vs template:** module berisi halaman/fitur (logika dan konten spesifik, mis. artikel); template berisi layout bersama (header, sidebar, footer) yang membungkus semua modul.
10. `index.php` adalah satu pintu masuk semua request: memuat class, membaca URL, memilih route, memasang template, dan menjalankan modul.
11. `.htaccess` memakai `mod_rewrite`: jika request bukan file/folder nyata (`!-f`, `!-d`), URL diteruskan ke `index.php/$1` sehingga path terbaca di `PATH_INFO`.
12. Whitelist mencegah path file dibentuk langsung dari input URL (path traversal / local file inclusion); hanya route terdaftar yang dapat dimuat, selain itu 404.
13. **SQL injection** adalah penyisipan perintah SQL lewat input. Prepared statement memisahkan struktur query dan data sehingga input hanya diperlakukan sebagai nilai.
14. **Alur request:** Browser meminta `/artikel/tambah` -> Apache + `.htaccess` meneruskan ke `index.php` -> router membaca path dan memeriksa whitelist -> memuat `header.php` (+sidebar) -> `module/artikel/tambah.php` berjalan memakai `Form` dan `Database` -> `footer.php` -> HTML dikirim ke browser.

## 4. Kendala dan Solusi
| Kendala | Solusi |
|---|---|
| URL `/artikel/index` menghasilkan 404 bawaan Apache | Aktifkan `mod_rewrite`, set `AllowOverride All`, dan sesuaikan `RewriteBase` dengan nama folder. |
| CSS tidak tampil | Path aset memakai `base_url` dari `config.php`. |
| Tombol hapus tidak boleh via link | Penghapusan memakai form POST + konfirmasi JavaScript. |
| Header redirect gagal karena output sudah dikirim | Gunakan `ob_start()` di `index.php`. |
| Data input hilang saat validasi gagal | `Form::setValues()` mengisi ulang field, `setErrors()` menampilkan pesan per field. |

## 5. Kesimpulan
OOP membuat kode terstruktur dan dapat digunakan kembali. Class library Form dan Database, struktur modular,
serta router whitelist menghasilkan aplikasi yang rapi, mudah dikembangkan, dan lebih aman.
