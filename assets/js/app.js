(function () {
  "use strict";

  // Check reduced motion preference
  const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)",
  ).matches;

  // ==================== Page Ready Animation ====================
  function initPageReady() {
    if (prefersReducedMotion) {
      document.body.classList.add("page-ready");
      return;
    }

    // Delay slightly for smooth entrance
    requestAnimationFrame(() => {
      setTimeout(() => {
        document.body.classList.add("page-ready");
      }, 50);
    });
  }

  // ==================== Login Card Animation ====================
  function initLoginCard() {
    const loginCard = document.querySelector(".login-card");
    if (!loginCard) return;

    if (prefersReducedMotion) {
      loginCard.classList.add("ready");
      return;
    }

    setTimeout(() => {
      loginCard.classList.add("ready");
    }, 100);
  }

  // ==================== Topbar Scroll Shadow ====================
  function initTopbarScroll() {
    const topbar = document.querySelector(".topbar");
    if (!topbar) return;

    let ticking = false;

    window.addEventListener("scroll", () => {
      if (!ticking) {
        window.requestAnimationFrame(() => {
          if (window.scrollY > 10) {
            topbar.classList.add("scrolled");
          } else {
            topbar.classList.remove("scrolled");
          }
          ticking = false;
        });
        ticking = true;
      }
    });
  }

  // ==================== Card Stagger Animation ====================
  function initCardAnimation() {
    if (prefersReducedMotion) return;

    const cards = document.querySelectorAll(".card");
    if (cards.length === 0) return;

    // Simple IntersectionObserver for stagger
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry, index) => {
          if (entry.isIntersecting) {
            setTimeout(() => {
              entry.target.classList.add("animate-in");
            }, index * 80); // Stagger delay
            observer.unobserve(entry.target);
          }
        });
      },
      {
        threshold: 0.1,
      },
    );

    cards.forEach((card) => observer.observe(card));
  }

  // ==================== Table Row Stagger Animation ====================
  function initTableRowAnimation() {
    if (prefersReducedMotion) return;

    const rows = document.querySelectorAll("tbody tr");
    if (rows.length === 0) return;

    rows.forEach((row, index) => {
      setTimeout(() => {
        row.classList.add("animate-in");
      }, index * 40); // Fast stagger for rows
    });
  }

  // ==================== Button Ripple Effect ====================
  function initButtonRipple() {
    if (prefersReducedMotion) return;

    const buttons = document.querySelectorAll("button, .btn");

    buttons.forEach((button) => {
      button.addEventListener("click", function (e) {
        // Don't add ripple to logout or danger buttons in certain contexts
        const rect = this.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        const ripple = document.createElement("span");
        ripple.classList.add("ripple");
        ripple.style.left = x + "px";
        ripple.style.top = y + "px";

        this.appendChild(ripple);

        setTimeout(() => {
          ripple.remove();
        }, 600);
      });
    });
  }

  // ==================== Input Focus Enhancement ====================
  function initInputFocus() {
    const inputs = document.querySelectorAll("input, select, textarea");

    inputs.forEach((input) => {
      input.addEventListener("focus", function () {
        this.parentElement?.classList.add("input-focused");
      });

      input.addEventListener("blur", function () {
        this.parentElement?.classList.remove("input-focused");
      });
    });
  }

  // ==================== Alert Auto Fade-In ====================
  function initAlertAnimation() {
    if (prefersReducedMotion) return;

    const alerts = document.querySelectorAll(".alert");
    alerts.forEach((alert, index) => {
      setTimeout(() => {
        alert.style.opacity = "1";
      }, index * 100);
    });
  }

  // ==================== Password Toggle ====================
  function initPasswordToggle() {
    const toggleButtons = document.querySelectorAll('.password-toggle');
    
    toggleButtons.forEach(button => {
      button.addEventListener('click', function() {
        const container = this.closest('.password-field');
        const input = container.querySelector('input[type="password"], input[type="text"]');
        const eyeIcon = this.querySelector('.eye-icon');
        const eyeOffIcon = this.querySelector('.eye-off-icon');
        
        if (input.type === 'password') {
          input.type = 'text';
          eyeIcon.style.display = 'none';
          eyeOffIcon.style.display = 'block';
        } else {
          input.type = 'password';
          eyeIcon.style.display = 'block';
          eyeOffIcon.style.display = 'none';
        }
      });
    });
  }

  // ==================== Mobile Sidebar ====================
  function initMobileSidebar() {
    const hamburger = document.getElementById('hamburger');
    if (!hamburger) return;

    hamburger.addEventListener('click', () => {
      document.body.classList.toggle('sidebar-open');
    });

    // Close on overlay click
    document.body.addEventListener('click', (e) => {
      if (document.body.classList.contains('sidebar-open') && 
          !e.target.closest('.sidebar') && 
          !e.target.closest('.hamburger')) {
        document.body.classList.remove('sidebar-open');
      }
    });

    // Close on sidebar link click (mobile navigation)
    document.querySelectorAll('.sidebar a').forEach(link => {
      link.addEventListener('click', () => {
        if (window.innerWidth <= 700) {
          document.body.classList.remove('sidebar-open');
        }
      });
    });
  }

  // ==================== Initialize All ====================
  function init() {
    // Always run
    initTopbarScroll();
    initInputFocus();
    initPasswordToggle();
    initMobileSidebar();

    // Animation-dependent
    initCardAnimation();
    initTableRowAnimation();
    initButtonRipple();
  }

  // Run on DOMContentLoaded
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
