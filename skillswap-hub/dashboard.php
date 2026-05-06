<?php
/* ============================================================
   SkillSwap Hub — User Dashboard
   File: dashboard.php
   Description: Personal dashboard for logged-in users.
                Shows their profile, posted skills, and a form
                to add new skills.
   ============================================================ */

require_once 'php/config.php';

/* ── Must be logged in ───────────────────────────────────── */
requireLogin('login.php');

/* ── Get current user details ────────────────────────────── */
$user = getCurrentUser();
if (!$user) {
    redirect('php/logout.php');
}

/* ── Fetch user's posted skills ──────────────────────────── */
$userId  = (int)$user['id'];
$stmt    = $conn->prepare(
    "SELECT id, skill_offered, skill_wanted, description, category, created_at
     FROM skills
     WHERE user_id = ?
     ORDER BY created_at DESC"
);
$stmt->bind_param('i', $userId);
$stmt->execute();
$mySkills = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

/* ── Count stats ─────────────────────────────────────────── */
$totalSkills = count($mySkills);

$totalUsers  = 0;
$r = $conn->query("SELECT COUNT(*) AS cnt FROM users");
if ($r) { $totalUsers = $r->fetch_assoc()['cnt']; }

$totalAllSkills = 0;
$r2 = $conn->query("SELECT COUNT(*) AS cnt FROM skills");
if ($r2) { $totalAllSkills = $r2->fetch_assoc()['cnt']; }

/* ── CSRF token for forms ────────────────────────────────── */
$csrfToken = generateCSRF();

