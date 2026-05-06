<?php
/* ============================================================
   SkillSwap Hub — User Registration Handler
   File: php/register.php
   Method: POST
   Description: Validates input, checks for duplicate email,
                hashes the password, inserts a new user record,
                then redirects to login with a success message.
   ============================================================ */

require_once 'config.php';

/* ── Only accept POST requests ───────────────────────────── */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../register.php', 'error', 'Invalid request method.');
}

/* ── CSRF Protection ─────────────────────────────────────── */
$csrf = $_POST['csrf_token'] ?? '';
if (!validateCSRF($csrf)) {
    redirect('../register.php', 'error', 'Security check failed. Please try again.');
}

/* ── Collect & sanitise input ────────────────────────────── */
$name     = sanitize($_POST['name']     ?? '');
$email    = sanitize($_POST['email']    ?? '');
$password =          $_POST['password'] ?? '';   // will be hashed, not sanitised
$confirm  =          $_POST['confirm']  ?? '';
$bio      = sanitize($_POST['bio']      ?? '');

/* ── Server-side validation ─────────────────────────────── */
$errors = [];

if (empty($name)) {
    $errors[] = 'Full name is required.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email address is required.';
}

if (strlen($password) < 8) {
    $errors[] = 'Password must be at least 8 characters.';
}

if ($password !== $confirm) {
    $errors[] = 'Passwords do not match.';
}

/* ── If validation failed, redirect back with errors ─────── */
if (!empty($errors)) {
    redirect('../register.php', 'error', implode(' ', $errors));
}

/* ── Check for duplicate email ───────────────────────────── */
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    redirect('../register.php', 'error', 'An account with this email already exists. Please log in.');
}
$stmt->close();

/* ── Hash password & insert new user ─────────────────────── */
$hashed = hashPassword($password);

$insert = $conn->prepare(
    "INSERT INTO users (name, email, password, bio, created_at)
     VALUES (?, ?, ?, ?, NOW())"
);
$insert->bind_param('ssss', $name, $email, $hashed, $bio);

if ($insert->execute()) {
    $newUserId = $insert->insert_id;
    $insert->close();

    /* ── Auto-login the newly registered user ────────────── */
    $_SESSION['user_id']   = $newUserId;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email']= $email;

    /* ── Set a welcome cookie (expires in 30 days) ───────── */
    setcookie('ss_user_name', $name, [
        'expires'  => time() + (30 * 24 * 60 * 60),
        'path'     => '/',
        'secure'   => false,   // set to true when using HTTPS
        'httponly' => false,   // JS needs to read this cookie for the welcome banner
        'samesite' => 'Lax'
    ]);

    redirect('../dashboard.php', 'success', "Welcome to SkillSwap Hub, {$name}! Your account has been created.");
} else {
    $insert->close();
    error_log('Registration insert error: ' . $conn->error);
    redirect('../register.php', 'error', 'Registration failed. Please try again.');
}

$conn->close();
