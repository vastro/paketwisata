<?php
/* Halaman login admin */
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../includes/icons.php';
if (current_user()) redirect(u(ADMIN_PATH . '/index.php'));
$error = '';
if (is_post()) {
    csrf_check();
    $un = trim($_POST['username'] ?? '');
    $pw = (string)($_POST['password'] ?? '');
    $_SESSION['login_try'] = ($_SESSION['login_try'] ?? 0) + 1;
    if ($_SESSION['login_try'] > 8) { $error = 'Terlalu banyak percobaan. Tunggu 15 menit lalu coba lagi.'; sleep(2); }
    else {
        $user = row("SELECT * FROM users WHERE username = ? OR email = ?", [$un, $un]);
        if ($user && password_verify($pw, $user['password'])) {
            unset($_SESSION['login_try']);
            session_regenerate_id(true);
            $_SESSION['csrf'] = bin2hex(random_bytes(16));
            $_SESSION['admin_id'] = (int)$user['id'];
            redirect(u(ADMIN_PATH . '/index.php'));
        }
        $error = 'Username atau kata sandi salah.';
        sleep(1);
    }
}
$site = setting('site_name', APP_NAME);
header('X-Robots-Tag: noindex');
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow"><title>Masuk · Admin <?= e($site) ?></title>
<link rel="icon" href="<?= u('assets/favicon.svg') ?>" type="image/svg+xml">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= u('assets/admin.css') ?><?= '?v=' . @filemtime(__DIR__ . '/../assets/admin.css') ?>">
</head>
<body class="login-body">
<div class="login">
  <div class="login-art">
    <span class="brand-mark big"><?= icon('compass', 30) ?></span>
    <h2><?= e($site) ?></h2>
    <p>Dashboard admin: kelola paket wisata, booking, artikel, dan pesan masuk dari satu tempat.</p>
  </div>
  <form class="login-form" method="post">
    <h1>Selamat Datang Kembali</h1>
    <p class="muted">Masuk untuk mengelola website</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?= csrf_field() ?>
    <label>Username atau Email<input name="username" required autofocus autocomplete="username"></label>
    <label>Kata Sandi<div class="pw"><input id="password" name="password" type="password" required autocomplete="current-password"><button type="button" id="togglePass" aria-label="Tampilkan kata sandi"><?= icon('eye', 18) ?></button></div></label>
    <button class="btn btn-primary btn-block" type="submit">Masuk</button>
    <p class="small muted center"><a href="<?= u() ?>">&larr; Kembali ke website</a></p>
  </form>
</div>
<script>document.getElementById('togglePass').addEventListener('click',function(){var i=document.getElementById('password');i.type=i.type==='password'?'text':'password'});</script>
</body>
</html>
