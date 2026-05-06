/* ============================================================
   SkillSwap Hub — Main JavaScript
   Description: Navigation, form validation, DOM interactions,
                skill search/filter, and UI utilities
   ============================================================ */

/* ─────────────────────────────────────────
   1. NAVBAR — mobile toggle & active states
   ───────────────────────────────────────── */
(function initNavbar() {
  const toggle  = document.getElementById('navToggle');
  const links   = document.getElementById('navLinks');

  /* Mobile menu toggle */
  if (toggle && links) {
    toggle.addEventListener('click', () => {
      links.classList.toggle('open');
      const isOpen = links.classList.contains('open');
      toggle.setAttribute('aria-expanded', isOpen);
    });

    /* Close menu when a link is clicked */
    links.querySelectorAll('a').forEach(a => {
      a.addEventListener('click', () => links.classList.remove('open'));
    });
  }

  /* Mark active link based on current page */
  const currentPage = location.pathname.split('/').pop() || 'index.html';
  document.querySelectorAll('.nav-links a').forEach(a => {
    const href = a.getAttribute('href');
    if (href === currentPage || (currentPage === '' && href === 'index.html')) {
      a.classList.add('active');
    }
  });
})();


/* ─────────────────────────────────────────
   2. SCROLL-TO-TOP BUTTON
   ───────────────────────────────────────── */
(function initScrollTop() {
  const btn = document.getElementById('scrollTop');
  if (!btn) return;

  window.addEventListener('scroll', () => {
    btn.classList.toggle('show', window.scrollY > 320);
  }, { passive: true });

  btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
})();


/* ─────────────────────────────────────────
   3. FORM VALIDATION HELPERS
   ───────────────────────────────────────── */
const Validate = {
  /* Returns true if value is non-empty */
  required(val) { return val.trim().length > 0; },

  /* Basic e-mail pattern */
  email(val) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val.trim()); },

  /* Minimum length */
  minLen(val, n) { return val.trim().length >= n; },

  /* Passwords match */
  match(a, b) { return a === b; },

  /* Show error under an input */
  showError(input, message) {
    input.classList.add('error');
    let err = input.parentElement.querySelector('.form-error');
    if (!err) {
      // look one more level up for input-icon-wrap
      err = input.parentElement.parentElement
                 ? input.parentElement.parentElement.querySelector('.form-error')
                 : null;
    }
    if (err) { err.textContent = message; err.classList.add('show'); }
  },

  /* Clear error on an input */
  clearError(input) {
    input.classList.remove('error');
    const wrap = input.closest('.form-group');
    if (wrap) { const e = wrap.querySelector('.form-error'); if (e) e.classList.remove('show'); }
  },

  /* Wire up live clearing on input events */
  autoClean(formEl) {
    formEl.querySelectorAll('.form-control').forEach(field => {
      field.addEventListener('input', () => Validate.clearError(field));
    });
  }
};


/* ─────────────────────────────────────────
   4. REGISTRATION FORM VALIDATION
   ───────────────────────────────────────── */
(function initRegisterForm() {
  const form = document.getElementById('registerForm');
  if (!form) return;

  Validate.autoClean(form);

  form.addEventListener('submit', function (e) {
    let valid = true;

    const name     = form.querySelector('#reg_name');
    const email    = form.querySelector('#reg_email');
    const password = form.querySelector('#reg_password');
    const confirm  = form.querySelector('#reg_confirm');

    /* Name */
    if (!Validate.required(name.value)) {
      Validate.showError(name, 'Full name is required.'); valid = false;
    }

    /* Email */
    if (!Validate.email(email.value)) {
      Validate.showError(email, 'Please enter a valid email address.'); valid = false;
    }

    /* Password */
    if (!Validate.minLen(password.value, 8)) {
      Validate.showError(password, 'Password must be at least 8 characters.'); valid = false;
    }

    /* Confirm password */
    if (!Validate.match(password.value, confirm.value)) {
      Validate.showError(confirm, 'Passwords do not match.'); valid = false;
    }

    if (!valid) e.preventDefault();
  });
})();


/* ─────────────────────────────────────────
   5. LOGIN FORM VALIDATION
   ───────────────────────────────────────── */
