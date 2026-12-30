<?php
/* Editor Beranda: semua teks section beranda bisa diubah dari sini. */
require_once __DIR__ . '/includes/ui.php';
$u = require_login();
$err = '';

$icons = ['sun', 'moon', 'route', 'compass', 'heart', 'phone', 'mail', 'pin', 'wa', 'clock', 'users', 'car', 'calendar', 'check', 'map', 'star', 'shield', 'wallet', 'home', 'doc', 'layers', 'quote', 'eye', 'search'];

// Daftar field: [key, label, default, hint]
$textFields = [
    ['home_pkg_eyebrow', 'Label kecil section paket', 'Paket Wisata Jogja', ''],
    ['home_pkg_title', 'Judul section paket', 'Pilih Petualangan Anda', 'Ditampilkan di bawah slider beranda'],
    ['home_pkg_desc', 'Deskripsi section paket', 'Dari city tour satu hari, honeymoon, sampai gathering perusahaan, semua sudah termasuk transportasi, tiket, dan sopir.', ''],
    ['home_about_title', 'Judul Tentang Kami', '', 'Kosongkan untuk otomatis: Nama Situs, Tim Lokal yang Paham Jogja'],
    ['home_steps_eyebrow', 'Label kecil Cara Booking', 'Cara Booking', ''],
    ['home_steps_title', 'Judul Cara Booking', 'Liburan Tinggal Berangkat', ''],
    ['home_testi_eyebrow', 'Label kecil Testimoni', 'Testimoni', ''],
    ['home_testi_title', 'Judul Testimoni', '', 'Kosongkan untuk otomatis: Cerita Mereka Bersama Nama Situs'],
    ['home_art_eyebrow', 'Label kecil Artikel', 'Artikel Wisata', ''],
    ['home_art_title', 'Judul Artikel', 'Tips & Inspirasi Liburan', ''],
    ['home_faq_eyebrow', 'Label kecil FAQ', 'FAQ', ''],
    ['home_faq_title', 'Judul FAQ', 'Pertanyaan yang Sering Diajukan', 'Isi pertanyaannya di menu FAQ Beranda'],
    ['home_faq_desc', 'Deskripsi FAQ', 'Belum menemukan jawabannya? Chat WhatsApp kami, dibalas cepat setiap hari 07.00–21.00 WIB.', ''],
    ['home_cta_title', 'Judul CTA bawah beranda', 'Siap Jelajahi Jogja?', ''],
    ['home_cta_desc', 'Deskripsi CTA', 'Konsultasikan rute liburan Anda sekarang, gratis, tanpa harus booking dulu.', ''],
    ['home_cta_btn1', 'Teks tombol WhatsApp (CTA)', 'Chat WhatsApp', ''],
    ['home_cta_btn2', 'Teks tombol Hubungi Kami (CTA)', 'Hubungi Kami', ''],
];
$stats = [1 => 'Paket Wisata', 2 => 'Traveler Liburan', 3 => 'Rating Ulasan', 4 => 'Tahun Melayani'];
$statD = [1 => '', 2 => '12rb+', 3 => '4.9', 4 => '10'];
$featD = [
    ['shield', 'Terpercaya & Legal', 'Sudah berpengalaman lebih dari 10 tahun melayani wisatawan di Jogja dengan ratusan ulasan positif.'],
    ['wallet', 'Harga Transparan', 'Tidak ada biaya tersembunyi. Semua yang termasuk dan tidak termasuk tertulis jelas di setiap paket.'],
    ['users', 'Private Trip', 'Perjalanan hanya untuk Anda dan rombongan, bebas mengatur waktu dan tujuan.'],
    ['car', 'Sopir Profesional', 'Sopir lokal berpengalaman yang paham medan, sejarah, dan spot foto terbaik.'],
];
$stepD = [
    ['Pilih Paket', 'Tentukan paket sesuai durasi libur dan budget, atau minta rute custom.'],
    ['Isi Form / Chat', 'Isi form booking atau chat WhatsApp admin untuk konfirmasi jadwal.'],
    ['Bayar DP', 'DP 30% untuk mengunci mobil, hotel, dan tiket. Pelunasan saat hari H.'],
    ['Enjoy Jogja', 'Kami antar-jemput, Anda tinggal menikmati perjalanan bersama sopir kami.'],
];

