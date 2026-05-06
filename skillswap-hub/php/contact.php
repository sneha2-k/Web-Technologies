<?php
/* ============================================================
   SkillSwap Hub — Contact Form Handler
   File: php/contact.php
   Method: POST
   Description: Validates contact form input, saves the
                message to the database, and redirects back
                to the contact page with a flash message.
   ============================================================ */

require_once 'config.php';

/* ── Only accept POST ────────────────────────────────────── */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../contact.php', 'error', 'Invalid request method.');
}

/* ── CSRF Protection ─────────────────────────────────────── */
$csrf = $_POST['csrf_token'] ?? '';
if (!validateCSRF($csrf)) {
    redirect('../contact.php', 'error', 'Security check failed. Please try again.');
}

/* ── Collect & sanitise input ────────────────────────────── */
$name    = sanitize($_POST['name']    ?? '');
$email   = sanitize($_POST['email']   ?? '');
$subject = sanitize($_POST['subject'] ?? '');
$message = sanitize($_POST['message'] ?? '');

/* ── Server-side validation ─────────────────────────────── */
$errors = [];

if (empty($name)) {
    $errors[] = 'Your name is required.';
}

if (!filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email address is required.';
}

if (empty($subject)) {
    $errors[] = 'Subject is required.';
}

if (strlen(strip_tags($message)) < 20) {
    $errors[] = 'Message must be at least 20 characters.';
}

if (!empty($errors)) {
    redirect('../contact.php', 'error', implode(' ', $errors));
}

/* ── Save to database ────────────────────────────────────── */
$stmt = $conn->prepare(
    "INSERT INTO contact_messages (name, email, subject, message, submitted_at)
     VALUES (?, ?, ?, ?, NOW())"
);
$stmt->bind_param('ssss', $name, $email, $subject, $message);

if ($stmt->execute()) {
    $stmt->close();
    redirect('../contact.php', 'success',
        "Thank you, {$name}! Your message has been received. We'll get back to you soon.");
} else {
    error_log('Contact insert error: ' . $conn->error);
    $stmt->close();
    redirect('../contact.php', 'error', 'Failed to send your message. Please try again.');
}

$conn->close();
