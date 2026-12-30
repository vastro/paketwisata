<?php
/* Layout dashboard admin */
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../../includes/icons.php';

function admin_header(string $title, string $active = ''): void {
    $u = current_user();
    $newBook = (int)val("SELECT COUNT(*) FROM bookings WHERE status = 'baru'");
    $newMsg = (int)val("SELECT COUNT(*) FROM messages WHERE is_read = 0");
    $nav = [
        ['dashboard', 'Dashboard', 'grid', u(ADMIN_PATH . '/index.php')],
        ['paket', 'Paket Wisata', 'layers', u(ADMIN_PATH . '/paket.php')],
        ['kategori', 'Kategori', 'route', u(ADMIN_PATH . '/kategori.php')],
        ['slider', 'Slider Beranda', 'image', u(ADMIN_PATH . '/slider.php')],
        ['beranda', 'Editor Beranda', 'edit', u(ADMIN_PATH . '/beranda.php')],
        ['faq', 'FAQ Beranda', 'msg', u(ADMIN_PATH . '/faq.php')],
        ['artikel', 'Artikel', 'doc', u(ADMIN_PATH . '/artikel.php')],
        ['testimoni', 'Testimoni', 'quote', u(ADMIN_PATH . '/testimoni.php')],
        ['booking', 'Booking', 'calendar', u(ADMIN_PATH . '/booking.php'), $newBook],
        ['pesan', 'Pesan Masuk', 'msg', u(ADMIN_PATH . '/pesan.php'), $newMsg],
        ['pelacakan', 'Pelacakan Chat & Iklan', 'wa', u(ADMIN_PATH . '/pelacakan.php')],
        ['tampilan', 'Logo, Warna & SEO', 'image', u(ADMIN_PATH . '/pengaturan.php?tab=tampilan')],
        ['pengaturan', 'Pengaturan', 'gear', u(ADMIN_PATH . '/pengaturan.php')],
    ];
    $unreadMsgs = $newMsg; $newBk = $newBook;
    // Warna dashboard admin (diatur dari Admin > Pengaturan > Logo, Warna & SEO)
    $sb = setting('admin_color_sb', '#1b2530');
    $ap = setting('admin_color_primary', setting('color_primary', '#b4441f'));
    $abg = setting('admin_color_bg', '#f4f6f8');
    $sbLight = hex_is_light($sb);
    ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?= e($title) ?> · Admin <?= e(setting('site_name', APP_NAME)) ?></title>
<link rel="icon" href="<?= u('assets/favicon.svg') ?>" type="image/svg+xml">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= u('assets/admin.css') ?><?= '?v=' . @filemtime(__DIR__ . '/../../assets/admin.css') ?>">
<style>
/* Tema dashboard admin - warna diatur dari Pengaturan > Logo, Warna & SEO */
:root{
  --sb:<?= e($sb) ?>;
  --sb-2:<?= e(adjust_hex($sb, $sbLight ? -8 : 8)) ?>;
  --brand:<?= e($ap) ?>;
  --bg:<?= e($abg) ?>;
  --sb-text:<?= $sbLight ? '#435062' : '#c7d0dc' ?>;
  --sb-text-strong:<?= $sbLight ? '#1b2430' : '#ffffff' ?>;
  --sb-hover:<?= $sbLight ? 'rgba(0,0,0,.055)' : 'rgba(255,255,255,.06)' ?>;
  --sb-line:<?= $sbLight ? 'rgba(0,0,0,.1)' : 'rgba(255,255,255,.08)' ?>;
}
.sb { color: var(--sb-text); }
.brand { color: var(--sb-text-strong); border-bottom-color: var(--sb-line); }
.brand-text b { color: var(--sb-text-strong); }
.brand-text small { color: var(--sb-text); opacity: .75; }
.sb-nav a { color: var(--sb-text); }
.sb-nav a:hover { background: var(--sb-hover); color: var(--sb-text-strong); }
.sb-foot { border-top-color: var(--sb-line); }
.sb-foot a { color: var(--sb-text); opacity: .85; }
</style>
</head>
<body>
<aside class="sb" id="sb">
  <a class="brand" href="<?= u(ADMIN_PATH . '/index.php') ?>">
    <?php if ($logo = setting('logo')): ?>
      <img class="brand-img" src="<?= img_url($logo) ?>" alt="<?= e(setting('site_name', APP_NAME)) ?>" style="max-height:44px;max-width:190px;width:auto;height:auto">
    <?php else: ?>
      <span class="brand-mark"><?= icon('compass', 22) ?></span>
    <?php endif; ?>
    <span class="brand-text"><b>Admin Panel</b><small><?= e(setting('site_name', APP_NAME)) ?></small></span>
  </a>
  <nav class="sb-nav">
    <?php foreach ($nav as $n): ?>
    <a class="<?= $active === $n[0] ? 'active' : '' ?>" href="<?= e($n[3]) ?>"><?= icon($n[2], 18) ?><span><?= e($n[1]) ?></span><?php if (!empty($n[4])): ?><em class="count"><?= (int)$n[4] ?></em><?php endif; ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="sb-foot">
    <a href="<?= u() ?>" target="_blank" rel="noopener"><?= icon('eye', 16) ?> Lihat Website</a>
    <a href="<?= u(ADMIN_PATH . '/logout.php') ?>"><?= icon('out', 16) ?> Keluar</a>
  </div>
</aside>
<div class="backdrop" id="backdrop"></div>
<main class="main">
  <header class="topbar-admin">
    <button class="burger" id="burger" aria-label="Menu"><?= icon('menu', 22) ?></button>
    <h1><?= e($title) ?></h1>
    <a class="user" href="<?= u(ADMIN_PATH . '/profil.php') ?>" title="Profil"><span class="avatar"><?= e(mb_strtoupper(mb_substr($u['name'], 0, 1))) ?></span><span class="hide-s"><?= e($u['name']) ?></span></a>
  </header>
  <div class="content">
    <?= flash_html() ?>
<?php }