if (is_post() && isset($_POST['save_home'])) {
    csrf_check();
    foreach ($textFields as $f) set_setting($f[0], mb_substr(trim($_POST[$f[0]] ?? ''), 0, 320));
    foreach ($stats as $i => $l) {
        set_setting("home_stat{$i}_n", mb_substr(trim($_POST["home_stat{$i}_n"] ?? ''), 0, 20));
        set_setting("home_stat{$i}_l", mb_substr(trim($_POST["home_stat{$i}_l"] ?? ''), 0, 40));
    }
    foreach ($featD as $i => $d) {
        $ic = trim($_POST["home_feat{$i}_icon"] ?? '');
        set_setting("home_feat{$i}_icon", in_array($ic, $icons, true) ? $ic : $d[0]);
        set_setting("home_feat{$i}_t", mb_substr(trim($_POST["home_feat{$i}_t"] ?? ''), 0, 80));
        set_setting("home_feat{$i}_d", mb_substr(trim($_POST["home_feat{$i}_d"] ?? ''), 0, 240));
    }
    foreach ($stepD as $i => $d) {
        set_setting("home_step{$i}_t", mb_substr(trim($_POST["home_step{$i}_t"] ?? ''), 0, 80));
        set_setting("home_step{$i}_d", mb_substr(trim($_POST["home_step{$i}_d"] ?? ''), 0, 240));
    }
    set_setting('home_faq_on', isset($_POST['home_faq_on']) ? '1' : '0');
    flash('Teks beranda disimpan.'); redirect(u(ADMIN_PATH . '/beranda.php'));
}

