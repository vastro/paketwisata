<?php
/* Header publik. Pemakaian: site_header('Judul halaman', 'deskripsi meta', 'menu aktif'); */
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/icons.php';

function site_header(string $title, string $desc = '', string $active = 'beranda', string $bodyClass = '', array $seo = []): void {
    ensure_installed();
    $site = setting('site_name', APP_NAME);
    $desc = ($seo['desc'] ?? '') ?: ($desc ?: setting('meta_desc'));
    $ogImage = $seo['image'] ?? '';
    $phone = setting('phone'); $email = setting('email');
    $cats = categories();
    $canonical = 'http' . (($_SERVER['HTTPS'] ?? '') === 'on' ? 's' : '') . '://' . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '/');
    $fullTitle = ($seo['title'] ?? '') ?: ($title === 'index' ? (setting('meta_title_home') ?: $site . ' – ' . setting('tagline')) : (str_contains($title, $site) ? $title : $title . ' | ' . $site));
    // Warna tema & font (dapat diubah dari admin > Pengaturan > Logo, Warna & Font; gaya sindutrans.id)
    $c1 = setting('color_primary', '#189bc8'); $c2 = setting('color_accent', '#f5a93b'); $c3 = setting('color_dark', '#13294b');
    $cF = setting('color_footer', '') ?: $c3;
    $cL = setting('color_label', '') ?: '#e8552f';
    $cT = setting('color_text', '') ?: '#1e2a3a';
    $fh = setting('font_heading', '') ?: 'Poppins'; $fb = setting('font_body', '') ?: 'Inter';
    $fh = in_array($fh, ['Poppins', 'Inter', 'Plus Jakarta Sans', 'Montserrat', 'Nunito Sans', 'DM Sans', 'Open Sans', 'Raleway', 'Playfair Display', 'Merriweather', 'Lora'], true) ? $fh : 'Poppins';
    $fb = in_array($fb, ['Inter', 'Poppins', 'Plus Jakarta Sans', 'Nunito Sans', 'DM Sans', 'Open Sans', 'Montserrat', 'Roboto', 'Lora'], true) ? $fb : 'Inter';
    $fontUrl = 'https://fonts.googleapis.com/css2?family=' . str_replace(' ', '+', $fh) . ':wght@500;600;700;800&family=' . str_replace(' ', '+', $fb) . ':wght@400;500;600;700&display=swap';
    $brandD = adjust_hex($c1, -20);
    $brandL = tint_hex($c1, 0.86);
    $heroHm = (int)setting('slider_h_mobile', '260'); if ($heroHm < 160 || $heroHm > 560) $heroHm = 260;
    $heroHd = (int)setting('slider_h_desktop', '88'); if ($heroHd < 40 || $heroHd > 100) $heroHd = 88;
    // Overlay putih card (diatur dari admin > Pengaturan > Logo, Warna & SEO > Tampilan Card)
    $ovC = setting('card_overlay_color', '#ffffff');
    $ovO = max(0, min(100, (int)setting('card_overlay_opacity', '96')));
    $ovB = max(0, min(24, (int)setting('card_overlay_blur', '8')));
    $ovR = max(0, min(40, (int)setting('card_overlay_radius', '22')));
    $ovS = max(0, min(80, (int)setting('card_overlay_overlap', '26')));
    $pkg = $GLOBALS['current_pkg'] ?? null;
    ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($fullTitle) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta property="og:title" content="<?= e($fullTitle) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:type" content="website">
