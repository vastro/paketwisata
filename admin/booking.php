<?php
require_once __DIR__ . '/includes/ui.php';
$u = require_login();
$statusLabel = ['baru' => 'Baru', 'dikonfirmasi' => 'Dikonfirmasi', 'selesai' => 'Selesai', 'batal' => 'Batal'];

if (is_post() && isset($_POST['status'])) {
    csrf_check();
    $st = $_POST['status'] ?? '';
    if (isset($statusLabel[$st])) q("UPDATE bookings SET status = ? WHERE id = ?", [$st, (int)$_POST['id']]);
    flash('Status booking diperbarui.');
    $qs = $_SERVER['QUERY_STRING'] ?? '';
    redirect(u(ADMIN_PATH . '/booking.php' . ($qs !== '' ? '?' . $qs : '')));
}
if (is_post() && isset($_POST['delete'])) {
    csrf_check(); q("DELETE FROM bookings WHERE id = ?", [(int)$_POST['id']]); flash('Booking dihapus.', 'danger'); redirect(u(ADMIN_PATH . '/booking.php'));
}
if (isset($_GET['export'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="booking-sindu-wisata-' . date('Ymd-Hi') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Kode', 'Nama', 'WhatsApp', 'Paket', 'Tanggal Wisata', 'Jumlah Peserta', 'Status', 'Catatan', 'Dibuat']);
    foreach (rows("SELECT b.*, p.title FROM bookings b LEFT JOIN packages p ON p.id = b.package_id ORDER BY b.id DESC") as $b)
        fputcsv($out, [$b['code'], $b['name'], $b['whatsapp'], $b['title'], $b['travel_date'], $b['pax'], $statusLabel[$b['status']] ?? $b['status'], $b['note'], $b['created_at']]);
    exit;
}

$fs = $_GET['status'] ?? ''; $fq = trim($_GET['q'] ?? '');
$where = ['1=1']; $params = [];
if (isset($statusLabel[$fs])) { $where[] = 'b.status = ?'; $params[] = $fs; }
if ($fq !== '') { $where[] = '(b.name LIKE ? OR b.code LIKE ? OR b.whatsapp LIKE ? OR p.title LIKE ?)'; array_push($params, "%$fq%", "%$fq%", "%$fq%", "%$fq%"); }
$list = rows("SELECT b.*, p.title FROM bookings b LEFT JOIN packages p ON p.id = b.package_id WHERE " . implode(' AND ', $where) . " ORDER BY b.id DESC", $params);
$counts = ['' => (int)val("SELECT COUNT(*) FROM bookings")];
foreach ($statusLabel as $k => $l) $counts[$k] = (int)val("SELECT COUNT(*) FROM bookings WHERE status = ?", [$k]);
$cur = $_SERVER['QUERY_STRING'] ?? '';
admin_header('Booking', 'booking');
?>
<div class="kpis small">
  <?php foreach ($counts as $k => $n): ?>
  <a class="kpi <?= $fs === (string)$k ? 'active' : '' ?>" href="booking.php<?= $k ? "?status=$k" : '' ?>"><div><b><?= $n ?></b><small><?= $k ? e($statusLabel[$k]) : 'Semua Booking' ?></small></div></a>
  <?php endforeach; ?>
</div>
<div class="panel">
  <div class="panel-head"><h2>Daftar Booking</h2><a class="btn btn-sm" href="booking.php?export=1"><?= icon('download', 16) ?> Export CSV</a></div>
  <form class="filters" method="get">
    <?php if ($fs): ?><input type="hidden" name="status" value="<?= e($fs) ?>"><?php endif; ?>
    <input name="q" placeholder="Cari nama / kode / paket…" value="<?= e($fq) ?>"><button class="btn btn-sm">Cari</button>
    <?php if ($fq || $fs): ?><a class="btn btn-sm" href="booking.php">Reset</a><?php endif; ?>
  </form>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Kode</th><th>Pemesan</th><th>Paket</th><th>Tgl Wisata</th><th>Pax</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody><?php foreach ($list as $b): $wa = preg_replace('/\D/', '', $b['whatsapp'] ?: $b['phone']); if (str_starts_with($wa, '0')) $wa = '62' . substr($wa, 1); ?>
      <tr class="<?= $b['status'] === 'baru' ? 'row-new' : '' ?>">
        <td><b><?= e($b['code']) ?></b><br><small class="muted"><?= e(tanggal($b['created_at'], true)) ?></small></td>
        <td><b><?= e($b['name']) ?></b><br><small class="muted"><?= e($b['whatsapp'] ?: $b['phone']) ?></small></td>
        <td class="ell"><?= e($b['title'] ?: '-') ?><?php if ($b['note']): ?><br><small class="muted" title="<?= e($b['note']) ?>">"><?= e(excerpt($b['note'], 60)) ?></small><?php endif; ?></td>
        <td><?= e(tanggal($b['travel_date'])) ?></td>
        <td><?= (int)$b['pax'] ?></td>
        <td><span class="pill s-<?= e($b['status']) ?>"><?= e($statusLabel[$b['status']] ?? $b['status']) ?></span></td>
        <td class="ta-r nowrap">
          <a class="btn btn-sm btn-wa" target="_blank" rel="noopener" href="https://wa.me/<?= e($wa) ?>?text=<?= rawurlencode('Halo ' . $b['name'] . ', kami dari ' . setting('site_name') . '. Menanggapi booking ' . $b['code'] . ' (' . ($b['title'] ?: 'paket custom') . ', ' . tanggal($b['travel_date']) . '). Apakah bisa kami bantu?') ?>">WA</a>
          <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
            <select name="status" onchange="this.form.submit()"><?php foreach ($statusLabel as $k => $l): ?><option value="<?= e($k) ?>" <?= $b['status'] === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></form>
          <form method="post" class="inline" onsubmit="return confirm('Hapus booking <?= e($b['code']) ?>?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$b['id'] ?>"><button class="btn btn-sm btn-danger" name="delete" value="1">Hapus</button></form>
        </td></tr>
    <?php endforeach; if (!$list): ?><tr><td colspan="7" class="muted center">Tidak ada booking pada filter ini.</td></tr><?php endif; ?></tbody>
  </table></div>
</div>
<?php admin_footer(); ?>
