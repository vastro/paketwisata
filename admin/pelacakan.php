<?php
/* Pelacakan Chat WhatsApp & konversi iklan */
require_once __DIR__ . '/includes/ui.php';
$u = require_login();

$kindLabel = ['wa' => 'Klik WhatsApp', 'booking' => 'Form Booking', 'kontak' => 'Form Kontak'];
$fx = trim($_GET['from'] ?? ''); $tx = trim($_GET['to'] ?? '');
$range = $_GET['range'] ?? '30';
if ($range === 'all') { $from = ''; $to = ''; }
else {
    $days = in_array($range, ['7', '30', '90'], true) ? (int)$range : 30;
    $from = date('Y-m-d', strtotime("-$days days")); $to = date('Y-m-d');
}
$where = ['1=1']; $params = [];
if ($from !== '') { $where[] = 'created_at >= ?'; $params[] = $from . ' 00:00:00'; }
if ($to !== '') { $where[] = 'created_at <= ?'; $params[] = $to . ' 23:59:59'; }
if ($fx !== '') { $where[] = 'created_at >= ?'; $params[] = $fx . ' 00:00:00'; }
if ($tx !== '') { $where[] = 'created_at <= ?'; $params[] = $tx . ' 23:59:59'; }
$W = implode(' AND ', $where);

// Fungsi agregat per kolom (MySQL & SQLite)
$groupBy = function (string $col) use ($W, $params): array {
    return rows("SELECT $col AS k, COUNT(*) AS n FROM click_events WHERE $W AND $col <> '' GROUP BY $col ORDER BY n DESC LIMIT 8", $params);
};
$campaign = rows(DB_DRIVER === 'sqlite'
    ? "SELECT CASE WHEN landing LIKE '%gclid=%' THEN 'Google Ads (gclid)' WHEN landing LIKE '%fbclid=%' THEN 'Facebook / Meta (fbclid)' WHEN landing LIKE '%utm_source=%' THEN 'utm_source: ' || substr(landing, instr(landing, 'utm_source=') + 11, 30) ELSE 'Organik / langsung' END AS k, COUNT(*) AS n FROM click_events WHERE $W GROUP BY k ORDER BY n DESC"
    : "SELECT CASE WHEN landing LIKE '%gclid=%' THEN 'Google Ads (gclid)' WHEN landing LIKE '%fbclid=%' THEN 'Facebook / Meta (fbclid)' WHEN landing LIKE '%utm_source=%' THEN CONCAT('utm_source: ', SUBSTRING_INDEX(SUBSTRING_INDEX(landing, 'utm_source=', -1), '&', 1)) ELSE 'Organik / langsung' END AS k, COUNT(*) AS n FROM click_events WHERE $W GROUP BY k ORDER BY n DESC", $params);

$tot = (int)val("SELECT COUNT(*) FROM click_events WHERE $W", $params);
$byKind = [];
foreach (rows("SELECT kind, COUNT(*) AS n FROM click_events WHERE $W GROUP BY kind", $params) as $r) $byKind[$r['kind']] = (int)$r['n'];
$today = (int)val("SELECT COUNT(*) FROM click_events WHERE " . (DB_DRIVER === 'sqlite' ? "substr(created_at,1,10)" : "DATE(created_at)") . " = ?", [date('Y-m-d')]);
$yest = (int)val("SELECT COUNT(*) FROM click_events WHERE " . (DB_DRIVER === 'sqlite' ? "substr(created_at,1,10)" : "DATE(created_at)") . " = ?", [date('Y-m-d', strtotime('-1 day'))]);
$topItems = $groupBy('item'); $topSrc = $groupBy('source'); $topPages = $groupBy('referrer');
$fk = $_GET['kind'] ?? ''; $fq = trim($_GET['q'] ?? '');
$lw = $where; $lp = $params;
if (isset($kindLabel[$fk])) { $lp[] = $fk; $lw[] = 'kind = ?'; }
if ($fq !== '') { $lw[] = '(item LIKE ? OR message LIKE ? OR referrer LIKE ? OR landing LIKE ? OR ip LIKE ?)'; array_push($lp, "%$fq%", "%$fq%", "%$fq%", "%$fq%", "%$fq%"); }
$list = rows("SELECT * FROM click_events WHERE " . implode(' AND ', $lw) . " ORDER BY id DESC LIMIT 200", $lp);