(function initLoginForm() {
  const form = document.getElementById('loginForm');
  if (!form) return;

  Validate.autoClean(form);

  form.addEventListener('submit', function (e) {
    let valid = true;

    const email    = form.querySelector('#login_email');
    const password = form.querySelector('#login_password');

    if (!Validate.email(email.value)) {
      Validate.showError(email, 'Please enter a valid email.'); valid = false;
    }

    if (!Validate.required(password.value)) {
      Validate.showError(password, 'Password is required.'); valid = false;
    }

    if (!valid) e.preventDefault();
  });
})();


/* ─────────────────────────────────────────
   6. CONTACT FORM VALIDATION
   ───────────────────────────────────────── */
(function initContactForm() {
  const form = document.getElementById('contactForm');
  if (!form) return;

  Validate.autoClean(form);

  form.addEventListener('submit', function (e) {
    let valid = true;

    const name    = form.querySelector('#contact_name');
    const email   = form.querySelector('#contact_email');
    const subject = form.querySelector('#contact_subject');
    const message = form.querySelector('#contact_message');

    if (!Validate.required(name.value)) {
      Validate.showError(name, 'Your name is required.'); valid = false;
    }

    if (!Validate.email(email.value)) {
      Validate.showError(email, 'Please enter a valid email.'); valid = false;
    }

    if (!Validate.required(subject.value)) {
      Validate.showError(subject, 'Subject is required.'); valid = false;
    }

    if (!Validate.minLen(message.value, 20)) {
      Validate.showError(message, 'Message must be at least 20 characters.'); valid = false;
    }

    if (!valid) e.preventDefault();
  });
})();


/* ─────────────────────────────────────────
   7. ADD SKILL FORM VALIDATION
   ───────────────────────────────────────── */
(function initAddSkillForm() {
  const form = document.getElementById('addSkillForm');
  if (!form) return;

  Validate.autoClean(form);

  form.addEventListener('submit', function (e) {
    let valid = true;

    const offered = form.querySelector('#skill_offered');
    const wanted  = form.querySelector('#skill_wanted');
    const desc    = form.querySelector('#skill_desc');

    if (!Validate.required(offered.value)) {
      Validate.showError(offered, 'Skill you offer is required.'); valid = false;
    }

    if (!Validate.required(wanted.value)) {
      Validate.showError(wanted, 'Skill you want is required.'); valid = false;
    }

    if (!Validate.minLen(desc.value, 10)) {
      Validate.showError(desc, 'Description must be at least 10 characters.'); valid = false;
    }

    if (!valid) e.preventDefault();
  });
})();


/* ─────────────────────────────────────────
   8. SKILL SEARCH & FILTER (skills.php page)
   ───────────────────────────────────────── */
(function initSkillSearch() {
  const searchInput = document.getElementById('skillSearch');
  const filterSel   = document.getElementById('skillFilter');
  const cardsWrap   = document.getElementById('skillsGrid');
  if (!searchInput || !cardsWrap) return;

  function filterCards() {
    const query    = searchInput.value.toLowerCase().trim();
    const category = filterSel ? filterSel.value.toLowerCase() : 'all';
    const cards    = cardsWrap.querySelectorAll('.skill-card');
    let   visible  = 0;

    cards.forEach(card => {
      const text = card.textContent.toLowerCase();
      const cat  = (card.dataset.category || '').toLowerCase();

      const matchQ = !query || text.includes(query);
      const matchC = category === 'all' || cat === category || cat.includes(category);

      if (matchQ && matchC) {
        card.style.display = '';
        visible++;
      } else {
        card.style.display = 'none';
      }
    });

    /* Show empty state if no results */
    let emptyEl = cardsWrap.parentElement.querySelector('.search-empty');
    if (visible === 0 && !emptyEl) {
      emptyEl = document.createElement('div');
      emptyEl.className = 'empty-state search-empty mt-3';
      emptyEl.innerHTML = `
        <div class="es-icon">🔍</div>
        <h3>No skills found</h3>
        <p>Try adjusting your search or filter.</p>`;
      cardsWrap.parentElement.appendChild(emptyEl);
    } else if (visible > 0 && emptyEl) {
      emptyEl.remove();
    }
  }

  searchInput.addEventListener('input', filterCards);
  if (filterSel) filterSel.addEventListener('change', filterCards);
})();


