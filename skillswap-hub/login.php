<?php
require_once 'php/config.php';
$csrfToken = generateCSRF();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log In — SkillSwap Hub</title>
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
      <span style="font-size:.88rem;color:var(--mid);">Don't have an account?</span>
      <a href="register.php" class="btn btn-primary btn-sm">Join Free</a>
    </div>
  </div>
</nav>

<!-- ══════════════════ AUTH WRAPPER ══════════════════ -->
<div class="auth-wrapper">

  <!-- Left panel -->
  <div class="auth-side">
    <div class="auth-side-content">
      <div style="font-size:2.5rem;margin-bottom:20px;">⚡</div>
      <h2>Welcome back to SkillSwap Hub</h2>
      <p>Sign in to access your dashboard, manage your skill listings, and connect with fellow students.</p>

      <div class="auth-perks">
        <div class="auth-perk">
          <div class="auth-perk-icon">🎯</div>
          Post skills you offer and want to learn
        </div>
        <div class="auth-perk">
          <div class="auth-perk-icon">🔍</div>
          Browse the community skill marketplace
        </div>
        <div class="auth-perk">
          <div class="auth-perk-icon">✉️</div>
          Connect directly with swap partners
        </div>
        <div class="auth-perk">
          <div class="auth-perk-icon">📊</div>
          Track your listings in your dashboard
        </div>
      </div>
    </div>
  </div>

  <!-- Right panel: Form -->
  <div class="auth-form-side">
    <div class="auth-form-box">
      <h1>Log In</h1>
      <p class="auth-sub">Enter your credentials to continue.</p>

      <!-- Flash message from PHP session -->
      <?php renderFlash(); ?>

      <form id="loginForm" action="php/login.php" method="POST" novalidate>
        <!-- CSRF Token -->
        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

        <!-- Email -->
        <div class="form-group">
          <label for="login_email" class="form-label">
            Email Address <span class="required">*</span>
          </label>
          <div class="input-icon-wrap">
            <span class="icon">📧</span>
            <input
              type="email"
              id="login_email"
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

        <!-- Password -->
        <div class="form-group">
          <label for="login_password" class="form-label">
            Password <span class="required">*</span>
          </label>
          <div class="input-icon-wrap">
            <span class="icon">🔒</span>
            <input
              type="password"
              id="login_password"
              name="password"
              class="form-control"
              placeholder="Your password"
              autocomplete="current-password"
              required
              aria-required="true"
            >
            <button
              type="button"
              class="toggle-password"
              data-target="login_password"
              aria-label="Toggle password visibility"
            >👁️</button>
          </div>
          <span class="form-error" role="alert"></span>
        </div>

        <!-- Remember me -->
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:20px;">
          <input type="checkbox" id="remember" name="remember" style="width:16px;height:16px;accent-color:var(--primary);">
          <label for="remember" style="font-size:.88rem;color:var(--mid);cursor:pointer;">
            Remember me for 30 days
          </label>
        </div>

        <button type="submit" class="btn btn-primary w-full btn-lg" id="loginBtn">
          Log In →
        </button>
      </form>

      <div class="divider"></div>

      <p style="text-align:center;font-size:.9rem;color:var(--mid);">
        New to SkillSwap Hub?
        <a href="register.php" style="font-weight:600;color:var(--primary);">Create a free account →</a>
      </p>
    </div>
  </div>

</div><!-- end auth-wrapper -->

<script src="js/main.js"></script>
</body>
</html>
