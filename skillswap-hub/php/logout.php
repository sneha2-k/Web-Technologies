<?php
/* ============================================================
   SkillSwap Hub — Logout Handler
   File: php/logout.php
   Description: Destroys the session and clears cookies,
                then redirects the user to the home page.
   ============================================================ */

require_once 'config.php';

/* ── Unset all session variables ─────────────────────────── */
$_SESSION = [];

/* ── Destroy the session cookie ─────────────────────────── */
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), '',
        [
            'expires'  => time() - 3600,
            'path'     => $params['path'],
            'domain'   => $params['domain'],
            'secure'   => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => 'Lax'
        ]
    );
}

/* ── Delete the welcome name cookie ─────────────────────── */
setcookie('ss_user_name', '', [
    'expires'  => time() - 3600,
    'path'     => '/',
    'secure'   => false,
    'httponly' => false,
    'samesite' => 'Lax'
]);

/* ── Destroy the session ─────────────────────────────────── */
session_destroy();

/* ── Redirect to home with a goodbye message ────────────── */
header('Location: ../index.html');
exit();
