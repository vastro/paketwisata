<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/card.php';
ensure_installed();

$slug = preg_replace('/\.html$/', '', $_GET['slug'] ?? '');
if ($slug === '' && PRETTY_URL) {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    $slug = preg_replace(['/\.html$/', '/^.*\//'], '', $path);
}
$p = get_package($slug);
if (!$p || $p['status'] !== 'publish') { http_response_code(404); header('Location: ' . u('index.php')); exit; }
$GLOBALS['current_pkg'] = $p;
$cid = $p['category_id'];
$others = rows("SELECT p.*, c.name AS cat_name, c.slug AS cat_slug, c.icon AS cat_icon FROM packages p JOIN categories c ON c.id = p.category_id
                WHERE p.category_id = ? AND p.id <> ? AND p.status = 'publish' ORDER BY p.sort, p.id LIMIT 3", [$cid, $p['id']]);
$done = $_SESSION['book_done'] ?? null; unset($_SESSION['book_done']);
$errs = $_SESSION['book_err'][0] ?? []; $oldb = $_SESSION['book_err'][1] ?? []; unset($_SESSION['book_err']);
$cat = ['name' => $p['cat_name'], 'slug' => $p['cat_slug']];
$lab = pkg_labels($p);
site_header($p['title'] . ' – ' . rupiah($p['price']), $p['excerpt'], 'kategori', 'has-mbar', ['title' => $p['meta_title'], 'desc' => $p['meta_desc'], 'image' => (preg_match('#^https?://#', img_url($p['image'])) ? '' : (SITE_URL !== '' ? img_url($p['image']) : ''))]);
?>
<section class="page-hero page-hero-sm">
  <img src="<?= img_url($p['image']) ?>" alt="" class="page-hero-bg">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= u() ?>">Beranda</a> <?= icon('chevron', 14, 'icon crumb-sep') ?> <a href="<?= e(cat_url($cat)) ?>"><?= e($cat['name']) ?></a> <?= icon('chevron', 14, 'icon crumb-sep') ?> <b><?= e($p['title']) ?></b></nav>
    <h1><?= e($p['title']) ?></h1>
    <p class="hero-meta">
      <span><?= icon('clock', 16) ?> <?= e($p['duration']) ?></span>
      <span><?= icon('map', 16) ?> <?= e($p['highlights']) ?></span>
    </p>
  </div>
</section>

<section class="section">
  <div class="wrap detail-grid">
    <div class="detail-main">
      <?php if ($done): ?>
      <div class="alert alert-success">
        <b><?= $lab['rental'] ? 'Permintaan sewa terkirim!' : 'Permintaan booking terkirim!' ?></b> Nomor referensi Anda: <b><?= e($done['code']) ?></b>.
        Admin akan menghubungi Anda melalui WhatsApp untuk konfirmasi jadwal dan pembayaran.
        <a class="btn btn-primary btn-sm" target="_blank" rel="noopener" href="<?= e(wa_link($done['wa'])) ?>">Konfirmasi via WhatsApp <?= icon('wa', 16) ?></a>
      </div>
      <?php endif; ?>

      <div class="prose">
        <h2><?= e($lab['desc']) ?></h2>
        <p class="lead muted"><?= e($p['excerpt']) ?></p>
        <?php if (trim((string)$p['article']) !== ''): ?>
        <div class="longtext collapsed" id="artikel-paket">
          <div class="longtext-body"><?= body_html(clean_html($p['article'])) ?></div>
          <button class="btn btn-outline btn-sm toggle-more" type="button" data-target="artikel-paket" aria-expanded="false">Selengkapnya <?= icon('chevron', 16) ?></button>
        </div>
        <?php endif; ?>
        <?php if ($p['highlights']): ?><p class="chips"><?php foreach (array_filter(array_map('trim', explode(',', $p['highlights']))) as $h): ?><span class="chip"><?= e($h) ?></span><?php endforeach; ?></p><?php endif; ?>

        <h2 id="rute"><?= e($lab['rute']) ?></h2>
        <?= lines_html($p['itinerary'] ?: '-') ?>

        <h2 id="harga"><?= e($lab['harga']) ?></h2>
        <?php if ($p['price_tiers']): ?>
        <div class="table-wrap"><table class="table">
          <?php foreach (preg_split('/\r\n|\r|\n/', trim($p['price_tiers'])) as $ln): if (strpos($ln, ':') === false) continue; [$a, $b] = explode(':', $ln, 2); ?>
          <tr><td><?= e(trim($a)) ?></td><td class="ta-r"><b><?= e(trim($b)) ?></b></td></tr>
          <?php endforeach; ?>
        </table></div>
        <?php endif; ?>
        <p class="muted small">Harga dapat berubah saat tanggal merah / libur nasional. Konfirmasi akhir melalui admin.</p>

        <div class="grid two-col-fs">
          <div>
            <h2>Termasuk</h2>
            <?= lines_html($p['includes'] ?: '-', 'list-check') ?>
          </div>
          <div>
            <h2>Tidak Termasuk</h2>
            <?= lines_html($p['excludes'] ?: '-', 'list-x') ?>
          </div>
        </div>

        <h2>Catatan</h2>
        <?= lines_html($p['notes'] ?: '-') ?>
      </div>
    </div>

    <aside class="detail-side">
      <div class="booking-card" id="booking">
        <small><?= $p['is_from'] ? 'Mulai dari' : e($lab['price_small']) ?></small>
        <div class="price price-lg"><?= rupiah($p['price']) ?> <span><?= price_unit($p['price_type']) ?></span></div>
        <div class="bc-meta">
          <span><?= icon('clock', 16) ?> <?= e($p['duration']) ?></span>
          <span><?= icon('users', 16) ?> <?= $lab['rental'] ? 'Termasuk sopir & BBM' : 'Private trip' ?></span>
        </div>
        <hr>
        <h3><?= e($lab['form']) ?></h3>
        <?php if ($errs): ?><div class="alert alert-danger"><?= e(implode(' ', $errs)) ?></div><?php endif; ?>
        <form method="post" action="<?= u('booking.php') ?>" class="form">
          <?= csrf_field() ?>
          <input type="hidden" name="package_id" value="<?= (int)$p['id'] ?>">
          <input type="hidden" name="landing" id="landing-input" value="">
          <label>Nama Lengkap<input name="name" required value="<?= e($oldb['name'] ?? '') ?>" placeholder="Nama Anda"></label>
          <div class="grid g2">
            <label>No. WhatsApp<input name="whatsapp" required inputmode="tel" value="<?= e($oldb['whatsapp'] ?? '') ?>" placeholder="08xxxxxxxxxx"></label>
            <label><?= e($lab['pax']) ?><input name="pax" type="number" min="1" max="99" required value="<?= e($oldb['pax'] ?? '2') ?>"></label>
          </div>
          <label><?= e($lab['date']) ?><input name="travel_date" type="date" required min="<?= date('Y-m-d', strtotime('+1 day')) ?>" value="<?= e($oldb['travel_date'] ?? '') ?>"></label>
          <label>Catatan (opsional)<textarea name="note" rows="3" placeholder="Request khusus, misal: hotel, tambahan destinasi"><?= e($oldb['note'] ?? '') ?></textarea></label>
          <button class="btn btn-primary btn-block" type="submit"><?= e($lab['submit']) ?> <?= icon('arrow', 18) ?></button>
        </form>
        <p class="small muted center">Belum ada pembayaran di tahap ini. Anda akan dihubungi admin.</p>
        <a class="btn btn-wa btn-block" data-src="Kartu Booking" data-item="<?= e($p['title']) ?>" target="_blank" rel="noopener" href="<?= e(wa_link('Halo, saya mau tanya ' . $lab['wa_msg'] . ' ' . ($lab['rental'] ? rental_item_name((string)$p['title']) : $p['title']) . ' (' . $p['duration'] . '). Apakah masih tersedia?')) ?>"><?= icon('wa', 18) ?> <?= e($lab['wa_tanya']) ?></a>
      </div>
      <div class="side-card">
        <?php if ($lab['rental']): ?>
        <b>Butuh armada lain?</b>
        <p class="small muted">Armada lain, rute antar-jemput, atau lepas kunci bisa diatur sesuai kebutuhan Anda.</p>
        <a class="btn btn-outline btn-sm" data-src="Kartu Booking – Custom" target="_blank" rel="noopener" href="<?= e(wa_link('Halo, saya ingin konsultasi sewa mobil di Jogja.')) ?>">Diskusikan</a>
        <?php else: ?>
        <b>Butuh rute custom?</b>
        <p class="small muted">Rute, hotel, dan durasi bisa disesuaikan dengan budget Anda.</p>
        <a class="btn btn-outline btn-sm" data-src="Kartu Booking – Custom" target="_blank" rel="noopener" href="<?= e(wa_link('Halo, saya ingin custom paket ' . $p['title'])) ?>">Diskusikan</a>
        <?php endif; ?>
      </div>
    </aside>
  </div>
</section>

<?php if ($others): ?>
<section class="section section-cream">
  <div class="wrap">
    <h2 class="mb"><?= e($lab['serupa']) ?></h2>
    <div class="grid cards-3">
      <?php foreach ($others as $o) pkg_card($o); ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php /* Bilah booking menempel di layar kecil */ ?>
<div class="mbar">
  <div><small><?= $p['is_from'] ? 'Mulai' : 'Harga' ?></small><b><?= rupiah($p['price']) ?></b><span><?= e(price_unit($p['price_type'])) ?></span></div>
  <a class="btn btn-primary" href="#booking"><?= e($lab['mbar']) ?> <?= icon('arrow', 16) ?></a>
  <a class="btn btn-wa" data-src="Bilah Booking Bawah" data-item="<?= e($p['title']) ?>" href="<?= e(wa_link('Halo, saya mau tanya ' . $lab['wa_msg'] . ' ' . ($lab['rental'] ? rental_item_name((string)$p['title']) : $p['title']))) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><?= icon('wa', 20) ?></a>
</div>
<?php site_footer(); ?>
