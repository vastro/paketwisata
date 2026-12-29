<?php
require_once __DIR__ . '/includes/ui.php';
$u = require_login();

if (is_post() && isset($_POST['delete'])) {
    csrf_check(); q("DELETE FROM messages WHERE id = ?", [(int)$_POST['id']]); flash('Pesan dihapus.', 'danger'); redirect(u(ADMIN_PATH . '/pesan.php'));
}
$open = (int)($_GET['open'] ?? 0);
if ($open) q("UPDATE messages SET is_read = 1 WHERE id = ?", [$open]);
$detail = $open ? row("SELECT * FROM messages WHERE id = ?", [$open]) : null;
$fq = trim($_GET['q'] ?? '');
$where = '1=1'; $params = [];
if ($fq !== '') { $where = '(name LIKE ? OR email LIKE ? OR subject LIKE ? OR body LIKE ?)'; array_push($params, "%$fq%", "%$fq%", "%$fq%", "%$fq%"); }
$list = rows("SELECT * FROM messages WHERE $where ORDER BY id DESC", $params);
admin_header('Pesan Masuk', 'pesan');
?>
<div class="split<?= $detail ? '' : ' full' ?>">
  <div class="panel">
    <div class="panel-head"><h2>Pesan (<?= count($list) ?>)</h2></div>
    <form class="filters" method="get"><input name="q" placeholder="Cari pengirim / subjek / isi…" value="<?= e($fq) ?>"><button class="btn btn-sm">Cari</button><?php if ($fq): ?><a class="btn btn-sm" href="pesan.php">Reset</a><?php endif; ?></form>
    <ul class="mail-list">
      <?php foreach ($list as $m): ?>
      <li><a class="mail <?= (int)$m['id'] === $open ? 'active' : '' ?> <?= $m['is_read'] ? '' : 'unread' ?>" href="?<?= http_build_query(array_filter(['q' => $fq, 'open' => $m['id']])) ?>">
        <span class="av"><?= e(mb_strtoupper(mb_substr($m['name'], 0, 1))) ?></span>
        <span class="mail-body"><b><?= e($m['name']) ?></b><span class="subj"><?= e($m['subject'] ?: '(tanpa subjek)') ?></span><span class="snip"><?= e(excerpt($m['body'], 70)) ?></span></span>
        <small><?= e(tanggal($m['created_at'], true)) ?></small></a></li>
      <?php endforeach; if (!$list): ?><li class="muted">Tidak ada pesan.</li><?php endif; ?>
    </ul>
  </div>
  <?php if ($detail): $m = $detail; $wa = preg_replace('/\D/', '', $m['phone']); if (str_starts_with($wa, '0')) $wa = '62' . substr($wa, 1); ?>
  <div class="panel">
    <div class="panel-head"><h2><?= e($m['subject'] ?: 'Pesan') ?></h2>
      <form method="post" class="inline" onsubmit="return confirm('Hapus pesan ini?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$m['id'] ?>"><button class="btn btn-sm btn-danger" name="delete" value="1">Hapus</button></form></div>
    <div class="mail-head"><b><?= e($m['name']) ?></b> &lt;<a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a>&gt;
      <?php if ($m['phone']): ?>&middot; <?= e($m['phone']) ?><?php endif; ?>
      <small><?= e(tanggal($m['created_at'], true)) ?></small></div>
    <div class="mail-text"><?= nl2br(e($m['body'])) ?></div>
    <div class="btn-row">
      <a class="btn btn-sm" href="mailto:<?= e($m['email']) ?>?subject=Re: <?= rawurlencode($m['subject']) ?>">Balas via Email</a>
      <?php if ($wa): ?><a class="btn btn-sm btn-wa" target="_blank" rel="noopener" href="https://wa.me/<?= e($wa) ?>?text=<?= rawurlencode('Halo ' . $m['name'] . ', kami dari ' . setting('site_name') . '. Menanggapi pesan Anda: "' . $m['subject'] . '".') ?>">Balas via WhatsApp</a><?php endif; ?>
    </div>
  </div>
  <?php else: ?><div class="panel empty"><p class="muted">Pilih pesan di sebelah kiri untuk membacanya. Pesan otomatis ditandai sudah dibaca saat dibuka.</p></div><?php endif; ?>
</div>
<?php admin_footer(); ?>
