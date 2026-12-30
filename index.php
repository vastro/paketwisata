<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/card.php';
ensure_installed();
$GLOBALS['no_flashes'] = true;

$slides = rows("SELECT * FROM slides WHERE status = 1 ORDER BY sort, id");
$cats = categories();
$featured = rows("SELECT p.*, c.name AS cat_name, c.slug AS cat_slug, c.icon AS cat_icon FROM packages p JOIN categories c ON c.id = p.category_id
                 WHERE p.status = 'publish' AND p.featured = 1 ORDER BY p.sort, p.id");
$byCat = [];
foreach ($cats as $c) $byCat[$c['id']] = ['cat' => $c, 'items' => []];
foreach ($featured as $p) $byCat[$p['category_id']]['items'][] = $p;
$arts = rows("SELECT * FROM articles WHERE status = 'publish' ORDER BY created_at DESC LIMIT 3");
$testi = rows("SELECT * FROM testimonials WHERE status = 1 ORDER BY sort, id LIMIT 8");
$countPkg = (int)val("SELECT COUNT(*) FROM packages WHERE status = 'publish'");
$stats = [
    [$countPkg, 'Paket Wisata'],
    ['12rb+', 'Traveler Liburan'],
    ['4.9', 'Rating Ulasan'],
    ['10', 'Tahun Melayani'],
];
$why = [
    ['icon' => 'shield', 't' => 'Terpercaya & Legal', 'd' => 'Sudah berpengalaman lebih dari 10 tahun melayani wisatawan di Jogja dengan ratusan ulasan positif.'],
    ['icon' => 'wallet', 't' => 'Harga Transparan', 'd' => 'Tidak ada biaya tersembunyi. Semua yang termasuk dan tidak termasuk tertulis jelas di setiap paket.'],
    ['icon' => 'users', 't' => 'Private Trip', 'd' => 'Perjalanan hanya untuk Anda dan rombongan, bebas mengatur waktu dan tujuan.'],
    ['icon' => 'car', 't' => 'Sopir Profesional', 'd' => 'Sopir lokal berpengalaman yang paham medan, sejarah, dan spot foto terbaik.'],
];
site_header('index', setting('meta_desc'), 'beranda', 'page-home');
?>
<section class="hero" id="hero">
  <div class="slides">
    <?php $first = true; foreach ($slides as $s): ?>
    <div class="slide <?= $first ? 'is-active' : '' ?>" style="--bg:url('<?= img_url($s['image']) ?>')">
      <div class="slide-overlay"></div>
      <div class="wrap slide-in">
        <span class="eyebrow light"><?= e($s['eyebrow']) ?></span>
        <?php if ($first): ?><h1><?= e($s['title']) ?></h1><?php else: ?><p class="h1"><?= e($s['title']) ?></p><?php endif; ?>
        <p><?= e($s['subtitle']) ?></p>
        <div class="btn-row">
          <?php $link = $s['button_link'] ?: 'paket-wisata-1-hari.html'; $href = str_starts_with($link, '#') ? u($link) : (preg_match('#^https?://#', $link) ? $link : u(preg_match('/\.(html|php)$/', $link) ? $link : $link . '.html')); ?>
          <a class="btn btn-primary" href="<?= e($href) ?>"><?= e($s['button_text'] ?: 'Lihat Paket') ?> <?= icon('arrow', 18) ?></a>
          <a class="btn btn-ghost" data-src="Slider Beranda" href="<?= e(wa_link('Halo ' . setting('site_name') . ', saya ingin konsultasi paket wisata Jogja.')) ?>" target="_blank" rel="noopener"><?= icon('wa', 18) ?> Konsultasi Gratis</a>
        </div>
      </div>
    </div>
    <?php $first = false; endforeach; ?>
  </div>
  <div class="wrap hero-foot">
    <div class="dots" role="tablist" aria-label="Slide">
      <?php foreach ($slides as $i => $s): ?><button class="dot <?= $i === 0 ? 'active' : '' ?>" data-slide="<?= $i ?>" aria-label="Slide <?= $i + 1 ?>"></button><?php endforeach; ?>
    </div>
    <div class="hero-stats">
      <?php foreach ($stats as [$n, $l]): ?><div><b><?= e($n) ?></b><span><?= e($l) ?></span></div><?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-tight">
  <div class="wrap">
    <div class="quickcats">
      <?php foreach ($cats as $c): ?>
      <a class="quickcat" href="<?= e(cat_url($c)) ?>"><?= icon($c['icon'], 22) ?><span><?= e($c['name']) ?></span><?= icon('arrow', 18, 'icon icon-end') ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section join-top" id="paket">
  <div class="wrap">
    <div class="sec-head">
      <div>
        <span class="eyebrow">Paket Wisata Jogja</span>
        <h2>Pilih Petualangan Anda</h2>
      </div>
      <p class="muted">Dari city tour satu hari, honeymoon, sampai gathering perusahaan, semua sudah termasuk transportasi, tiket, dan sopir.</p>
    </div>
    <div class="tabs" role="tablist">
      <?php $i = 0; foreach ($byCat as $g): if (!$g['items']) continue; ?>
      <button class="tab <?= $i === 0 ? 'active' : '' ?>" data-tab="<?= (int)$g['cat']['id'] ?>" role="tab"><?= e($g['cat']['name']) ?></button>
      <?php $i++; endforeach; ?>
    </div>
    <?php $i = 0; foreach ($byCat as $cid => $g): if (!$g['items']) continue; ?>
    <div class="tab-panel <?= $i === 0 ? 'active' : '' ?>" data-panel="<?= (int)$cid ?>">
      <div class="grid cards-3">
        <?php foreach ($g['items'] as $p) pkg_card($p); ?>
      </div>
      <div class="center mt">
        <a class="btn btn-outline" href="<?= e(cat_url($g['cat'])) ?>">Lihat Semua <?= e($g['cat']['name']) ?> <?= icon('arrow', 18) ?></a>
      </div>
    </div>
    <?php $i++; endforeach; ?>
  </div>
</section>

<section class="section section-cream" id="why">
  <div class="wrap two-col">
    <div class="about-media">
      <img src="<?= img_url('about.jpg') ?>" alt="Senja di pantai Yogyakarta" loading="lazy" width="700" height="520">
      <div class="about-badge"><b>10+</b><span>Tahun<br>melayani</span></div>
    </div>
    <div>
      <span class="eyebrow">Tentang Kami</span>
      <h2><?= e(setting('site_name')) ?>, Tim Lokal yang Paham Jogja</h2>
      <p class="lead muted"><?= e(setting('about')) ?></p>
      <div class="grid feat-grid">
        <?php foreach ($why as $w): ?>
        <div class="feat"><?= icon($w['icon'], 26) ?><b><?= e($w['t']) ?></b><p><?= e($w['d']) ?></p></div>
        <?php endforeach; ?>
      </div>
      <a class="btn btn-primary mt" data-src="Tentang Kami – Custom" href="<?= e(wa_link('Halo, saya ingin custom paket wisata Jogja.')) ?>" target="_blank" rel="noopener">Request Paket Custom</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="sec-head center">
      <span class="eyebrow">Cara Booking</span>
      <h2>Liburan Tinggal Berangkat</h2>
    </div>
    <ol class="steps">
      <li><span>01</span><b>Pilih Paket</b><p>Tentukan paket sesuai durasi libur dan budget, atau minta rute custom.</p></li>
      <li><span>02</span><b>Isi Form / Chat</b><p>Isi form booking atau chat WhatsApp admin untuk konfirmasi jadwal.</p></li>
      <li><span>03</span><b>Bayar DP</b><p>DP 30% untuk mengunci mobil, hotel, dan tiket. Pelunasan saat hari H.</p></li>
      <li><span>04</span><b>Enjoy Jogja</b><p>Kami antar-jemput, Anda tinggal menikmati perjalanan bersama sopir kami.</p></li>
    </ol>
  </div>
</section>

<section class="section section-dark">
  <div class="wrap">
    <div class="sec-head center light">
      <span class="eyebrow light">Testimoni</span>
      <h2>Cerita Mereka Bersama <?= e(setting('site_name')) ?></h2>
    </div>
    <div class="testi-track" id="testi-track">
      <?php foreach ($testi as $t): ?>
      <figure class="testi">
        <div class="stars"><?php for ($k = 1; $k <= 5; $k++) echo icon('star', 16, 'icon star' . ($k <= $t['rating'] ? ' on' : ' off')); ?></div>
        <blockquote>&ldquo;<?= e($t['text']) ?>&rdquo;</blockquote>
        <figcaption><b><?= e($t['name']) ?></b><span><?= e($t['city']) ?></span></figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
    <div class="center"><a class="btn btn-outline light" data-src="Section Testimoni" href="<?= e(wa_link('Halo, saya mau bikin testimoni / bertanya.')) ?>" target="_blank" rel="noopener">Bertanya via WhatsApp</a></div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="sec-head">
      <div><span class="eyebrow">Artikel Wisata</span><h2>Tips &amp; Inspirasi Liburan</h2></div>
      <a class="btn btn-outline" href="<?= u(PRETTY_URL ? 'artikel.html' : 'blog.php') ?>">Semua Artikel</a>
    </div>
    <div class="grid cards-3 postgrid">
      <?php foreach ($arts as $a): ?>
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
    </div>
  </div>
</section>

<section class="section section-tight join-top">
  <div class="wrap">
    <div class="cta-band">
      <div>
        <h2>Siap Jelajahi Jogja?</h2>
        <p>Konsultasikan rute liburan Anda sekarang, gratis, tanpa harus booking dulu.</p>
      </div>
      <div class="btn-row">
        <a class="btn btn-primary" data-src="CTA Bawah Beranda" href="<?= e(wa_link('Halo ' . setting('site_name') . ', saya mau tanya paket wisata.')) ?>" target="_blank" rel="noopener"><?= icon('wa', 18) ?> Chat WhatsApp</a>
        <a class="btn btn-ghost" href="<?= u('kontak.php') ?>">Hubungi Kami</a>
      </div>
    </div>
  </div>
</section>
<?php site_footer(); ?>
