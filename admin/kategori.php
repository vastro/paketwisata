<?php
require_once __DIR__ . '/includes/ui.php';
$u = require_login();
$err = '';
$icons = ['sun', 'moon', 'route', 'compass', 'heart', 'car', 'map', 'home', 'clock'];

if (is_post() && isset($_POST['save'])) {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $slug = preg_replace('/\.html$/', '', trim($_POST['slug'] ?? '')) ?: slugify($name);
    try {
        if ($slug === '' || !preg_match('/^[a-z0-9-]+$/', $slug)) throw new Exception('Slug hanya boleh huruf kecil, angka, dan tanda hubung.');
        if (in_array($slug, ['admin', 'install', 'index', 'blog', 'kontak', 'paket', 'artikel', 'kategori', 'booking', 'assets', 'data', 'includes', 'config'], true)) throw new Exception('Slug "' . $slug . '" tidak boleh dipakai karena bentrok dengan file sistem.');
        $dup = row("SELECT id FROM categories WHERE slug = ? AND id <> ?", [$slug, $id]);
        if ($dup) throw new Exception('Slug "' . $slug . '" sudah dipakai kategori lain.');
        $img = handle_upload('image_upload') ?? ($_POST['image'] ?? '');
        $data = [$name, $slug, mb_substr(trim($_POST['tagline'] ?? ''), 0, 190), $_POST['description'] ?? '', in_array($_POST['icon'] ?? '', $icons) ? $_POST['icon'] : 'sun',
                 $img, (int)($_POST['sort'] ?? 10), trim($_POST['seo_title'] ?? ''), mb_substr(trim($_POST['seo_desc'] ?? ''), 0, 320), clean_html($_POST['article'] ?? '')];
        if ($id) { $data[] = $id; q("UPDATE categories SET name=?, slug=?, tagline=?, description=?, icon=?, image=?, sort=?, seo_title=?, seo_desc=?, article=? WHERE id=?", $data); flash('Kategori diperbarui.'); }
        else { q("INSERT INTO categories (name, slug, tagline, description, icon, image, sort, seo_title, seo_desc, article) VALUES (?,?,?,?,?,?,?,?,?,?)", $data); flash('Kategori ditambahkan. URL: ' . $slug . '.html'); }
        redirect(u(ADMIN_PATH . '/kategori.php'));
    } catch (Throwable $t) { $err = $t->getMessage(); }
}
if (is_post() && isset($_POST['delete'])) {
    csrf_check();
    $id = (int)$_POST['id'];
    if (val("SELECT COUNT(*) FROM packages WHERE category_id = ?", [$id])) flash('Kategori tidak bisa dihapus karena masih berisi paket. Pindahkan / hapus paketnya dulu.', 'danger');
    else { q("DELETE FROM categories WHERE id = ?", [$id]); flash('Kategori dihapus.', 'danger'); }
    redirect(u(ADMIN_PATH . '/kategori.php'));
}
$action = $_GET['action'] ?? '';
$item = null;
if ($action === 'edit' || $action === 'new') {
    $item = $action === 'edit' ? row("SELECT * FROM categories WHERE id = ?", [(int)($_GET['id'] ?? 0)]) : null;
    if (!$item) $item = ['id' => '', 'name' => '', 'slug' => '', 'tagline' => '', 'description' => '', 'icon' => 'sun', 'image' => '', 'sort' => 10, 'seo_title' => '', 'seo_desc' => '', 'article' => ''];
    if (is_post()) foreach ($_POST as $k => $v) if (is_string($v) && array_key_exists($k, $item)) $item[$k] = $v;
}
$list = rows("SELECT c.*, (SELECT COUNT(*) FROM packages p WHERE p.category_id = c.id) AS n FROM categories c ORDER BY c.sort, c.id");
admin_header('Kategori Paket', 'kategori');
?>
<?php if ($item): ?>
<div class="panel"><div class="panel-head"><h2><?= $item['id'] ? 'Edit Kategori' : 'Tambah Kategori' ?></h2><a class="btn btn-sm" href="kategori.php">&larr; Kembali</a></div>
  <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="form">