/* ─────────────────────────────────────────
   9. TOGGLE PASSWORD VISIBILITY
   ───────────────────────────────────────── */
document.querySelectorAll('.toggle-password').forEach(btn => {
  btn.addEventListener('click', () => {
    const target = document.getElementById(btn.dataset.target);
    if (!target) return;
    const isText = target.type === 'text';
    target.type = isText ? 'password' : 'text';
    btn.innerHTML = isText ? '👁️' : '🙈';
  });
});


/* ─────────────────────────────────────────
   10. DELETE SKILL CONFIRMATION MODAL
   ───────────────────────────────────────── */
(function initDeleteModal() {
  const overlay = document.getElementById('deleteModal');
  if (!overlay) return;

  const confirmBtn = document.getElementById('confirmDelete');
  let   deleteUrl  = '';

  /* Open modal */
  document.querySelectorAll('.btn-delete-skill').forEach(btn => {
    btn.addEventListener('click', () => {
      deleteUrl = btn.dataset.url;
      overlay.classList.add('open');
    });
  });

  /* Confirm */
  if (confirmBtn) {
    confirmBtn.addEventListener('click', () => {
      if (deleteUrl) window.location.href = deleteUrl;
    });
  }

  /* Close modal */
  overlay.addEventListener('click', e => {
    if (e.target === overlay) overlay.classList.remove('open');
  });

  document.querySelectorAll('[data-close-modal]').forEach(el => {
    el.addEventListener('click', () => overlay.classList.remove('open'));
  });
})();


/* ─────────────────────────────────────────
   11. AVATAR COLOR HELPER
       Assigns a consistent colour class based on user initial
   ───────────────────────────────────────── */
(function assignAvatarColors() {
  const colors = ['av-teal','av-blue','av-purple','av-orange','av-pink','av-amber'];
  document.querySelectorAll('.skill-avatar, .fc-avatar').forEach(el => {
    const text = (el.textContent || el.dataset.name || 'A').trim();
    const idx  = text.charCodeAt(0) % colors.length;
    el.classList.add(colors[idx]);
  });
})();


/* ─────────────────────────────────────────
   12. AUTO-DISMISS ALERTS after 5 seconds
   ───────────────────────────────────────── */
(function autoDismissAlerts() {
  document.querySelectorAll('.alert[data-auto-dismiss]').forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.5s ease';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 500);
    }, 5000);
  });
})();


/* ─────────────────────────────────────────
   13. COUNTER ANIMATION (hero stats)
   ───────────────────────────────────────── */
(function animateCounters() {
  const counters = document.querySelectorAll('.stat-num[data-target]');
  if (!counters.length) return;

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const el     = entry.target;
      const target = parseInt(el.dataset.target, 10);
      const suffix = el.dataset.suffix || '';
      let   current = 0;
      const step = Math.ceil(target / 60);

      const timer = setInterval(() => {
        current = Math.min(current + step, target);
        el.textContent = current.toLocaleString() + suffix;
        if (current >= target) clearInterval(timer);
      }, 25);

      observer.unobserve(el);
    });
  }, { threshold: 0.6 });

  counters.forEach(c => observer.observe(c));
})();


/* ─────────────────────────────────────────
   14. WELCOME COOKIE — displays personalised
       greeting using stored name cookie
   ───────────────────────────────────────── */
(function welcomeCookie() {
  const banner = document.getElementById('welcomeBanner');
  if (!banner) return;

  /* Read cookie helper */
  function getCookie(name) {
    const match = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
    return match ? decodeURIComponent(match[1]) : null;
  }

  const userName = getCookie('ss_user_name');
  if (userName) {
    banner.textContent = `Welcome back, ${userName}! 👋`;
    banner.style.display = 'block';
  }
})();


/* ─────────────────────────────────────────
   15. SMOOTH SCROLL for anchor links
   ───────────────────────────────────────── */
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const id = a.getAttribute('href').slice(1);
    const target = document.getElementById(id);
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
});
