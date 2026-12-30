<?php
/* ============================================================
   Sindu Wisata - Installer sekaligus pengisi data contoh
   Jalankan SEKALI lewat browser: https://domainanda.com/install.php
   Aman dijalankan ulang: tabel & data lama tidak diubah.
   HAPUS file ini setelah selesai.
   ============================================================ */
define('INSTALLING', true);
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/seed.php';

$ok = false; $error = ''; $steps = [];
header('Content-Type: text/html; charset=utf-8');

function ddl(string $sqlite, string $mysql): string { return DB_DRIVER === 'sqlite' ? $sqlite : $mysql; }

try {
    $isSqlite = DB_DRIVER === 'sqlite';
    $id  = $isSqlite ? 'INTEGER PRIMARY KEY AUTOINCREMENT' : 'INT AUTO_INCREMENT PRIMARY KEY';
    $now = $isSqlite ? "DATETIME DEFAULT (datetime('now','localtime'))" : 'DATETIME DEFAULT CURRENT_TIMESTAMP';
    $tail = $isSqlite ? '' : ' ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE utf8mb4_unicode_ci';

    $schemas = [
        'settings' => "CREATE TABLE IF NOT EXISTS settings (k VARCHAR(60) PRIMARY KEY, v TEXT NOT NULL)$tail",
        'users' => "CREATE TABLE IF NOT EXISTS users (id $id, name VARCHAR(100) NOT NULL, username VARCHAR(60) NOT NULL UNIQUE,
            email VARCHAR(120) NOT NULL DEFAULT '', password VARCHAR(255) NOT NULL, role VARCHAR(20) NOT NULL DEFAULT 'admin', created_at $now)$tail",
        'categories' => "CREATE TABLE IF NOT EXISTS categories (id $id, name VARCHAR(120) NOT NULL, slug VARCHAR(140) NOT NULL UNIQUE,
            tagline VARCHAR(190) NOT NULL DEFAULT '', description TEXT, icon VARCHAR(40) NOT NULL DEFAULT 'sunset',
            image VARCHAR(190) NOT NULL DEFAULT '', sort INT NOT NULL DEFAULT 10, seo_title VARCHAR(190) NOT NULL DEFAULT '',
            seo_desc VARCHAR(320) NOT NULL DEFAULT '', article TEXT)$tail",
        'packages' => "CREATE TABLE IF NOT EXISTS packages (id $id, category_id INT NOT NULL, title VARCHAR(150) NOT NULL,
            slug VARCHAR(170) NOT NULL UNIQUE, duration VARCHAR(60) NOT NULL DEFAULT '', price_type VARCHAR(20) NOT NULL DEFAULT 'per_orang',
            price DECIMAL(12,2) NOT NULL DEFAULT 0, is_from INT NOT NULL DEFAULT 1, price_tiers TEXT, highlights VARCHAR(255) NOT NULL DEFAULT '',
            excerpt VARCHAR(320) NOT NULL DEFAULT '', itinerary TEXT, includes TEXT, excludes TEXT, notes TEXT,
            meta_title VARCHAR(190) NOT NULL DEFAULT '', meta_desc VARCHAR(320) NOT NULL DEFAULT '', article TEXT,
            image VARCHAR(190) NOT NULL DEFAULT '', featured INT NOT NULL DEFAULT 0, sort INT NOT NULL DEFAULT 10,
            status VARCHAR(20) NOT NULL DEFAULT 'publish', created_at $now,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE)$tail",
        'articles' => "CREATE TABLE IF NOT EXISTS articles (id $id, title VARCHAR(160) NOT NULL, slug VARCHAR(180) NOT NULL UNIQUE,
            excerpt VARCHAR(320) NOT NULL DEFAULT '', body TEXT, image VARCHAR(190) NOT NULL DEFAULT '',
            author VARCHAR(80) NOT NULL DEFAULT 'Sindu Wisata', status VARCHAR(20) NOT NULL DEFAULT 'publish', views INT NOT NULL DEFAULT 0,
            created_at $now)$tail",
        'slides' => "CREATE TABLE IF NOT EXISTS slides (id $id, eyebrow VARCHAR(60) NOT NULL DEFAULT '', title VARCHAR(160) NOT NULL,
            subtitle VARCHAR(320) NOT NULL DEFAULT '', image VARCHAR(190) NOT NULL DEFAULT '', button_text VARCHAR(40) NOT NULL DEFAULT 'Lihat Paket',
            button_link VARCHAR(190) NOT NULL DEFAULT '', sort INT NOT NULL DEFAULT 10, status INT NOT NULL DEFAULT 1)$tail",
        'testimonials' => "CREATE TABLE IF NOT EXISTS testimonials (id $id, name VARCHAR(80) NOT NULL, city VARCHAR(60) NOT NULL DEFAULT '',
            text TEXT NOT NULL, rating INT NOT NULL DEFAULT 5 CHECK(rating BETWEEN 1 AND 5), sort INT NOT NULL DEFAULT 10, status INT NOT NULL DEFAULT 1)$tail",
        'bookings' => "CREATE TABLE IF NOT EXISTS bookings (id $id, package_id INT NULL, code VARCHAR(20) NOT NULL UNIQUE,
            name VARCHAR(100) NOT NULL, phone VARCHAR(30) NOT NULL, whatsapp VARCHAR(30) NOT NULL DEFAULT '',
            email VARCHAR(120) NOT NULL DEFAULT '', travel_date DATE NULL, pax INT NOT NULL DEFAULT 1, note TEXT,
            status VARCHAR(20) NOT NULL DEFAULT 'baru', created_at $now,
            FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE SET NULL)$tail",
        'messages' => "CREATE TABLE IF NOT EXISTS messages (id $id, name VARCHAR(100) NOT NULL, email VARCHAR(120) NOT NULL DEFAULT '',
            phone VARCHAR(30) NOT NULL DEFAULT '', subject VARCHAR(160) NOT NULL DEFAULT '', body TEXT NOT NULL,
            is_read INT NOT NULL DEFAULT 0, created_at $now)$tail",
        'faqs' => "CREATE TABLE IF NOT EXISTS faqs (id $id, question VARCHAR(190) NOT NULL, answer TEXT NOT NULL,
            sort INT NOT NULL DEFAULT 10, status INT NOT NULL DEFAULT 1)$tail",
    ];
    $schemas['click_events'] = ddl(
        "CREATE TABLE IF NOT EXISTS click_events (id INTEGER PRIMARY KEY AUTOINCREMENT, kind VARCHAR(20) NOT NULL, source VARCHAR(200) NOT NULL DEFAULT '',
            item VARCHAR(150) NOT NULL DEFAULT '', message VARCHAR(500) NOT NULL DEFAULT '', referrer VARCHAR(300) NOT NULL DEFAULT '',
            landing VARCHAR(300) NOT NULL DEFAULT '', ip VARCHAR(45) NOT NULL DEFAULT '', user_agent VARCHAR(200) NOT NULL DEFAULT '',
            created_at DATETIME DEFAULT (datetime('now','localtime')))",
        "CREATE TABLE IF NOT EXISTS click_events (id INT AUTO_INCREMENT PRIMARY KEY, kind VARCHAR(20) NOT NULL, source VARCHAR(200) NOT NULL DEFAULT '',
            item VARCHAR(150) NOT NULL DEFAULT '', message VARCHAR(500) NOT NULL DEFAULT '', referrer VARCHAR(300) NOT NULL DEFAULT '',
            landing VARCHAR(300) NOT NULL DEFAULT '', ip VARCHAR(45) NOT NULL DEFAULT '', user_agent VARCHAR(200) NOT NULL DEFAULT '',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP, KEY idx_events_kind (kind), KEY idx_events_created (created_at))$tail");
    $schemas['click_events'] = str_replace('VARCHAR(500)', 'VARCHAR(255)', $schemas['click_events']);
    foreach ($schemas as $name => $sql) { db()->exec($sql); $steps[] = 'Tabel <b>' . e($name) . '</b> siap'; }

    // Definisi kolom: string berlaku untuk kedua database, array [SQLite, MySQL] bila tipenya berbeda.
    $t = fn(string $n) => "$n TEXT"; // TEXT tidak boleh punya DEFAULT di MySQL lama, jadi dibiarkan NULL
    $v = fn(string $n, int $len, string $d = '') => "$n VARCHAR($len) NOT NULL DEFAULT '$d'";
    $i = fn(string $n, int $d) => "$n INT NOT NULL DEFAULT $d";
    $colDefs = [
        'users'        => ['email' => $v('email', 120), 'role' => $v('role', 20, 'admin')],
        'categories'   => ['tagline' => $v('tagline', 190), 'description' => $t('description'), 'icon' => $v('icon', 40, 'sunset'),
            'image' => $v('image', 190), 'sort' => $i('sort', 10), 'seo_title' => $v('seo_title', 190), 'seo_desc' => $v('seo_desc', 320), 'article' => $t('article')],
        'packages'     => ['duration' => $v('duration', 60), 'price_tiers' => $t('price_tiers'), 'highlights' => $v('highlights', 255),
            'excerpt' => $v('excerpt', 320), 'itinerary' => $t('itinerary'), 'includes' => $t('includes'), 'excludes' => $t('excludes'),
            'notes' => $t('notes'), 'meta_title' => $v('meta_title', 190), 'meta_desc' => $v('meta_desc', 320), 'article' => $t('article'),
            'image' => $v('image', 190), 'featured' => $i('featured', 0), 'sort' => $i('sort', 10), 'status' => $v('status', 20, 'publish')],
        'articles'     => ['excerpt' => $v('excerpt', 320), 'body' => $t('body'), 'image' => $v('image', 190), 'author' => $v('author', 80, 'Sindu Wisata'),
            'status' => $v('status', 20, 'publish'), 'views' => $i('views', 0)],
        'slides'       => ['eyebrow' => $v('eyebrow', 60), 'subtitle' => $v('subtitle', 320), 'image' => $v('image', 190),
            'button_text' => $v('button_text', 40, 'Lihat Paket'), 'button_link' => $v('button_link', 190), 'sort' => $i('sort', 10), 'status' => $i('status', 1)],
        'testimonials' => ['city' => $v('city', 60), 'rating' => $i('rating', 5), 'sort' => $i('sort', 10), 'status' => $i('status', 1)],
        'bookings'     => ['code' => $v('code', 20), 'whatsapp' => $v('whatsapp', 30), 'email' => $v('email', 120),
            'travel_date' => ['travel_date DATE NULL', 'travel_date DATE NULL'], 'pax' => $i('pax', 1), 'note' => $t('note'), 'status' => $v('status', 20, 'baru')],
        'messages'     => ['email' => $v('email', 120), 'phone' => $v('phone', 30), 'subject' => $v('subject', 160), 'is_read' => $i('is_read', 0)],
    ];
    $repaired = 0;
    foreach ($colDefs as $table => $cols) {
        $have = DB_DRIVER === 'sqlite'
            ? array_column(rows("PRAGMA table_info($table)"), 'name')
            : array_column(rows("SHOW COLUMNS FROM $table"), 'Field');
        foreach ($cols as $col => $def) {
            if (in_array($col, $have, true)) continue;
            $def = (array)$def;
            db()->exec("ALTER TABLE $table ADD COLUMN " . ($isSqlite ? $def[0] : ($def[1] ?? $def[0])));
            $repaired++;
        }
    }
    // Kolase (collation) dibuat seragam utf8mb4_unicode_ci. Kolase koneksi dan kolase tabel yang
    // berbeda membuat query pembandingan teks gagal: error 1267 "Illegal mix of collations".
    $tables = ['settings', 'users', 'categories', 'packages', 'articles', 'slides', 'testimonials', 'bookings', 'messages'];
    $converted = 0;
    if (!$isSqlite) {
        foreach ($tables as $table) {
            $info = row("SELECT table_collation AS c FROM information_schema.tables WHERE table_schema = ? AND table_name = ?", [DB_NAME, $table]);
            if ($info && $info['c'] !== null && $info['c'] !== 'utf8mb4_unicode_ci') {
                try { db()->exec("ALTER TABLE $table CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"); $converted++; }
                catch (Throwable $t) { $steps[] = 'Kolase <b>' . e($table) . '</b> tidak bisa diubah: ' . e($t->getMessage()); }
            }
        }
        if ($converted) $steps[] = "Kolase <b>$converted</b> tabel diseragamkan menjadi utf8mb4_unicode_ci";
    }
    if ($repaired) $steps[] = "Struktur database diperbaiki: <b>$repaired</b> kolom yang kurang sudah ditambahkan";
    $addSettings = ['gads_id' => '', 'gads_label_wa' => '', 'gads_label_booking' => '', 'ga4_id' => '', 'meta_pixel' => '', 'track_wa' => '1', 'color_primary' => '', 'color_accent' => '', 'color_dark' => '', 'color_footer' => '', 'color_label' => '', 'color_text' => '', 'font_heading' => '', 'font_body' => '', 'slider_h_mobile' => '260', 'slider_h_desktop' => '88', 'logo' => '', 'logo_footer' => '', 'logo_w' => '275', 'logo_h' => '92', 'logo_fw' => '180', 'logo_fh' => '55', 'favicon' => '',
                    'meta_title_home' => '', 'robots_index' => '1', 'analytics' => '', 'site_verification' => '',
                    // v3: warna dashboard admin, overlay card, FAQ beranda
                    'admin_color_sb' => '', 'admin_color_primary' => '', 'admin_color_bg' => '',
                    'card_overlay_color' => '', 'card_overlay_opacity' => '96', 'card_overlay_blur' => '8', 'card_overlay_radius' => '22', 'card_overlay_overlap' => '26',
                    'home_faq_on' => '1'];
    foreach ($addSettings as $k => $v) if (val('SELECT v FROM settings WHERE k = ?', [$k]) === null) { q('INSERT INTO settings (k, v) VALUES (?, ?)', [$k, $v]); }
    $steps[] = 'Pengaturan SEO, logo &amp; warna siap';

    // FAQ beranda contoh: diisi hanya saat tabel faqs masih kosong (aman dijalankan ulang; editan tidak ditimpa).
    if ((int)val('SELECT COUNT(*) FROM faqs') === 0) {
        foreach (sindu_seed_faqs() as $i => $f) {
            q('INSERT INTO faqs (question, answer, sort, status) VALUES (?,?,?,?)', [$f['q'], $f['a'], ($i + 1) * 10, 1]);
        }
        $steps[] = count(sindu_seed_faqs()) . ' FAQ beranda dibuat (edit di menu FAQ)';
    }

    // Logo bawaan TourNesia: dipasang sekali bila situs belum pernah punya logo.
    if ((int)val("SELECT COUNT(*) FROM settings WHERE k = 'logo_tournesia_set'") === 0) {
        $cur = val("SELECT v FROM settings WHERE k = 'logo'");
        if ($cur === null || $cur === '') { set_setting('logo', 'logo-tournesia.webp'); $steps[] = 'Logo bawaan <b>TourNesia</b> dipasang (bisa diganti di Pengaturan &rarr; Logo)'; }
        set_setting('logo_tournesia_set', '1');
    }
    $seed = sindu_seed();
    $fresh = val('SELECT COUNT(*) FROM categories') == 0;
    if ($fresh) {
        $ins = function (string $table, array $cols) {
            return 'INSERT INTO ' . $table . ' (' . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')';
        };
        foreach ($seed['settings'] as $k => $v) set_setting($k, $v);
        $steps[] = 'Pengaturan situs disimpan';

        q('INSERT INTO users (name, username, email, password, role) VALUES (?,?,?,?,?)',
            ['Administrator', 'admin', 'admin@sinduwisata.id', password_hash('sindu12345', PASSWORD_DEFAULT), 'admin']);
        $steps[] = 'Akun admin dibuat: <b>admin</b> / <b>sindu12345</b>';

        $cids = [];
        foreach ($seed['categories'] as $i => $c) {
            q('INSERT INTO categories (name, slug, tagline, description, icon, image, sort, seo_title, seo_desc, article) VALUES (?,?,?,?,?,?,?,?,?,?)', [
                $c['name'], $c['slug'], $c['tagline'], $c['description'], $c['icon'], $c['image'], ($i + 1) * 10,
                $c['seo_title'], $c['seo_desc'], $c['article'] ?? '',
            ]);
            $cids[$c['key']] = (int)db()->lastInsertId();
        }
        $steps[] = count($seed['categories']) . ' kategori paket dibuat';

        $n = 0;
        foreach ($seed['packages'] as $i => $p) {
            q('INSERT INTO packages (category_id, title, slug, duration, price_type, price, is_from, price_tiers, highlights, excerpt, itinerary, includes, excludes, notes, image, featured, sort, status, meta_title, meta_desc, article)
               VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                $cids[$p['cat']], $p['title'], $p['slug'], $p['duration'], $p['type'], $p['price'], $p['from'] ?? 1,
                $p['tiers'], $p['highlights'], $p['excerpt'], $p['itinerary'], $p['includes'], $p['excludes'], $p['notes'],
                $p['image'], $p['featured'] ?? 0, ($i + 1) * 10, 'publish', $p['meta_title'] ?? '', $p['meta_desc'] ?? '', $p['art'] ?? '',
            ]);
            $n++;
        }
        $steps[] = "$n paket wisata dibuat";

        foreach ($seed['slides'] as $i => $s) q('INSERT INTO slides (eyebrow, title, subtitle, image, button_text, button_link, sort, status) VALUES (?,?,?,?,?,?,?,?)', [
            $s['eyebrow'], $s['title'], $s['subtitle'], $s['image'], $s['button_text'], $s['button_link'], ($i + 1) * 10, 1,
        ]);
        foreach ($seed['testimonials'] as $i => $t) q('INSERT INTO testimonials (name, city, text, rating, sort, status) VALUES (?,?,?,?,?,?)', [
            $t['name'], $t['city'], $t['text'], $t['rating'], ($i + 1) * 10, 1,
        ]);
        foreach ($seed['articles'] as $i => $a) q('INSERT INTO articles (title, slug, excerpt, body, image, author, status, views, created_at) VALUES (?,?,?,?,?,?,?,?,?)', [
            $a['title'], $a['slug'], $a['excerpt'], $a['body'], $a['image'], 'Tim Sindu Wisata', 'publish', rand(120, 900), date('Y-m-d H:i:s', strtotime('-' . ($i * 6 + 2) . ' days')),
        ]);
        $steps[] = 'Slider, testimoni, dan ' . count($seed['articles']) . ' artikel contoh dibuat';
    } else {
        $steps[] = 'Data sudah ada &mdash; data contoh tidak diisi ulang.';
        $filled = 0;
        foreach ($seed['categories'] as $c) {
            if (!empty($c['article']) && !(int)val("SELECT COUNT(*) FROM categories WHERE slug = ? AND article IS NOT NULL AND article <> ''", [$c['slug']])) {
                q("UPDATE categories SET article = ? WHERE slug = ?", [$c['article'], $c['slug']]); $filled++;
            }
        }
        foreach ($seed['packages'] as $p) {
            if (!empty($p['art']) && !(int)val("SELECT COUNT(*) FROM packages WHERE slug = ? AND article IS NOT NULL AND article <> ''", [$p['slug']])) {
                q("UPDATE packages SET article = ? WHERE slug = ?", [$p['art'], $p['slug']]); $filled++;
            }
        }
        if ($filled) $steps[] = "Artikel panjang diisi untuk $filled data lama.";

        // --- Pembaruan v2: kategori gathering, nomor WhatsApp, gambar asli (dijalankan sekali; aman diulang) ---
        $upd = 0;
        foreach ($seed['categories'] as $i => $c) {
            $cid = (int)val("SELECT id FROM categories WHERE slug = ?", [$c['slug']]);
            if (!$cid) { // kategori baru -> buat beserta paketnya
                q('INSERT INTO categories (name, slug, tagline, description, icon, image, sort, seo_title, seo_desc, article) VALUES (?,?,?,?,?,?,?,?,?,?)', [
                    $c['name'], $c['slug'], $c['tagline'], $c['description'], $c['icon'], $c['image'], (int)val('SELECT COALESCE(MAX(sort), 0) FROM categories') + 10, $c['seo_title'], $c['seo_desc'], $c['article'] ?? '',
                ]);
                $cid = (int)db()->lastInsertId();
                foreach ($seed['packages'] as $pi => $p) if ($p['cat'] === $c['key']) {
                    q('INSERT INTO packages (category_id, title, slug, duration, price_type, price, is_from, price_tiers, highlights, excerpt, itinerary, includes, excludes, notes, image, featured, sort, status, meta_title, meta_desc, article)
                       VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
                        $cid, $p['title'], $p['slug'], $p['duration'], $p['type'], $p['price'], $p['from'] ?? 1,
                        $p['tiers'], $p['highlights'], $p['excerpt'], $p['itinerary'], $p['includes'], $p['excludes'], $p['notes'],
                        $p['image'], $p['featured'] ?? 0, ($pi + 1) * 10, 'publish', $p['meta_title'] ?? '', $p['meta_desc'] ?? '', $p['art'] ?? '',
                    ]);
                    $upd++;
                }
                $steps[] = 'Kategori <b>' . e($c['name']) . '</b> ditambahkan';
            } elseif ($c['image'] !== '' && (string)val("SELECT image FROM categories WHERE id = ?", [$cid]) !== $c['image']
                      && preg_match('/\.(svg)$/i', (string)val("SELECT image FROM categories WHERE id = ?", [$cid]))) {
                q('UPDATE categories SET image = ? WHERE id = ?', [$c['image'], $cid]); $upd++;
            }
        }
        foreach ($seed['packages'] as $p) {
            $cur = (string)val("SELECT image FROM packages WHERE slug = ?", [$p['slug']]);
            if ($cur !== '' && preg_match('/\.(svg)$/i', $cur) && $cur !== $p['image']) { q('UPDATE packages SET image = ? WHERE slug = ?', [$p['image'], $p['slug']]); $upd++; }
        }
        $imgMap = ['hero-merapi.svg' => 'slide-1.jpg', 'hero-borobudur.svg' => 'slide-2.jpg', 'hero-pantai.svg' => 'slide-3.jpg',
                   'art-borobudur.svg' => 'art-1.jpg', 'art-jeep.svg' => 'art-2.jpg', 'art-honeymoon.svg' => 'cat-hm.jpg', 'art-city.svg' => 'art-4.jpg'];
        foreach ($imgMap as $old => $new) { $upd += (int)q("UPDATE slides SET image = ? WHERE image = ?", [$new, $old])->rowCount(); }
        foreach ($imgMap as $old => $new) { $upd += (int)q("UPDATE articles SET image = ? WHERE image = ?", [$new, $old])->rowCount(); }
        foreach (['whatsapp' => $seed['settings']['whatsapp'], 'phone' => $seed['settings']['phone']] as $k => $v) {
            if (setting($k) !== $v) { set_setting($k, $v); $upd++; }
        }
        if ($upd) $steps[] = "Pembaruan diterapkan ($upd perubahan: kategori &amp; paket baru, nomor WhatsApp, gambar asli).";
    }
    $ok = true;
} catch (Throwable $t) {
    $error = $t->getMessage();
}
$driver = DB_DRIVER;
$badgeCls = $ok ? 'ok' : 'err';
$badgeTxt = $ok ? 'Berhasil' : 'Gagal';
$errTxt = $ok ? '' : '&mdash; ' . e($error);
$stepHtml = $ok ? implode('', array_map(fn($s) => "<li>$s</li>", $steps)) : '';
echo <<<HTML
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Instalasi Sindu Wisata</title>
<style>body{font-family:system-ui,sans-serif;background:#f6f1e7;color:#2b2118;margin:0;padding:40px 16px}
.card{max-width:640px;margin:auto;background:#fff;border-radius:16px;padding:28px 32px;box-shadow:0 10px 30px rgba(0,0,0,.08)}
h1{margin:0 0 4px;font-size:24px}.badge{display:inline-block;padding:4px 10px;border-radius:99px;font-size:13px;font-weight:600}
.badge.ok{background:#e3f6ea;color:#137a44}.badge.err{background:#fde8e8;color:#b42318}
ol{padding-left:20px}li{margin:6px 0}.warn{margin-top:16px;padding:12px 14px;background:#fff4d6;border-radius:10px;font-size:14px}
a{color:#b4441f}</style></head><body><div class="card">
<h1>Instalasi Sindu Wisata <span class="badge {$badgeCls}">{$badgeTxt}</span></h1>
<p>Database: <b>{$driver}</b> {$errTxt}</p>
<ol>{$stepHtml}</ol>
<div class="warn"><b>Penting:</b> login admin di <a href="admin/">admin/</a> dengan <b>admin</b> / <b>sindu12345</b>, segera ganti kata sandi,
lalu <b>hapus file install.php</b> dari server.</div>
<p><a href="index.php">&larr; Buka beranda</a></p></div></body></html>
HTML;