<?= csrf_field() ?><input type="hidden" name="save" value="1"><input type="hidden" name="id" value="<?= e($item['id']) ?>">
    <div class="form-grid">
      <?= field('Nama Kategori', 'name', $item['name'], 'text', 'required maxlength="120"', 'Contoh: Paket Wisata Jogja 1 Hari') ?>
      <?= field('Slug (URL .html)', 'slug', $item['slug'], 'text', 'required pattern="[a-z0-9\\-]+"', 'Contoh: paket-wisata-1-hari &rarr; halaman paket-wisata-1-hari.html') ?>
      <?= field('Tagline', 'tagline', $item['tagline'], 'text', 'maxlength="190"') ?>
      <?= field('Ikon', 'icon', opts(array_map(fn($i) => ['id' => $i, 'name' => $i], $icons), $item['icon']), 'select') ?>
      <?= field('Urutan', 'sort', (string)(int)$item['sort'], 'number', 'min="0"') ?>
      <div class="field"><span>Gambar Hero</span><?= image_picker('image', $item['image']) ?></div>
    </div>
    <?= field('Deskripsi', 'description', $item['description'], 'textarea', 'rows="3"') ?>
    <label class="field"><span>Artikel Panjang (SEO)</span>
      <textarea name="article" class="rich" rows="12"><?= e(to_html($item['article'] ?? '')) ?></textarea>
      <small class="hint">Tampil di bawah daftar paket dengan tombol "Selengkapnya". Idealnya 1.500–2.000 kata dengan sub-judul.</small></label>
    <div class="form-grid">
      <?= field('Judul SEO', 'seo_title', $item['seo_title'], 'text', 'maxlength="190"') ?>
      <?= field('Deskripsi SEO (meta)', 'seo_desc', $item['seo_desc'], 'textarea', 'maxlength="320" rows="2"') ?>
    </div>
    <div class="actions"><a class="btn" href="kategori.php">Batal</a><button class="btn btn-primary">Simpan</button></div>
  </form>
<script>
// Isi slug otomatis dari judul selama slug belum diubah manual
(function(){var t=document.querySelector('[name=name]'),s=document.querySelector('[name=slug]');if(!t||!s||s.value)return;
function slug(v){return v.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'')}
t.addEventListener('input',function(){s.value=slug(t.value)});})();
</script>
</div>
<?php else: ?>
<div class="panel"><div class="panel-head"><h2>Kategori (<?= count($list) ?>)</h2><a class="btn btn-primary btn-sm" href="?action=new">+ Tambah Kategori</a></div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th></th><th>Nama</th><th>URL Halaman</th><th>Paket</th><th>Urutan</th><th></th></tr></thead>
    <tbody><?php foreach ($list as $c): ?>
      <tr><td><img class="thumb" src="<?= img_url($c['image']) ?>" alt="" loading="lazy" width="60" height="40"></td>
        <td><b><?= e($c['name']) ?></b><br><small class="muted"><?= e($c['tagline']) ?></small></td>
        <td><a href="<?= e(cat_url($c)) ?>" target="_blank" rel="noopener"><?= e($c['slug']) ?>.html</a></td>
        <td><?= (int)$c['n'] ?></td><td><?= (int)$c['sort'] ?></td>
        <td class="ta-r"><a class="btn btn-sm" href="?action=edit&id=<?= (int)$c['id'] ?>">Edit</a>
          <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="btn btn-sm btn-danger" name="delete" value="1">Hapus</button></form></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
  <p class="small muted">Kategori dengan slug <b>paket-wisata-1-hari</b>, <b>paket-wisata-2-hari</b>, <b>paket-wisata-3-hari</b>, <b>paket-wisata-4-hari</b>, dan <b>honeymoon-jogja</b> otomatis memiliki alamat berakhiran <code>.html</code>.</p>
</div>
<?php endif; ?>
<?php admin_footer(); ?>
