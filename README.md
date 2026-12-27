# e-Asrama AI (Versi PHP + MySQL)

Platform rujukan pengurusan asrama harian (SKPA, ProKEM, SisKA, WBB, Sajian, Rutin, SOP Kecemasan) dengan Chat AI Gemini.
Dibina dengan **PHP 8+, MySQL/MariaDB, HTML** biasa — tiada Node.js, tiada proses *build*. Sesuai untuk cPanel dan mudah dijadikan rujukan/belajar.

## Struktur

```
index.php            Router (whitelist halaman melalui ?page=)
config.sample.php    Contoh konfigurasi (salin ke config.php)
includes/            bootstrap (DB, CSRF, helper), header, footer, prompt AI
pages/               Satu fail PHP bagi setiap halaman
api/chat.php         Endpoint Chat AI (kunci API kekal di pelayan)
admin/index.php      Panel admin ringkas (tambah/padam fail & rekod SisKA)
assets/style.css     CSS tambahan (Tailwind dimuat dari CDN)
sql/schema.sql       Struktur jadual + data contoh
```

## Pemasangan pantas (disyorkan)

1. Cipta pangkalan data + pengguna di cPanel > MySQL Databases.
2. Muat naik semua fail ke `public_html`, buka `https://domain-anda/install.php`, isi borang.
3. **Padam `install.php`** selepas selesai.

Lesen: MIT (lihat `LICENSE`).

## Pemasangan manual di cPanel

1. **MySQL Databases**: cipta pangkalan data + pengguna, beri *ALL PRIVILEGES*.
2. **phpMyAdmin**: pilih pangkalan data > *Import* > `sql/schema.sql`.
3. **File Manager**: muat naik semua fail ke `public_html` (atau subfolder). Pastikan PHP 8.0+ (*MultiPHP Manager*).
4. Salin `config.sample.php` → `config.php`, isi maklumat DB, kunci Gemini (https://aistudio.google.com/apikey) dan hash kata laluan admin:
   `php -r "echo password_hash('kata_laluan_anda', PASSWORD_DEFAULT);"`
5. Buka `https://domain-anda/` dan panel admin di `/admin/`.

> Nasihat keselamatan: letakkan `config.php` di luar `public_html` jika boleh (ubah laluan dalam `includes/bootstrap.php`). Gunakan HTTPS (AutoSSL cPanel).

## Ujian setempat (XAMPP / PHP built-in)

```
php -S localhost:8000
```
(perlu MySQL berjalan dan `config.php` disediakan)

## Amalan keselamatan yang digunakan
- PDO *prepared statements* (anti SQL injection), `htmlspecialchars` pada semua output (anti XSS)
- Token CSRF pada semua borang POST dan API chat; had kadar soalan AI
- Kata laluan admin disimpan sebagai hash (`password_hash`); `.htaccess` menyekat `config.php`, `includes/`, `sql/`
- Pautan fail hanya dibenarkan `http(s)://`

## Menyumbang
Tambah halaman baharu: cipta `pages/nama.php` dan daftarkan dalam senarai `$pages` di `index.php`.
Kandungan asal & rujukan: garis panduan KPM. Sila sahkan maklumat dengan dokumen rasmi.
