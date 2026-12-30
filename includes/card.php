<?php
/* Kartu paket wisata & armada rental (dipakai di beranda, kategori, detail).
   Fitur: ikon kategori, tombol Chat WhatsApp (tercatat di pelacakan), tampilan 2 kolom di ponsel. */
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/icons.php';

function pkg_card(array $p): void {
    $cat = ['slug' => $p['cat_slug'] ?? '', 'name' => $p['cat_name'] ?? '', 'icon' => $p['cat_icon'] ?? ''];
    if ((!$cat['slug'] || !$cat['icon']) && isset($p['category_id'])) {
        $c = row('SELECT slug, name, icon FROM categories WHERE id = ?', [$p['category_id']]);
        if ($c) $cat = array_merge($cat, array_filter($c, fn($v) => $v !== '' && $v !== null) ?: []);
    }
    $unit = price_unit($p['price_type']);
    $rental = is_rental_pkg($p);
    $lab = pkg_labels($p);
    $item = rental_item_name((string)$p['title']);
    $waMsg = $rental
        ? 'Halo, saya mau tanya sewa ' . $item . ' (' . rupiah($p['price']) . ' ' . trim($unit, '/') . '). Masih tersedia?'
        : 'Halo, saya mau tanya paket "' . $p['title'] . '" (' . rupiah($p['price']) . '). Apakah masih tersedia?';
    $waSrc = $rental ? 'Kartu Armada' : 'Kartu Paket';
    ?>
<article class="card">
  <a class="card-media" href="<?= e(pkg_url($p)) ?>" tabindex="-1" aria-hidden="true">
    <img src="<?= img_url($p['image']) ?>" alt="<?= e($p['title']) ?>" loading="lazy" width="600" height="400">
    <span class="badge badge-light"><?= icon('clock', 14) ?> <?= e($p['duration']) ?></span>
  </a>
  <div class="card-body">
    <a class="card-cat" href="<?= e(cat_url($cat)) ?>"><?= icon($cat['icon'] ?: 'sun', 14) ?><?= e($cat['name']) ?></a>
    <h3 class="card-title"><a href="<?= e(pkg_url($p)) ?>"><?= e($p['title']) ?></a></h3>
    <p class="card-route"><?= icon('map', 15) ?> <?= e($p['highlights']) ?></p>
    <div class="card-foot">
      <div>
        <small><?= $p['is_from'] ? 'Mulai dari' : 'Harga' ?></small>
        <div class="price"><?= rupiah($p['price']) ?> <span>/<?= e(trim($unit, '/')) ?></span></div>
      </div>
      <div class="card-actions">
        <a class="btn btn-wa btn-wa-icon btn-sm" data-src="<?= e($waSrc) ?>" data-item="<?= e($p['title']) ?>"
           href="<?= e(wa_link($waMsg)) ?>" target="_blank" rel="noopener"
           aria-label="Chat WhatsApp <?= e($p['title']) ?>" title="Chat WhatsApp"><?= icon('wa', 17) ?></a>
        <a class="btn btn-primary btn-sm" href="<?= e(pkg_url($p)) ?>#booking"><?= e($lab['book_btn']) ?></a>
      </div>
    </div>
  </div>
</article>
<?php }
