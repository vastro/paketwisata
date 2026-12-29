<?php
/* Diakses sebagai /robots.txt lewat .htaccess. robots_index dapat diubah dari admin. */
require_once __DIR__ . '/includes/helpers.php';
header('Content-Type: text/plain; charset=utf-8');
$base = SITE_URL !== '' ? rtrim(SITE_URL, '/') : 'http' . (($_SERVER['HTTPS'] ?? '') === 'on' ? 's' : '') . '://' . ($_SERVER['HTTP_HOST'] ?? '');
$index = setting('robots_index', '1') === '1';
echo "User-agent: *\n", $index ? "Allow: /\nDisallow: /admin/\nDisallow: /install.php\n" : "Disallow: /\n", "Sitemap: {$base}/sitemap.xml\n";
