<?php
/* ============================================================
   Sindu Wisata - Konfigurasi utama
   Sesuaikan nilai di bawah ini dengan hosting Anda.
   ============================================================ */

// --- Koneksi database ---
define('DB_DRIVER', 'mysql');            // 'mysql' untuk hosting/cPanel, 'sqlite' untuk demo lokal
define('DB_HOST', 'localhost');
define('DB_NAME', 'sindu_wisata');       // nama database MySQL (buat lewat cPanel > MySQL Databases)
define('DB_USER', 'root');
define('DB_PASS', '');
define('SQLITE_PATH', __DIR__ . '/../data/sindu_wisata.sqlite'); // dipakai hanya jika DB_DRIVER = sqlite

// --- Identitas website ---
define('SITE_URL', '');                   // opsional, contoh: 'https://www.sinduwisata.com' (tanpa garis miring akhir)
define('PRETTY_URL', true);               // false jika hosting tidak mendukung .htaccess / mod_rewrite
define('APP_NAME', 'Sindu Wisata');

// --- Keamanan ---
define('APP_KEY', 'ganti-dengan-teks-acak-minimal-32-karakter-sindu-2026');
define('ADMIN_PATH', 'admin');            // nama folder admin (jika diganti, rename foldernya juga)

date_default_timezone_set('Asia/Jakarta');
mb_internal_encoding('UTF-8');
