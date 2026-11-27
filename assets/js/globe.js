document.addEventListener('DOMContentLoaded', function () {
  var globeEl = document.getElementById('india-map');
  var feed = document.getElementById('activity-feed');
  function addPulseMarker() {
    if (!globeEl) return;
    var marker = document.createElement('span');
    marker.className = 'globe-marker globe-marker--pulse';
    // Jitter near the Gurugram hub — our busiest — so it reads as "a new
    // booking just came in" without claiming a precise city position.
    var left = 30.9 + (Math.random() * 8 - 4);
    var top = 28.9 + (Math.random() * 8 - 4);
    marker.style.left = left + '%';
    marker.style.top = top + '%';
    globeEl.appendChild(marker);
    setTimeout(function () {
      if (marker.parentNode) marker.parentNode.removeChild(marker);
    }, 3600);
  }

  // The feed rotates through real website enquiries (last 30 days, from
  // /activity) and the popular routes we publish, each clearly labelled as
  // what it is. A brand-new enquiry jumps straight to the top.
  var VISIBLE = 4;
  var ROTATE_MS = 3200;
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var routes = [];
  try { routes = JSON.parse(feed && feed.getAttribute('data-routes')) || []; } catch (e) {}
  var enquiries = [];
  var cursor = 0;

  function ago(t) {
    var s = Math.max(0, Math.floor(Date.now() / 1000 - t));
    if (s < 3600) return s < 120 ? 'just now' : Math.floor(s / 60) + ' min ago';
    if (s < 86400) { var h = Math.floor(s / 3600); return h + (h === 1 ? ' hour ago' : ' hours ago'); }
    var d = Math.floor(s / 86400);
    return d + (d === 1 ? ' day ago' : ' days ago');
  }

  // Alternate enquiry / route so both kinds stay in view.
  function buildPlaylist() {
    var list = [];
    var n = Math.max(enquiries.length, routes.length);
    for (var i = 0; i < n; i++) {
      if (i < enquiries.length) list.push({ kind: 'enquiry', data: enquiries[i] });
      if (i < routes.length) list.push({ kind: 'route', data: routes[i] });
    }
    return list;
  }

  function makeItem(item) {
    var li = document.createElement('li');
    li.className = 'activity-item activity-item--' + item.kind;
    var dot = document.createElement('span');
    dot.className = 'dot';
    var text = document.createElement('span');
    text.className = 'activity-text';
    var meta = document.createElement('span');
    meta.className = 'activity-meta';
    if (item.kind === 'enquiry') {
      var e = item.data;
      var icons = { Bike: '🏍️', Home: '🏠', Office: '🏢' };
      text.textContent = (icons[e.vehicle] || '🚗') + ' Enquiry: ' + (e.city || '') + (e.drop ? ' → ' + e.drop : '');
      meta.textContent = ago(e.time);
    } else {
      var r = item.data;
      text.textContent = '🛣️ Popular route: ' + r[0] + ' → ' + r[1];
      meta.textContent = r[2];
    }
    li.appendChild(dot);
    li.appendChild(text);
    li.appendChild(meta);
    return li;
  }

  function pushItem(item) {
    if (!feed) return;
    var li = makeItem(item);
    if (!reduceMotion) li.classList.add('is-entering');
    feed.insertBefore(li, feed.firstChild);
    while (feed.children.length > VISIBLE) feed.removeChild(feed.lastChild);
  }

  function next() {
    var list = buildPlaylist();
    if (!list.length) return;
    cursor = cursor % list.length;
    pushItem(list[cursor]);
    cursor++;
  }

  function fill() {
    if (!feed) return;
    feed.textContent = '';
    cursor = 0;
    var list = buildPlaylist();
    // Show the first few at once (oldest at the bottom), then keep rotating.
    var first = list.slice(0, VISIBLE).reverse();
    first.forEach(function (item) { feed.appendChild(makeItem(item)); });
    cursor = first.length;
  }

  var lastSeen = null;

  function poll() {
    fetch('/activity', { cache: 'no-store' })
      .then(function (res) { return res.ok ? res.json() : []; })
      .then(function (entries) {
        if (!Array.isArray(entries)) return;
        var newest = entries.slice().sort(function (a, b) { return b.time - a.time; });

        if (lastSeen === null) {
          enquiries = newest;
          lastSeen = newest.length ? newest[0].time : 0;
          fill();
          return;
        }

        var fresh = newest.filter(function (e) { return e.time > lastSeen; });
        enquiries = newest;
        fresh.reverse().forEach(function (e) {
          addPulseMarker();
          pushItem({ kind: 'enquiry', data: e });
          lastSeen = e.time;
        });
      })
      .catch(function () {
        // No enquiry data: still rotate the routes.
        if (lastSeen === null) { lastSeen = 0; fill(); }
      });
  }

  if (feed) {
    setInterval(function () { if (!document.hidden) next(); }, ROTATE_MS);
  }

  // Coverage map leans gently towards the pointer
  var covStage = document.querySelector('.cov-stage');
  var covMap = document.getElementById('cov-map');
  if (covStage && covMap && window.matchMedia('(hover: hover)').matches &&
      !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    covStage.parentNode.addEventListener('pointermove', function (e) {
      var r = covStage.getBoundingClientRect();
      var x = Math.max(-1, Math.min(1, (e.clientX - r.left) / r.width * 2 - 1));
      var y = Math.max(-1, Math.min(1, (e.clientY - r.top) / r.height * 2 - 1));
      covMap.style.setProperty('--tx', (-y * 6).toFixed(2) + 'deg');
      covMap.style.setProperty('--ty', (x * 8).toFixed(2) + 'deg');
    });
    covStage.parentNode.addEventListener('pointerleave', function () {
      covMap.style.setProperty('--tx', '0deg');
      covMap.style.setProperty('--ty', '0deg');
    });
  }

  poll();
  setInterval(poll, 8000);

  document.addEventListener('visibilitychange', function () {
    if (document.hidden) return;
    poll();
  });
});
