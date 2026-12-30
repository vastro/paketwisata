<?php
require_once __DIR__ . '/includes/header.php';
ensure_installed();

$all = rows("SELECT * FROM articles WHERE status = 'publish' ORDER BY created_at DESC");
$GLOBALS['current_pkg'] = null;
site_header('Artikel & Tips Wisata Jogja', 'Kumpulan tips, panduan, dan inspirasi liburan ke Yogyakarta dari ' . setting('site_name') . '.', 'artikel');
?>
<section class="page-hero page-hero-sm">
  <img src="<?= img_url('hero-pantai.svg') ?>" alt="" class="page-hero-bg">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= u() ?>">Beranda</a> <?= icon('chevron', 14, 'icon crumb-sep') ?> <b>Artikel</b></nav>
    <h1>Artikel &amp; Tips Wisata</h1>
    <p>Panduan destinasi, tips hemat, dan inspirasi liburan Jogja dari tim kami.</p>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <?php if ($all): $lead = array_shift($all); ?>
    <a class="feature-post" href="<?= e(art_url($lead)) ?>">
      <div class="fp-media"><img src="<?= img_url($lead['image']) ?>" alt="<?= e($lead['title']) ?>" width="900" height="520"></div>
      <div class="fp-body">
        <small><?= icon('calendar', 14) ?> <?= e(tanggal($lead['created_at'])) ?> &middot; <?= e($lead['author']) ?></small>
        <h2><?= e($lead['title']) ?></h2>
        <p class="muted"><?= e($lead['excerpt']) ?></p>
        <span class="link">Baca selengkapnya <?= icon('arrow', 16) ?></span>
      </div>
    </a>
    <?php endif; ?>
    <div class="grid cards-3 postgrid mt">
      <?php foreach ($all as $a): ?>
      <a class="post" href="<?= e(art_url($a)) ?>">
        <div class="post-media"><img src="<?= img_url($a['image']) ?>" alt="<?= e($a['title']) ?>" loading="lazy" width="600" height="360"></div>
        <div class="post-body">
          <small><?= icon('calendar', 14) ?> <?= e(tanggal($a['created_at'])) ?></small>
          <h3><?= e($a['title']) ?></h3>
          <p class="muted"><?= e($a['excerpt']) ?></p>
          <span class="link">Baca selengkapnya <?= icon('arrow', 16) ?></span>
        </div>
      </a>
      <?php endforeach; ?>
      <?php if (!$all && !isset($lead)): ?><p class="muted">Belum ada artikel.</p><?php endif; ?>
    </div>
  </div>
</section>
<?php site_footer(); ?>
