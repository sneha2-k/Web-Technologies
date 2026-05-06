<?php
/* ============================================================
   SkillSwap Hub — Delete Skill Handler
   File: php/delete_skill.php
   Method: GET (with CSRF token in query string)
   Description: Soft-deletes a skill belonging to the
                currently logged-in user.
   ============================================================ */

require_once 'config.php';

/* ── Must be logged in ───────────────────────────────────── */
requireLogin('../login.html');

/* ── Get and validate the skill ID ──────────────────────── */
$skillId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$token   = $_GET['csrf'] ?? '';

if ($skillId <= 0) {
    redirect('../dashboard.php', 'error', 'Invalid skill ID.');
}

/* ── CSRF check ──────────────────────────────────────────── */
if (!validateCSRF($token)) {
    redirect('../dashboard.php', 'error', 'Security check failed. Please try again.');
}

$userId = (int)$_SESSION['user_id'];

/* ── Verify the skill belongs to this user ───────────────── */
$check = $conn->prepare(
    "SELECT id FROM skills WHERE id = ? AND user_id = ? LIMIT 1"
);
$check->bind_param('ii', $skillId, $userId);
$check->execute();
$check->store_result();

if ($check->num_rows === 0) {
    $check->close();
    redirect('../dashboard.php', 'error', 'Skill not found or permission denied.');
}
$check->close();

/* ── Delete the skill record ─────────────────────────────── */
$del = $conn->prepare("DELETE FROM skills WHERE id = ? AND user_id = ?");
$del->bind_param('ii', $skillId, $userId);

if ($del->execute() && $del->affected_rows > 0) {
    $del->close();
    redirect('../dashboard.php', 'success', 'Skill deleted successfully.');
} else {
    error_log('Skill delete error: ' . $conn->error);
    $del->close();
    redirect('../dashboard.php', 'error', 'Failed to delete skill. Please try again.');
}

$conn->close();
