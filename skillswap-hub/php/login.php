<?php
/* ============================================================
   SkillSwap Hub — Login Handler
   File: php/login.php
   Method: POST
   Description: Validates credentials, starts session,
                sets a remember-me cookie, then redirects
                to the user dashboard.
   ============================================================ */

require_once 'config.php';

/* ── Only accept POST ────────────────────────────────────── */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../login.php', 'error', 'Invalid request method.');
}

/* ── CSRF Protection ─────────────────────────────────────── */
$csrf = $_POST['csrf_token'] ?? '';
if (!validateCSRF($csrf)) {
    redirect('../login.php', 'error', 'Security check failed. Please try again.');
}

/* ── Collect input ───────────────────────────────────────── */
$email    = sanitize($_POST['email']    ?? '');
$password =          $_POST['password'] ?? '';
$remember =          isset($_POST['remember']) ? true : false;

/* ── Basic validation ────────────────────────────────────── */
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirect('../login.php', 'error', 'Please enter a valid email address.');
}

if (empty($password)) {
    redirect('../login.php', 'error', 'Password is required.');
}

/* ── Fetch user by email ─────────────────────────────────── */
$stmt = $conn->prepare(
    "SELECT id, name, email, password FROM users WHERE email = ? LIMIT 1"
);
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$user   = $result->fetch_assoc();
$stmt->close();

/* ── Verify password ─────────────────────────────────────── */
if (!$user || !verifyPassword($password, $user['password'])) {
    /* Intentionally vague message to prevent user enumeration */
    redirect('../login.php', 'error', 'Invalid email or password. Please try again.');
}

/* ── Start authenticated session ────────────────────────── */
session_regenerate_id(true);   // Prevent session fixation attacks

$_SESSION['user_id']    = $user['id'];
$_SESSION['user_name']  = $user['name'];
$_SESSION['user_email'] = $user['email'];
$_SESSION['logged_in_at'] = time();

/* ── Set persistent cookie for welcome banner (30 days) ─── */
setcookie('ss_user_name', $user['name'], [
    'expires'  => time() + (30 * 24 * 60 * 60),
    'path'     => '/',
    'secure'   => false,
    'httponly' => false,   // JS reads this
    'samesite' => 'Lax'
]);

/* ── Remember me: extend PHP session lifetime ────────────── */
if ($remember) {
    /* Set a longer session lifetime */
    ini_set('session.gc_maxlifetime', 30 * 24 * 60 * 60);
    setcookie(session_name(), session_id(), [
        'expires'  => time() + (30 * 24 * 60 * 60),
        'path'     => '/',
        'secure'   => false,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

/* ── Redirect to dashboard ───────────────────────────────── */
redirect('../dashboard.php', 'success', "Welcome back, {$user['name']}! 👋");

$conn->close();
