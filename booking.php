<?php
/* Proses form booking: validasi -> simpan -> kembali ke halaman paket */
require_once __DIR__ . '/includes/helpers.php';
if (!is_post()) redirect(u());

csrf_check();
$pid = (int)($_POST['package_id'] ?? 0);
$p = row("SELECT p.*, c.slug AS cat_slug FROM packages p JOIN categories c ON c.id = p.category_id WHERE p.id = ? AND p.status = 'publish'", [$pid]);
if (!$p) { http_response_code(404); exit('Paket tidak ditemukan.'); }

$back = pkg_url($p) . '#booking';
$errors = [];
$data = [
    'name' => trim($_POST['name'] ?? ''), 'whatsapp' => trim($_POST['whatsapp'] ?? ''),
    'pax' => (int)($_POST['pax'] ?? 1), 'travel_date' => trim($_POST['travel_date'] ?? ''),
    'note' => trim($_POST['note'] ?? ''),
];
// honeypot anti spam
if (!empty($_POST['website'])) redirect($back);

if (mb_strlen($data['name']) < 3) $errors[] = 'Nama minimal 3 huruf.';
$wa = preg_replace('/\D/', '', $data['whatsapp']);
if (str_starts_with($wa, '0')) $wa = '62' . substr($wa, 1);
if (strlen($wa) < 9) $errors[] = 'Nomor WhatsApp tidak valid.';
if ($data['pax'] < 1 || $data['pax'] > 99) $errors[] = 'Jumlah peserta 1–99 orang.';
if (!$data['travel_date'] || strtotime($data['travel_date']) < strtotime(date('Y-m-d'))) $errors[] = 'Tanggal berangkat minimal besok.';
if ($errors) { $_SESSION['book_err'] = [$errors, $data]; redirect($back); }

$code = 'SW-' . date('Ymd') . '-' . str_pad((string)((int)val('SELECT COUNT(*) FROM bookings') + 1), 4, '0', STR_PAD_LEFT);
$i = 1; $c = $code;
while (row("SELECT id FROM bookings WHERE code = ?", [$c])) { $c = $code . '-' . ++$i; }
$code = $c;

q("INSERT INTO bookings (package_id, code, name, phone, whatsapp, email, travel_date, pax, note, status) VALUES (?,?,?,?,?,?,?,?,?,'baru')", [
    $pid, $code, $data['name'], $data['whatsapp'], $wa, '', $data['travel_date'], $data['pax'], mb_substr($data['note'], 0, 1000),
]);

track_event('booking', 'form', $p['title'], $code . ' — ' . $data['name'] . ' (' . $data['pax'] . ' org)', (string)($_SERVER['HTTP_REFERER'] ?? ''), (string)($_POST['landing'] ?? ''));
$_SESSION['book_done'] = ['code' => $code, 'wa' => "Halo, saya {$data['name']} sudah booking paket \"{$p['title']}\" dengan nomor referensi $code. Mohon diproses ya."];
redirect($back);
