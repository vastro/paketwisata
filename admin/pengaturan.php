<?php
require_once __DIR__ . '/includes/ui.php';
$u = require_login();
$err = ''; $tab = $_GET['tab'] ?? 'identitas';
if (!in_array($tab, ['identitas', 'tampilan', 'seo', 'iklan'], true)) $tab = 'identitas';

$fields = [
    'site_name' => 'Nama Website', 'tagline' => 'Tagline', 'phone' => 'Telepon (tampilan)', 'whatsapp' => 'Nomor WhatsApp (format 62…)',
    'email' => 'Email', 'address' => 'Alamat', 'instagram' => 'URL Instagram', 'facebook' => 'URL Facebook', 'tiktok' => 'URL TikTok',
    'bank' => 'Rekening pembayaran', 'about' => 'Tentang Kami (beranda)', 'meta_desc' => 'Deskripsi meta bawaan (SEO)',
];
$colorFields = ['color_primary' => ['Warna utama', '#b4441f'], 'color_accent' => ['Warna aksen', '#d9a441'], 'color_dark' => ['Warna gelap (footer & banner)', '#1e1814']];
$seoFields = ['meta_title_home' => 'Judul beranda (meta title)', 'site_verification' => 'Kode verifikasi meta (Google Search Console, dll)', 'analytics' => 'Kode script statistik (Google Analytics / Meta Pixel)'];

