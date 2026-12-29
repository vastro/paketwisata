<?php
/* Koneksi PDO + fungsi query ringkas. Semua query memakai prepared statement. */

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    try {
        if (DB_DRIVER === 'sqlite') {
            $dir = dirname(SQLITE_PATH);
            if (!is_dir($dir)) @mkdir($dir, 0775, true);
            $pdo = new PDO('sqlite:' . SQLITE_PATH, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            $pdo->exec('PRAGMA foreign_keys = ON');
        } else {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            // Collation koneksi dibuat eksplisit agar sama dengan tabel (hindari error 1267 Illegal mix of collations).
            $pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
        }
    } catch (Throwable $t) {
        db_fail($t, DB_DRIVER);
    }
    return $pdo;
}

/** Halaman bantuan ketika database tidak bisa dihubungi (tanpa menampilkan kata sandi). */
function db_fail(Throwable $t, string $driver): void {
    http_response_code(500);
    $msg = $t->getMessage();
    $msg = preg_replace('/(password\s*=\s*)\S+/i', '$1***', $msg);
    if (DB_PASS !== '') $msg = str_replace(DB_PASS, '***', $msg);
    $has = function (string $n) use ($msg): bool { return strpos($msg, $n) !== false; };
    $x = function (string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); };
    if ($has('2002') || $has('2006') || $has('Connection refused') || $has('No such file')) {
        $hint = 'MySQL tidak bisa dihubungi. Pastikan DB_HOST benar (biasanya <code>localhost</code>; pada Hostinger tertulis di hPanel &rarr; Database &rarr; hostname MySQL).';
    } elseif ($has('1049') || $has('Unknown database')) {
        $hint = 'Database <b>' . $x(DB_NAME) . '</b> belum dibuat. Buat lewat hPanel &rarr; Database &rarr; MySQL Databases, lalu buka <a href="install.php">install.php</a>.';
    } elseif ($has('1045') || $has('1044') || $has('denied')) {
        $hint = 'User atau kata sandi database salah / belum diberi akses ke database. Cek di hPanel &rarr; Database, cocokkan di <code>config/config.php</code>.';
    } else {
        $hint = 'Periksa <code>config/config.php</code>, lalu jalankan <a href="install.php">install.php</a>.';
    }
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>Database belum siap &middot; Sindu Wisata</title>
<style>body{font-family:system-ui,sans-serif;background:#f6f1e7;color:#231a14;margin:0;padding:40px 16px}.card{max-width:720px;margin:auto;background:#fff;border-radius:16px;padding:28px 32px;box-shadow:0 10px 30px rgba(0,0,0,.08)}h1{margin:0 0 8px;font-size:24px}p,li{line-height:1.6}code{background:#f1ece3;padding:1px 6px;border-radius:5px}pre{background:#1e1814;color:#ffd9a8;padding:12px;border-radius:10px;white-space:pre-wrap;font-size:13px}.badge{display:inline-block;background:#fdecea;color:#b42318;padding:3px 10px;border-radius:99px;font-size:12px;font-weight:700}a{color:#b4441f}</style></head><body><div class="card">
<p><span class="badge">Error 500</span></p><h1>Website belum terhubung ke database</h1>
<p>Isi <code>config/config.php</code> dengan data MySQL dari hosting, lalu buka <a href="install.php">install.php</a> sekali untuk membuat tabel dan mengisi data.</p>
<p><b>Penyebab:</b> ' . $hint . '</p>
<p><b>Database:</b> ' . $x($driver) . ' &middot; PHP ' . PHP_VERSION . '</p>
<pre>' . $x($msg) . '</pre>
<p><a href="install.php">Coba instalasi &rarr;</a> &middot; <a href="./">Muat ulang beranda</a></p></div></body></html>';
    exit;
}

function q(string $sql, array $params = []): PDOStatement {
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}
function rows(string $sql, array $params = []): array { return q($sql, $params)->fetchAll(); }
function row(string $sql, array $params = []): ?array { $r = q($sql, $params)->fetch(); return $r ?: null; }
function val(string $sql, array $params = []) { $r = row($sql, $params); return $r ? reset($r) : null; }
