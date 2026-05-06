<?php
/* ============================================================
   SkillSwap Hub — Browse Skills Page
   File: skills.php
   Description: Public page displaying all posted skills from
                the database with search and filter capability.
   ============================================================ */

require_once 'php/config.php';

/* ── Pagination settings ─────────────────────────────────── */
$perPage     = 9;
$currentPage = max(1, (int)($_GET['page'] ?? 1));
$offset      = ($currentPage - 1) * $perPage;

/* ── Count total skills ──────────────────────────────────── */
$totalResult  = $conn->query("SELECT COUNT(*) AS cnt FROM skills s JOIN users u ON s.user_id = u.id");
$totalSkills  = $totalResult ? (int)$totalResult->fetch_assoc()['cnt'] : 0;
$totalPages   = max(1, (int)ceil($totalSkills / $perPage));

/* ── Fetch paginated skills with user info ───────────────── */
$stmt = $conn->prepare(
    "SELECT s.id, s.skill_offered, s.skill_wanted, s.description, s.category, s.created_at,
            u.name AS user_name, u.email AS user_email
     FROM skills s
     JOIN users u ON s.user_id = u.id
     ORDER BY s.created_at DESC
     LIMIT ? OFFSET ?"
);
$stmt->bind_param('ii', $perPage, $offset);
$stmt->execute();
$skills = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->close();

/* ── Avatar colour helper ────────────────────────────────── */
$avColors = ['av-teal','av-blue','av-purple','av-orange','av-pink','av-amber'];
function avatarClass(string $n, array $c): string {
    return $c[ord($n[0] ?? 'A') % count($c)];
}

