<?php
/* ============================================================
   SkillSwap Hub — Add / Edit Skill Handler
   File: php/add_skill.php
   Method: POST
   Description: Accepts a new skill post from a logged-in user,
                validates all fields, and inserts into the DB.
                Also handles skill updates when skill_id is set.
   ============================================================ */

require_once 'config.php';

/* ── Must be logged in ───────────────────────────────────── */
requireLogin('../login.html');

/* ── Only accept POST ────────────────────────────────────── */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../dashboard.php', 'error', 'Invalid request.');
}

/* ── CSRF Protection ─────────────────────────────────────── */
$csrf = $_POST['csrf_token'] ?? '';
if (!validateCSRF($csrf)) {
    redirect('../dashboard.php', 'error', 'Security token mismatch. Please try again.');
}

/* ── Determine action (create or update) ────────────────── */
$skillId       = isset($_POST['skill_id']) ? (int)$_POST['skill_id'] : 0;
$isUpdate      = $skillId > 0;

/* ── Collect & sanitise input ────────────────────────────── */
$skillOffered  = sanitize($_POST['skill_offered']  ?? '');
$skillWanted   = sanitize($_POST['skill_wanted']   ?? '');
$description   = sanitize($_POST['description']    ?? '');
$category      = sanitize($_POST['category']       ?? 'Other');

/* ── Validate ────────────────────────────────────────────── */
$errors = [];

if (empty($skillOffered)) {
    $errors[] = 'Skill you offer is required.';
}
if (empty($skillWanted)) {
    $errors[] = 'Skill you want to learn is required.';
}
if (strlen($description) < 10) {
    $errors[] = 'Description must be at least 10 characters.';
}

if (!empty($errors)) {
    redirect('../dashboard.php', 'error', implode(' ', $errors));
}

$userId = (int)$_SESSION['user_id'];

if ($isUpdate) {
    /* ── UPDATE: verify ownership first ─────────────────── */
    $check = $conn->prepare("SELECT id FROM skills WHERE id = ? AND user_id = ? LIMIT 1");
    $check->bind_param('ii', $skillId, $userId);
    $check->execute();
    $check->store_result();

    if ($check->num_rows === 0) {
        $check->close();
        redirect('../dashboard.php', 'error', 'Skill not found or you do not have permission to edit it.');
    }
    $check->close();

    $stmt = $conn->prepare(
        "UPDATE skills
         SET skill_offered = ?, skill_wanted = ?, description = ?, category = ?, updated_at = NOW()
         WHERE id = ? AND user_id = ?"
    );
    $stmt->bind_param('ssssii', $skillOffered, $skillWanted, $description, $category, $skillId, $userId);

    if ($stmt->execute()) {
        $stmt->close();
        redirect('../dashboard.php', 'success', 'Your skill has been updated successfully!');
    } else {
        error_log('Skill update error: ' . $conn->error);
        $stmt->close();
        redirect('../dashboard.php', 'error', 'Failed to update skill. Please try again.');
    }

} else {
    /* ── INSERT new skill ────────────────────────────────── */
    $stmt = $conn->prepare(
        "INSERT INTO skills (user_id, skill_offered, skill_wanted, description, category, created_at)
         VALUES (?, ?, ?, ?, ?, NOW())"
    );
    $stmt->bind_param('issss', $userId, $skillOffered, $skillWanted, $description, $category);

    if ($stmt->execute()) {
        $stmt->close();
        redirect('../dashboard.php', 'success', 'Your skill has been posted! Others can now discover it.');
    } else {
        error_log('Skill insert error: ' . $conn->error);
        $stmt->close();
        redirect('../dashboard.php', 'error', 'Failed to post skill. Please try again.');
    }
}

$conn->close();
