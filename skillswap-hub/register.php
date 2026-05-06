<?php
require_once 'php/config.php';
$csrfToken = generateCSRF();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account — SkillSwap Hub</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- ══════════════════ NAVBAR (minimal) ══════════════════ -->
<nav class="navbar">
  <div class="container">
    <a href="index.html" class="nav-logo">
      <div class="logo-icon">⚡</div>
      SkillSwap<span style="color:var(--primary)">Hub</span>
    </a>
    <div class="nav-actions">
      <span style="font-size:.88rem;color:var(--mid);">Already have an account?</span>
      <a href="login.php" class="btn btn-outline btn-sm">Log In</a>
    </div>
  </div>
</nav>

<!-- ══════════════════ AUTH WRAPPER ══════════════════ -->
<div class="auth-wrapper">

  <!-- Left panel -->
  <div class="auth-side">
    <div class="auth-side-content">
      <div style="font-size:2.5rem;margin-bottom:20px;">🚀</div>
      <h2>Join SkillSwap Hub — It's Free!</h2>
      <p>Create your student profile in under a minute and start swapping skills with your peers.</p>

      <div class="auth-perks">
        <div class="auth-perk">
          <div class="auth-perk-icon">🆓</div>
          Completely free — no payment required
        </div>
        <div class="auth-perk">
          <div class="auth-perk-icon">🤝</div>
          Connect with 100+ students
        </div>
        <div class="auth-perk">
          <div class="auth-perk-icon">🎯</div>
          Post your first skill in seconds
        </div>
        <div class="auth-perk">
          <div class="auth-perk-icon">🔒</div>
          Secure, bcrypt-hashed passwords
        </div>
      </div>
    </div>
  </div>

  <!-- Right panel: Form -->
  <div class="auth-form-side">
    <div class="auth-form-box">
      <h1>Create Account</h1>
      <p class="auth-sub">Fill in the details below to get started.</p>

      <!-- Flash message from PHP session -->
      <?php renderFlash(); ?>

      <form id="registerForm" action="php/register.php" method="POST" novalidate>
        <!-- CSRF Token -->
        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

        <!-- Full Name -->
        <div class="form-group">
          <label for="reg_name" class="form-label">
            Full Name <span class="required">*</span>
          </label>
          <div class="input-icon-wrap">
            <span class="icon">👤</span>
            <input
              type="text"
              id="reg_name"
              name="name"
              class="form-control"
              placeholder="Your full name"
              autocomplete="name"
              maxlength="100"
              required
              aria-required="true"
            >
          </div>
          <span class="form-error" role="alert"></span>
        </div>

        <!-- Email -->
        <div class="form-group">
          <label for="reg_email" class="form-label">
            Email Address <span class="required">*</span>
          </label>
          <div class="input-icon-wrap">
            <span class="icon">📧</span>
            <input
              type="email"
              id="reg_email"
              name="email"
              class="form-control"
              placeholder="you@university.edu"
              autocomplete="email"
              required
              aria-required="true"
            >
          </div>
          <span class="form-error" role="alert"></span>
        </div>

        <!-- Short Bio (optional) -->
        <div class="form-group">
          <label for="reg_bio" class="form-label">
            Short Bio <span style="color:var(--light-text);font-weight:400;">(optional)</span>
          </label>
          <input
            type="text"
            id="reg_bio"
            name="bio"
            class="form-control"
            placeholder="e.g. 2nd year CSE student, love coding and music"
            maxlength="200"
          >
          <div class="form-hint">Tell others a little about yourself (max 200 chars)</div>
        </div>

        <!-- Password -->
        <div class="form-group">
          <label for="reg_password" class="form-label">
            Password <span class="required">*</span>
          </label>
          <div class="input-icon-wrap">
            <span class="icon">🔒</span>
            <input
              type="password"
              id="reg_password"
              name="password"
              class="form-control"
              placeholder="Min. 8 characters"
              autocomplete="new-password"
              minlength="8"
              required
              aria-required="true"
            >
            <button
              type="button"
              class="toggle-password"
              data-target="reg_password"
              aria-label="Toggle password visibility"
            >👁️</button>
          </div>
          <div class="form-hint">At least 8 characters. Mix letters and numbers for strength.</div>
          <span class="form-error" role="alert"></span>
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
          <label for="reg_confirm" class="form-label">
            Confirm Password <span class="required">*</span>
          </label>
          <div class="input-icon-wrap">
            <span class="icon">🔒</span>
            <input
              type="password"
              id="reg_confirm"
              name="confirm"
              class="form-control"
              placeholder="Repeat your password"
              autocomplete="new-password"
              required
              aria-required="true"
            >
            <button
              type="button"
              class="toggle-password"
              data-target="reg_confirm"
              aria-label="Toggle confirm password visibility"
            >👁️</button>
          </div>
          <span class="form-error" role="alert"></span>
        </div>

        <!-- Terms -->
        <div style="display:flex;align-items:flex-start;gap:8px;margin-bottom:20px;">
          <input type="checkbox" id="terms" style="width:16px;height:16px;margin-top:2px;accent-color:var(--primary);" required>
          <label for="terms" style="font-size:.85rem;color:var(--mid);cursor:pointer;line-height:1.5;">
            I agree to use SkillSwap Hub respectfully and understand that
            this is a skill-exchange platform with no monetary transactions.
          </label>
        </div>

        <button type="submit" class="btn btn-primary w-full btn-lg" id="registerBtn">
          🚀 Create My Account
        </button>
      </form>

      <div class="divider"></div>

      <p style="text-align:center;font-size:.9rem;color:var(--mid);">
        Already have an account?
        <a href="login.php" style="font-weight:600;color:var(--primary);">Log in here →</a>
      </p>
    </div>
  </div>

</div><!-- end auth-wrapper -->

<script>
  /* Extra: prevent form submit if terms not ticked */
  document.getElementById('registerForm').addEventListener('submit', function(e) {
    const terms = document.getElementById('terms');
    if (!terms.checked) {
      e.preventDefault();
      terms.focus();
      const hint = terms.closest('div');
      hint.style.color = '#ef4444';
      setTimeout(() => hint.style.color = '', 2000);
    }
  });
</script>
<script src="js/main.js"></script>
</body>
</html>
