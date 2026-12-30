<?php
require_once __DIR__ . '/includes/ui.php';
require_once __DIR__ . '/../includes/card.php';
$u = require_login();
$cats = categories();
$err = '';

/* ---------- Simpan ---------- */
if (is_post() && isset($_POST['save'])) {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $slug = trim($_POST['slug'] ?? '') ?: slugify($title);
    try {
        if (mb_strlen($title) < 5) throw new Exception('Judul paket minimal 5 karakter.');
        $dup = row("SELECT id FROM packages WHERE slug = ? AND id <> ?", [$slug, $id]);
        if ($dup) throw new Exception('Slug "' . $slug . '" sudah dipakai paket lain.');
        $img = handle_upload('image_upload') ?? ($_POST['image'] ?? '');
        $data = [
            (int)($_POST['category_id'] ?? 0), $title, $slug, trim($_POST['duration'] ?? ''), $_POST['price_type'] ?? 'per_orang',
            (float)preg_replace('/[^\d.]/', '', $_POST['price'] ?? '0'), isset($_POST['is_from']) ? 1 : 0,
            $_POST['price_tiers'] ?? '', trim($_POST['highlights'] ?? ''), mb_substr(trim($_POST['excerpt'] ?? ''), 0, 320),
            $_POST['itinerary'] ?? '', $_POST['includes'] ?? '', $_POST['excludes'] ?? '', $_POST['notes'] ?? '',
            $img, isset($_POST['featured']) ? 1 : 0, (int)($_POST['sort'] ?? 10), $_POST['status'] ?? 'publish',
            mb_substr(trim($_POST['meta_title'] ?? ''), 0, 190), mb_substr(trim($_POST['meta_desc'] ?? ''), 0, 320), clean_html($_POST['article'] ?? ''),
        ];
        if ($id) {
            $data[] = $id;
            q("UPDATE packages SET category_id=?, title=?, slug=?, duration=?, price_type=?, price=?, is_from=?, price_tiers=?, highlights=?, excerpt=?, itinerary=?, includes=?, excludes=?, notes=?, image=?, featured=?, sort=?, status=?, meta_title=?, meta_desc=?, article=? WHERE id=?", $data);
            flash('Paket berhasil diperbarui.');
        } else {
            q("INSERT INTO packages (category_id, title, slug, duration, price_type, price, is_from, price_tiers, highlights, excerpt, itinerary, includes, excludes, notes, image, featured, sort, status, meta_title, meta_desc, article) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)", $data);
            flash('Paket baru berhasil ditambahkan.');
        }
        redirect(u(ADMIN_PATH . '/paket.php'));
    } catch (Throwable $t) { $err = $t->getMessage(); }
}

/* ---------- Hapus ---------- */
if (is_post() && isset($_POST['delete'])) {
    csrf_check();
    q("UPDATE bookings SET package_id = NULL WHERE package_id = ?", [(int)$_POST['id']]);
    q("DELETE FROM packages WHERE id = ?", [(int)$_POST['id']]);
    flash('Paket dihapus.', 'danger');
    redirect(u(ADMIN_PATH . '/paket.php'));
}