<?php if ($ogImage): ?><meta property="og:image" content="<?= e($ogImage) ?>"><?php endif; ?>
<meta name="theme-color" content="<?= e($c1) ?>">
<?php if (setting('favicon')): ?><link rel="icon" href="<?= img_url(setting('favicon')) ?>" type="image/x-icon">
<?php else: ?><link rel="icon" href="<?= u('assets/favicon.svg') ?>" type="image/svg+xml"><?php endif; ?>
<?php if ($robotsNo = !((setting('robots_index', '1') === '1') && empty($seo['noindex']))): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
<?php if ($v = setting('site_verification')): echo $v . "\n"; endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="<?= e($fontUrl) ?>" rel="stylesheet">
<link rel="stylesheet" href="<?= u('assets/style.css') ?><?= '?v=' . @filemtime(__DIR__ . '/../assets/style.css') ?>">
<style>:root{--brand:<?= e($c1) ?>;--brand-d:<?= e($brandD) ?>;--brand-l:<?= e($brandL) ?>;--gold:<?= e($c2) ?>;--dark:<?= e($c3) ?>;--foot:<?= e($cF) ?>;--label:<?= e($cL) ?>;--ink:<?= e($cT) ?>;--font-d:'<?= e($fh) ?>';--font-b:'<?= e($fb) ?>';--hero-h-m:<?= $heroHm ?>px;--hero-h-d:<?= $heroHd ?>;--card-ov-bg:<?= e(hex_to_rgba($ovC, $ovO / 100)) ?>;--card-ov-blur:<?= $ovB ?>px;--card-ov-radius:<?= $ovR ?>px;--card-ov-overlap:<?= $ovS ?>px;}</style>
<?php if ($an = setting('analytics')): ?>
<script><?= preg_replace('/<\/?script[^>]*>/i', '', $an) ?></script>
<?php endif; ?>
<?php // Google Ads (gtag) & GA4 - ID diisi dari admin > Pengaturan > Iklan & Pelacakan
$gads = trim(setting('gads_id')); $ga4 = trim(setting('ga4_id'));
if (preg_match('/^AW-\d+$/i', $gads) || preg_match('/^G-[A-Z0-9]+$/i', $ga4)): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($gads !== '' && preg_match('/^AW-\d+$/i', $gads) ? $gads : $ga4) ?>"></script>
<script>
window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date());
<?php if (preg_match('/^G-[A-Z0-9]+$/i', $ga4)): ?>gtag('config', '<?= e($ga4) ?>');<?php endif; ?>
<?php if (preg_match('/^AW-\d+$/i', $gads)): ?>gtag('config', '<?= e($gads) ?>');<?php endif; ?>
</script>
<?php endif; ?>
<?php if (preg_match('/^\d{10,20}$/', trim(setting('meta_pixel')))): ?>
<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','<?= e(trim(setting('meta_pixel'))) ?>');fbq('track','PageView');</script>
<?php endif; ?>
<script>window.SINDU_TRACK={endpoint:<?= json_encode(u('track.php')) ?>,track:<?= setting('track_wa', '1') === '1' ? 'true' : 'false' ?>,gads:<?= json_encode(preg_match('/^AW-\d+$/i', $gads) ? $gads : '') ?>,ga4:<?= json_encode(preg_match('/^G-[A-Z0-9]+$/i', $ga4) ? $ga4 : '') ?>,labelWa:<?= json_encode(trim(setting('gads_label_wa'))) ?>,labelBooking:<?= json_encode(trim(setting('gads_label_booking'))) ?>};</script>
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"TravelAgency","name":<?= json_encode($site) ?>,"description":<?= json_encode(setting('meta_desc')) ?>,"telephone":<?= json_encode($phone) ?>,"email":<?= json_encode($email) ?>,"address":<?= json_encode(setting('address')) ?>,"url":<?= json_encode($canonical) ?>}
</script>
<?php if ($pkg): ?>
<script type="application/ld+json">
{"@context":"https://schema.org","@type":"Product","name":<?= json_encode($pkg['title']) ?>,"description":<?= json_encode($pkg['excerpt']) ?>,"image":<?= json_encode(img_url($pkg['image'])) ?>,"offers":{"@type":"Offer","price":"<?= (float)$pkg['price'] ?>","priceCurrency":"IDR","availability":"https://schema.org/InStock","url":<?= json_encode($canonical) ?>}}
</script>
<?php endif; ?>
</head>
<body class="<?= e($bodyClass . ($ovO < 45 ? ' ov-dark' : '')) ?>">
<a class="skip" href="#konten">Lewati ke konten</a>

