<?php
/* Endpoint pelacakan: mencatat klik tombol WhatsApp dari halaman publik.
   Dipanggil assets/app.js via sendBeacon (POST). Tidak menampilkan apa pun. */
require_once __DIR__ . '/includes/helpers.php';
header('X-Content-Type-Options: nosniff');
if (!is_post()) { http_response_code(405); exit; }
if (setting('track_wa', '1') !== '1') { http_response_code(204); exit; }

$raw = file_get_contents('php://input');
$d = json_decode((string)$raw, true);
if (!is_array($d)) $d = $_POST;
$src  = trim((string)($d['source'] ?? ''));   // nama tombol, mis. "Chat Admin"
$item = trim((string)($d['item'] ?? ''));     // judul paket / kategori
$msg  = trim((string)($d['msg'] ?? ''));      // teks pesan WhatsApp
$page = trim((string)($d['page'] ?? ''));     // URL halaman tempat klik terjadi
$land = trim((string)($d['landing'] ?? ''));  // halaman pertama + gclid/utm
if ($page === '' || !preg_match('#^https?://#i', $page)) $page = (string)($_SERVER['HTTP_REFERER'] ?? '');
$host = strtolower((string)parse_url($page, PHP_URL_HOST) ?: '');
$self = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
if ($host !== '' && $self !== '' && $host !== preg_replace('/:\d+$/', '', $self)) { http_response_code(403); exit; } // hanya dari situs sendiri
$page = preg_replace('#^https?://[^/]+#i', '', $page); // simpan path saja

$ok = track_event('wa', $src, $item, $msg, $page, $land);
http_response_code($ok ? 204 : 500);
