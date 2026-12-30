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
    // Warna tema (dapat diubah dari admin > Pengaturan > Warna)
    $c1 = setting('color_primary', '#b4441f'); $c2 = setting('color_accent', '#d9a441'); $c3 = setting('color_dark', '#1e1814');
    $brandD = adjust_hex($c1, -22);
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
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= u('assets/style.css') ?><?= '?v=' . @filemtime(__DIR__ . '/../assets/style.css') ?>">
<style>:root{--brand:<?= e($c1) ?>;--brand-d:<?= e($brandD) ?>;--gold:<?= e($c2) ?>;--dark:<?= e($c3) ?>;}</style>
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
<body class="<?= e($bodyClass) ?>">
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
      <a class="btn btn-primary btn-sm hide-s" href="<?= e(wa_link('Halo ' . $site . ', saya ingin bertanya tentang paket wisata Jogja.')) ?>" target="_blank" rel="noopener"><?= icon('wa', 18) ?> Chat Admin</a>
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
        <?php foreach ($cats as $c): ?><li><a href="<?= e(cat_url($c)) ?>"><?= e($c['name']) ?></a></li><?php endforeach; ?>
        <li><?php if ($rc = get_category('rental-mobil-jogja')): ?><a href="<?= e(cat_url($rc)) ?>"><?= e($rc['name']) ?></a><?php else: ?><a href="<?= u('kontak.php') ?>">Rental Mobil &amp; Jeep</a><?php endif; ?></li>
      </ul>
    </div>
    <div>
      <h4>Informasi</h4>
      <ul class="flist">
        <li><a href="<?= u('#why') ?>">Tentang Kami</a></li>
        <li><a href="<?= u(PRETTY_URL ? 'artikel.html' : 'blog.php') ?>">Artikel Wisata</a></li>
        <li><a href="<?= u('kontak.php') ?>">Hubungi Kami</a></li>
        <?php foreach ($arts as $a): ?><li><a href="<?= e(art_url($a)) ?>"><?= e($a['title']) ?></a></li><?php endforeach; ?>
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

<a class="wa-float" href="<?= e(wa_link('Halo ' . setting('site_name', APP_NAME) . ', saya ingin bertanya.')) ?>" target="_blank" rel="noopener" aria-label="Chat WhatsApp"><?= icon('wa', 28) ?><span>WhatsApp</span></a>
<script src="<?= u('assets/app.js') ?><?= '?v=' . @filemtime(__DIR__ . '/../assets/app.js') ?>"></script>
</body>
</html>
<?php }
