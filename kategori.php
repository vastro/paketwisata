<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/card.php';
ensure_installed();

$slug = preg_replace('/\.html$/', '', $_GET['slug'] ?? '');
if ($slug === '' && PRETTY_URL) { // dipanggil tanpa parameter: coba ambil dari URL
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    $slug = preg_replace(['/\.html$/', '/^.*\//'], '', $path);
}
$cat = get_category($slug);
if (!$cat) { http_response_code(404); header('Location: ' . u('index.php')); exit; }
$rental = is_rental_cat($cat);

$pkgs = rows("SELECT p.*, c.name AS cat_name, c.slug AS cat_slug, c.icon AS cat_icon FROM packages p JOIN categories c ON c.id = p.category_id
              WHERE p.category_id = ? AND p.status = 'publish' ORDER BY p.sort, p.id", [$cat['id']]);
$others = rows("SELECT * FROM categories WHERE id <> ? ORDER BY sort, id", [$cat['id']]);
$GLOBALS['current_pkg'] = null;
$desc = $cat['seo_desc'] ?: $cat['description'];
site_header($cat['seo_title'] ?: $cat['name'], $desc, 'kategori', '', ['desc' => $cat['seo_desc'] ?: $cat['description']]);
?>
<section class="page-hero">
  <img src="<?= img_url($cat['image']) ?>" alt="" class="page-hero-bg">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= u() ?>">Beranda</a> <?= icon('chevron', 14, 'icon crumb-sep') ?> <span><?= $rental ? 'Rental Mobil' : 'Paket Wisata' ?></span> <?= icon('chevron', 14, 'icon crumb-sep') ?> <b><?= e($cat['name']) ?></b></nav>
    <span class="eyebrow light"><?= icon($cat['icon'], 18) ?> <?= (int)count($pkgs) ?> <?= $rental ? 'armada tersedia' : 'paket tersedia' ?></span>
    <h1><?= e($cat['name']) ?></h1>
    <p><?= e($cat['tagline']) ?></p>
    <div class="btn-row">
      <a class="btn btn-primary" href="#daftar">Lihat <?= $rental ? 'Armada' : 'Paket' ?> <?= icon('arrow', 18) ?></a>
      <a class="btn btn-ghost" data-src="Hero Kategori" data-item="<?= e($cat['name']) ?>" href="<?= e(wa_link('Halo, saya tertarik dengan ' . $cat['name'] . '. Tolong info detailnya?')) ?>" target="_blank" rel="noopener"><?= icon('wa', 18) ?> Tanya Admin</a>
    </div>
  </div>
</section>

<section class="section" id="daftar">
  <div class="wrap">
    <div class="cat-intro">
      <h2><?= e($cat['name']) ?> – <?= $rental ? 'Harga Sewa &amp; Spesifikasi Armada' : 'Harga &amp; Rute' ?></h2>
      <p class="muted"><?= nl2br(e($cat['description'])) ?></p>
    </div>
    <div class="grid cards-3 cardlist">
      <?php foreach ($pkgs as $p) pkg_card($p); ?>
    </div>
    <?php if (!$pkgs): ?><p class="muted"><?= $rental ? 'Armada untuk kategori ini sedang disiapkan. Hubungi admin untuk kebutuhan sewa mobil.' : 'Paket untuk kategori ini sedang disiapkan. Hubungi admin untuk rute custom.' ?></p><?php endif; ?>
  </div>
</section>

<?php if (trim((string)$cat['article']) !== ''): ?>
<section class="section join-top">
  <div class="wrap">
    <div class="longtext collapsed cat-article" id="artikel-kategori">
      <div class="prose prose-wide longtext-body"><?= body_html($cat['article']) ?></div>
      <button class="btn btn-outline toggle-more" type="button" data-target="artikel-kategori" aria-expanded="false">Selengkapnya <?= icon('chevron', 16) ?></button>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section section-cream">
  <div class="wrap">
    <h2 class="mb">Paket Lainnya</h2>
    <div class="grid cards-3">
      <?php foreach ($others as $c): $n = (int)val("SELECT COUNT(*) FROM packages WHERE category_id = ? AND status = 'publish'", [$c['id']]); ?>
      <a class="catcard" href="<?= e(cat_url($c)) ?>">
        <img src="<?= img_url($c['image']) ?>" alt="<?= e($c['name']) ?>" loading="lazy" width="600" height="300">
        <div class="catcard-body"><span class="icon-chip"><?= icon($c['icon'], 22) ?></span>
          <b><?= e($c['name']) ?></b><small><?= $n ?> paket</small></div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php site_footer(); ?>
