<?php
require_once __DIR__ . '/includes/header.php';
ensure_installed();

$errors = []; $sent = false;
if (is_post()) {
    csrf_check();
    $d = ['name' => trim($_POST['name'] ?? ''), 'email' => trim($_POST['email'] ?? ''), 'phone' => trim($_POST['phone'] ?? ''),
          'subject' => trim($_POST['subject'] ?? ''), 'body' => trim($_POST['body'] ?? '')];
    if (mb_strlen($d['name']) < 3) $errors[] = 'Nama minimal 3 huruf.';
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
    if (mb_strlen($d['body']) < 10) $errors[] = 'Pesan minimal 10 karakter.';
    if ($errors) $_SESSION['contact_old'] = $d;
    else {
        q("INSERT INTO messages (name, email, phone, subject, body) VALUES (?,?,?,?,?)", [$d['name'], $d['email'], $d['phone'], mb_substr($d['subject'], 0, 160), mb_substr($d['body'], 0, 2000)]);
        track_event('kontak', 'form', $d['subject'], $d['name'] . ' — ' . $d['phone'], (string)($_SERVER['HTTP_REFERER'] ?? ''), (string)($_POST['landing'] ?? ''));
        $sent = true; unset($_SESSION['contact_old']);
        redirect(u('kontak.php') . '?sent=1');
    }
}
if (isset($_GET['sent'])) $sent = true;
$old = $_SESSION['contact_old'] ?? []; unset($_SESSION['contact_old']);
$GLOBALS['current_pkg'] = null;
site_header('Kontak Kami', 'Hubungi ' . setting('site_name') . ' untuk pemesanan paket wisata Jogja, rental mobil, dan sewa jeep. Telepon, WhatsApp, atau form kontak.', 'kontak');
?>
<section class="page-hero page-hero-sm">
  <img src="<?= img_url('city.svg') ?>" alt="" class="page-hero-bg">
  <div class="wrap">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= u() ?>">Beranda</a> <?= icon('chevron', 14, 'icon crumb-sep') ?> <b>Kontak</b></nav>
    <h1>Hubungi Kami</h1>
    <p>Tim kami siap membantu setiap hari pukul 07.00 – 21.00 WIB.</p>
  </div>
</section>

<section class="section">
  <div class="wrap two-col-kontak">
    <div>
      <?php if ($sent): ?>
      <div class="alert alert-success"><b>Pesan terkirim!</b> Terima kasih sudah menghubungi <?= e(setting('site_name')) ?>. Kami akan membalas secepatnya.</div>
      <script>if (location.search) history.replaceState(null, '', '<?= u('kontak.php') ?>');</script>
      <?php endif; ?>
      <div class="prose">
        <h2>Kirim Pesan</h2>
        <?php if ($errors): ?><div class="alert alert-danger"><?= e(implode(' ', $errors)) ?></div><?php endif; ?>
        <form method="post" class="form">
          <input type="hidden" name="landing" id="landing-input" value="">
          <?= csrf_field() ?>
          <div class="grid g2">
            <label>Nama Lengkap<input name="name" required value="<?= e($old['name'] ?? '') ?>"></label>
            <label>Email<input name="email" type="email" required value="<?= e($old['email'] ?? '') ?>"></label>
          </div>
          <div class="grid g2">
            <label>No. HP / WhatsApp<input name="phone" inputmode="tel" value="<?= e($old['phone'] ?? '') ?>"></label>
            <label>Subjek<select name="subject">
              <option>Pemesanan Paket Wisata</option><option>Paket Honeymoon</option><option>Rental Mobil / Jeep</option><option>Family Gathering / Rombongan</option><option>Lainnya</option>
            </select></label>
          </div>
          <label>Pesan<textarea name="body" rows="5" required placeholder="Ceritakan kebutuhan Anda: tanggal, jumlah orang, destinasi"><?= e($old['body'] ?? '') ?></textarea></label>
          <button class="btn btn-primary" type="submit">Kirim Pesan <?= icon('arrow', 18) ?></button>
        </form>
      </div>
    </div>
    <aside class="detail-side">
      <div class="side-card">
        <b>Kontak Langsung</b>
        <ul class="clist">
          <li><?= icon('wa', 18) ?><a target="_blank" rel="noopener" href="<?= e(wa_link('Halo ' . setting('site_name'))) ?>">WhatsApp: <?= e(setting('whatsapp')) ?></a></li>
          <li><?= icon('phone', 18) ?><a href="tel:<?= e(preg_replace('/\D/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a></li>
          <li><?= icon('mail', 18) ?><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></li>
          <li><?= icon('pin', 18) ?><span><?= e(setting('address')) ?></span></li>
        </ul>
        <div class="mt"><a class="btn btn-wa btn-block" target="_blank" rel="noopener" href="<?= e(wa_link('Halo ' . setting('site_name'))) ?>">Chat Sekarang</a></div>
      </div>
      <?php if (setting('bank')): ?>
      <div class="side-card"><b>Rekening Pembayaran</b><p class="small muted"><?= nl2br(e(setting('bank'))) ?></p></div>
      <?php endif; ?>
    </aside>
  </div>
</section>

<?php if (setting('maps_embed')): ?>
<div class="map-wrap"><?= setting('maps_embed') ?></div>
<?php endif; ?>
<?php site_footer(); ?>