/* ── Avatar colour helper ────────────────────────────────── */
$avColors = ['av-teal','av-blue','av-purple','av-orange','av-pink','av-amber'];
function getAvatarClass(string $name, array $colors): string {
    return $colors[ord($name[0] ?? 'A') % count($colors)];
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — SkillSwap Hub</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- ══════════════════ NAVBAR ══════════════════ -->
<nav class="navbar">
  <div class="container">
    <a href="index.html" class="nav-logo">
      <div class="logo-icon">⚡</div>
      SkillSwap<span style="color:var(--primary)">Hub</span>
    </a>
    <ul class="nav-links" id="navLinks">
      <li><a href="index.html">Home</a></li>
      <li><a href="about.html">About</a></li>
      <li><a href="features.html">Features</a></li>
      <li><a href="skills.php">Browse Skills</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>
    <div class="nav-actions">
      <span style="font-size:.88rem;color:var(--mid);font-family:var(--font-head);">
        👋 <?= sanitize($user['name']) ?>
      </span>
      <a href="php/logout.php" class="btn btn-ghost btn-sm">Log Out</a>
    </div>
    <button class="nav-toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<!-- ══════════════════ DASHBOARD LAYOUT ══════════════════ -->
<div class="dashboard-layout">

  <!-- ── Sidebar ── -->
  <aside class="sidebar">
    <div style="padding:0 16px 20px;border-bottom:1px solid var(--border);margin-bottom:12px;">
      <div style="display:flex;align-items:center;gap:12px;padding:12px;">
        <div class="skill-avatar <?= getAvatarClass($user['name'], $avColors) ?>"
             style="width:44px;height:44px;border-radius:12px;font-size:1.1rem;">
          <?= strtoupper(substr($user['name'],0,1)) ?>
        </div>
        <div>
          <div style="font-family:var(--font-head);font-weight:700;font-size:.92rem;">
            <?= sanitize($user['name']) ?>
          </div>
          <div style="font-size:.75rem;color:var(--mid);"><?= sanitize($user['email']) ?></div>
        </div>
      </div>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-label">Navigation</div>
      <a href="#overview"   class="sidebar-link active"><span class="icon">🏠</span> Overview</a>
      <a href="#my-skills"  class="sidebar-link"><span class="icon">🎯</span> My Skills</a>
      <a href="#add-skill"  class="sidebar-link"><span class="icon">➕</span> Add Skill</a>
      <a href="skills.php"  class="sidebar-link"><span class="icon">🔍</span> Browse All Skills</a>
    </div>
    <div class="sidebar-section" style="margin-top:8px;">
      <div class="sidebar-label">Account</div>
      <a href="php/logout.php" class="sidebar-link"><span class="icon">🚪</span> Log Out</a>
    </div>
  </aside>

  <!-- ── Main Content ── -->
  <main class="dashboard-main">

    <!-- Flash messages -->
    <?php renderFlash(); ?>

    <!-- Welcome banner from cookie (JS-powered) -->
    <div id="welcomeBanner" class="alert alert-info" data-auto-dismiss style="display:none;"></div>

    <!-- ── Overview ── -->
    <section id="overview">
      <div class="dash-header">
        <h1>Welcome back, <?= sanitize($user['name']) ?>! 👋</h1>
        <p>Here's what's happening on SkillSwap Hub today.</p>
      </div>

      <div class="dash-stats">
        <div class="dash-stat">
          <div class="ds-icon icon-teal">🎯</div>
          <div class="ds-num"><?= $totalSkills ?></div>
          <div class="ds-label">My Posted Skills</div>
        </div>
        <div class="dash-stat">
          <div class="ds-icon icon-blue">👥</div>
          <div class="ds-num"><?= $totalUsers ?></div>
          <div class="ds-label">Total Members</div>
        </div>
        <div class="dash-stat">
          <div class="ds-icon icon-amber">📚</div>
          <div class="ds-num"><?= $totalAllSkills ?></div>
          <div class="ds-label">Skills Listed</div>
        </div>
      </div>
    </section>

    <div class="divider"></div>

    <!-- ── My Skills ── -->
    <section id="my-skills">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <h2 style="font-size:1.3rem;">My Posted Skills</h2>
        <a href="#add-skill" class="btn btn-primary btn-sm">+ Add New Skill</a>
      </div>

      <?php if (empty($mySkills)): ?>
        <div class="empty-state" style="padding:40px 24px;border:2px dashed var(--border);border-radius:var(--radius-lg);">
          <div class="es-icon">🎯</div>
          <h3>No skills posted yet</h3>
          <p>Share what you know and what you'd like to learn — scroll down to add your first skill!</p>
        </div>
      <?php else: ?>
        <div class="grid-2" style="gap:16px;">
          <?php foreach ($mySkills as $skill):
            $avClass = getAvatarClass($user['name'], $avColors);
            $categoryBadge = match($skill['category'] ?? 'Other') {
              'Technology'  => 'badge-blue',
              'Design'      => 'badge-purple',
              'Languages'   => 'badge-teal',
              'Music'       => 'badge-pink',
              'Business'    => 'badge-amber',
              default       => 'badge-green'
            };
          ?>
          <div class="skill-card">
            <div class="skill-card-header">
              <span class="badge <?= $categoryBadge ?>"><?= sanitize($skill['category'] ?? 'Other') ?></span>
              <div style="display:flex;gap:6px;">
                <a href="php/delete_skill.php?id=<?= $skill['id'] ?>&csrf=<?= $csrfToken ?>"
                   class="btn btn-danger btn-sm btn-delete-skill"
                   data-url="php/delete_skill.php?id=<?= $skill['id'] ?>&csrf=<?= $csrfToken ?>"
                   onclick="return confirm('Delete this skill?');">
                  🗑️ Delete
                </a>
              </div>
            </div>
            <div>
              <div class="skill-section-label">I Can Offer</div>
              <div class="skill-value">✅ <?= sanitize($skill['skill_offered']) ?></div>
            </div>
            <div>
              <div class="skill-section-label">I Want to Learn</div>
              <div class="skill-value">🔍 <?= sanitize($skill['skill_wanted']) ?></div>
            </div>
            <p class="skill-desc"><?= sanitize($skill['description']) ?></p>
            <div style="font-size:.75rem;color:var(--light-text);">
              Posted <?= date('M j, Y', strtotime($skill['created_at'])) ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <div class="divider"></div>

    <!-- ── Add Skill Form ── -->
    <section id="add-skill">
      <h2 style="font-size:1.3rem;margin-bottom:20px;">Post a New Skill</h2>

      <div class="card" style="max-width:640px;">
        <form id="addSkillForm" action="php/add_skill.php" method="POST" novalidate>
          <!-- CSRF Token -->
          <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

          <div class="form-row">
            <div class="form-group">
              <label for="skill_offered" class="form-label">
                Skill I Offer <span class="required">*</span>
              </label>
              <input type="text" id="skill_offered" name="skill_offered"
                     class="form-control" placeholder="e.g. Python Programming"
                     maxlength="100" required>
              <span class="form-error"></span>
            </div>
            <div class="form-group">
              <label for="skill_wanted" class="form-label">
                Skill I Want to Learn <span class="required">*</span>
              </label>
              <input type="text" id="skill_wanted" name="skill_wanted"
                     class="form-control" placeholder="e.g. Graphic Design"
                     maxlength="100" required>
              <span class="form-error"></span>
            </div>
          </div>

          <div class="form-group">
            <label for="skill_desc" class="form-label">
              Description <span class="required">*</span>
            </label>
            <textarea id="skill_desc" name="description" class="form-control"
                      rows="4" maxlength="500"
                      placeholder="Briefly describe your skill level, availability, and what you're looking for…"
                      required></textarea>
            <div class="form-hint">Min. 10 characters. Be specific — it helps others find you!</div>
            <span class="form-error"></span>
          </div>

          <div class="form-group">
            <label for="category" class="form-label">Category</label>
            <select id="category" name="category" class="form-control">
              <option value="Technology">💻 Technology</option>
              <option value="Design">🎨 Design</option>
              <option value="Languages">🗣️ Languages</option>
              <option value="Music">🎵 Music</option>
              <option value="Business">💼 Business</option>
              <option value="Other" selected>📦 Other</option>
            </select>
          </div>

          <button type="submit" class="btn btn-primary w-full">
            🚀 Post My Skill
          </button>
        </form>
      </div>
    </section>

  </main>
</div><!-- end dashboard-layout -->

<!-- ── Delete confirmation modal ── -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal">
    <div class="modal-header">
      <h3 class="modal-title">⚠️ Delete Skill</h3>
      <button class="modal-close" data-close-modal aria-label="Close">✕</button>
    </div>
    <p style="color:var(--mid);margin-bottom:24px;">
      Are you sure you want to delete this skill? This action cannot be undone.
    </p>
    <div style="display:flex;gap:12px;justify-content:flex-end;">
      <button class="btn btn-ghost" data-close-modal>Cancel</button>
      <button class="btn btn-danger" id="confirmDelete">Delete Skill</button>
    </div>
  </div>
</div>

<button id="scrollTop" aria-label="Scroll to top">↑</button>
<script src="js/main.js"></script>
</body>
</html>