admin_header('Editor Beranda', 'beranda');
?>
<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post" class="form panel"><?= csrf_field() ?><input type="hidden" name="save_home" value="1">

  <div class="panel-head"><h2 class="sect-title"><?= icon('grid') ?> Angka Statistik (hero bawah slider)</h2></div>
  <div class="form-grid">
    <?php foreach ($stats as $i => $l): ?>
      <?= field("Statistik $i – angka", "home_stat{$i}_n", setting("home_stat{$i}_n", $statD[$i]), 'text', 'maxlength="20"', $i === 1 ? 'Kosongkan untuk otomatis = jumlah paket publish. Default lain: 12rb+, 4.9, 10' : '') ?>
      <?= field("Statistik $i – label", "home_stat{$i}_l", setting("home_stat{$i}_l", $l), 'text', 'maxlength="40"') ?>
    <?php endforeach; ?>
  </div>

  <div class="panel-head" style="margin-top:8px"><h2 class="sect-title"><?= icon('layers') ?> Section Paket Wisata</h2></div>
  <div class="form-grid">
    <?php foreach (array_slice($textFields, 0, 3) as $f): ?><?= field($f[1], $f[0], setting($f[0], $f[2]), 'text', 'maxlength="320"', $f[3]) ?><?php endforeach; ?>
  </div>

  <div class="panel-head" style="margin-top:8px"><h2 class="sect-title"><?= icon('home') ?> Section Tentang Kami</h2></div>
  <?= field($textFields[3][1], $textFields[3][0], setting($textFields[3][0], $textFields[3][2]), 'text', 'maxlength="120"', $textFields[3][3]) ?>
  <div class="form-grid">
    <?php foreach ($featD as $i => $d): $n = $i + 1; ?>
    <div class="field"><span><b>Keunggulan <?= $n ?></b></span>
      <div class="swatches" style="margin-bottom:6px">
        <select name="home_feat<?= $n ?>_icon" style="padding:10px 12px;border:1px solid var(--line);border-radius:12px;font:inherit">
          <?php foreach ($icons as $ic): ?><option value="<?= $ic ?>" <?= setting("home_feat{$n}_icon", $d[0]) === $ic ? 'selected' : '' ?>><?= e($ic) ?></option><?php endforeach; ?>
        </select>
        <input type="text" name="home_feat<?= $n ?>_t" value="<?= e(setting("home_feat{$n}_t", $d[1])) ?>" maxlength="80" placeholder="Judul keunggulan" style="flex:1;padding:10px 12px;border:1px solid var(--line);border-radius:12px;font:inherit">
      </div>
      <textarea name="home_feat<?= $n ?>_d" rows="2" maxlength="240" placeholder="Deskripsi keunggulan" style="width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:12px;font:inherit"><?= e(setting("home_feat{$n}_d", $d[2])) ?></textarea>
    </div>
    <?php endforeach; ?>
  </div>
  <p class="small muted">Teks utama Tentang Kami diatur di <a href="pengaturan.php">Pengaturan &rarr; Identitas & Kontak &rarr; "Tentang Kami (beranda)"</a>.</p>

  <div class="panel-head" style="margin-top:8px"><h2 class="sect-title"><?= icon('check') ?> Section Cara Booking</h2></div>
  <div class="form-grid">
    <?php foreach (array_slice($textFields, 4, 2) as $f): ?><?= field($f[1], $f[0], setting($f[0], $f[2]), 'text', 'maxlength="320"', $f[3]) ?><?php endforeach; ?>
  </div>
  <div class="form-grid">
    <?php foreach ($stepD as $i => $d): $n = $i + 1; ?>
    <div class="field"><span><b>Langkah <?= $n ?></b></span>
      <input type="text" name="home_step<?= $n ?>_t" value="<?= e(setting("home_step{$n}_t", $d[0])) ?>" maxlength="80" placeholder="Judul langkah" style="width:100%;margin-bottom:6px;padding:10px 12px;border:1px solid var(--line);border-radius:12px;font:inherit">
      <textarea name="home_step<?= $n ?>_d" rows="2" maxlength="240" placeholder="Deskripsi langkah" style="width:100%;padding:10px 12px;border:1px solid var(--line);border-radius:12px;font:inherit"><?= e(setting("home_step{$n}_d", $d[1])) ?></textarea>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="panel-head" style="margin-top:8px"><h2 class="sect-title"><?= icon('quote') ?> Section Testimoni</h2></div>
  <div class="form-grid">
    <?php foreach (array_slice($textFields, 6, 2) as $f): ?><?= field($f[1], $f[0], setting($f[0], $f[2]), 'text', 'maxlength="120"', $f[3]) ?><?php endforeach; ?>
  </div>

  <div class="panel-head" style="margin-top:8px"><h2 class="sect-title"><?= icon('doc') ?> Section Artikel</h2></div>
  <div class="form-grid">
    <?php foreach (array_slice($textFields, 8, 2) as $f): ?><?= field($f[1], $f[0], setting($f[0], $f[2]), 'text', 'maxlength="120"', $f[3]) ?><?php endforeach; ?>
  </div>

  <div class="panel-head" style="margin-top:8px"><h2 class="sect-title"><?= icon('msg') ?> Section FAQ (beranda)</h2></div>
  <div class="field"><span>Tampilkan</span>
    <label class="check"><input type="checkbox" name="home_faq_on" <?= setting('home_faq_on', '1') === '1' ? 'checked' : '' ?>> Tampilkan daftar FAQ di beranda (isi pertanyaannya di menu <a href="faq.php">FAQ Beranda</a>)</label>
  </div>
  <div class="form-grid">
    <?php foreach (array_slice($textFields, 10, 3) as $f): ?><?= field($f[1], $f[0], setting($f[0], $f[2]), $f[0] === 'home_faq_desc' ? 'textarea' : 'text', $f[0] === 'home_faq_desc' ? 'rows="2" maxlength="320"' : 'maxlength="120"', $f[3]) ?><?php endforeach; ?>
  </div>

  <div class="panel-head" style="margin-top:8px"><h2 class="sect-title"><?= icon('wa') ?> Banner CTA Bawah Beranda</h2></div>
  <div class="form-grid">
    <?php foreach (array_slice($textFields, 13) as $f): ?><?= field($f[1], $f[0], setting($f[0], $f[2]), 'text', 'maxlength="120"', $f[3]) ?><?php endforeach; ?>
  </div>

  <div class="actions"><button class="btn btn-primary">Simpan Teks Beranda</button></div>
</form>
<?php admin_footer(); ?>