function admin_footer(): void { ?>
  </div>
</main>
<script src="<?= u('assets/rich.js') ?>"></script>
<script>
(function(){
  var sb=document.getElementById('sb'),bd=document.getElementById('backdrop'),bg=document.getElementById('burger');
  bg&&bg.addEventListener('click',function(){sb.classList.toggle('open');bd.classList.toggle('show')});
  bd.addEventListener('click',function(){sb.classList.remove('open');bd.classList.remove('show')});
  document.querySelectorAll('[data-confirm]').forEach(function(b){b.addEventListener('click',function(e){if(!confirm(b.dataset.confirm))e.preventDefault();})});
  var t=document.getElementById('togglePass');t&&t.addEventListener('click',function(){var i=document.getElementById('password');i.type=i.type==='password'?'text':'password'});
})();
</script>
</body>
</html>
<?php }

/* ---------- Helper form & tabel admin ---------- */
function field(string $label, string $name, string $value = '', string $type = 'text', string $attrs = '', string $hint = ''): string {
    $req = str_contains($attrs, 'required') ? ' <i>*</i>' : '';
    $out = '<label class="field"><span>' . e($label) . $req . '</span>';
    if ($type === 'textarea') $out .= '<textarea name="' . e($name) . '" rows="4" ' . $attrs . '>' . e($value) . '</textarea>';
    elseif ($type === 'select') $out .= '<select name="' . e($name) . '" ' . $attrs . '>' . $value . '</select>';
    else $out .= '<input type="' . e($type) . '" name="' . e($name) . '" value="' . e($value) . '" ' . $attrs . '>';
    if ($hint) $out .= '<small class="hint">' . e($hint) . '</small>';
    return $out . '</label>';
}
/** <option> dengan selected otomatis */
function opts(array $list, $selected, string $key = 'id', string $label = 'name'): string {
    $o = '';
    foreach ($list as $it) $o .= '<option value="' . e($it[$key]) . '" ' . ((string)$it[$key] === (string)$selected ? 'selected' : '') . '>' . e($it[$label]) . '</option>';
    return $o;
}

/** Kotak pratinjau logo dengan latar papan catur (menandai area transparan), sesuai ukuran tersimpan. */
function logo_preview(?string $file, bool $footer = false): string {
    $w = (int)setting($footer ? 'logo_fw' : 'logo_w', $footer ? 180 : 275);
    $h = (int)setting($footer ? 'logo_fh' : 'logo_h', $footer ? 55 : 92);
    if ($file) {
        $img = '<img src="' . img_url($file) . '" alt="Pratinjau logo" style="width:' . min($w, 340) . 'px;height:' . min($h, 120) . 'px;object-fit:contain">';
    } else {
        $img = '<span class="logo-none">Belum ada logo</span>';
    }
    return '<div class="logo-prev" style="min-height:' . min($h + 22, 140) . 'px">' . $img . '</div>';
}

function image_picker(string $name, string $current): string {
    $files = array_values(array_diff(scandir(__DIR__ . '/../../assets/img'), ['.', '..']));
    sort($files);
    return '<div class="picker"><select name="' . e($name) . '" id="' . e($name) . '"><option value="">— tanpa gambar / default —</option>'
        . opts(array_map(fn($f) => ['id' => $f, 'name' => $f], $files), $current, 'id', 'name') . '</select>'
        . '<img src="' . ($current ? img_url($current) : img_url('')) . '" alt="" class="picker-preview" id="picker-preview-' . e($name) . '" loading="lazy">'
        . '<small class="hint">Pilih gambar yang sudah ada di folder assets/img, atau upload file baru (JPG/PNG/WEBP, maks. 2 MB).</small>'
        . '<input type="file" name="' . e($name) . '_upload" accept="image/*"></div>'
        . '<script>(function(){var b=' . json_encode(u('assets/img/')) . ',i=document.getElementById(' . json_encode($name) . '),p=document.getElementById(' . json_encode('picker-preview-' . $name) . ');'
        . 'i.addEventListener("change",function(){p.src=b+(i.value||"default.svg")});})();</script>';
}
