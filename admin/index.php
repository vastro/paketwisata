<?php
require_once __DIR__ . '/includes/ui.php';
$u = require_login();

$totalBook = (int)val("SELECT COUNT(*) FROM bookings");
$newBook = (int)val("SELECT COUNT(*) FROM bookings WHERE status = 'baru'");
$doneBook = (int)val("SELECT COUNT(*) FROM bookings WHERE status IN ('dikonfirmasi','selesai')");
$newMsg = (int)val("SELECT COUNT(*) FROM messages WHERE is_read = 0");
$pkgCount = (int)val("SELECT COUNT(*) FROM packages WHERE status = 'publish'");
$artCount = (int)val("SELECT COUNT(*) FROM articles WHERE status = 'publish'");
$monthBook = (int)val("SELECT COUNT(*) FROM bookings WHERE " . (DB_DRIVER === 'sqlite' ? "strftime('%Y-%m', created_at) = ?" : "DATE_FORMAT(created_at, '%Y-%m') = ?"), [date('Y-m')]);

// Grafik booking 14 hari terakhir
$days = []; $labels = [];
for ($i = 13; $i >= 0; $i--) { $d = date('Y-m-d', strtotime("-$i days")); $days[$d] = 0; $labels[$d] = date('j', strtotime($d)) . ' ' . [1 => 'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'][(int)date('n', strtotime($d))]; }
$range = rows("SELECT " . (DB_DRIVER === 'sqlite' ? "substr(created_at,1,10) AS d, COUNT(*) AS n" : "DATE(created_at) AS d, COUNT(*) AS n") . " FROM bookings WHERE created_at >= ? GROUP BY d", [date('Y-m-d', strtotime('-13 days'))]);
foreach ($range as $r) if (isset($days[$r['d']])) $days[$r['d']] = (int)$r['n'];
$max = max(1, max($days));
$bars = ''; $W = 700; $H = 200; $gap = 10; $bw = ($W - 13 * $gap) / 14;
foreach (array_values($days) as $i => $n) {
    $h = $n ? max(8, $n / $max * ($H - 30)) : 4;
    $x = $i * ($bw + $gap);
    $bars .= '<g><rect x="' . round($x, 1) . '" y="' . round($H - $h - 20, 1) . '" width="' . round($bw, 1) . '" height="' . round($h, 1) . '" rx="5" fill="' . ($n ? '#b4441f' : '#e8dfd1') . '"/><text x="' . round($x + $bw / 2, 1) . '" y="' . ($H - 4) . '" text-anchor="middle" font-size="10" fill="#6b5d52">' . array_values($labels)[$i] . '</text>' . ($n ? '<text x="' . round($x + $bw / 2, 1) . '" y="' . round($H - $h - 26, 1) . '" text-anchor="middle" font-size="11" font-weight="700" fill="#231a14">' . $n . '</text>' : '') . '</g>';
}

$statusRows = rows("SELECT status, COUNT(*) AS n FROM bookings GROUP BY status");
$statusLabel = ['baru' => 'Baru', 'dikonfirmasi' => 'Dikonfirmasi', 'selesai' => 'Selesai', 'batal' => 'Batal'];
$statusColor = ['baru' => '#d9a441', 'dikonfirmasi' => '#2f6fb3', 'selesai' => '#1fa25a', 'batal' => '#c0413a'];
$recent = rows("SELECT b.*, p.title FROM bookings b LEFT JOIN packages p ON p.id = b.package_id ORDER BY b.id DESC LIMIT 6");
$top = rows("SELECT p.title, COUNT(b.id) AS n FROM bookings b JOIN packages p ON p.id = b.package_id GROUP BY p.id ORDER BY n DESC LIMIT 5");
$msgs = rows("SELECT * FROM messages ORDER BY id DESC LIMIT 4");
$waToday = (int)val("SELECT COUNT(*) FROM click_events WHERE kind = 'wa' AND " . (DB_DRIVER === 'sqlite' ? "substr(created_at,1,10)" : "DATE(created_at)") . " = ?", [date('Y-m-d')]);
$waMonth = (int)val("SELECT COUNT(*) FROM click_events WHERE " . (DB_DRIVER === 'sqlite' ? "substr(created_at,1,7)" : "DATE_FORMAT(created_at, '%Y-%m')") . " = ?", [date('Y-m')]);
admin_header('Dashboard', 'dashboard');
?>
<div class="kpis small">
  <a class="kpi" href="pelacakan.php"><span class="kpi-ic green"><?= icon('wa') ?></span><div><b><?= $waToday ?></b><small>Klik WhatsApp Hari Ini</small><em><?= $waMonth ?> bulan ini</em></div></a>
  <div class="kpi"><span class="kpi-ic gold"><?= icon('calendar') ?></span><div><b><?= $totalBook ?></b><small>Booking Masuk</small><em><?= $monthBook ?> bulan ini</em></div></div>
  <div class="kpi"><span class="kpi-ic"><?= icon('clock') ?></span><div><b><?= $newBook ?></b><small>Perlu Diproses</small><em>booking berstatus baru</em></div></div>
  <div class="kpi"><span class="kpi-ic green"><?= icon('check') ?></span><div><b><?= $doneBook ?></b><small>Dikonfirmasi / Selesai</small><em>dari <?= $totalBook ?> booking</em></div></div>
  <div class="kpi"><span class="kpi-ic blue"><?= icon('msg') ?></span><div><b><?= $newMsg ?></b><small>Pesan Belum Dibaca</small><em><?= (int)val("SELECT COUNT(*) FROM messages") ?> total pesan</em></div></div>