/* ── Badge colour per category ───────────────────────────── */
function categoryBadge(string $cat): string {
    return match($cat) {
        'Technology' => 'badge-blue',
        'Design'     => 'badge-purple',
        'Languages'  => 'badge-teal',
        'Music'      => 'badge-pink',
        'Business'   => 'badge-amber',
        default      => 'badge-green'
    };
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Browse Skills — SkillSwap Hub</title>
  <meta name="description" content="Discover skills shared by students. Find a swap partner and grow together.">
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
      <li><a href="skills.php" class="active">Browse Skills</a></li>
      <li><a href="contact.php">Contact</a></li>
    </ul>
    <div class="nav-actions">
      <?php if (isLoggedIn()): ?>
        <a href="dashboard.php" class="btn btn-outline btn-sm">Dashboard</a>
        <a href="php/logout.php" class="btn btn-ghost btn-sm">Log Out</a>
      <?php else: ?>
        <a href="login.php" class="btn btn-outline btn-sm">Log In</a>
        <a href="register.php" class="btn btn-primary btn-sm">Join Free</a>
      <?php endif; ?>
    </div>
    <button class="nav-toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<!-- ══════════════════ PAGE HEADER ══════════════════ -->
<section class="page-header">
  <div class="container">
    <div class="hero-label">📚 Community Skills</div>
    <h1>Browse All Skills</h1>
    <p>Discover what fellow students are offering and what they'd like to learn.</p>

    <!-- Search & Filter Bar -->
    <div style="display:flex;gap:12px;margin-top:28px;flex-wrap:wrap;max-width:680px;">
      <div class="search-bar-wrap" style="flex:1;min-width:220px;">
        <span class="search-icon">🔍</span>
        <input type="text" id="skillSearch" class="form-control" id="skillSearch"
               placeholder="Search skills, users…" aria-label="Search skills">
      </div>
      <select id="skillFilter" class="form-control" style="width:180px;">
        <option value="all">All Categories</option>
        <option value="technology">💻 Technology</option>
        <option value="design">🎨 Design</option>
        <option value="languages">🗣️ Languages</option>
        <option value="music">🎵 Music</option>
        <option value="business">💼 Business</option>
        <option value="other">📦 Other</option>
      </select>
    </div>
  </div>
</section>

<!-- ══════════════════ SKILLS GRID ══════════════════ -->
<section class="section-sm">
  <div class="container">

    <?php renderFlash(); ?>

    <!-- Stats row -->
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:12px;">
      <p style="color:var(--mid);font-size:.92rem;">
        Showing <strong><?= count($skills) ?></strong> of <strong><?= $totalSkills ?></strong> skills
      </p>
      <?php if (isLoggedIn()): ?>
        <a href="dashboard.php#add-skill" class="btn btn-primary btn-sm">+ Share Your Skill</a>
      <?php else: ?>
        <a href="register.php" class="btn btn-primary btn-sm">Join to Post a Skill</a>
      <?php endif; ?>
    </div>

    <?php if (empty($skills)): ?>
      <!-- Empty state -->
      <div class="empty-state">
        <div class="es-icon">🎯</div>
        <h3>No skills posted yet</h3>
        <p>Be the first to share your skill and start a swap!</p>
        <a href="register.php" class="btn btn-primary mt-2">Get Started</a>
      </div>

    <?php else: ?>
      <!-- Skills cards grid -->
      <div class="grid-3" id="skillsGrid">
        <?php foreach ($skills as $s):
          $initials = strtoupper(substr($s['user_name'], 0, 1));
          $avClass  = avatarClass($s['user_name'], $avColors);
          $bClass   = categoryBadge($s['category'] ?? 'Other');
          $catLower = strtolower($s['category'] ?? 'other');
        ?>
        <div class="skill-card" data-category="<?= htmlspecialchars($catLower) ?>">
          <div class="skill-card-header">
            <div class="skill-user">
              <div class="skill-avatar <?= $avClass ?>">
                <?= $initials ?>
              </div>
              <div>
                <div class="skill-user-name"><?= sanitize($s['user_name']) ?></div>
                <div class="skill-user-meta">
                  <?= date('M j, Y', strtotime($s['created_at'])) ?>
                </div>
              </div>
            </div>
            <span class="badge <?= $bClass ?>"><?= sanitize($s['category'] ?? 'Other') ?></span>
          </div>

          <div>
            <div class="skill-section-label">Offering</div>
            <div class="skill-value">✅ <?= sanitize($s['skill_offered']) ?></div>
          </div>

          <div>
            <div class="skill-section-label">Looking For</div>
            <div class="skill-value">🔍 <?= sanitize($s['skill_wanted']) ?></div>
          </div>

          <?php if (!empty($s['description'])): ?>
            <p class="skill-desc"><?= sanitize($s['description']) ?></p>
          <?php endif; ?>

          <div style="margin-top:auto;padding-top:8px;border-top:1px solid var(--border-light);">
            <?php if (isLoggedIn()): ?>
              <a href="mailto:<?= sanitize($s['user_email']) ?>?subject=SkillSwap Request - <?= urlencode($s['skill_offered']) ?>"
                 class="btn btn-outline btn-sm w-full">
                ✉️ Connect
              </a>
            <?php else: ?>
              <a href="register.php" class="btn btn-ghost btn-sm w-full">
                Login to Connect
              </a>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Pagination -->
      <?php if ($totalPages > 1): ?>
      <div class="pagination">
        <?php if ($currentPage > 1): ?>
          <a href="?page=<?= $currentPage - 1 ?>" class="page-btn">‹</a>
        <?php endif; ?>

        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
          <a href="?page=<?= $p ?>"
             class="page-btn <?= $p === $currentPage ? 'active' : '' ?>"><?= $p ?></a>
        <?php endfor; ?>

        <?php if ($currentPage < $totalPages): ?>
          <a href="?page=<?= $currentPage + 1 ?>" class="page-btn">›</a>
        <?php endif; ?>
      </div>
      <?php endif; ?>

    <?php endif; ?>
  </div>
</section>

<!-- ══════════════════ CTA BANNER ══════════════════ -->
<?php if (!isLoggedIn()): ?>
<section style="background:linear-gradient(135deg,var(--dark) 0%,var(--dark-2) 100%);padding:56px 0;">
  <div class="container text-center">
    <h2 style="color:#fff;font-size:1.8rem;margin-bottom:12px;">Ready to share your skills?</h2>
    <p style="color:#94a3b8;margin-bottom:28px;">Join hundreds of students already swapping skills on SkillSwap Hub.</p>
    <a href="register.php" class="btn btn-primary btn-lg">Get Started Free</a>
  </div>
</section>
<?php endif; ?>

<!-- ══════════════════ FOOTER ══════════════════ -->
<?php include_once 'php/footer_include.php'; ?>

<button id="scrollTop" aria-label="Scroll to top">↑</button>
<script src="js/main.js"></script>
</body>
</html>
