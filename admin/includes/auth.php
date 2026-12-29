<?php
/* Autentikasi admin */
require_once __DIR__ . '/../../includes/helpers.php';
require_once __DIR__ . '/../../includes/icons.php';

function current_user(): ?array {
    if (empty($_SESSION['admin_id'])) return null;
    return row("SELECT id, name, username, email, role FROM users WHERE id = ?", [$_SESSION['admin_id']]);
}
function require_login(): array {
    $u = current_user();
    if (!$u) redirect(u(ADMIN_PATH . '/login.php'));
    return $u;
}
