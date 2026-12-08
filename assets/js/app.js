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

  // ==================== Stat Count-Up Animation ====================
  function initStatCountUp() {
    const stats = document.querySelectorAll(".stat");
    if (stats.length === 0 || prefersReducedMotion) return;

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            const target = entry.target;
            const finalValue = parseInt(target.textContent) || 0;

            if (finalValue === 0) return;

            let currentValue = 0;
            const duration = 800;
            const startTime = performance.now();

            function animate(currentTime) {
              const elapsed = currentTime - startTime;
              const progress = Math.min(elapsed / duration, 1);

              // Easing function (easeOutCubic)
              const easeProgress = 1 - Math.pow(1 - progress, 3);

              currentValue = Math.floor(finalValue * easeProgress);
              target.textContent = currentValue;

              if (progress < 1) {
                requestAnimationFrame(animate);
              } else {
                target.textContent = finalValue; // Ensure final value
              }
            }

            requestAnimationFrame(animate);
            observer.unobserve(target);
          }
        });
      },
      {
        threshold: 0.5,
      },
    );

    stats.forEach((stat) => observer.observe(stat));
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

  // ==================== Initialize All ====================
  function init() {
    // Always run
    initTopbarScroll();
    initInputFocus();
    initPasswordToggle();

    // Animation-dependent
    initCardAnimation();
    initTableRowAnimation();
    initStatCountUp();
    initButtonRipple();
  }

  // Run on DOMContentLoaded
  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
