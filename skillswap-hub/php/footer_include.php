<?php
/* ============================================================
   SkillSwap Hub — Footer Include
   File: php/footer_include.php
   Description: Shared footer used across PHP pages.
                Adjust BASE_URL as needed.
   ============================================================ */
?>
<footer>
  <div class="container">
    <div class="footer-grid">
      <!-- Brand -->
      <div class="footer-brand">
        <a href="index.html" class="nav-logo" style="margin-bottom:12px;display:inline-flex;">
          <div class="logo-icon">⚡</div>
          SkillSwap<span style="color:var(--primary-light)">Hub</span>
        </a>
        <p class="footer-desc">
          A student-focused platform for skill sharing and collaborative learning.
          Trade knowledge, grow together.
        </p>
      </div>

      <!-- Pages -->
      <div>
        <div class="footer-heading">Pages</div>
        <ul class="footer-links">
          <li><a href="index.html">Home</a></li>
          <li><a href="about.html">About Us</a></li>
          <li><a href="features.html">Features</a></li>
          <li><a href="skills.php">Browse Skills</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>

      <!-- Account -->
      <div>
        <div class="footer-heading">Account</div>
        <ul class="footer-links">
          <li><a href="register.php">Sign Up</a></li>
          <li><a href="login.php">Log In</a></li>
          <li><a href="dashboard.php">Dashboard</a></li>
        </ul>
      </div>

      <!-- Technologies -->
      <div>
        <div class="footer-heading">Built With</div>
        <ul class="footer-links">
          <li><a href="#">HTML5 &amp; CSS3</a></li>
          <li><a href="#">JavaScript (ES6+)</a></li>
          <li><a href="#">PHP 8</a></li>
          <li><a href="#">MySQL</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <span>© <?= date('Y') ?> SkillSwap Hub — Web Technologies Capstone Project</span>
      <span style="color:#475569;">Designed with ❤️ for learning</span>
    </div>
  </div>
</footer>
