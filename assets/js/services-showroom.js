// Services page "Service Showroom": spin the 3D turntable (drag, arrows,
// chips or keyboard) and the chosen service's section opens below. Links to
// /services#bike etc. open that service directly.
(function () {
  var viewport = document.getElementById('sr-viewport');
  var ring = document.getElementById('sr-ring');
  var plate = document.getElementById('sr-plate');
  if (!viewport || !ring) return;

  var faces = [].slice.call(ring.querySelectorAll('.sr-face'));
  var chips = [].slice.call(document.querySelectorAll('.sr-chip'));
  var counter = document.getElementById('sr-count');
  var N = faces.length;
  var STEP = 360 / N;
  var ids = faces.map(function (f) { return f.getAttribute('href').slice(1); });
  var panels = ids.map(function (id) { return document.getElementById(id); });
  var angle = 0;      // continuous ring angle, so it always turns the short way
  var current = -1;

  function mod(n) { return ((n % N) + N) % N; }

  function paint(a) {
    ring.style.setProperty('--rot', a + 'deg');
    if (plate) plate.style.setProperty('--rot', a + 'deg');
    // how far (in faces) each face is from the front, for dimming
    var front = mod(Math.round(-a / STEP));
    faces.forEach(function (f, i) {
      var d = Math.abs(i - front);
      f.setAttribute('data-dist', String(Math.min(d, N - d)));
    });
  }

  function select(i, opts) {
    opts = opts || {};
    i = mod(i);
    // turn the shortest way from the current angle
    var target = -i * STEP;
    var diff = ((target - angle) % 360 + 540) % 360 - 180;
    angle += diff;
    paint(angle);

    if (i === current) return;
    current = i;
    panels.forEach(function (p, k) { if (p) p.classList.toggle('is-active', k === i); });
    chips.forEach(function (c, k) {
      c.setAttribute('aria-selected', k === i ? 'true' : 'false');
      c.tabIndex = k === i ? 0 : -1;
    });
    if (counter) counter.textContent = (i + 1 < 10 ? '0' : '') + (i + 1);
    if (opts.updateHash !== false && history.replaceState) {
      history.replaceState(null, '', '#' + ids[i]);
    }
  }

  function indexFromHash() {
    var id = decodeURIComponent(location.hash.slice(1));
    return ids.indexOf(id);
  }

  function scrollToShowroom(instant) {
    var top = viewport.closest('.svc-showroom').getBoundingClientRect().top + window.pageYOffset - 70;
    window.scrollTo({ top: Math.max(0, top), behavior: instant ? 'instant' : 'smooth' });
  }

  // ---------- clicks: faces, chips, arrows, in-page #links ----------
  var dragged = false;
  // On phones the opened details sit below the fold, so after a tap we
  // glide down to them (once the ring has turned) so the change is visible.
  var isPhone = window.matchMedia('(max-width: 700px)');
  function showDetails(i, delay) {
    var p = panels[i];
    if (!p) return;
    setTimeout(function () {
      window.scrollTo({ top: p.getBoundingClientRect().top + window.pageYOffset - 80, behavior: 'smooth' });
    }, delay);
  }
  faces.forEach(function (f, i) {
    f.addEventListener('click', function (e) {
      e.preventDefault();
      if (dragged) return;
      if (i === current) {
        showDetails(i, 0);   // front face: jump to its details
      } else {
        select(i);
        if (isPhone.matches) showDetails(i, 650);
      }
    });
  });
  chips.forEach(function (c, i) {
    c.addEventListener('click', function (e) {
      e.preventDefault();
      select(i);
      if (isPhone.matches) showDetails(i, 650);
    });
    c.addEventListener('keydown', function (e) {
      var k = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
      if (!k) return;
      e.preventDefault();
      select(current + k);
      chips[current].focus();
    });
  });
  document.querySelector('.sr-prev').addEventListener('click', function () { select(current - 1); });
  document.querySelector('.sr-next').addEventListener('click', function () { select(current + 1); });

  // Other links on this page that point at a service section
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a[href*="#"]');
    if (!a || a.classList.contains('sr-face') || a.classList.contains('sr-chip')) return;
    var url = new URL(a.href, location.href);
    if (url.pathname !== location.pathname) return;
    var i = ids.indexOf(url.hash.slice(1));
    if (i < 0) return;
    e.preventDefault();
    select(i);
    scrollToShowroom();
  });

  // ---------- drag / swipe to spin ----------
  var startX = 0, startAngle = 0, pointerId = null;
  viewport.addEventListener('pointerdown', function (e) {
    if (e.button !== 0) return;
    pointerId = e.pointerId;
    startX = e.clientX;
    startAngle = angle;
    dragged = false;
  });
  viewport.addEventListener('pointermove', function (e) {
    if (e.pointerId !== pointerId) return;
    var dx = e.clientX - startX;
    if (!dragged && Math.abs(dx) > 6) {
      dragged = true;
      viewport.classList.add('is-dragging');
      viewport.setPointerCapture(pointerId);
    }
    if (dragged) {
      angle = startAngle + dx * 0.35;
      paint(angle);
    }
  });
  function endDrag(e) {
    if (e.pointerId !== pointerId) return;
    pointerId = null;
    viewport.classList.remove('is-dragging');
    if (dragged) {
      select(Math.round(-angle / STEP));
      // let the click that follows a drag be ignored, then reset
      setTimeout(function () { dragged = false; }, 0);
    }
  }
  viewport.addEventListener('pointerup', endDrag);
  viewport.addEventListener('pointercancel', endDrag);

  window.addEventListener('hashchange', function () {
    var i = indexFromHash();
    if (i >= 0) { select(i, { updateHash: false }); scrollToShowroom(); }
  });

  // ---------- start ----------
  var start = indexFromHash();
  if (start >= 0) {
    select(start, { updateHash: false });
    scrollToShowroom(true);
    // the browser's own #hash jump and late-loading images can move the page
    // after this runs, so settle on the showroom again once everything's in
    window.addEventListener('load', function () { setTimeout(function () { scrollToShowroom(true); }, 0); });
  } else {
    // a small intro spin so the turntable reads as something you can turn:
    // jump (without transition) one face back, then glide to the first face
    select(0, { updateHash: false });
    viewport.classList.add('is-dragging');
    paint(STEP);
    void ring.offsetWidth;
    viewport.classList.remove('is-dragging');
    setTimeout(function () { paint(angle); }, 300);
  }
})();
