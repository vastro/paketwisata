<?php
require_once __DIR__ . '/includes/ui.php';
$u = require_login();
$err = '';
if (is_post() && isset($_POST['save'])) {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '') ?: slugify($title);
    try {
        if (mb_strlen($title) < 5) throw new Exception('Judul minimal 5 karakter.');
        if (row("SELECT id FROM articles WHERE slug = ? AND id <> ?", [$slug, $id])) throw new Exception('Slug sudah dipakai artikel lain.');
        $img = handle_upload('image_upload') ?? ($_POST['image'] ?? '');
        $data = [$title, $slug, mb_substr(trim($_POST['excerpt'] ?? ''), 0, 320), clean_html($_POST['body'] ?? ''), $img, trim($_POST['author'] ?? '') ?: 'Admin', $_POST['status'] ?? 'publish'];
        if ($id) { $data[] = $id; q("UPDATE articles SET title=?, slug=?, excerpt=?, body=?, image=?, author=?, status=? WHERE id=?", $data); flash('Artikel diperbarui.'); }
        else { q("INSERT INTO articles (title, slug, excerpt, body, image, author, status, created_at) VALUES (?,?,?,?,?,?,?,?)", [...$data, date('Y-m-d H:i:s')]); $id = (int)db()->lastInsertId(); flash('Artikel dipublikasikan.'); }
        redirect(u(ADMIN_PATH . '/artikel.php'));
    } catch (Throwable $t) { $err = $t->getMessage(); }
}
if (is_post() && isset($_POST['delete'])) {
    csrf_check(); q("DELETE FROM articles WHERE id = ?", [(int)$_POST['id']]); flash('Artikel dihapus.', 'danger'); redirect(u(ADMIN_PATH . '/artikel.php'));
}
$action = $_GET['action'] ?? '';
$item = null;
if ($action === 'edit' || $action === 'new') {
    $item = $action === 'edit' ? row("SELECT * FROM articles WHERE id = ?", [(int)($_GET['id'] ?? 0)]) : null;
    if (!$item) $item = ['id' => '', 'title' => '', 'slug' => '', 'excerpt' => '', 'body' => '', 'image' => '', 'author' => 'Tim ' . setting('site_name'), 'status' => 'publish'];
    if (is_post()) foreach ($_POST as $k => $v) if (is_string($v) && array_key_exists($k, $item)) $item[$k] = $v;
}
$list = rows("SELECT * FROM articles ORDER BY created_at DESC, id DESC");
admin_header('Artikel', 'artikel');
?>
<?php if ($item): ?>
<div class="panel"><div class="panel-head"><h2><?= $item['id'] ? 'Edit Artikel' : 'Tulis Artikel' ?></h2><a class="btn btn-sm" href="artikel.php">&larr; Kembali</a></div>
  <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="form">
<?= csrf_field() ?><input type="hidden" name="save" value="1"><input type="hidden" name="id" value="<?= e($item['id']) ?>">
    <div class="form-grid">
      <?= field('Judul', 'title', $item['title'], 'text', 'required maxlength="160"') ?>
      <?= field('Slug', 'slug', $item['slug'], 'text', 'required', 'URL: artikel/slug.html') ?>
      <?= field('Penulis', 'author', $item['author'], 'text') ?>
      <?= field('Status', 'status', opts([['id' => 'publish', 'name' => 'Publish'], ['id' => 'draft', 'name' => 'Draft']], $item['status']), 'select') ?>
      <div class="field"><span>Gambar Sampul</span><?= image_picker('image', $item['image']) ?></div>
    </div>
    <?= field('Ringkasan (excerpt)', 'excerpt', $item['excerpt'], 'textarea', 'maxlength="320" rows="2"') ?>
    <label class="field"><span>Isi Artikel <i>*</i></span><textarea name="body" class="rich" rows="16" required><?= e(to_html($item['body'])) ?></textarea><small class="hint">Gunakan tombol editor untuk sub-judul, tebal, daftar, dan tautan. CTRL+B / CTRL+I juga berlaku.</small></label>
    <div class="actions"><a class="btn" href="artikel.php">Batal</a><button class="btn btn-primary">Simpan</button></div>
  </form>
<script>
// Isi slug otomatis dari judul selama slug belum diubah manual
(function(){var t=document.querySelector('[name=title]'),s=document.querySelector('[name=slug]');if(!t||!s||s.value)return;
function slug(v){return v.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'')}
t.addEventListener('input',function(){s.value=slug(t.value)});})();
</script>
</div>
<?php else: ?>
<div class="panel"><div class="panel-head"><h2>Artikel (<?= count($list) ?>)</h2><a class="btn btn-primary btn-sm" href="?action=new">+ Tulis Artikel</a></div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Judul</th><th>Penulis</th><th>Tanggal</th><th>Dilihat</th><th>Status</th><th></th></tr></thead>
    <tbody><?php foreach ($list as $a): ?>
      <tr><td><img class="thumb" src="<?= img_url($a['image']) ?>" alt="" loading="lazy" width="60" height="40"> <b><?= e($a['title']) ?></b><br><small class="muted">artikel/<?= e($a['slug']) ?>.html</small></td>
        <td><?= e($a['author']) ?></td><td><?= e(tanggal($a['created_at'])) ?></td><td><?= (int)$a['views'] ?></td>
        <td><span class="pill <?= $a['status'] === 'publish' ? 's-selesai' : 's-batal' ?>"><?= e($a['status']) ?></span></td>
        <td class="ta-r"><a class="btn btn-sm" href="<?= e(art_url($a)) ?>" target="_blank" rel="noopener">Lihat</a> <a class="btn btn-sm" href="?action=edit&id=<?= (int)$a['id'] ?>">Edit</a>
          <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$a['id'] ?>"><button class="btn btn-sm btn-danger" name="delete" value="1">Hapus</button></form></td></tr>
    <?php endforeach; if (!$list): ?><tr><td colspan="6" class="muted">Belum ada artikel.</td></tr><?php endif; ?></tbody>
  </table></div>
</div>
<?php endif; ?>
<?php admin_footer(); ?>