<div class="topbar">
  <div class="wrap topbar-in">
    <div class="topbar-l">
      <a href="tel:<?= e(preg_replace('/\D/', '', $phone)) ?>"><?= icon('phone', 15) ?> <?= e($phone) ?></a>
      <a href="mailto:<?= e($email) ?>" class="hide-s"><?= icon('mail', 15) ?> <?= e($email) ?></a>
    </div>
    <div class="topbar-r">
      <span class="hide-s">Setiap hari 07.00 – 21.00 WIB</span>
      <?php if (setting('instagram')): ?><a href="<?= e(setting('instagram')) ?>" target="_blank" rel="noopener" aria-label="Instagram"><?= icon('ig', 16) ?></a><?php endif; ?>
      <?php if (setting('facebook')): ?><a href="<?= e(setting('facebook')) ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('fb', 16) ?></a><?php endif; ?>
      <?php if (setting('tiktok')): ?><a href="<?= e(setting('tiktok')) ?>" target="_blank" rel="noopener" aria-label="TikTok"><?= icon('tt', 16) ?></a><?php endif; ?>
    </div>
  </div>
</div>

<header class="nav" id="nav">
  <div class="wrap nav-in">
    <a class="brand" href="<?= u() ?>" aria-label="<?= e($site) ?>">
      <?php if ($logo = setting('logo')): ?>
        <?php /* Logo wide: judul situs & tagline disembunyikan, gaya seperti rentalanjogja.com */ ?>
        <img class="brand-img" src="<?= img_url($logo) ?>" alt="<?= e($site) ?>" width="<?= (int)setting('logo_w', 275) ?>" height="<?= (int)setting('logo_h', 92) ?>">
      <?php else: ?>
        <span class="brand-mark"><?= icon('compass', 26) ?></span>
        <span class="brand-text"><b><?= e($site) ?></b><small><?= e(setting('tagline')) ?></small></span>
      <?php endif; ?>
    </a>
    <nav class="menu" id="menu" aria-label="Menu utama">
      <a class="<?= $active === 'beranda' ? 'active' : '' ?>" href="<?= u() ?>">Beranda</a>
      <div class="has-sub <?= str_starts_with($active, 'kategori') ? 'active' : '' ?>">
        <a href="<?= u('#paket') ?>" class="sub-toggle">Paket Wisata <?= icon('chevron', 16) ?></a>
        <div class="submenu">
          <?php foreach ($cats as $c): ?><a href="<?= e(cat_url($c)) ?>"><?= e($c['name']) ?></a><?php endforeach; ?>
        </div>
      </div>
      <a class="<?= $active === 'artikel' ? 'active' : '' ?>" href="<?= u(PRETTY_URL ? 'artikel.html' : 'blog.php') ?>">Artikel</a>
      <a class="<?= $active === 'kontak' ? 'active' : '' ?>" href="<?= u('kontak.php') ?>">Kontak</a>
    </nav>
    <div class="nav-r">
      <a class="btn btn-primary btn-sm hide-s" data-src="Tombol Navbar" href="<?= e(wa_link('Halo ' . $site . ', saya ingin bertanya tentang paket wisata Jogja.')) ?>" target="_blank" rel="noopener"><?= icon('wa', 18) ?> Chat Admin</a>
      <button class="burger" id="burger" aria-label="Buka menu" aria-expanded="false"><?= icon('menu', 26) ?></button>
    </div>
  </div>
</header>

<?php if (empty($GLOBALS['no_flashes']) && ($f = flash_html())): ?>
<div class="wrap"><div class="flash-wrap"><?= $f ?></div></div>
<?php endif; ?>
<main id="konten">
<?php }

