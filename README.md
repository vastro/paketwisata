# Sindu Wisata – Website Paket Wisata Jogja + Dashboard Admin

Website biro perjalanan berbasis **PHP 8 + MySQL** dengan halaman paket wisata berakhiran `.html`
(seperti `paket-wisata-1-hari.html`, `honeymoon-jogja.html`), slider beranda, form booking,
artikel, kontak, dan dashboard admin lengkap.

---

## 1. Isi Paket

| Folder / file | Keterangan |
|---|---|
| `index.php` | Beranda: slider/hero, kategori, tab paket unggulan, tentang, cara booking, testimoni, artikel, CTA |
| `kategori.php` | Halaman kategori → URL `paket-wisata-1-hari.html` dst |
| `paket.php` | Detail paket → URL `paket/nama-paket.html` (rute, harga, include/exclude, form booking) |
| `booking.php` | Memproses form booking → masuk ke dashboard |
| `blog.php`, `artikel.php` | Daftar artikel (`artikel.html`) & detail (`artikel/slug.html`) |
| `kontak.php` | Form kontak (tersimpan ke dashboard) + peta Google |
| `admin/` | Dashboard admin (lihat bagian 4) |
| `install.php` | Installer: membuat tabel + mengisi data contoh. **Hapus setelah dipakai** |
| `database.sql` | Struktur tabel MySQL (alternatif, kalau ingin import manual) |
| `config/config.php` | Pengaturan database & identitas website |
| `.htaccess` | URL `.html` (butuh Apache + mod_rewrite) |
| `assets/` | CSS, JavaScript, ilustrasi SVG (`assets/img/`) |
| `data/` | Folder data SQLite (dipakai hanya jika `DB_DRIVER = sqlite`) |

## 2. Cara Instalasi di Hosting (cPanel / Hostinger)

**Hostinger:** buat database di hPanel → **Databases → MySQL Databases** (catat *database name*, *username*, *password*,
dan *hostname* — Hostinger baru tidak selalu `localhost`). Isi keempatnya di `config/config.php`.

**Jika beranda masih tampil kosong / gelap:** itu artinya database belum terisi. Buka `https://domainanda/install.php`
dan ikuti pesan di layar. Versi terbaru juga otomatis mengarahkan beranda ke `install.php` selama database belum terisi,
dan menampilkan halaman bantuan berisi penyebab (host salah, database belum dibuat, kata sandi salah) bila koneksi gagal.

1. Buat database MySQL di cPanel → **MySQL Databases** (catat nama DB, user, password).
2. Buka `config/config.php`, isi:
   ```php
   define('DB_DRIVER', 'mysql');
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'nama_database');
   define('DB_USER', 'user_database');
   define('DB_PASS', 'password_database');
   define('SITE_URL', 'https://www.domainanda.com');   // boleh dikosongkan
   ```
   Jika website berada di sub-folder (mis. `domain.com/wisata/`), isi `SITE_URL` dengan alamat folder itu.
3. Upload semua file ke `public_html`, lalu ekstrak file `sindu-wisata.zip`.
4. Buka `https://domainanda.com/install.php` → tabel dibuat otomatis dan data contoh diisi.
5. Login admin di `https://domainanda.com/admin/`
   - username: **admin**  ·  kata sandi: **sindu12345**
   - **Segera ganti kata sandi** lewat menu admin → Profil.
6. **Hapus `install.php`** dari server.

Catatan:
- Jika hosting tidak mendukung `.htaccess`, set `PRETTY_URL` menjadi `false`. Semua link otomatis berubah ke bentuk `kategori.php?slug=...`.
- PHP 7.4 sampai 8.3 dengan ekstensi `pdo_mysql` (bawaan semua hosting). Sudah diuji di MariaDB 11.4 dan PHP 8.3.

### Uji coba lokal tanpa MySQL (XAMPP / PHP bawaan)

Set `DB_DRIVER` ke `'sqlite'` – installer otomatis memakai file `data/sindu_wisata.sqlite`.

### Memperbarui dari versi sebelumnya