if (is_post() && isset($_POST['save'])) {
    csrf_check();
    foreach ($fields as $k => $l) set_setting($k, trim($_POST[$k] ?? ''));
    flash('Pengaturan situs disimpan.'); redirect(u(ADMIN_PATH . '/pengaturan.php'));
}
if (is_post() && isset($_POST['save_maps'])) {
    csrf_check();
    $embed = trim($_POST['maps_embed'] ?? '');
    if ($embed !== '' && !preg_match('#^<iframe[^>]*src="https://(www\.)?google\.com/[^"]+"[^>]*>\s*</iframe>$#i', $embed)) $err = 'Kode peta harus berupa <iframe> Google Maps Embed (tempel kode "Share > Embed a map").';
    else { set_setting('maps_embed', $embed); flash('Peta lokasi disimpan.'); redirect(u(ADMIN_PATH . '/pengaturan.php')); }
}
if (is_post() && isset($_POST['save_look'])) {
    csrf_check();
    foreach (['logo', 'logo_footer', 'favicon'] as $k) {
        try { $up = handle_upload($k . '_upload'); if ($up === null && !empty($_POST['remove_' . $k])) $up = ''; if ($up !== null) set_setting($k, $up); }
        catch (Throwable $t) { $err = $t->getMessage(); }
    }
    foreach (['logo_w' => 275, 'logo_h' => 92, 'logo_fw' => 180, 'logo_fh' => 55] as $k => $d) {
        $n = (int)($_POST[$k] ?? $d);
        if ($n < 10) $n = $d; if ($n > 1000) $n = 1000;
        set_setting($k, (string)$n);
    }
    foreach ($colorFields as $k => $f) {
        $c = strtolower(trim($_POST[$k] ?? '')); $old = setting($k, $f[1]);
        $c = ($c !== '' && preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/', $c)) ? $c : $old;
        if (strlen($c) === 4) $c = '#' . $c[1] . $c[1] . $c[2] . $c[2] . $c[3] . $c[3];
        set_setting($k, $c);
    }
    if (!$err) flash('Logo, favicon, dan warna disimpan.'); redirect(u(ADMIN_PATH . '/pengaturan.php?tab=tampilan'));
}
$adFields = ['gads_id' => ['ID Google Ads', 'contoh: AW-123456789 (dari Google Ads > Setup > Conversions)'], 'gads_label_wa' => ['Label konversi – klik WhatsApp', 'Label aksi konversi untuk klik chat WhatsApp'],
    'gads_label_booking' => ['Label konversi – form booking', 'Label aksi konversi untuk pengiriman form booking'], 'ga4_id' => ['ID Google Analytics 4', 'contoh: G-XXXXXXXXXX'], 'meta_pixel' => ['Meta Pixel ID (Facebook)', '15–16 digit angka, untuk pelacakan konversi Facebook/Instagram Ads']];
if (is_post() && isset($_POST['save_ads'])) {
    csrf_check();
    foreach ($adFields as $k => $f) {
        $v = trim($_POST[$k] ?? '');
        if ($k === 'gads_id') $v = strtoupper($v);
        if (($k === 'gads_id' && $v !== '' && !preg_match('/^AW-\d+$/', $v)) || ($k === 'ga4_id' && $v !== '' && !preg_match('/^G-[A-Z0-9]+$/i', $v)) || ($k === 'meta_pixel' && $v !== '' && !preg_match('/^\d{10,20}$/', $v)))
            { $err = 'Format ' . $f[0] . ' tidak valid. ' . $f[1]; continue; }
        set_setting($k, mb_substr($v, 0, 60));
    }
    set_setting('track_wa', isset($_POST['track_wa']) ? '1' : '0');
    flash($err ?: 'Pengaturan iklan & pelacakan disimpan.', $err ? 'danger' : 'success');
    redirect(u(ADMIN_PATH . '/pengaturan.php?tab=iklan'));
}
if (is_post() && isset($_POST['save_seo'])) {
    csrf_check();
    foreach ($seoFields as $k => $l) set_setting($k, trim($_POST[$k] ?? ''));
    set_setting('robots_index', isset($_POST['robots_index']) ? '1' : '0');
    flash('Pengaturan SEO disimpan.'); redirect(u(ADMIN_PATH . '/pengaturan.php?tab=seo'));
}

admin_header('Pengaturan Website', in_array($tab, ['tampilan', 'seo'], true) ? 'tampilan' : 'pengaturan');
$tabs = [['identitas', 'Identitas & Kontak'], ['tampilan', 'Logo, Favicon & Warna'], ['seo', 'SEO & Analytics'], ['iklan', 'Iklan & Pelacakan']];
?>
<div class="tabs-adm"><?php foreach ($tabs as $t): ?><a class="<?= $tab === $t[0] ? 'active' : '' ?>" href="?tab=<?= $t[0] ?>"><?= e($t[1]) ?></a><?php endforeach; ?></div>
<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>

<?php if ($tab === 'identitas'): ?>
<form method="post" class="form panel"><?= csrf_field() ?><input type="hidden" name="save" value="1">
  <div class="panel-head"><h2 class="sect-title"><?= icon('home') ?> Identitas & Kontak</h2><button class="btn btn-primary btn-sm">Simpan</button></div>
  <div class="form-grid">
    <?php foreach ($fields as $k => $l): ?>
      <?php if ($k === 'about'): ?></div><?= field($l, $k, setting($k), 'textarea', 'rows="4"') ?><div class="form-grid"><?php else: ?><?= field($l, $k, setting($k), in_array($k, ['email', 'instagram', 'facebook', 'tiktok']) ? ($k === 'email' ? 'email' : 'url') : 'text') ?><?php endif; ?>
    <?php endforeach; ?>
  </div>
  <div class="actions"><button class="btn btn-primary">Simpan Pengaturan</button></div>
</form>
<form method="post" class="form panel"><?= csrf_field() ?><input type="hidden" name="save_maps" value="1">
  <div class="panel-head"><h2 class="sect-title"><?= icon('pin') ?> Peta Lokasi (halaman Kontak)</h2><button class="btn btn-primary btn-sm">Simpan Peta</button></div>
  <?= field('Kode embed Google Maps', 'maps_embed', setting('maps_embed'), 'textarea', 'rows="4"', 'Di Google Maps: Share → Embed a map → salin kode <iframe>. Kosongkan untuk menyembunyikan peta.') ?>
</form>
<form method="post" class="form panel" action="profil.php"><?= csrf_field() ?>
  <div class="panel-head"><h2 class="sect-title"><?= icon('key') ?> Admin & Keamanan</h2><a class="btn btn-sm" href="profil.php">Ubah Kata Sandi</a></div>
  <table class="table"><tbody><tr><td>Anda login sebagai</td><td><b><?= e($u['name']) ?></b> (<?= e($u['username']) ?>)</td></tr>
  <tr><td>Kata sandi default</td><td class="muted">Jika masih memakai <code>sindu12345</code>, segera ganti dari halaman Profil.</td></tr>
  <tr><td>File installer</td><td><?= is_file(__DIR__ . '/../install.php') ? '<span class="pill s-baru">install.php masih ada – hapus dari server</span>' : '<span class="pill s-selesai">install.php sudah dihapus (aman)</span>' ?></td></tr></tbody></table>
</form>

<?php elseif ($tab === 'tampilan'): $c1 = setting('color_primary', '#b4441f'); $c2 = setting('color_accent', '#d9a441'); $c3 = setting('color_dark', '#1e1814'); ?>
<form method="post" enctype="multipart/form-data" class="form panel"><?= csrf_field() ?><input type="hidden" name="save_look" value="1">
  <div class="panel-head"><h2 class="sect-title"><?= icon('image') ?> Logo &amp; Favicon</h2><button class="btn btn-primary btn-sm">Simpan</button></div>
  <div class="form-grid">
    <div class="field"><span><b>Logo utama</b> &mdash; format wide (tampil di navbar &amp; admin)</span>
      <?= logo_preview(setting('logo')) ?>
      <input type="file" name="logo_upload" accept="image/*">
      <label class="check"><input type="checkbox" name="remove_logo" value="1"> Hapus logo, kembali ke teks nama situs</label>
      <small class="hint">PNG/SVG/WebP latar transparan paling ideal, format wide (mis. 275&times;80). Pola kotak-kotak = area transparan; di situs logo tampil apa adanya tanpa latar putih. Saat ini: <code><?= setting('logo') ? 'assets/img/' . e(setting('logo')) : '(kosong &mdash; memakai teks nama situs)' ?></code></small></div>
    <div class="field"><span><b>Logo footer</b> (kosongkan bila ingin memakai logo utama)</span>
      <?= logo_preview(setting('logo_footer'), true) ?>
      <input type="file" name="logo_footer_upload" accept="image/*">
      <label class="check"><input type="checkbox" name="remove_logo_footer" value="1"> Hapus logo footer (pakai logo utama)</label>
      <small class="hint">Versi logo untuk latar gelap bila warnanya berbeda. Saat ini: <code><?= setting('logo_footer') ? 'assets/img/' . e(setting('logo_footer')) : '(kosong &mdash; memakai logo utama)' ?></code></small></div>
  </div>
  <div class="form-grid">
    <div class="field"><span><b>Ukuran logo header</b> &mdash; lebar &times; tinggi (px)</span>
      <div class="swatches">
        <input type="number" name="logo_w" value="<?= (int)setting('logo_w', 275) ?>" min="10" max="1000" style="width:90px"> &times;
        <input type="number" name="logo_h" value="<?= (int)setting('logo_h', 92) ?>" min="10" max="1000" style="width:90px">
      </div>
      <small class="hint">Default wide 275 &times; 92. Pratinjau logo utama di atas ikut menyesuaikan langsung. Di ponsel logo otomatis diperkecil agar navbar tetap rapi.</small></div>
    <div class="field"><span><b>Ukuran logo footer</b> &mdash; lebar &times; tinggi (px)</span>
      <div class="swatches">
        <input type="number" name="logo_fw" value="<?= (int)setting('logo_fw', 180) ?>" min="10" max="1000" style="width:90px"> &times;
        <input type="number" name="logo_fh" value="<?= (int)setting('logo_fh', 55) ?>" min="10" max="1000" style="width:90px">
      </div>
      <small class="hint">Default wide 180 &times; 55. Gambar tidak gepeng &amp; tidak terpotong (object-fit contain).</small></div>
  </div>
  <div class="field"><span><b>Favicon</b> (ikon tab browser)</span>
    <div class="logo-prev favicon"><img src="<?= setting('favicon') ? img_url(setting('favicon')) : u('assets/favicon.svg') ?>" alt="Favicon saat ini"></div>
    <input type="file" name="favicon_upload" accept="image/*">
    <label class="check"><input type="checkbox" name="remove_favicon" value="1"> Kembalikan ke favicon bawaan</label>
    <small class="hint">Persegi, disarankan 64&times;64. Saat ini: <code><?= setting('favicon') ? 'assets/img/' . e(setting('favicon')) : '(bawaan)' ?></code>. Muat ulang tab browser untuk melihat favicon baru.</small></div>
  <script>
  // Pratinjau ikut berubah begitu file dipilih; angka ukuran mengubah pratinjau logo langsung.
  document.querySelectorAll('input[type=file]').forEach(function (f) {
    f.addEventListener('change', function () {
      if (!f.files || !f.files[0]) return;
      var box = f.closest('.field');
      var img = box.querySelector('.logo-prev img');
      if (img) { img.style.objectFit = 'contain'; img.src = URL.createObjectURL(f.files[0]); }
    });
  });
  var wh = {logo_w: 'width', logo_h: 'height'};
  ['logo_w', 'logo_h'].forEach(function (n) {
    var el = document.querySelector('[name=' + n + ']');
    el && el.addEventListener('input', function () {
      var img = document.querySelector('.field .logo-prev img');
      if (img && parseInt(el.value, 10) >= 10) img.style[wh[n]] = el.value + 'px';
    });
  });
  </script>
  <hr>
  <div class="panel-head"><h3 class="sect-title"><?= icon('palette') ?> Warna Website</h3></div>
  <div class="form-grid">
    <?php foreach ($colorFields as $k => $f): ?>
    <label class="field"><span><?= e($f[0]) ?></span>
      <div class="swatches"><input type="color" name="<?= e($k) ?>" value="<?= e(setting($k, $f[1])) ?>" style="width:52px;height:36px;padding:2px;border:1px solid #cfd6df;border-radius:8px;background:#fff">
      <input type="text" value="<?= e(setting($k, $f[1])) ?>" maxlength="7" pattern="#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})" oninput="this.previousElementSibling.value=this.value.length>=4?this.value:'#000000" data-color-for="<?= e($k) ?>"></div>
      <small class="hint">Kode hex, contoh <?= e($f[1]) ?>. Default: <?= e($f[1]) ?>.</small></label>
    <?php endforeach; ?>
  </div>
  <script>
  function updPrev() {
    document.getElementById('previewBtn').style.background = document.querySelector('[name=color_primary]').value;
    document.getElementById('previewGold').style.color = document.querySelector('[name=color_accent]').value;
    document.getElementById('prevDark').style.background = document.querySelector('[name=color_dark]').value;
  }
  document.querySelectorAll('[data-color-for]').forEach(function (t) {
    var c = t.previousElementSibling;
    t.addEventListener('input', function () { if (/^#[0-9a-f]{6}$/i.test(t.value)) c.value = t.value; updPrev(); });
    c.addEventListener('input', function () { t.value = c.value; updPrev(); });
  });
  </script>
  <script>if (document.getElementById('previewBtn')) updPrev();</script>
  <div class="field" style="margin-top:14px"><span>Pratinjau</span>
    <div class="swatches">
      <div class="preview-box" id="prevDark" style="background:<?= e($c3) ?>"><h4><?= e(setting('site_name', APP_NAME)) ?></h4><p><?= e(setting('tagline')) ?></p><span class="eyebrow light" id="previewGold" style="color:<?= e($c2) ?>;font-size:12px;letter-spacing:.15em;text-transform:uppercase">Label aksen</span><br><button type="button" class="btn btn-primary" id="previewBtn" style="background:<?= e($c1) ?>">Tombol utama</button></div>
    </div>
    <small class="hint">Pratinjau memakai warna yang tersimpan. Simpan lalu buka website untuk melihat hasilnya.</small></div>
  <div class="actions"><button class="btn btn-primary">Simpan Logo, Favicon & Warna</button></div>
</form>

<?php elseif ($tab === 'seo'): ?>
<form method="post" class="form panel"><?= csrf_field() ?><input type="hidden" name="save_seo" value="1">
  <div class="panel-head"><h2 class="sect-title"><?= icon('search') ?> SEO</h2><button class="btn btn-primary btn-sm">Simpan</button></div>
  <div class="form-grid">
    <?= field('Judul beranda (meta title)', 'meta_title_home', setting('meta_title_home'), 'text', 'maxlength="190"', 'Kosongkan untuk memakai nama situs + tagline.') ?>
    <div class="field"><span>Mesin pencari</span><label class="check"><input type="checkbox" name="robots_index" <?= setting('robots_index', '1') === '1' ? 'checked' : '' ?>> Izinkan Google mengindeks website</label>
      <small class="hint">Nonaktifkan saat website masih dalam pengembangan.</small></div>
  </div>
  <?= field('Kode verifikasi meta', 'site_verification', setting('site_verification'), 'textarea', 'rows="2"', 'Tempel tag meta dari Google Search Console / Bing Webmaster, contoh: <meta name="google-site-verification" content="...">') ?>
  <?= field('Kode script statistik', 'analytics', setting('analytics'), 'textarea', 'rows="4"', 'Tempel isi script dari Google Analytics (gtag) atau Meta Pixel. Tag <script> boleh disertakan.') ?>
  <div class="panel-head" style="margin-top:10px"><h3 class="sect-title"><?= icon('doc') ?> Per halaman</h3></div>
  <p class="small muted" style="margin:0">Judul & deskripsi SEO untuk setiap paket diatur di <a href="paket.php">Paket Wisata → Edit → Pengaturan SEO</a>; untuk kategori di <a href="kategori.php">Kategori → Edit</a>. Sitemap dibuat otomatis.</p>
  <div class="btn-row">
    <a class="btn btn-sm" href="<?= u('sitemap.xml') ?>" target="_blank" rel="noopener"><?= icon('layers', 16) ?> Lihat sitemap.xml</a>
    <a class="btn btn-sm" href="<?= u('robots.txt') ?>" target="_blank" rel="noopener">Lihat robots.txt</a>
  </div>
  <div class="actions"><button class="btn btn-primary">Simpan Pengaturan SEO</button></div>
</form>
<?php elseif ($tab === 'iklan'): ?>
<form method="post" class="form panel"><?= csrf_field() ?><input type="hidden" name="save_ads" value="1">
  <div class="panel-head"><h2 class="sect-title"><?= icon('wa') ?> Pelacakan Chat WhatsApp</h2><button class="btn btn-primary btn-sm">Simpan</button></div>
  <div class="field"><span>Data pengunjung</span><label class="check"><input type="checkbox" name="track_wa" <?= setting('track_wa', '1') === '1' ? 'checked' : '' ?>> Catat setiap klik tombol WhatsApp, form booking, dan form kontak</label>
    <small class="hint">Saat aktif, halaman <a href="pelacakan.php">Pelacakan Chat &amp; Iklan</a> menampilkan paket yang paling sering dichat, halaman asal, serta sumber iklan (gclid / fbclid / utm).</small></div>
  <div class="panel-head" style="margin-top:14px"><h3 class="sect-title"><?= icon('shield') ?> Google Ads – Konversi</h3></div>
  <div class="form-grid">
    <?= field('ID Google Ads', 'gads_id', setting('gads_id'), 'text', 'maxlength="20" placeholder="AW-123456789"', 'Dari Google Ads > Alat > Conversions > Setup. Kosongkan jika belum memakai Google Ads.') ?>
    <?= field('ID Google Analytics 4', 'ga4_id', setting('ga4_id'), 'text', 'maxlength="20" placeholder="G-XXXXXXXXXX"', 'Opsional. Mengirim event whatsapp_click & booking ke GA4.') ?>
    <?= field('Label konversi – klik WhatsApp', 'gads_label_wa', setting('gads_label_wa'), 'text', 'maxlength="40"', 'Buat aksi konversi "WhatsApp" di Google Ads, lalu salin Label.') ?>
    <?= field('Label konversi – form booking', 'gads_label_booking', setting('gads_label_booking'), 'text', 'maxlength="40"', 'Buat aksi konversi "Booking" di Google Ads, lalu salin Label.') ?>
    <?= field('Meta Pixel ID (Facebook)', 'meta_pixel', setting('meta_pixel'), 'text', 'maxlength="20"', 'Untuk konversi Facebook & Instagram Ads. Kosongkan jika tidak dipakai.') ?>
  </div>
  <p class="small muted">Di Google Ads pilih <b>Import > Google Analytics 4</b> atau buat konversi <b>Website</b> dengan kategori "Klik WhatsApp" lalu masukkan labelnya di atas. Konversi otomatis terkirim saat pengunjung menekan tombol WhatsApp atau mengirim form booking.</p>
  <div class="btn-row"><button class="btn btn-primary">Simpan Pengaturan Iklan</button></div>
</form>
<?php else: ?>
<p class="muted">Tab tidak dikenal.</p>
<?php endif; ?>
<?php admin_footer(); ?>