if (isset($_GET['export'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="pelacakan-chat-' . date('Ymd-Hi') . '.csv"');
    $out = fopen('php://output', 'w'); fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Waktu', 'Jenis', 'Tombol', 'Paket / Halaman', 'Pesan / Kode', 'Halaman Asal', 'Sumber Iklan (landing)', 'IP']);
    foreach (rows("SELECT * FROM click_events WHERE " . implode(' AND ', $lw) . " ORDER BY id DESC", $lp) as $r)
        fputcsv($out, [$r['created_at'], $kindLabel[$r['kind']] ?? $r['kind'], $r['source'], $r['item'], $r['message'], $r['referrer'], $r['landing'], $r['ip']]);
    exit;
}
if (is_post() && isset($_POST['delete'])) { csrf_check(); q('DELETE FROM click_events WHERE id = ?', [(int)$_POST['id']]); flash('Data pelacakan dihapus.', 'danger'); redirect(u(ADMIN_PATH . '/pelacakan.php')); }
if (is_post() && isset($_POST['truncate'])) { csrf_check(); q('DELETE FROM click_events'); flash('Semua data pelacakan dikosongkan.', 'danger'); redirect(u(ADMIN_PATH . '/pelacakan.php')); }

$qs = $_SERVER['QUERY_STRING'] ?? '';
admin_header('Pelacakan Chat & Iklan', 'pelacakan');
?>
<div class="kpis">
  <div class="kpi"><span class="kpi-ic green"><?= icon('wa') ?></span><div><b><?= (int)($byKind['wa'] ?? 0) ?></b><small>Klik WhatsApp</small><em>dalam periode terpilih</em></div></div>
  <div class="kpi"><span class="kpi-ic"><?= icon('calendar') ?></span><div><b><?= $today ?></b><small>Klik Hari Ini</small><em>kemarin: <?= $yest ?></em></div></div>
  <div class="kpi"><span class="kpi-ic blue"><?= icon('check') ?></span><div><b><?= (int)($byKind['booking'] ?? 0) ?></b><small>Form Booking</small><em>terkirim dari website</em></div></div>
  <div class="kpi"><span class="kpi-ic gold"><?= icon('msg') ?></span><div><b><?= $tot ?></b><small>Total Peristiwa</small><em>termasuk form kontak</em></div></div>
</div>

<div class="panel" style="margin-top:16px">
  <div class="panel-head"><h2>Filter Periode</h2>
    <div class="btn-row">
      <a class="btn btn-sm" href="pelacakan.php?<?= $qs ?>&export=1"><?= icon('download', 16) ?> Export CSV</a>
    </div>
  </div>
  <form class="filters pl-filter" method="get">
    <?php foreach (['7' => '7 Hari', '30' => '30 Hari', '90' => '90 Hari', 'all' => 'Semua'] as $v => $l): ?>
    <a class="btn btn-sm <?= $range === (string)$v ? 'btn-primary' : '' ?>" href="pelacakan.php?range=<?= $v ?>"><?= $l ?></a>
    <?php endforeach; ?>
    <input type="date" name="from" value="<?= e($fx) ?>" aria-label="Dari tanggal">
    <input type="date" name="to" value="<?= e($tx) ?>" aria-label="Sampai tanggal">
    <input type="text" name="q" value="<?= e($fq) ?>" placeholder="Cari paket, pesan, IP…" aria-label="Pencarian">
    <button class="btn btn-sm" type="submit">Terapkan</button>
  </form>
</div>

<?php /* Daftar label + jumlah + bar proporsional */
function pl_bar(string $label, int $n, int $max, string $color, string $title = ''): void { ?>
  <div class="pl-row"><div class="pl-top"><span title="<?= e($title ?: $label) ?>"><?= e($label) ?></span><b><?= $n ?></b></div>
    <div class="pl-bar"><i style="width:<?= round($n / max(1, $max) * 100) ?>%;background:<?= e($color) ?>"></i></div></div>
<?php } $mx = (int)($topItems[0]['n'] ?? 0); ?>
<div class="grid-2">
<div class="panel">
  <div class="panel-head"><h2>Paket / Halaman Paling Sering Dichat</h2></div>
  <?php foreach ($topItems as $r) pl_bar(mb_strimwidth($r['k'], 0, 60, '…'), (int)$r['n'], $mx, '#1ea55c', $r['k']); if (!$topItems): ?><p class="muted">Belum ada data.</p><?php endif; ?>
  <p class="small muted" style="margin:12px 0 0">Klik tombol WhatsApp di kartu paket &amp; kartu armada (beranda, halaman kategori, detail) kini ikut tercatat — nama paket/armadanya otomatis terisi di daftar ini berkat atribut <code>data-item</code>.</p>
</div>
<div class="panel">
  <div class="panel-head"><h2>Sumber Iklan (Google Ads / Meta / UTM)</h2></div>
  <?php foreach ($campaign as $r) pl_bar($r['k'], (int)$r['n'], $tot, str_contains($r['k'], 'Google') ? '#2f6fb3' : (str_contains($r['k'], 'Facebook') ? '#1877f2' : '#1fa25a')); if (!$campaign): ?><p class="muted">Belum ada data.</p><?php endif; ?>
  <p class="small muted" style="margin:12px 0 0">Sumber dibaca dari <code>gclid</code>, <code>fbclid</code>, atau <code>utm_source</code> pada halaman pertama yang dikunjungi. Konversi Google Ads terkirim otomatis saat pengunjung menekan tombol WhatsApp atau mengirim form booking — atur ID di <a href="pengaturan.php?tab=iklan">Pengaturan → Iklan &amp; Pelacakan</a>.</p>
</div>
</div>

<div class="grid-2 mt">
<div class="panel">
  <div class="panel-head"><h2>Tombol Asal</h2></div>
  <?php foreach ($topSrc as $r) pl_bar($r['k'], (int)$r['n'], (int)($topSrc[0]['n'] ?? 0), '#f5a93b'); if (!$topSrc): ?><p class="muted">Belum ada data.</p><?php endif; ?>
  <p class="small muted" style="margin:12px 0 0">Label tombol: <b>Kartu Paket</b> / <b>Kartu Armada</b> (tombol WA di kartu produk), <b>Kartu Booking</b> (detail), <b>Bilah Booking Bawah</b>, <b>Tombol Navbar</b>, <b>Hero Kategori</b>, <b>Slider Beranda</b>, <b>CTA Bawah Beranda</b>, <b>Tombol WA Melayang</b>, <b>Sidebar Artikel</b>, dan teks tombol lainnya.</p>
</div>
<div class="panel">
  <div class="panel-head"><h2>Halaman Asal Klik</h2></div>
  <?php foreach ($topPages as $r) pl_bar(mb_strimwidth($r['k'], 0, 46, '…'), (int)$r['n'], (int)($topPages[0]['n'] ?? 0), '#189bc8', $r['k']); if (!$topPages): ?><p class="muted">Belum ada data.</p><?php endif; ?>
</div>
</div>

<div class="panel mt">
  <div class="panel-head"><h2>Rincian Peristiwa</h2>
    <form method="post" onsubmit="return confirm('Kosongkan semua data pelacakan?')"><?= csrf_field() ?><input type="hidden" name="truncate" value="1"><button class="btn btn-sm" type="submit">Kosongkan Data</button></form>
  </div>
  <div class="filters">
    <?php foreach (['' => 'Semua', 'wa' => 'WhatsApp', 'booking' => 'Booking', 'kontak' => 'Kontak'] as $k => $l): ?>
    <a class="btn btn-sm <?= $fk === (string)$k ? 'btn-primary' : '' ?>" href="?<?= http_build_query(array_filter(array_merge($_GET, ['kind' => $k]), fn($v) => $v !== '' && $v !== null)) ?>"><?= $l ?></a>
    <?php endforeach; ?>
  </div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Waktu</th><th>Jenis</th><th>Paket / Halaman</th><th>Pesan / Kode</th><th>Halaman</th><th>Sumber</th><th>IP</th><th></th></tr></thead>
    <tbody><?php foreach ($list as $r): $c = ['wa' => '#1ea55c', 'booking' => '#2f6fb3', 'kontak' => '#b07d16'][$r['kind']] ?? '#5f6f80'; ?>
      <tr>
        <td style="white-space:nowrap"><?= e(tanggal($r['created_at'], true)) ?></td>
        <td><span class="pill" style="background:<?= $c ?>20;color:<?= $c ?>"><?= e($kindLabel[$r['kind']] ?? $r['kind']) ?></span><br><small class="muted"><?= e($r['source']) ?></small></td>
        <td class="ell" title="<?= e($r['item']) ?>"><?= e($r['item']) ?></td>
        <td class="ell" title="<?= e($r['message']) ?>"><?= e(mb_strimwidth($r['message'], 0, 70, '…')) ?></td>
        <td class="ell" title="<?= e($r['referrer']) ?>"><?= e(mb_strimwidth($r['referrer'], 0, 36, '…')) ?></td>
        <td class="ell" title="<?= e($r['landing']) ?>"><?= e($r['landing'] === '' ? '—' : mb_strimwidth(preg_replace('#^[^?]*#', '', $r['landing']) ?: 'langsung', 0, 30, '…')) ?></td>
        <td><small class="muted"><?= e($r['ip']) ?></small></td>
        <td style="text-align:right"><form method="post"><?= csrf_field() ?><input type="hidden" name="delete" value="1"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn btn-sm" data-confirm="Hapus baris ini?"><?= icon('trash', 14) ?></button></form></td>
      </tr>
    <?php endforeach; if (!$list): ?><tr><td colspan="8" class="muted">Belum ada peristiwa pada filter ini. Data akan terisi saat pengunjung menekan tombol WhatsApp atau mengirim form.</td></tr><?php endif; ?></tbody>
  </table></div>
</div>
<?php admin_footer(); ?>
