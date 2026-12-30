<?php
/* Fungsi bantu umum (dipakai website publik dan admin) */

require_once __DIR__ . '/../config/config.php';

// Polyfill agar berjalan di PHP 7.4 (hosting lama)
if (!function_exists('str_contains')) {
    function str_contains(string $h, string $n): bool { return $n === '' || strpos($h, $n) !== false; }
    function str_starts_with(string $h, string $n): bool { return $n === '' || strncmp($h, $n, strlen($n)) === 0; }
    function str_ends_with(string $h, string $n): bool { return $n === '' || substr($h, -strlen($n)) === $n; }
}

require_once __DIR__ . '/db.php';

/** Jika database belum terisi (belum ada admin) dan installer masih ada, arahkan ke install.php
 *  supaya pengunjung tidak melihat halaman kosong. Tidak berjalan di folder admin. */
function ensure_installed(): void {
    if (defined('INSTALLING') || !is_file(__DIR__ . '/../install.php')) return;
    $path = (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (str_contains($path, '/admin') || str_contains($path, 'install')) return;
    try {
        if ((int)val("SELECT COUNT(*) FROM users") > 0) return;
    } catch (Throwable $t) { /* tabel belum ada */ }
    if (headers_sent()) return;
    header('Location: ' . u('install.php'));
    exit;
}

// ---------- Output ----------
function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function old(string $key, string $default = ''): string {
    $v = $_POST[$key] ?? $default;
    return is_array($v) ? $default : (string)$v;
}
function rupiah($n): string { return 'Rp' . number_format((float)$n, 0, ',', '.'); }
function tanggal($date, bool $jam = false): string {
    if (!$date) return '-';
    $t = strtotime((string)$date);
    $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $s = date('j', $t) . ' ' . $bulan[(int)date('n', $t)] . ' ' . date('Y', $t);
    return $jam ? $s . ', ' . date('H:i', $t) : $s;
}
function tanggal_id($date): string {
    $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    return $hari[(int)date('w', strtotime((string)$date))] . ', ' . tanggal($date);
}

// ---------- Text ----------
function slugify(string $s): string {
    $s = mb_strtolower(trim($s));
    $map = ['~' => ' ', '@' => ' at ', '&' => ' dan '];
    $s = strtr($s, $map);
    $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim($s, '-') ?: 'item';
}
/** Ubah teks multi-baris menjadi <li>. Baris "Judul:" menjadi judul kelompok. */
function lines_html(string $text, string $cls = ''): string {
    $out = '';
    $open = false;
    foreach (preg_split('/\r\n|\r|\n/', trim($text)) as $ln) {
        $ln = trim($ln);
        if ($ln === '') continue;
        $isHead = preg_match('/:\s*$/', $ln) && strlen($ln) < 60;
        if ($isHead) {
            if ($open) { $out .= '</ul>'; $open = false; }
            $out .= '<p class="list-head">' . e($ln) . '</p>';
        } else {
            if (!$open) { $out .= '<ul' . ($cls ? " class=\"$cls\"" : '') . '>'; $open = true; }
            $out .= '<li>' . e(preg_replace('/^[-•]\s*/', '', $ln)) . '</li>';
        }
    }
    if ($open) $out .= '</ul>';
    return $out;
}
function excerpt(string $text, int $len = 160): string {
    $t = trim(strip_tags($text));
    if (mb_strlen($t) <= $len) return $t;
    return mb_strimwidth($t, 0, $len, '…');
}
/** Teks untuk editor: kalau masih format teks polos (## judul, paragraf), ubah ke HTML. */
function to_html(string $t): string { return (str_contains($t, '<p') || str_contains($t, '<h')) ? clean_html($t) : body_html($t); }
/** Ubah warna hex menjadi lebih gelap/terang (-100..100). */
function adjust_hex(string $hex, int $pct): string {
    $hex = ltrim(preg_replace('/[^0-9a-f]/i', '', $hex), '');
    if (strlen($hex) === 3) $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    if (strlen($hex) !== 6) return '#8d3315';
    $out = '';
    for ($i = 0; $i < 3; $i++) {
        $c = max(0, min(255, (int)hexdec(substr($hex, $i * 2, 2)) + round(255 * $pct / 100)));
        $out .= str_pad(dechex($c), 2, '0', STR_PAD_LEFT);
    }
    return '#' . $out;
}
/** Campur warna hex dengan putih: tint_hex('#189bc8', 0.85) -> versi pucat untuk latar chip. */
function tint_hex(string $hex, float $pct = 0.85): string {
    $hex = ltrim(preg_replace('/[^0-9a-f]/i', '', $hex), '');
    if (strlen($hex) === 3) $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    if (strlen($hex) !== 6) return '#dcf0f7';
    $out = '';
    for ($i = 0; $i < 3; $i++) {
        $c = (int)round(hexdec(substr($hex, $i * 2, 2)) * (1 - $pct) + 255 * $pct);
        $out .= str_pad(dechex(max(0, min(255, $c))), 2, '0', STR_PAD_LEFT);
    }
    return '#' . $out;
}
/** Warna hex -> rgba(r, g, b, a) untuk overlay putih card. */
function hex_to_rgba(string $hex, float $alpha = 1.0): string {
    $hex = ltrim(preg_replace('/[^0-9a-f]/i', '', $hex), '');
    if (strlen($hex) === 3) $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    if (strlen($hex) !== 6) $hex = 'ffffff';
    $alpha = max(0, min(1, $alpha));
    return sprintf('rgba(%d, %d, %d, %.2f)', hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2)), $alpha);
}
/** true bila warna hex terang (untuk memilih warna teks di atasnya). */
function hex_is_light(string $hex): bool {
    $hex = ltrim(preg_replace('/[^0-9a-f]/i', '', $hex), '');
    if (strlen($hex) === 3) $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    if (strlen($hex) !== 6) return false;
    [$r, $g, $b] = [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    return (0.299 * $r + 0.587 * $g + 0.114 * $b) > 150;
}

// ---------- Rental / armada ----------
/** Apakah kategori ini kategori rental/armada (bukan paket wisata)? */
function is_rental_cat(array $cat): bool {
    $s = mb_strtolower(($cat['slug'] ?? '') . ' ' . ($cat['name'] ?? ''));
    return str_contains($s, 'rental') || str_contains($s, 'sewa');
}
/** Apakah paket ini item rental/armada? Bekerja juga untuk baris hasil JOIN. */
function is_rental_pkg(array $p): bool {
    if (isset($p['cat_slug']) || isset($p['cat_name'])) {
        $s = mb_strtolower(($p['cat_slug'] ?? '') . ' ' . ($p['cat_name'] ?? ''));
    } else {
        $c = row('SELECT slug, name FROM categories WHERE id = ?', [$p['category_id'] ?? 0]);
        $s = mb_strtolower(($c['slug'] ?? '') . ' ' . ($c['name'] ?? ''));
    }
    return str_contains($s, 'rental') || str_contains($s, 'sewa');
}
/** Nama kendaraan dari judul sewa: "Sewa Avanza Jogja" -> "Avanza". */
function rental_item_name(string $title): string {
    $t = trim($title);
    $t = preg_replace('/^(sewa|rental)\s+/i', '', $t);
    $t = preg_replace('/\s+(jogja|yogyakarta)(\s+(murah|terbaik|termurah|terpercaya))?$/i', '', $t);
    return trim($t) !== '' ? trim($t) : 'Mobil';
}
/** Kumpulan label sesuai jenis paket: wisata (default) atau rental/armada. */
function pkg_labels(array $p): array {
    if (!is_rental_pkg($p)) {
        return [
            'rental' => false, 'noun' => 'paket', 'noun_cap' => 'Paket',
            'desc' => 'Deskripsi Paket', 'rute' => 'Rute Perjalanan', 'harga' => 'Harga Tour',
            'serupa' => 'Paket Serupa', 'form' => 'Form Booking', 'submit' => 'Kirim Booking',
            'mbar' => 'Booking', 'price_small' => 'Harga paket', 'date' => 'Tanggal Berangkat',
            'pax' => 'Jumlah Peserta', 'book_btn' => 'Book Now',
            'wa_tanya' => 'Tanya via WhatsApp', 'wa_msg' => 'paket',
        ];
    }
    $item = rental_item_name((string)$p['title']);
    return [
        'rental' => true, 'noun' => 'armada', 'noun_cap' => 'Armada',
        'desc' => 'Detail Mobil', 'rute' => 'Spesifikasi Armada', 'harga' => 'Harga Sewa ' . $item,
        'serupa' => 'Armada Serupa', 'form' => 'Form Sewa Mobil', 'submit' => 'Kirim Permintaan Sewa',
        'mbar' => 'Sewa', 'price_small' => 'Harga sewa', 'date' => 'Tanggal Mulai Sewa',
        'pax' => 'Jumlah Penumpang', 'book_btn' => 'Sewa Sekarang',
        'wa_tanya' => 'Tanya via WhatsApp', 'wa_msg' => 'sewa mobil',
    ];
}
/** Bersihkan HTML dari editor: buang script, iframe tak dikenal, dan atribut event. */
function clean_html(string $html): string {
    $html = preg_replace('#<script\b[^>]*>.*?</script>#is', '', $html);
    $html = preg_replace('#<iframe\b(?![^>]*\bsrc="https://(?:www\.)?google\.com/)[^>]*>.*?</iframe>#is', '', $html);
    $html = preg_replace('/\s+on[a-z]+\s*=\s*(".*?"|\'.*?\'|[^\s>]+)/i', '', $html);
    $html = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*/i', '$1=$2#', $html);
    $html = preg_replace('/<\/?\s*(script|object|embed|form|input|button)\b[^>]*>/i', '', $html);
    return trim($html);
}
function body_html(string $text): string {
    // Paragraf dipisah baris kosong; baris yang mulai "## " jadi heading. HTML dari editor diteruskan apa adanya.
    if (str_contains($text, '<p') || str_contains($text, '<h')) return $text;
    $out = '';
    foreach (preg_split('/\n\s*\n/', trim($text)) as $p) {
        $p = trim($p);
        if ($p === '') continue;
        if (preg_match('/^##\s*(.+)/', $p, $m)) $out .= '<h3>' . e(trim($p, "# \n")) . '</h3>';
        else $out .= '<p>' . nl2br(e($p), false) . '</p>';
    }
    return $out;
}

// ---------- URL ----------
function u(string $path = ''): string { // URL menuju root situs (dipakai semua halaman)
    $base = SITE_URL !== '' ? rtrim(SITE_URL, '/') . '/' : '/';
    return $base . ltrim($path, '/');
}
function cat_url(array $cat): string {
    return PRETTY_URL ? u($cat['slug'] . '.html') : u('kategori.php?slug=' . rawurlencode($cat['slug']));
}
function pkg_url(array $p): string {
    return PRETTY_URL ? u('paket/' . $p['slug'] . '.html') : u('paket.php?slug=' . rawurlencode($p['slug']));
}
function art_url(array $a): string {
    return PRETTY_URL ? u('artikel/' . $a['slug'] . '.html') : u('artikel.php?slug=' . rawurlencode($a['slug']));
}
function img_url(?string $name): string {
    $name = (string)$name;
    if (preg_match('#^https?://#', $name)) return e($name);
    $name = ltrim($name, '/');
    if ($name !== '' && is_file(__DIR__ . "/../assets/img/$name")) return u('assets/img/' . $name);
    return u('assets/img/default.svg');
}
function wa_number(string $n): string { return preg_replace('/\D/', '', $n); }
function wa_link(string $text): string {
    $num = wa_number(setting('whatsapp', '6287829609156'));
    if (str_starts_with($num, '0')) $num = '62' . substr($num, 1);
    return 'https://wa.me/' . $num . '?text=' . rawurlencode($text);
}

// ---------- Data situs ----------
function setting(string $key, string $default = ''): string {
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            foreach (rows("SELECT k, v FROM settings") as $r) $cache[$r['k']] = $r['v'];
        } catch (Throwable $t) { $cache = []; }
    }
    return array_key_exists($key, $cache) && $cache[$key] !== '' ? $cache[$key] : $default;
}
function set_setting(string $key, string $value): void {
    // Jangan mengandalkan rowCount: MySQL mengembalikan 0 walau baris cocok tetapi nilainya tidak berubah.
    if (val("SELECT COUNT(*) FROM settings WHERE k = ?", [$key]) > 0) q("UPDATE settings SET v = ? WHERE k = ?", [$value, $key]);
    else q("INSERT INTO settings (k, v) VALUES (?, ?)", [$key, $value]);
}
function categories(string $extra = ''): array {
    return rows("SELECT * FROM categories $extra ORDER BY sort, id");
}
function get_category(string $slug): ?array {
    $s = preg_replace('/\.html$/', '', $slug);
    return row("SELECT * FROM categories WHERE slug = ?", [$s]);
}
function get_package(string $slug): ?array {
    $s = preg_replace('/\.html$/', '', $slug);
    return row("SELECT p.*, c.name AS cat_name, c.slug AS cat_slug FROM packages p
                JOIN categories c ON c.id = p.category_id WHERE p.slug = ?", [$s]);
}
function price_unit(string $type): string {
    return ['per_orang' => '/orang', 'per_mobil' => '/mobil', 'per_pasangan' => '/pasangan', 'per_malam' => '/malam', 'per_hari' => '/hari'][$type] ?? '';
}

// ---------- Flash & CSRF ----------
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_name('sindu_sid');
    session_start();
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check(): void {
    $ok = isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
    if (!$ok) { http_response_code(419); exit('Halaman kedaluwarsa. Silakan muat ulang lalu coba lagi.'); }
}
function flash(string $msg, string $type = 'success'): void { $_SESSION['flash'] = [$msg, $type]; }
function flash_html(): string {
    if (empty($_SESSION['flash'])) return '';
    [$m, $t] = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return '<div class="alert alert-' . e($t) . '">' . e($m) . '</div>';
}
function redirect(string $to): void { header('Location: ' . $to); exit; }
function is_post(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }

// ---------- Pelacakan (WhatsApp, booking, iklan) ----------
function client_ip(): string { return mb_substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45); }
function user_agent_short(): string { return mb_substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 200); }
/** Catat satu peristiwa konversi ke tabel click_events. Aman dipanggil walau tabel belum ada. */
function track_event(string $kind, string $source = '', string $item = '', string $message = '', string $ref = '', string $landing = ''): int {
    try {
        q("INSERT INTO click_events (kind, source, item, message, referrer, landing, ip, user_agent, created_at) VALUES (?,?,?,?,?,?,?,?,?)",
            [$kind, mb_substr($source, 0, 200), mb_substr($item, 0, 150), mb_substr($message, 0, 250), mb_substr($ref, 0, 300), mb_substr($landing, 0, 300), client_ip(), user_agent_short(), date('Y-m-d H:i:s')]);
        return (int)db()->lastInsertId();
    } catch (Throwable $t) { return 0; }
}

