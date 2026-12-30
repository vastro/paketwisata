<?php
/* FAQ Beranda: daftar pertanyaan yang tampil di beranda (accordion + schema FAQPage). */
require_once __DIR__ . '/includes/ui.php';
$u = require_login();
$err = '';
if (is_post() && isset($_POST['save'])) {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    try {
        $q = trim($_POST['question'] ?? '');
        $a = trim($_POST['answer'] ?? '');
        if ($q === '') throw new Exception('Pertanyaan wajib diisi.');
        if ($a === '') throw new Exception('Jawaban wajib diisi.');
        $data = [mb_substr($q, 0, 190), $a, (int)($_POST['sort'] ?? 10), isset($_POST['status']) ? 1 : 0];
        if ($id) { $data[] = $id; q("UPDATE faqs SET question=?, answer=?, sort=?, status=? WHERE id=?", $data); flash('FAQ diperbarui.'); }
        else { q("INSERT INTO faqs (question, answer, sort, status) VALUES (?,?,?,?)", $data); flash('FAQ ditambahkan.'); }
        redirect(u(ADMIN_PATH . '/faq.php'));
    } catch (Throwable $t) { $err = $t->getMessage(); }
}
if (is_post() && isset($_POST['delete'])) {
    csrf_check(); q("DELETE FROM faqs WHERE id = ?", [(int)$_POST['id']]); flash('FAQ dihapus.', 'danger'); redirect(u(ADMIN_PATH . '/faq.php'));
}
$action = $_GET['action'] ?? '';
$item = null;
if ($action === 'edit' || $action === 'new') {
    $item = $action === 'edit' ? row("SELECT * FROM faqs WHERE id = ?", [(int)($_GET['id'] ?? 0)]) : null;
    if (!$item) $item = ['id' => '', 'question' => '', 'answer' => '', 'sort' => (int)val('SELECT COALESCE(MAX(sort), 0) FROM faqs') + 10, 'status' => 1];
    if (is_post()) foreach ($_POST as $k => $v) if (is_string($v) && array_key_exists($k, $item)) $item[$k] = $v;
}
$list = rows("SELECT * FROM faqs ORDER BY sort, id");
admin_header('FAQ Beranda', 'faq');
?>
<?php if ($item): ?>
<div class="panel"><div class="panel-head"><h2><?= $item['id'] ? 'Edit FAQ' : 'Tambah FAQ' ?></h2><a class="btn btn-sm" href="faq.php">&larr; Kembali</a></div>
  <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
  <form method="post" class="form"><?= csrf_field() ?><input type="hidden" name="save" value="1"><input type="hidden" name="id" value="<?= e($item['id']) ?>">
    <?= field('Pertanyaan', 'question', $item['question'], 'text', 'required maxlength="190"', 'Contoh: Apa saja isi Paket Wisata Jogja 1 hari?') ?>
    <?= field('Jawaban', 'answer', $item['answer'], 'textarea', 'required rows="5"', 'Jawaban tampil di beranda. Biarkan kosong baris untuk paragraf baru.') ?>
    <div class="form-grid">
      <?= field('Urutan', 'sort', (string)(int)$item['sort'], 'number', 'min="0"') ?>
      <label class="check" style="margin-top:26px"><input type="checkbox" name="status" <?= $item['status'] ? 'checked' : '' ?>> Tampilkan di beranda</label>
    </div>
    <div class="actions"><a class="btn" href="faq.php">Batal</a><button class="btn btn-primary">Simpan</button></div>
  </form>
</div>
<?php else: ?>
<div class="panel"><div class="panel-head"><h2>FAQ Beranda (<?= count($list) ?>)</h2><a class="btn btn-primary btn-sm" href="?action=new">+ Tambah FAQ</a></div>
  <p class="small muted">FAQ tampil di beranda dengan bentuk akordeon dan otomatis terindeks Google (schema FAQPage) untuk memperbesar peluang rich snippet.</p>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Pertanyaan</th><th>Urutan</th><th>Status</th><th></th></tr></thead>
    <tbody><?php foreach ($list as $f): ?>
      <tr><td><b><?= e($f['question']) ?></b><br><small class="muted"><?= e(excerpt($f['answer'], 90)) ?></small></td>
        <td><?= (int)$f['sort'] ?></td><td><span class="pill <?= $f['status'] ? 's-selesai' : 's-batal' ?>"><?= $f['status'] ? 'Aktif' : 'Nonaktif' ?></span></td>
        <td class="ta-r"><a class="btn btn-sm" href="?action=edit&id=<?= (int)$f['id'] ?>">Edit</a>
          <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$f['id'] ?>"><button class="btn btn-sm btn-danger" name="delete" value="1">Hapus</button></form></td></tr>
    <?php endforeach; if (!$list): ?><tr><td colspan="4" class="muted">Belum ada FAQ. Klik "+ Tambah FAQ" untuk membuat pertanyaan pertama.</td></tr><?php endif; ?></tbody>
  </table></div>
</div>
<?php endif; ?>
<?php admin_footer(); ?>
