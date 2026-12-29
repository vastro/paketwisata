<?php
require_once __DIR__ . '/includes/ui.php';
$u = require_login();
$err = '';
if (is_post() && isset($_POST['save'])) {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    try {
        if (trim($_POST['name'] ?? '') === '' || trim($_POST['text'] ?? '') === '') throw new Exception('Nama dan isi testimoni wajib diisi.');
        $data = [trim($_POST['name']), trim($_POST['city'] ?? ''), $_POST['text'], max(1, min(5, (int)($_POST['rating'] ?? 5))), (int)($_POST['sort'] ?? 10), isset($_POST['status']) ? 1 : 0];
        if ($id) { $data[] = $id; q("UPDATE testimonials SET name=?, city=?, text=?, rating=?, sort=?, status=? WHERE id=?", $data); flash('Testimoni diperbarui.'); }
        else { q("INSERT INTO testimonials (name, city, text, rating, sort, status) VALUES (?,?,?,?,?,?)", $data); flash('Testimoni ditambahkan.'); }
        redirect(u(ADMIN_PATH . '/testimoni.php'));
    } catch (Throwable $t) { $err = $t->getMessage(); }
}
if (is_post() && isset($_POST['delete'])) {
    csrf_check(); q("DELETE FROM testimonials WHERE id = ?", [(int)$_POST['id']]); flash('Testimoni dihapus.', 'danger'); redirect(u(ADMIN_PATH . '/testimoni.php'));
}
$action = $_GET['action'] ?? '';
$item = null;
if ($action === 'edit' || $action === 'new') {
    $item = $action === 'edit' ? row("SELECT * FROM testimonials WHERE id = ?", [(int)($_GET['id'] ?? 0)]) : null;
    if (!$item) $item = ['id' => '', 'name' => '', 'city' => '', 'text' => '', 'rating' => 5, 'sort' => 10, 'status' => 1];
    if (is_post()) foreach ($_POST as $k => $v) if (is_string($v) && array_key_exists($k, $item)) $item[$k] = $v;
}
$list = rows("SELECT * FROM testimonials ORDER BY sort, id");
admin_header('Testimoni', 'testimoni');
?>
<?php if ($item): ?>
<div class="panel"><div class="panel-head"><h2><?= $item['id'] ? 'Edit Testimoni' : 'Tambah Testimoni' ?></h2><a class="btn btn-sm" href="testimoni.php">&larr; Kembali</a></div>
  <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
  <form method="post" class="form"><?= csrf_field() ?><input type="hidden" name="save" value="1"><input type="hidden" name="id" value="<?= e($item['id']) ?>">
    <div class="form-grid">
      <?= field('Nama', 'name', $item['name'], 'text', 'required') ?>
      <?= field('Kota', 'city', $item['city'], 'text') ?>
      <?= field('Rating', 'rating', opts([[ 'id' => 5, 'name' => '5 bintang'], ['id' => 4, 'name' => '4 bintang'], ['id' => 3, 'name' => '3 bintang'], ['id' => 2, 'name' => '2 bintang'], ['id' => 1, 'name' => '1 bintang']], $item['rating']), 'select') ?>
      <?= field('Urutan', 'sort', (string)(int)$item['sort'], 'number', 'min="0"') ?>
    </div>
    <?= field('Isi Testimoni', 'text', $item['text'], 'textarea', 'required') ?>
    <label class="check"><input type="checkbox" name="status" <?= $item['status'] ? 'checked' : '' ?>> Tampilkan di website</label>
    <div class="actions"><a class="btn" href="testimoni.php">Batal</a><button class="btn btn-primary">Simpan</button></div>
  </form>
</div>
<?php else: ?>
<div class="panel"><div class="panel-head"><h2>Testimoni (<?= count($list) ?>)</h2><a class="btn btn-primary btn-sm" href="?action=new">+ Tambah Testimoni</a></div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Nama</th><th>Testimoni</th><th>Rating</th><th>Status</th><th></th></tr></thead>
    <tbody><?php foreach ($list as $t): ?>
      <tr><td><b><?= e($t['name']) ?></b><br><small class="muted"><?= e($t['city']) ?></small></td>
        <td class="ell" style="max-width:460px"><?= e(excerpt($t['text'], 120)) ?></td>
        <td><?= str_repeat('★', (int)$t['rating']) ?></td>
        <td><span class="pill <?= $t['status'] ? 's-selesai' : 's-batal' ?>"><?= $t['status'] ? 'Tampil' : 'Sembunyi' ?></span></td>
        <td class="ta-r"><a class="btn btn-sm" href="?action=edit&id=<?= (int)$t['id'] ?>">Edit</a>
          <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$t['id'] ?>"><button class="btn btn-sm btn-danger" name="delete" value="1">Hapus</button></form></td></tr>
    <?php endforeach; if (!$list): ?><tr><td colspan="5" class="muted">Belum ada testimoni.</td></tr><?php endif; ?></tbody>
  </table></div>
</div>
<?php endif; ?>
<?php admin_footer(); ?>