/* ---------- Tampilkan ---------- */
$action = $_GET['action'] ?? '';
$item = null;
if ($action === 'edit' || $action === 'new') {
    $item = $action === 'edit' ? row("SELECT * FROM packages WHERE id = ?", [(int)($_GET['id'] ?? 0)]) : null;
    if (!$item) $item = array_fill_keys(['id','category_id','title','slug','duration','price_type','price','is_from','price_tiers','highlights','excerpt','itinerary','includes','excludes','notes','image','featured','sort','status','meta_title','meta_desc','article'], '') + ['category_id' => 0, 'price' => 0, 'is_from' => 1, 'sort' => 10, 'price_type' => 'per_orang', 'status' => 'publish'];
    if (is_post()) foreach ($_POST as $k => $v) if (is_string($v) && array_key_exists($k, $item)) $item[$k] = $v;
}
$search = trim($_GET['q'] ?? ''); $fc = (int)($_GET['cat'] ?? 0);
$where = ["1=1"]; $params = [];
if ($search !== '') { $where[] = "(p.title LIKE ? OR p.slug LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($fc) { $where[] = "p.category_id = ?"; $params[] = $fc; }
$list = rows("SELECT p.*, c.name AS cat_name FROM packages p JOIN categories c ON c.id = p.category_id WHERE " . implode(' AND ', $where) . " ORDER BY p.sort, p.id DESC", $params);
admin_header('Paket Wisata', 'paket');
?>
<?php if ($item): $isEdit = (int)$item['id'] > 0; ?>
<div class="panel">
  <div class="panel-head"><h2><?= $isEdit ? 'Edit Paket' : 'Tambah Paket' ?></h2><a class="btn btn-sm" href="paket.php">&larr; Kembali</a></div>
  <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="form">

    <?= csrf_field() ?>
    <input type="hidden" name="save" value="1"><input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
    <div class="form-grid">
      <?= field('Judul Paket', 'title', $item['title'], 'text', 'required maxlength="150"') ?>
      <?= field('Slug (URL)', 'slug', preg_replace('/\.html$/', '', $item['slug']), 'text', 'required', 'Contoh: paket-wisata-1-hari-borobudur. URL menjadi paket/slug.html') ?>
      <?= field('Kategori', 'category_id', opts($cats, $item['category_id']), 'select', 'required') ?>
      <?= field('Durasi', 'duration', $item['duration'], 'text', 'required', 'Contoh: 12 Jam, 2 Hari 1 Malam') ?>
      <?= field('Harga (angka)', 'price', (float)$item['price'] ? (string)(int)$item['price'] : '', 'number', 'required min="0" step="1000"', 'Harga "mulai" atau harga utama, tanpa titik') ?>
      <?= field('Satuan Harga', 'price_type', opts([['id' => 'per_orang', 'name' => 'Per Orang'], ['id' => 'per_mobil', 'name' => 'Per Mobil'], ['id' => 'per_pasangan', 'name' => 'Per Pasangan'], ['id' => 'per_malam', 'name' => 'Per Malam'], ['id' => 'per_hari', 'name' => 'Per Hari']], $item['price_type']), 'select') ?>
    </div>
    <div class="form-grid">
      <label class="check"><input type="checkbox" name="is_from" <?= $item['is_from'] ? 'checked' : '' ?>> Tampilkan kata "Mulai dari"</label>
      <label class="check"><input type="checkbox" name="featured" <?= $item['featured'] ? 'checked' : '' ?>> Tampilkan di Beranda (paket unggulan)</label>
      <?= field('Urutan', 'sort', (string)(int)$item['sort'], 'number', 'min="0"') ?>
      <?= field('Status', 'status', opts([['id' => 'publish', 'name' => 'Publish'], ['id' => 'draft', 'name' => 'Draft']], $item['status']), 'select') ?>
    </div>
    <div class="form-grid">
      <div class="field"><span>Gambar Paket</span><?= image_picker('image', $item['image']) ?></div>
      <?= field('Destinasi utama (highlights)', 'highlights', $item['highlights'], 'text', 'maxlength="255"', 'Dipisah koma, tampil di kartu & meta') ?>
    </div>
    <?= field('Deskripsi singkat', 'excerpt', $item['excerpt'], 'textarea', 'maxlength="320" rows="2"', 'Maks. 320 karakter, tampil di kartu dan Google') ?>
    <?= field('Rute / Itinerary', 'itinerary', $item['itinerary'], 'textarea', 'rows="8"', 'Satu baris satu kegiatan. Baris diakhiri titik dua (mis. "Hari 1:") menjadi judul kelompok.') ?>
    <?= field('Daftar Harga (tiers)', 'price_tiers', $item['price_tiers'], 'textarea', 'rows="4"', 'Format: "Keterangan: Rp harga". Satu baris satu baris tabel.') ?>
    <div class="form-grid">
      <?= field('Termasuk (includes)', 'includes', $item['includes'], 'textarea', 'rows="6"', 'Satu baris satu item') ?>
      <?= field('Tidak termasuk (excludes)', 'excludes', $item['excludes'], 'textarea', 'rows="6"', 'Satu baris satu item') ?>
    </div>
    <?= field('Catatan', 'notes', $item['notes'], 'textarea', 'rows="4"', 'Satu baris satu item') ?>
    <div class="panel-head" style="margin-top:10px"><h3>Artikel Panjang (SEO)</h3></div>
    <label class="field"><span>Deskripsi lengkap paket</span>
      <textarea name="article" class="rich" rows="10"><?= e(to_html($item['article'] ?? '')) ?></textarea>
      <small class="hint">Tampil di bawah deskripsi paket dengan tombol "Selengkapnya". Gunakan toolbar editor untuk sub-judul, tebal, daftar, dan tautan.</small></label>
    <div class="panel-head" style="margin-top:10px"><h3>Pengaturan SEO</h3></div>
    <div class="form-grid">
      <?= field('Judul SEO (meta title)', 'meta_title', $item['meta_title'], 'text', 'maxlength="190"', 'Kosongkan untuk memakai judul otomatis. Disarankan 50–60 karakter.') ?>
      <?= field('Deskripsi SEO (meta description)', 'meta_desc', $item['meta_desc'], 'text', 'maxlength="320"', 'Kosongkan untuk memakai deskripsi singkat. Disarankan 150–160 karakter.') ?>
    </div>
    <div class="actions"><a class="btn" href="paket.php">Batal</a><button class="btn btn-primary" type="submit"><?= $isEdit ? 'Simpan Perubahan' : 'Tambah Paket' ?></button></div>
  </form>
<script>
// Isi slug otomatis dari judul selama slug belum diubah manual
(function(){var t=document.querySelector('[name=title]'),s=document.querySelector('[name=slug]');if(!t||!s||s.value)return;
function slug(v){return v.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'')}
t.addEventListener('input',function(){s.value=slug(t.value)});})();
</script>
  <hr><h3 class="muted">Pratinjau kartu</h3>
  <div style="max-width:360px"><?= pkg_card($item + ['cat_name' => '', 'cat_slug' => 'x']) ?></div>
