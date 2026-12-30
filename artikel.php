<?php
require_once __DIR__ . '/includes/header.php';
ensure_installed();

$slug = preg_replace('/\.html$/', '', $_GET['slug'] ?? '');
if ($slug === '' && PRETTY_URL) {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    $slug = preg_replace(['/\.html$/', '/^.*\//'], '', $path);
}
$a = row("SELECT * FROM articles WHERE slug = ?", [$slug]);
if (!$a || $a['status'] !== 'publish') { http_response_code(404); header('Location: ' . u('index.php')); exit; }
q("UPDATE articles SET views = views + 1 WHERE id = ?", [$a['id']]);
$more = rows("SELECT * FROM articles WHERE id <> ? AND status = 'publish' ORDER BY created_at DESC LIMIT 3", [$a['id']]);
$GLOBALS['current_pkg'] = null;
site_header($a['title'], $a['excerpt'], 'artikel');
?>
<section class="page-hero page-hero-sm">
  <img src="<?= img_url($a['image']) ?>" alt="" class="page-hero-bg">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= u() ?>">Beranda</a> <?= icon('chevron', 14, 'icon crumb-sep') ?> <a href="<?= u(PRETTY_URL ? 'artikel.html' : 'blog.php') ?>">Artikel</a> <?= icon('chevron', 14, 'icon crumb-sep') ?> <b><?= e($a['title']) ?></b></nav>
    <h1><?= e($a['title']) ?></h1>
    <p class="hero-meta"><span><?= icon('calendar', 16) ?> <?= e(tanggal($a['created_at'])) ?></span><span><?= icon('users', 16) ?> <?= e($a['author']) ?></span><span><?= icon('eye', 16) ?> <?= (int)$a['views'] + 1 ?> dibaca</span></p>
  </div>
</section>

<section class="section">
  <div class="wrap article-grid">
    <article class="prose prose-wide">
      <?= body_html(clean_html($a['body'])) ?>
      <div class="article-cta">
        <b>Ingin merasakannya langsung?</b>
        <a class="btn btn-primary btn-sm" href="<?= u('#paket') ?>">Lihat Paket Wisata <?= icon('arrow', 16) ?></a>
      </div>
    </article>
    <aside class="detail-side">
      <div class="side-card">
        <b>Konsultasi Liburan</b>
        <p class="small muted">Tanya rute, harga, atau jadwal langsung ke admin kami.</p>
        <a class="btn btn-wa btn-block" data-src="Sidebar Artikel" data-item="<?= e($a['title']) ?>" target="_blank" rel="noopener" href="<?= e(wa_link('Halo, saya baca artikel "' . $a['title'] . '" dan mau bertanya.')) ?>"><?= icon('wa', 18) ?> Chat WhatsApp</a>
      </div>
      <?php if ($more): ?>
      <div class="side-card">
        <b>Artikel Lainnya</b>
        <?php foreach ($more as $m): ?><a class="side-link" href="<?= e(art_url($m)) ?>"><?= e($m['title']) ?></a><?php endforeach; ?>
      </div>
      <?php endif; ?>
    </aside>
  </div>
</section>
<?php site_footer(); ?>