</div>

<div class="grid-2">
  <div class="panel">
    <div class="panel-head"><h2>Booking 14 Hari Terakhir</h2><a class="btn btn-sm" href="booking.php">Semua</a></div>
    <svg class="chart" viewBox="0 0 <?= $W ?> <?= $H ?>" role="img" aria-label="Grafik booking 14 hari terakhir"><?= $bars ?></svg>
  </div>
  <div class="panel">
    <div class="panel-head"><h2>Status Booking</h2></div>
    <ul class="stat-list">
      <?php $tot = max(1, $totalBook); foreach ($statusLabel as $k => $l): $n = 0; foreach ($statusRows as $r) if ($r['status'] === $k) $n = (int)$r['n']; ?>
      <li><span class="dot" style="background:<?= $statusColor[$k] ?>"></span><span><?= $l ?></span><b><?= $n ?></b>
        <div class="bar"><i style="width:<?= round($n / $tot * 100) ?>%;background:<?= $statusColor[$k] ?>"></i></div></li>
      <?php endforeach; ?>
    </ul>
    <hr>
    <div class="mini2">
      <div><b><?= $pkgCount ?></b><small>Paket publish</small></div>
      <div><b><?= $artCount ?></b><small>Artikel publish</small></div>
      <div><b><?= (int)val("SELECT COUNT(*) FROM testimonials WHERE status = 1") ?></b><small>Testimoni</small></div>
    </div>
  </div>
</div>

<div class="grid-2 mt">
  <div class="panel">
    <div class="panel-head"><h2>Booking Terbaru</h2><a class="btn btn-sm" href="booking.php">Kelola</a></div>
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Kode</th><th>Nama</th><th>Paket</th><th>Tanggal</th><th>Status</th></tr></thead>
      <tbody><?php foreach ($recent as $b): ?>
        <tr><td><b><?= e($b['code']) ?></b></td><td><?= e($b['name']) ?></td><td class="ell"><?= e($b['title'] ?: '-') ?></td><td><?= e(tanggal($b['travel_date'])) ?></td>
            <td><span class="pill s-<?= e($b['status']) ?>"><?= e($statusLabel[$b['status']] ?? $b['status']) ?></span></td></tr>
      <?php endforeach; if (!$recent): ?><tr><td colspan="5" class="muted">Belum ada booking.</td></tr><?php endif; ?></tbody>
    </table></div>
  </div>
  <div class="panel">
    <div class="panel-head"><h2>Paket Paling Banyak Dibooking</h2></div>
    <ol class="rank"><?php foreach ($top as $t): ?><li><span class="ell"><?= e($t['title']) ?></span><b><?= (int)$t['n'] ?></b></li><?php endforeach; if (!$top): ?><li class="muted">Belum ada data.</li><?php endif; ?></ol>
    <hr>
    <div class="panel-head"><h2>Pesan Terbaru</h2><a class="btn btn-sm" href="pesan.php">Semua</a></div>
    <ul class="feed"><?php foreach ($msgs as $m): ?>
      <li class="<?= $m['is_read'] ? '' : 'unread' ?>"><b><?= e($m['name']) ?></b><span><?= e(excerpt($m['body'], 70)) ?></span><small><?= e(tanggal($m['created_at'], true)) ?></small></li>
    <?php endforeach; if (!$msgs): ?><li class="muted">Belum ada pesan.</li><?php endif; ?></ul>
  </div>
</div>
<?php admin_footer(); ?>