function site_footer(): void {
    $year = date('Y'); $cats = categories();
    $arts = rows("SELECT * FROM articles WHERE status = 'publish' ORDER BY created_at DESC LIMIT 3");
    ?>
</main>
<footer class="footer">
  <div class="wrap footer-grid">
    <div>
      <?php $flogo = setting('logo_footer') ?: setting('logo'); ?>
      <a class="brand brand-light" href="<?= u() ?>"><?php if ($flogo): ?><img class="brand-img" src="<?= img_url($flogo) ?>" alt="<?= e(setting('site_name', APP_NAME)) ?>" width="<?= (int)setting('logo_fw', 180) ?>" height="<?= (int)setting('logo_fh', 55) ?>">
        <?php else: ?><span class="brand-mark"><?= icon('compass', 26) ?></span>
        <span class="brand-text"><b><?= e(setting('site_name', APP_NAME)) ?></b><small><?= e(setting('tagline')) ?></small></span><?php endif; ?></a>
      <p class="muted mt"><?= e(excerpt(setting('about'), 220)) ?></p>
      <div class="socials">
        <?php if (setting('instagram')): ?><a href="<?= e(setting('instagram')) ?>" target="_blank" rel="noopener" aria-label="Instagram"><?= icon('ig', 18) ?></a><?php endif; ?>
        <?php if (setting('facebook')): ?><a href="<?= e(setting('facebook')) ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('fb', 18) ?></a><?php endif; ?>
        <?php if (setting('tiktok')): ?><a href="<?= e(setting('tiktok')) ?>" target="_blank" rel="noopener" aria-label="TikTok"><?= icon('tt', 18) ?></a><?php endif; ?>
      </div>
    </div>
    <div>
      <h4>Paket Wisata</h4>
      <ul class="flist">
        <?php $hasRental = false; foreach ($cats as $c): if ($c['slug'] === 'rental-mobil-jogja') $hasRental = true; ?>
        <li><a href="<?= e(cat_url($c)) ?>"><?= e($c['name']) ?></a></li>
        <?php endforeach; ?>
        <?php if (!$hasRental): /* fallback: tautan rental hanya bila kategori rental belum ada (hindari menu dobel) */ ?>
        <li><a href="<?= u('kontak.php') ?>">Rental Mobil &amp; Jeep</a></li>
        <?php endif; ?>
      </ul>
    </div>
    <div>
      <h4>Informasi</h4>
      <ul class="flist">
        <li><a href="<?= u('#why') ?>">Tentang Kami</a></li>
        <li><a href="<?= u('syarat.php') ?>">Syarat &amp; Ketentuan</a></li>
        <li><a href="<?= u(PRETTY_URL ? 'artikel.html' : 'blog.php') ?>">Artikel Wisata</a>
          <?php if ($arts): /* artikel terbaru kini menjadi sub-menu "Artikel Wisata" */ ?>
          <ul class="flist-sub">
            <?php foreach ($arts as $a): ?><li><a href="<?= e(art_url($a)) ?>"><?= e($a['title']) ?></a></li><?php endforeach; ?>
          </ul>
          <?php endif; ?>
        </li>
        <li><a href="<?= u('kontak.php') ?>">Hubungi Kami</a></li>
      </ul>
    </div>
    <div>
      <h4>Kontak</h4>
      <ul class="clist">
        <li><?= icon('pin', 18) ?><span><?= e(setting('address')) ?></span></li>
        <li><?= icon('phone', 18) ?><a href="tel:<?= e(preg_replace('/\D/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a></li>
        <li><?= icon('mail', 18) ?><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></li>
      </ul>
      <h4 class="mt">Pembayaran</h4>
      <p class="muted"><?= nl2br(e(setting('bank'))) ?></p>
    </div>
  </div>
  <div class="foot-bottom"><div class="wrap">
    <span>&copy; <?= $year ?> <?= e(setting('site_name', APP_NAME)) ?>. Hak cipta dilindungi.</span>
    <span>Yogyakarta, Indonesia</span>
  </div></div>
</footer>

<a class="wa-float" data-src="Tombol WA Melayang" href="<?= e(wa_link('Halo ' . setting('site_name', APP_NAME) . ', saya ingin bertanya.')) ?>" target="_blank" rel="noopener" aria-label="Chat WhatsApp"><?= icon('wa', 28) ?><span>WhatsApp</span></a>
<script src="<?= u('assets/app.js') ?><?= '?v=' . @filemtime(__DIR__ . '/../assets/app.js') ?>"></script>
</body>
</html>
<?php }