// ---------- Upload gambar ----------
function handle_upload(string $field, string $dir = 'upload'): ?string {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    $f = $_FILES[$field];
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'svg'];
    if (!in_array($ext, $allowed)) throw new Exception('Format gambar harus JPG, PNG, WEBP, atau SVG.');
    if ($f['size'] > 2 * 1024 * 1024) throw new Exception('Ukuran gambar maksimal 2 MB.');
    if ($f['error'] !== UPLOAD_ERR_OK) throw new Exception('Upload gagal, kode ' . $f['error']);
    $name = time() . '-' . substr(bin2hex(random_bytes(4)), 0, 8) . '.' . $ext;
    $target = __DIR__ . "/../assets/img/$name";
    if (!move_uploaded_file($f['tmp_name'], $target)) throw new Exception('Gagal menyimpan gambar. Cek izin folder assets/img.');
    return $name;
}

// ---------- Penanganan error ----------
/** Hapus kata sandi database dari pesan error agar tidak ikut tampil. */
function safe_err_text(string $msg): string {
    if (DB_PASS !== '') $msg = str_replace(DB_PASS, '***', $msg);
    return preg_replace('/(password\s*=\s*)\S+/i', '$1***', $msg);
}
/** Halaman error yang menjelaskan penyebab (pengganti "HTTP ERROR 500" kosong dari browser). */
function render_error_page(Throwable $t, ?string $file = null, ?int $line = null): void {
    if (!headers_sent()) { http_response_code(500); header('Content-Type: text/html; charset=utf-8'); header('Cache-Control: no-store'); }
    $msg = safe_err_text($t->getMessage());
    $file = $file ?? $t->getFile(); $line = $line ?? $t->getLine();
    $where = basename($file) . ':' . $line;
    error_log('Sindu Wisata error: ' . $msg . ' in ' . $file . ':' . $line);
    // Detail teknis hanya ditampilkan di area admin; halaman publik menerima pesan umum.
    $path = (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $detail = str_contains($path, '/' . ADMIN_PATH) || !empty($_SESSION['admin_id']);
    $x = fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
    $hint = 'Buka <a href="' . u('install.php') . '">install.php</a> untuk memeriksa dan memperbaiki tabel database. ';
    if (preg_match("/Table '[^']*\.([a-z_]+)' doesn't exist|no such table: ([a-z_]+)/i", $msg, $m)) $hint = 'Tabel <b>' . $x($m[1] ?: $m[2]) . '</b> belum ada di database. Buka <a href="' . u('install.php') . '">install.php</a> sekali lagi untuk membuatnya.';
    elseif (preg_match("/Unknown column '([^']+)'/i", $msg, $m)) $hint = 'Kolom <b>' . $x($m[1]) . '</b> belum ada di tabel database (struktur lama). Buka <a href="' . u('install.php') . '">install.php</a> sekali lagi untuk menambahkannya.';
    elseif (preg_match('/SQLSTATE\[(\w+)\]|base table|syntax error/i', $msg)) $hint = 'Query database gagal. Buka <a href="' . u('install.php') . '">install.php</a> untuk memeriksa struktur tabel. ';
    if (!headers_sent()) {
        echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>Terjadi kesalahan &middot; Sindu Wisata</title>
<style>body{font-family:system-ui,sans-serif;background:#f6f1e7;color:#231a14;margin:0;padding:40px 16px}.card{max-width:720px;margin:auto;background:#fff;border-radius:16px;padding:28px 32px;box-shadow:0 10px 30px rgba(0,0,0,.08)}h1{margin:0 0 8px;font-size:24px}p,li{line-height:1.6}code,pre{background:#f1ece3;padding:1px 6px;border-radius:5px;font-size:13px}pre{padding:12px;white-space:pre-wrap;background:#1e1814;color:#ffd9a8}.badge{display:inline-block;background:#fdecea;color:#b42318;padding:3px 10px;border-radius:99px;font-size:12px;font-weight:700}a{color:#b4441f}</style></head><body><div class="card">
<p><span class="badge">Error 500</span></p><h1>Terjadi kesalahan di server</h1>
<p>' . ($detail ? '<b>Penyebab:</b> ' . $hint : 'Halaman ini tidak bisa ditampilkan. Silakan coba muat ulang, atau hubungi administrator website.') . '</p>'
. ($detail ? '<p><b>Database:</b> ' . $x(DB_DRIVER) . ' &middot; PHP ' . PHP_VERSION . ' &middot; <code>' . $x($where) . '</code></p><pre>' . $x($msg) . '</pre>' : '')
. '<p><a href="javascript:history.back()">&larr; Kembali</a> &middot; <a href="./">Beranda</a></p></div></body></html>';
    } else {
        echo '<div style="margin:16px;padding:14px 18px;background:#fdecea;color:#b42318;border-radius:10px;font:14px/1.5 system-ui,sans-serif"><b>Terjadi kesalahan.</b> ' . ($detail ? $x($msg) . ' <small>(' . $x($where) . ')</small>' : 'Silakan muat ulang halaman.') . '</div>';
    }
}
if (PHP_SAPI !== 'cli') {
    // Error yang tidak tertangkap: tampilkan penyebabnya, bukan halaman 500 kosong.
    set_exception_handler(function (Throwable $t): void { render_error_page($t); });
    register_shutdown_function(function (): void {
        $e = error_get_last();
        if ($e && in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
            render_error_page(new Error($e['message'], 0), $e['file'], $e['line']);
        }
    });
}
