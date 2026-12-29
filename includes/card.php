<?php
/* Kartu paket wisata (dipakai di beranda & halaman kategori) */
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/icons.php';

function pkg_card(array $p): void {
    $cat = ['slug' => $p['cat_slug'] ?? '', 'name' => $p['cat_name'] ?? ''];
    if (!$cat['slug'] && isset($p['category_id'])) $cat = row('SELECT slug, name FROM categories WHERE id = ?', [$p['category_id']]) ?: $cat;
    $unit = price_unit($p['price_type']);
    ?>
<article class="card">
  <a class="card-media" href="<?= e(pkg_url($p)) ?>" tabindex="-1" aria-hidden="true">
    <img src="<?= img_url($p['image']) ?>" alt="<?= e($p['title']) ?>" loading="lazy" width="600" height="400">
    <span class="badge badge-light"><?= icon('clock', 14) ?> <?= e($p['duration']) ?></span>
  </a>
  <div class="card-body">
    <a class="card-cat" href="<?= e(cat_url($cat)) ?>"><?= e($cat['name']) ?></a>
    <h3 class="card-title"><a href="<?= e(pkg_url($p)) ?>"><?= e($p['title']) ?></a></h3>
    <p class="card-route"><?= icon('map', 15) ?> <?= e($p['highlights']) ?></p>
    <div class="card-foot">
      <div>
        <small><?= $p['is_from'] ? 'Mulai dari' : 'Harga' ?></small>
        <div class="price"><?= rupiah($p['price']) ?> <span>/<?= e(trim($unit, '/')) ?></span></div>
      </div>
      <a class="btn btn-primary btn-sm" href="<?= e(pkg_url($p)) ?>#booking">Book Now</a>
    </div>
  </div>
</article>
<?php }