</div>
<?php else: ?>
<div class="panel">
  <div class="panel-head"><h2>Paket Wisata (<?= count($list) ?>)</h2><a class="btn btn-primary btn-sm" href="?action=new">+ Tambah Paket</a></div>
  <form class="filters" method="get">
    <input name="q" placeholder="Cari judul / slug…" value="<?= e($search) ?>">
    <select name="cat"><option value="">Semua kategori</option><?= opts($cats, $fc) ?></select>
    <button class="btn btn-sm">Filter</button>
    <?php if ($search || $fc): ?><a class="btn btn-sm" href="paket.php">Reset</a><?php endif; ?>
  </form>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Gambar</th><th>Judul</th><th>Kategori</th><th>harga</th><th>Status</th><th>Booking</th><th></th></tr></thead>
    <tbody><?php foreach ($list as $p): $nb = (int)val("SELECT COUNT(*) FROM bookings WHERE package_id = ?", [$p['id']]); ?>
      <tr>
        <td><img class="thumb" src="<?= img_url($p['image']) ?>" alt="" loading="lazy" width="60" height="40"></td>
        <td><b><?= e($p['title']) ?></b><br><small class="muted"><?= e($p['duration']) ?> · <a href="<?= e(pkg_url($p)) ?>" target="_blank" rel="noopener"><?= e($p['slug']) ?>.html</a> <?php if ($p['featured']): ?><span class="pill s-selesai">Unggulan</span><?php endif; ?></small></td>
        <td><?= e($p['cat_name']) ?></td>
        <td><?= rupiah($p['price']) ?><small class="muted"> <?= e(price_unit($p['price_type'])) ?></small></td>
        <td><span class="pill <?= $p['status'] === 'publish' ? 's-selesai' : 's-batal' ?>"><?= e($p['status']) ?></span></td>
        <td><?= $nb ?></td>
        <td class="ta-r"><a class="btn btn-sm" href="?action=edit&id=<?= (int)$p['id'] ?>">Edit</a>
          <form method="post" class="inline" onsubmit="return confirm('Hapus paket ini? Booking terkait tetap tersimpan.')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn btn-sm btn-danger" name="delete" value="1">Hapus</button></form></td>
      </tr>
    <?php endforeach; if (!$list): ?><tr><td colspan="7" class="muted center">Tidak ada paket.</td></tr><?php endif; ?></tbody>
  </table></div>
</div>
<?php endif; ?>
<?php admin_footer(); ?>
