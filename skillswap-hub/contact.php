<?php
require_once 'php/config.php';
$csrfToken = generateCSRF();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact — SkillSwap Hub</title>
  <meta name="description" content="Get in touch with the SkillSwap Hub team. We'd love to hear from you.">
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
      <li><a href="contact.php" class="active">Contact</a></li>
    </ul>
    <div class="nav-actions">
      <?php if (isLoggedIn()): ?>
        <a href="dashboard.php" class="btn btn-outline btn-sm">Dashboard</a>
        <a href="php/logout.php" class="btn btn-ghost btn-sm">Log Out</a>
      <?php else: ?>
        <a href="login.php"    class="btn btn-outline btn-sm">Log In</a>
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
    <div class="hero-label" style="margin-bottom:12px;">Get in Touch</div>
    <h1>Contact Us</h1>
    <p>Have a question, suggestion, or feedback? We'd love to hear from you.</p>
  </div>
</section>

<!-- ══════════════════ CONTACT SECTION ══════════════════ -->
<section class="section">
  <div class="container">

    <!-- Flash message -->
    <div style="max-width:860px;margin:0 auto 24px;">
      <?php renderFlash(); ?>
    </div>

    <div class="contact-grid">

      <!-- Left: Info block -->
      <div class="contact-info-block">
        <h3>Let's connect</h3>
        <p>
          Whether you have a feature request, found a bug, or just want to say hello —
          we're here and happy to chat.
        </p>

        <div class="contact-detail">
          <div class="cd-icon">📧</div>
          <div>
            <div class="cd-label">Email</div>
            <div class="cd-value">hello@skillswaphub.edu</div>
          </div>
        </div>

        <div class="contact-detail">
          <div class="cd-icon">🎓</div>
          <div>
            <div class="cd-label">Institution</div>
            <div class="cd-value">Web Technologies (23CSE404)</div>
          </div>
        </div>

        <div class="contact-detail">
          <div class="cd-icon">📍</div>
          <div>
            <div class="cd-label">Location</div>
            <div class="cd-value">Campus Engineering Block, Lab 3</div>
          </div>
        </div>

        <div class="contact-detail">
          <div class="cd-icon">⏰</div>
          <div>
            <div class="cd-label">Response Time</div>
            <div class="cd-value">Usually within 24 hours</div>
          </div>
        </div>

        <div style="margin-top:28px;padding-top:24px;border-top:1px solid rgba(255,255,255,.1);">
          <div style="font-size:.8rem;color:#64748b;margin-bottom:10px;font-family:var(--font-head);text-transform:uppercase;letter-spacing:.06em;">Quick Links</div>
          <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a href="features.html" class="badge badge-teal" style="padding:6px 12px;font-size:.8rem;">Features</a>
            <a href="about.html"    class="badge badge-blue" style="padding:6px 12px;font-size:.8rem;">About</a>
            <a href="register.php"  class="badge badge-amber" style="padding:6px 12px;font-size:.8rem;">Join Free</a>
          </div>
        </div>
      </div>

      <!-- Right: Contact form -->
      <div class="card" style="padding:36px;">
        <h3 style="font-size:1.25rem;margin-bottom:6px;">Send a Message</h3>
        <p style="color:var(--mid);font-size:.9rem;margin-bottom:28px;">
          Fill in the form and we'll get back to you as soon as possible.
        </p>

        <form id="contactForm" action="php/contact.php" method="POST" novalidate>
          <!-- CSRF Token -->
          <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

          <div class="form-row">
            <!-- Name -->
            <div class="form-group">
              <label for="contact_name" class="form-label">
                Your Name <span class="required">*</span>
              </label>
              <input
                type="text"
                id="contact_name"
                name="name"
                class="form-control"
                placeholder="Full name"
                maxlength="100"
                required
                aria-required="true"
              >
              <span class="form-error" role="alert"></span>
            </div>

            <!-- Email -->
            <div class="form-group">
              <label for="contact_email" class="form-label">
                Email Address <span class="required">*</span>
              </label>
              <input
                type="email"
                id="contact_email"
                name="email"
                class="form-control"
                placeholder="you@email.com"
                required
                aria-required="true"
              >
              <span class="form-error" role="alert"></span>
            </div>
          </div>

          <!-- Subject -->
          <div class="form-group">
            <label for="contact_subject" class="form-label">
              Subject <span class="required">*</span>
            </label>
            <input
              type="text"
              id="contact_subject"
              name="subject"
              class="form-control"
              placeholder="What's this about?"
              maxlength="200"
              required
              aria-required="true"
            >
            <span class="form-error" role="alert"></span>
          </div>

          <!-- Message -->
          <div class="form-group">
            <label for="contact_message" class="form-label">
              Message <span class="required">*</span>
            </label>
            <textarea
              id="contact_message"
              name="message"
              class="form-control"
              rows="5"
              maxlength="2000"
              placeholder="Tell us what's on your mind…"
              required
              aria-required="true"
            ></textarea>
            <div class="form-hint">Min. 20 characters.</div>
            <span class="form-error" role="alert"></span>
          </div>

          <button type="submit" class="btn btn-primary w-full btn-lg">
            ✉️ Send Message
          </button>
        </form>
      </div>

    </div>
  </div>
</section>

<!-- ══════════════════ FOOTER ══════════════════ -->
<?php include_once 'php/footer_include.php'; ?>

<button id="scrollTop" aria-label="Scroll to top">↑</button>
<script src="js/main.js"></script>
</body>
</html>
