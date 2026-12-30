<?php
require_once __DIR__ . '/includes/ui.php';
$u = require_login();
$err = '';
if (is_post() && isset($_POST['save_size'])) {
    csrf_check();
    $hm = (int)($_POST['slider_h_mobile'] ?? 260);
    $hd = (int)($_POST['slider_h_desktop'] ?? 88);
    if ($hm < 160 || $hm > 560) $hm = 260;
    if ($hd < 40 || $hd > 100) $hd = 88;
    set_setting('slider_h_mobile', (string)$hm);
    set_setting('slider_h_desktop', (string)$hd);
    flash('Ukuran slider disimpan.');
    redirect(u(ADMIN_PATH . '/slider.php'));
}
if (is_post() && isset($_POST['save'])) {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    try {
        $title = trim($_POST['title'] ?? '');
        if ($title === '') throw new Exception('Judul slide wajib diisi.');
        $img = handle_upload('image_upload') ?? ($_POST['image'] ?? '');
        $data = [trim($_POST['eyebrow'] ?? ''), $title, mb_substr(trim($_POST['subtitle'] ?? ''), 0, 320), $img, trim($_POST['button_text'] ?? '') ?: 'Lihat Paket',
                 trim($_POST['button_link'] ?? ''), (int)($_POST['sort'] ?? 10), isset($_POST['status']) ? 1 : 0];
        if ($id) { $data[] = $id; q("UPDATE slides SET eyebrow=?, title=?, subtitle=?, image=?, button_text=?, button_link=?, sort=?, status=? WHERE id=?", $data); flash('Slide diperbarui.'); }
        else { q("INSERT INTO slides (eyebrow, title, subtitle, image, button_text, button_link, sort, status) VALUES (?,?,?,?,?,?,?,?)", $data); flash('Slide ditambahkan.'); }
        redirect(u(ADMIN_PATH . '/slider.php'));
    } catch (Throwable $t) { $err = $t->getMessage(); }
}
if (is_post() && isset($_POST['delete'])) {
    csrf_check(); q("DELETE FROM slides WHERE id = ?", [(int)$_POST['id']]); flash('Slide dihapus.', 'danger'); redirect(u(ADMIN_PATH . '/slider.php'));
}
$action = $_GET['action'] ?? '';
$item = null;
if ($action === 'edit' || $action === 'new') {
    $item = $action === 'edit' ? row("SELECT * FROM slides WHERE id = ?", [(int)($_GET['id'] ?? 0)]) : null;
    if (!$item) $item = ['id' => '', 'eyebrow' => '', 'title' => '', 'subtitle' => '', 'image' => '', 'button_text' => 'Lihat Paket', 'button_link' => '', 'sort' => 10, 'status' => 1];
    if (is_post()) foreach ($_POST as $k => $v) if (is_string($v) && array_key_exists($k, $item)) $item[$k] = $v;
}
$list = rows("SELECT * FROM slides ORDER BY sort, id");
admin_header('Slider Beranda', 'slider');
?>
<?php if ($item): ?>
<div class="panel"><div class="panel-head"><h2><?= $item['id'] ? 'Edit Slide' : 'Tambah Slide' ?></h2><a class="btn btn-sm" href="slider.php">&larr; Kembali</a></div>
  <?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="form"><?= csrf_field() ?><input type="hidden" name="save" value="1"><input type="hidden" name="id" value="<?= e($item['id']) ?>">
    <div class="form-grid">
      <?= field('Teks kecil (eyebrow)', 'eyebrow', $item['eyebrow'], 'text', 'maxlength="60"', 'Contoh: Selamat datang di Yogyakarta') ?>
      <?= field('Judul Slide', 'title', $item['title'], 'text', 'required maxlength="160"') ?>
    </div>
    <?= field('Subjudul', 'subtitle', $item['subtitle'], 'textarea', 'maxlength="320" rows="2"') ?>
    <div class="form-grid">
      <?= field('Teks Tombol', 'button_text', $item['button_text'], 'text', 'maxlength="40"') ?>
      <?= field('Tujuan Tombol', 'button_link', $item['button_link'], 'text', '', 'Slug kategori tanpa .html (mis. paket-wisata-1-hari), "#paket", atau URL lengkap') ?>
      <?= field('Urutan', 'sort', (string)(int)$item['sort'], 'number', 'min="0"') ?>
      <label class="check"><input type="checkbox" name="status" <?= $item['status'] ? 'checked' : '' ?>> Slide aktif</label>
      <div class="field"><span>Gambar Latar (disarankan 1600×900)</span><?= image_picker('image', $item['image']) ?></div>
    </div>
    <div class="actions"><a class="btn" href="slider.php">Batal</a><button class="btn btn-primary">Simpan</button></div>
  </form>
