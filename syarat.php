<?php
/* Halaman statis: Syarat & Ketentuan. Ditautkan dari footer (kolom Informasi). */
require_once __DIR__ . '/includes/header.php';
ensure_installed();

$GLOBALS['current_pkg'] = null;
$wa = wa_link('Halo ' . setting('site_name', APP_NAME) . ', saya ingin bertanya tentang syarat & ketentuan layanan.');
site_header('Syarat & Ketentuan', 'Syarat dan ketentuan pemesanan paket wisata Jogja, honeymoon, gathering, dan rental mobil di ' . setting('site_name') . ': pembayaran DP, pelunasan, perubahan jadwal, dan penggunaan situs.', 'syarat');
?>
<section class="page-hero page-hero-sm">
  <img src="<?= img_url('city.svg') ?>" alt="" class="page-hero-bg">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= u() ?>">Beranda</a> <?= icon('chevron', 14, 'icon crumb-sep') ?> <b>Syarat &amp; Ketentuan</b></nav>
    <h1>Syarat &amp; Ketentuan</h1>
    <p>Ringkasan ketentuan pemesanan dan penggunaan layanan <?= e(setting('site_name', APP_NAME)) ?>.</p>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="prose prose-wide">
      <h2>1. Layanan &amp; Pemesanan</h2>
      <p><?= e(setting('site_name', APP_NAME)) ?> menyediakan jasa perjalanan wisata di Yogyakarta dan sekitarnya: paket wisata (city tour, honeymoon, gathering, outbound) serta rental mobil. Semua perjalanan bersifat <b>private trip</b> — peserta hanyalah rombongan Anda.</p>
      <p>Pemesanan dilakukan melalui form pada halaman <a href="<?= u('kontak.php') ?>">Hubungi Kami</a> atau langsung melalui WhatsApp. Ketersediaan tanggal, harga akhir, dan jadwal keberangkatan baru bersifat final setelah dikonfirmasi oleh admin kami melalui WhatsApp.</p>

      <h2>2. Harga &amp; Itinerary</h2>
      <p>Harga yang tertera pada setiap halaman paket sudah transparan tanpa biaya tersembunyi. Komponen yang termasuk dan tidak termasuk dalam harga (transportasi, tiket masuk, konsumsi, sopir, dan lain-lain) tertulis jelas pada detail masing-masing paket.</p>
      <p>Rute dan itinerary dapat disesuaikan dengan kebutuhan rombongan Anda. Perubahan destinasi atau durasi dapat memengaruhi harga akhir dan akan dihitung ulang sebelum pemesanan disetujui.</p>

      <h2>3. Pembayaran</h2>
      <p>Pemesanan dikunci dengan uang muka (DP) sebesar <b>30%</b> untuk menjamin ketersediaan mobil, hotel, dan tiket. Pelunasan dilakukan saat hari H sebelum keberangkatan.</p>
      <p>Pembayaran ditujukan ke rekening resmi yang tertera pada halaman <a href="<?= u('kontak.php') ?>">Kontak</a> dan bagian footer situs ini. Mohon tidak mengirim pembayaran ke rekening lain yang bukan berasal dari tim kami.</p>

      <h2>4. Perubahan &amp; Pembatalan</h2>
      <p>Permohonan perubahan jadwal atau pembatalan disampaikan melalui WhatsApp kepada admin kami. Penyelesaian dilakukan berdasarkan kesepakatan bersama dengan mempertimbangkan kebijakan mitra kami (hotel, tiket, dan transportasi) yang telah dipesan untuk rombongan Anda.</p>

      <h2>5. Ketentuan Rental Mobil</h2>
      <p>Sewa mobil disertai sopir profesional yang memahami rute dan destinasi wisata Jogja. Untuk armada tertentu tersedia opsi lepas kunci dengan syarat &amp; ketentuan yang berlaku — silakan tanyakan ketersediaannya kepada admin kami.</p>

      <h2>6. Perubahan Ketentuan</h2>
      <p>Syarat &amp; ketentuan ini dapat diperbarui sewaktu-waktu mengikuti perkembangan layanan. Versi terbaru selalu berlaku sejak dipublikasikan pada halaman ini.</p>

      <h2>7. Hak Cipta</h2>
      <p>Seluruh konten, foto, dan materi pada situs ini dilindungi hak cipta <?= e(setting('site_name', APP_NAME)) ?>. Dilarang menyalin atau menggunakan ulang tanpa izin tertulis.</p>

      <div class="article-cta">
        <b>Ada pertanyaan tentang ketentuan ini?</b>
        <a class="btn btn-wa btn-sm" href="<?= e($wa) ?>" target="_blank" rel="noopener"><?= icon('wa', 18) ?> Chat WhatsApp</a>
        <a class="btn btn-primary btn-sm" href="<?= u('kontak.php') ?>">Hubungi Kami <?= icon('arrow', 16) ?></a>
      </div>
    </div>
  </div>
</section>
<?php site_footer(); ?>