Jalankan ulang `install.php` di browser. Kolom baru (SEO, artikel panjang) dan pengaturan baru (logo, warna, SEO)
ditambahkan otomatis tanpa menghapus data lama.

### Versi 2 (baru)

- **Tampilan mobile produk**: kartu paket horizontal, bilah "Booking" menempel di bawah pada halaman detail.
- **Artikel panjang + tombol "Selengkapnya"**: setiap kategori punya artikel ±1.000–1.900 kata yang bisa diedit
  (Admin → Kategori → Edit), dan setiap paket punya deskripsi panjang sendiri (Admin → Paket → Edit).
- **Editor teks kaya** (sub-judul, tebal, daftar, tautan) untuk artikel, paket, dan kategori, dengan penghitung kata.
- **SEO per halaman**: judul & deskripsi meta untuk tiap paket dan kategori, judul beranda, verifikasi Search Console,
  `robots.txt` dan `sitemap.xml` otomatis, tombol indeks on/off.
- **Logo, favicon, dan warna** bisa diubah dari Admin → "Logo, Favicon & Warna" (warna utama, aksen, gelap).
- **Kode statistik** (Google Analytics / Meta Pixel) dari Admin → SEO & Analytics.

### Versi 3 (baru)

- **Tema gaya sindutrans.id**: warna utama biru sian (#189bc8), footer navy (#13294b), label section oranye-merah,
  font Poppins (judul) + Inter (teks). Semuanya bisa diubah dari Admin → Pengaturan → **Logo, Warna & Font**:
  6 pilihan warna (utama, aksen, gelap, footer, label, teks) + pilihan font judul/teks (11 & 9 opsi Google Fonts).
- **Ukuran slider diatur dari admin**: tinggi slider beranda di ponsel (px) dan desktop (vh) diatur di
  Admin → Slider Beranda → "Ukuran Slider". Default ponsel 260px (lebih pendek & cepat dilihat).
- **Kartu paket & armada 2 kolom di ponsel** dengan ikon kategori, harga, tombol Chat WhatsApp (ikon hijau)
  dan tombol Book/Sewa.
- **Tombol Chat WhatsApp di setiap kartu** (beranda, halaman kategori, detail, bilah booking bawah) —
  semua klik tercatat di Pelacakan dengan label sumber rapi (Kartu Paket / Kartu Armada / Kartu Booking /
  Bilah Booking Bawah / Tombol Navbar / dll) dan nama paket/armada otomatis terisi.
- **Halaman detail armada rental** memakai label khusus: "Detail Mobil" (bukan Deskripsi Paket),
  "Spesifikasi Armada" (bukan Rute Perjalanan), "Harga Sewa Avanza" (mengikuti nama kendaraan),
  "Form Sewa Mobil", "Armada Serupa", tombol "Sewa Sekarang", label tanggal "Tanggal Mulai Sewa" &
  "Jumlah Penumpang". Kategori rental juga menampilkan "N armada tersedia" & "Harga Sewa & Spesifikasi Armada".
- **Ukuran teks artikel & detail paket** dirapikan: 16–17px, jarak baris nyaman, judul sub-bagian proporsional
  di ponsel maupun desktop.
- `router.php` baru: menjalankan website dengan URL `.html` via server bawaan PHP (`php -S 0.0.0.0:3000 router.php`)
  tanpa Apache/mod_rewrite — berguna untuk uji coba lokal.

### Deploy otomatis dari GitHub ke Hostinger

1. Dorong kode ini ke repositori GitHub (lihat `DEPLOY.md`).
2. Di hPanel Hostinger → **Websites** → pilih situs → **Deployments / Git** → hubungkan repositori GitHub
   dan pilih branch `main`, folder publik `public_html` (atau `/` jika file ditaruh di root).
3. Setiap `git push` berikutnya otomatis dipasang di hosting. Kredensial database tetap diatur manual di
   `config/config.php` (jangan menyimpan password di GitHub — gunakan hosting File Manager untuk mengeditnya).

## 3. Halaman & URL Kategori (slug)

| Halaman | URL |
|---|---|
| Paket Wisata 1 Hari | `/paket-wisata-1-hari.html` |
| Paket Wisata 2 Hari | `/paket-wisata-2-hari.html` |
| Paket Wisata 3 Hari | `/paket-wisata-3-hari.html` |
| Paket Wisata 4 Hari | `/paket-wisata-4-hari.html` |
| Honeymoon Jogja | `/honeymoon-jogja.html` |
| Contoh detail paket | `/paket/borobudur-sunrise-setumbu-merapi-jeep.html` |
| Artikel | `/artikel.html`, `/artikel/panduan-jeep-merapi-lava-tour.html` |

Slug kategori bisa dibuat/diubah dari admin (**Kategori → Tambah/Edit**); URL `.html` terbentuk otomatis dari slug.

## 4. Dashboard Admin (`/admin/`)

- **Dashboard** – statistik booking, pesan baru, grafik booking 14 hari, status booking.
- **Paket Wisata** – tambah/edit/hapus paket: kategori, durasi, harga, daftar harga per jumlah peserta,
  rute (itinerary), include / exclude / catatan, gambar (pilih dari folder `assets/img` atau upload), unggulan.
- **Kategori** – tambah/edit kategori + slug `.html`, SEO, ikon, gambar hero.
- **Slider Beranda** – kelola slide hero (judul, subjudul, gambar, tombol).
- **Artikel** – tulis/edit artikel (paragraf dipisah baris kosong, `## ` untuk sub-judul).
- **Testimoni** – kelola ulasan pelanggan.
- **Booking** – daftar booking dari form website, ubah status (Baru → Dikonfirmasi → Selesai/Batal),
  tombol WhatsApp pelanggan, **export CSV**.
- **Pesan Masuk** – baca pesan dari form kontak, balas via email/WhatsApp.
- **Pengaturan** – nama, telepon, WhatsApp, alamat, media sosial, rekening, teks "Tentang", SEO, peta Google Maps.
- **Profil** – ubah data admin & kata sandi.

Keamanan yang sudah diterapkan: kata sandi ter-hash (`password_hash`), token CSRF pada semua form,
prepared statement (PDO), pembatasan percobaan login, output di-escape (`htmlspecialchars`).

## 5. Mengganti Gambar

Semua gambar disimpan di `assets/img/`. Upload foto asli Anda (JPG/PNG/WEBP, maks 2 MB) langsung dari
form admin, atau salin file ke folder itu lalu pilih dari dropdown "Gambar". Ilustrasi SVG bawaan hanya
contoh – sebaiknya diganti dengan foto asli paket wisata Anda.

## 6. Data Contoh

Installer mengisi 26 paket (8 paket 1 hari, 7 paket 2 hari, 4 paket 3 hari, 3 paket 4 hari, 4 paket honeymoon),
3 slide, 5 testimoni, 4 artikel blog, 5 artikel panjang kategori (1–4 hari & honeymoon), dan 26 deskripsi panjang paket. Harga, nomor telepon, alamat, dan rekening adalah **contoh** –
ubah lewat menu **Pengaturan** dan **Paket Wisata**.

---

## 10. Pelacakan Chat WhatsApp & Konversi Iklan

- Setiap klik tombol WhatsApp, form booking, dan form kontak tercatat di tabel `click_events`
  (paket/halaman asal, teks pesan, IP, serta `gclid` / `fbclid` / `utm_*` dari halaman pertama yang dikunjungi).
- Lihat rekapnya di **Admin → Pelacakan Chat & Iklan**: paket paling sering dichat, tombol asal, sumber iklan, rincian peristiwa, export CSV.
- **Admin → Pengaturan → Iklan & Pelacakan**: isi ID Google Ads (`AW-…`), label konversi klik WhatsApp & form booking,
  ID GA4 (`G-…`), dan Meta Pixel. Konversi otomatis terkirim saat pengunjung menekan tombol WhatsApp atau mengirim form booking.
- Endpoint pencatat: `track.php` (POST, hanya menerima klik dari domain situs sendiri). Bisa dimatikan dari pengaturan.