</div>
<?php else: ?>
<div class="panel"><div class="panel-head"><h2>Ukuran Slider (Desktop &amp; Mobile)</h2></div>
  <form method="post" class="form"><?= csrf_field() ?><input type="hidden" name="save_size" value="1">
    <div class="form-grid">
      <label class="field"><span>Tinggi slider di <b>ponsel</b> (piksel)</span>
        <div class="swatches"><input type="number" name="slider_h_mobile" value="<?= (int)setting('slider_h_mobile', '260') ?>" min="160" max="560" style="width:110px"> px</div>
        <small class="hint">Perkecil angka ini agar slider lebih pendek di ponsel. Default <b>260</b> (rentang 160–560). Ubah lalu simpan, terus lihat beranda dari ponsel.</small></label>
      <label class="field"><span>Tinggi slider di <b>desktop</b> (% tinggi layar)</span>
        <div class="swatches"><input type="number" name="slider_h_desktop" value="<?= (int)setting('slider_h_desktop', '88') ?>" min="40" max="100" style="width:110px"> vh</div>
        <small class="hint">Default <b>88</b> (rentang 40–100). 100 = satu layar penuh.</small></label>
    </div>
    <div class="actions"><button class="btn btn-primary btn-sm">Simpan Ukuran Slider</button></div>
  </form>
</div>
<div class="panel"><div class="panel-head"><h2>Slider (<?= count($list) ?>)</h2><a class="btn btn-primary btn-sm" href="?action=new">+ Tambah Slide</a></div>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Gambar</th><th>Judul</th><th>Tombol</th><th>Urutan</th><th>Status</th><th></th></tr></thead>
    <tbody><?php foreach ($list as $s): ?>
      <tr><td><img class="thumb wide" src="<?= img_url($s['image']) ?>" alt="" loading="lazy" width="120" height="68"></td>
        <td><b><?= e($s['title']) ?></b><br><small class="muted"><?= e($s['eyebrow']) ?></small></td>
        <td><?= e($s['button_text']) ?><br><small class="muted"><?= e($s['button_link']) ?></small></td>
        <td><?= (int)$s['sort'] ?></td><td><span class="pill <?= $s['status'] ? 's-selesai' : 's-batal' ?>"><?= $s['status'] ? 'Aktif' : 'Nonaktif' ?></span></td>
        <td class="ta-r"><a class="btn btn-sm" href="?action=edit&id=<?= (int)$s['id'] ?>">Edit</a>
          <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><button class="btn btn-sm btn-danger" name="delete" value="1">Hapus</button></form></td></tr>
    <?php endforeach; if (!$list): ?><tr><td colspan="6" class="muted">Belum ada slide.</td></tr><?php endif; ?></tbody>
  </table></div>
  <p class="small muted">Judul slide pertama menjadi &lt;h1&gt; beranda. Tombol tujuan otomatis dikonversi: <code>#paket</code> tetap anchor, slug kategori menjadi halaman .html.</p>
</div>
<?php endif; ?>
<?php admin_footer(); ?>
