<?php
/* Router untuk pratinjau lokal: php -S 0.0.0.0:3000 router.php
   Meniru aturan .htaccess agar URL .html berfungsi dengan server bawaan PHP. */
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
if ($uri !== '/' && is_file(__DIR__ . $uri)) return false; // file statis / PHP langsung

if (preg_match('#^/artikel\.html$#', $uri)) { require __DIR__ . '/blog.php'; return true; }
if (preg_match('#^/artikel/([a-z0-9-]+)\.html$#', $uri, $m)) { $_GET['slug'] = $m[1]; require __DIR__ . '/artikel.php'; return true; }
if (preg_match('#^/paket/([a-z0-9-]+)\.html$#', $uri, $m)) { $_GET['slug'] = $m[1]; require __DIR__ . '/paket.php'; return true; }
if (preg_match('#^/syarat-ketentuan\.html$#', $uri) && !is_file(__DIR__ . '/syarat-ketentuan.html')) { require __DIR__ . '/syarat.php'; return true; }
if (preg_match('#^/robots\.txt$#', $uri)) { require __DIR__ . '/robots.txt.php'; return true; }
if (preg_match('#^/sitemap\.xml$#', $uri)) { require __DIR__ . '/sitemap.xml.php'; return true; }
if (preg_match('#^/([a-z0-9-]+)\.html$#', $uri, $m)) { $_GET['slug'] = $m[1]; require __DIR__ . '/kategori.php'; return true; }
return false; // biarkan PHP melayani file lain (index.php, admin/, dll)
