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
    $num = wa_number(setting('whatsapp', '6281234567890'));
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
    return ['per_orang' => '/orang', 'per_mobil' => '/mobil', 'per_pasangan' => '/pasangan', 'per_malam' => '/malam'][$type] ?? '';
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
