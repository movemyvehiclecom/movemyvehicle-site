document.documentElement.classList.add('js-3d');

document.addEventListener('DOMContentLoaded', function () {
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

  // Tilt cards follow the mouse (desktop only)
  if (finePointer && !reduceMotion) {
    document.querySelectorAll('.tilt-3d, .cta-3d').forEach(function (card) {
      // The wide quote banner tilts less than the small cards
      var strength = card.classList.contains('cta-3d') ? 0.4 : 1;
      card.addEventListener('pointermove', function (e) {
        var r = card.getBoundingClientRect();
        var x = (e.clientX - r.left) / r.width;
        var y = (e.clientY - r.top) / r.height;
        card.classList.add('is-tilting');
        card.style.setProperty('--ry', ((x - 0.5) * 16 * strength).toFixed(2) + 'deg');
        card.style.setProperty('--rx', ((0.5 - y) * 12 * strength).toFixed(2) + 'deg');
        card.style.setProperty('--mx', (x * 100).toFixed(1) + '%');
        card.style.setProperty('--my', (y * 100).toFixed(1) + '%');
      });
      card.addEventListener('pointerleave', function () {
        card.classList.remove('is-tilting');
        card.style.setProperty('--rx', '0deg');
        card.style.setProperty('--ry', '0deg');
      });
    });
  }

  // Hero: heading tilts and backdrop drifts with the mouse
  var hero = document.querySelector('.cine-hero');
  if (hero && finePointer && !reduceMotion) {
    hero.addEventListener('pointermove', function (e) {
      var r = hero.getBoundingClientRect();
      hero.style.setProperty('--px', (((e.clientX - r.left) / r.width) * 2 - 1).toFixed(3));
      hero.style.setProperty('--py', (((e.clientY - r.top) / r.height) * 2 - 1).toFixed(3));
    });
    hero.addEventListener('pointerleave', function () {
      hero.style.setProperty('--px', '0');
      hero.style.setProperty('--py', '0');
    });
  }

  // 3D truck turns as its section scrolls through the viewport
  var stage = document.querySelector('.truck-stage');
  var scene = document.querySelector('.truck3d-scene');
  if (stage && scene && !reduceMotion) {
    var ticking = false;
    var update = function () {
      ticking = false;
      var r = stage.getBoundingClientRect();
      var vh = window.innerHeight;
      if (r.bottom < 0 || r.top > vh) return;
      var progress = Math.min(1, Math.max(0, (vh - r.top) / (vh + r.height)));
      scene.style.setProperty('--turn', (-55 + progress * 45).toFixed(2) + 'deg');
    };
    window.addEventListener('scroll', function () {
      if (!ticking) { ticking = true; requestAnimationFrame(update); }
    }, { passive: true });
    update();
  }

  // Whole service card is clickable and opens the same page as its "Learn more" link
  document.querySelectorAll('.service-card').forEach(function (card) {
    var link = card.querySelector('.card-link');
    if (!link) return;
    card.style.cursor = 'pointer';
    card.addEventListener('click', function (e) {
      if (e.target.closest('a')) return;
      if (window.getSelection && String(window.getSelection())) return;
      if (e.ctrlKey || e.metaKey) {
        window.open(link.href, '_blank');
      } else {
        window.location.href = link.href;
      }
    });
  });

  // "Why Choose Us": clicking a card opens a popup with its full description
  var whyModal = document.querySelector('.why-modal');
  if (whyModal && typeof whyModal.showModal === 'function') {
    var lastFocus = null;
    var openWhy = function (card) {
      var icon = card.querySelector('.icon-circle');
      whyModal.querySelector('.why-modal-icon').textContent = icon ? icon.textContent : '';
      whyModal.querySelector('#why-modal-title').textContent = card.querySelector('h3').textContent;
      whyModal.querySelector('.why-modal-body').innerHTML = card.querySelector('.why-detail').innerHTML;
      lastFocus = document.activeElement;
      document.body.classList.add('why-modal-open');
      whyModal.showModal();
      whyModal.querySelector('.why-modal-panel').scrollTop = 0;
    };
    document.querySelectorAll('.why-card').forEach(function (card) {
      card.addEventListener('click', function (e) {
        if (e.target.closest('a')) return;
        openWhy(card);
      });
    });
    whyModal.querySelector('.why-modal-close').addEventListener('click', function () { whyModal.close(); });
    // Clicking the dark backdrop (outside the panel) closes it
    whyModal.addEventListener('click', function (e) { if (e.target === whyModal) whyModal.close(); });
    whyModal.addEventListener('close', function () {
      document.body.classList.remove('why-modal-open');
      if (lastFocus) lastFocus.focus();
    });
  } else {
    // Very old browsers: show the details inline instead of a popup
    document.querySelectorAll('.why-detail').forEach(function (d) { d.hidden = false; });
    document.querySelectorAll('.why-more').forEach(function (b) { b.hidden = true; });
  }

  // Step 1 ("Get a Quote") jumps to the booking bar and puts the cursor in it
  document.querySelectorAll('[data-focus-quote]').forEach(function (link) {
    link.addEventListener('click', function (e) {
      var bar = document.getElementById('quick-quote');
      if (!bar) return;
      e.preventDefault();
      bar.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
      bar.classList.remove('is-flash');
      void bar.offsetWidth;
      bar.classList.add('is-flash');
      setTimeout(function () { document.getElementById('qq-service').focus({ preventScroll: true }); }, reduceMotion ? 0 : 500);
    });
  });

  // Grids marked .reveal-3d rise in card by card when scrolled into view
  document.querySelectorAll('.reveal-3d').forEach(function (grid) {
    if (reduceMotion || !('IntersectionObserver' in window)) {
      grid.classList.add('in-view');
      return;
    }
    // Trigger on the grid's top edge entering the screen, not on a share of its
    // height: a long grid (e.g. the blog list on a phone) may never be 15% visible.
    var obs = new IntersectionObserver(function (entries) {
      if (entries[0].isIntersecting) {
        grid.classList.add('in-view');
        obs.disconnect();
      }
    }, { threshold: 0, rootMargin: '0px 0px -12% 0px' });
    obs.observe(grid);
  });

  // How It Works: the truck drives along the road as you scroll, and each
  // step it reaches lights up
  var journey = document.querySelector('.journey-3d');
  if (journey) {
    var road = journey.querySelector('.journey-road');
    var truck = journey.querySelector('.journey-truck');
    var jSteps = journey.querySelectorAll('.step');
    var vertical = window.matchMedia('(max-width: 1100px)');
    var jTicking = false;
    var updateJourney = function () {
      jTicking = false;
      var r = journey.getBoundingClientRect();
      var vh = window.innerHeight;
      // 0 when the section's top is near the bottom of the screen, 1 when its bottom passes the middle
      var p = (vh * 0.85 - r.top) / (r.height + vh * 0.35);
      p = Math.min(1, Math.max(0, p));
      var roadLen = vertical.matches ? road.offsetHeight : road.offsetWidth;
      journey.style.setProperty('--road', roadLen + 'px');
      journey.style.setProperty('--p', p.toFixed(4));
      // Work out where the truck's front will be from p (its CSS move is
      // animated, so reading its live position would lag behind)
      var rr = road.getBoundingClientRect();
      var truckLen = truck.offsetWidth;
      var front = p * (roadLen - truckLen) + truckLen;
      jSteps.forEach(function (step) {
        var sr = step.getBoundingClientRect();
        var reached = vertical.matches
          ? front >= sr.top - rr.top + 40
          : front >= sr.left - rr.left + sr.width * 0.35;
        step.classList.toggle('is-done', reached);
      });
    };
    window.addEventListener('scroll', function () {
      if (!jTicking) { jTicking = true; requestAnimationFrame(updateJourney); }
    }, { passive: true });
    window.addEventListener('resize', updateJourney);
    updateJourney();
  }

  // Steps rise into place when scrolled into view
  var steps = document.querySelector('.steps-3d');
  if (steps) {
    if (reduceMotion || !('IntersectionObserver' in window)) {
      steps.classList.add('in-view');
    } else {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            steps.classList.add('in-view');
            io.disconnect();
          }
        });
      }, { threshold: 0.25 });
      io.observe(steps);
    }
  }
});
