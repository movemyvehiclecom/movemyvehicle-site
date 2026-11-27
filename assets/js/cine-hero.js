(function () {
  var hero = document.querySelector('.cine-hero');
  if (!hero) return;

  var ORDER = ['car', 'bike', 'dealer'];
  var DATA = {
    car: {
      name: 'CARS',
      label: 'Car Transport',
      lede: 'Hatchback to SUV — every car travels on an insured carrier with doorstep pickup and delivery, anywhere in India.'
    },
    bike: {
      name: 'BIKES',
      label: 'Bike Transport',
      lede: 'Standard to superbike — every bike is carefully crated and strapped before it leaves your doorstep.'
    },
    dealer: {
      name: 'DEALER',
      label: 'Dealer Transport',
      lede: 'Bulk vehicle transport for showrooms and dealerships, scheduled and tracked door to door.'
    }
  };

  var titleLine = hero.querySelector('.cine-title .cine-line');
  var lede = hero.querySelector('.cine-lede');
  var slotL = hero.querySelector('.cine-side-l');
  var slotR = hero.querySelector('.cine-side-r');
  var labelL = hero.querySelector('.cine-label-l');
  var labelR = hero.querySelector('.cine-label-r');

  function paintSlot(button, planet) {
    if (!button) return;
    button.dataset.planet = planet;
    button.setAttribute('aria-label', 'Show ' + DATA[planet].label);
    var icons = button.querySelectorAll('svg[data-vehicle]');
    icons.forEach(function (svg) {
      svg.classList.toggle('is-shown', svg.dataset.vehicle === planet);
    });
  }

  function show(next) {
    if (!DATA[next]) return;

    if (titleLine) titleLine.textContent = DATA[next].name;
    if (lede) lede.textContent = DATA[next].lede;

    var rest = ORDER.filter(function (p) { return p !== next; });
    paintSlot(slotL, rest[0]);
    paintSlot(slotR, rest[1]);
    if (labelL) labelL.textContent = DATA[rest[0]].label;
    if (labelR) labelR.textContent = DATA[rest[1]].label;
  }

  [slotL, slotR].forEach(function (btn) {
    if (!btn) return;
    btn.addEventListener('click', function () {
      show(btn.dataset.planet);
    });
  });

  show('car');

  // Entrance animation — runs once, then cleans itself up.
  var reduceMotion = window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!reduceMotion) {
    hero.classList.add('anim');
    var start = function () {
      requestAnimationFrame(function () {
        requestAnimationFrame(function () {
          hero.classList.add('play');
          setTimeout(function () {
            hero.classList.remove('anim', 'play');
          }, 1600);
        });
      });
    };
    if (document.fonts && document.fonts.ready) {
      var guard = setTimeout(start, 500);
      document.fonts.ready.then(function () {
        clearTimeout(guard);
        start();
      });
    } else {
      start();
    }
  }
})();
