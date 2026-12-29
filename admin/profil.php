<?php
require_once __DIR__ . '/includes/ui.php';
$u = require_login();
$err = ''; $ok = '';
if (is_post() && isset($_POST['profil'])) {
    csrf_check();
    $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? '');
    if (mb_strlen($name) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Nama minimal 3 huruf dan email harus valid.';
    else { q("UPDATE users SET name = ?, email = ? WHERE id = ?", [$name, $email, $u['id']]); flash('Profil diperbarui.'); redirect(u(ADMIN_PATH . '/profil.php')); }
}
if (is_post() && isset($_POST['pass'])) {
    csrf_check();
    $old = (string)($_POST['old'] ?? ''); $a = (string)($_POST['new'] ?? ''); $b = (string)($_POST['new2'] ?? '');
    $me = row("SELECT password FROM users WHERE id = ?", [$u['id']]);
    if (!password_verify($old, $me['password'])) $err = 'Kata sandi lama salah.';
    elseif (mb_strlen($a) < 8) $err = 'Kata sandi baru minimal 8 karakter.';
    elseif ($a !== $b) $err = 'Konfirmasi kata sandi tidak sama.';
    else { q("UPDATE users SET password = ? WHERE id = ?", [password_hash($a, PASSWORD_DEFAULT), $u['id']]); flash('Kata sandi berhasil diganti.'); redirect(u(ADMIN_PATH . '/profil.php')); }
}
admin_header('Profil Admin', '');
?>
<div class="grid-2">
  <form method="post" class="form panel"><?= csrf_field() ?><input type="hidden" name="profil" value="1">
    <div class="panel-head"><h2>Data Profil</h2></div>
    <?= field('Nama', 'name', old('name', $u['name']), 'text', 'required') ?>
    <?= field('Username', 'username', $u['username'], 'text', 'readonly') ?>
    <?= field('Email', 'email', old('email', $u['email']), 'email', 'required') ?>
    <button class="btn btn-primary">Simpan Profil</button>
  </form>
  <form method="post" class="form panel"><?= csrf_field() ?><input type="hidden" name="pass" value="1">
    <div class="panel-head"><h2>Ubah Kata Sandi</h2></div>
    <?= field('Kata sandi lama', 'old', '', 'password', 'required autocomplete="current-password"') ?>
    <div class="form-grid">
      <?= field('Kata sandi baru (min. 8)', 'new', '', 'password', 'required minlength="8" autocomplete="new-password"') ?>
      <?= field('Ulangi kata sandi baru', 'new2', '', 'password', 'required autocomplete="new-password"') ?>
    </div>
    <button class="btn btn-primary">Ganti Kata Sandi</button>
  </form>
</div>
<?php admin_footer(); ?>
