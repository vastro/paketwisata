<?php
/* Diakses sebagai /sitemap.xml lewat .htaccess */
require_once __DIR__ . '/includes/helpers.php';
header('Content-Type: application/xml; charset=utf-8');
$base = SITE_URL !== '' ? rtrim(SITE_URL, '/') : 'http' . (($_SERVER['HTTPS'] ?? '') === 'on' ? 's' : '') . '://' . ($_SERVER['HTTP_HOST'] ?? '');
$u = function (string $path) use ($base): string { return $base . '/' . ltrim($path, '/'); };
$date = date('Y-m-d');
echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">";
$emit = function (string $url, string $last = '') { echo "\n<url><loc>" . htmlspecialchars($url, ENT_XML1) . "</loc>" . ($last ? "<lastmod>$last</lastmod>" : '') . "<changefreq>weekly</changefreq><priority>0.7</priority></url>"; };
$emit($u(''), $date);
foreach (categories() as $c) $emit($base . cat_url($c), $date);
foreach (rows("SELECT slug FROM packages WHERE status = 'publish'") as $p) $emit($base . pkg_url($p), $date);
$emit($base . (PRETTY_URL ? u('artikel.html') : u('blog.php')), $date);
foreach (rows("SELECT slug, created_at FROM articles WHERE status = 'publish'") as $a) $emit($base . art_url($a), substr($a['created_at'], 0, 10));
echo "\n</urlset>\n";
