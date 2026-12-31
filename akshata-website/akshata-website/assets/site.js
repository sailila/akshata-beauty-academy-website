(function () {
  document.documentElement.classList.add('js');

  var menu = document.querySelector('.menu'), nav = document.getElementById('nav');
  menu.addEventListener('click', function () {
    var open = nav.classList.toggle('open');
    menu.setAttribute('aria-expanded', open);
    menu.textContent = open ? 'Close' : 'Menu';
  });

  // Palette: a pan shows its look in the mirror
  document.querySelectorAll('[data-palette]').forEach(function (box) {
    var pans = box.querySelectorAll('.pan'), looks = box.querySelectorAll('figure');
    pans.forEach(function (pan) {
      pan.addEventListener('click', function () {
        pans.forEach(function (p) { p.setAttribute('aria-pressed', p === pan); });
        looks.forEach(function (l) { l.hidden = l.id !== pan.getAttribute('aria-controls'); });
      });
    });
  });

  // Gallery filters
  document.querySelectorAll('[data-filter]').forEach(function (b, _, all) {
    b.addEventListener('click', function () {
      all.forEach(function (x) { x.setAttribute('aria-pressed', x === b); });
      document.querySelectorAll('[data-album]').forEach(function (a) { a.hidden = b.dataset.filter !== '' && a.dataset.album !== b.dataset.filter; });
    });
  });

  // Full-screen photos
  var grid = document.querySelector('[data-lightbox]');
  if (!grid || !window.HTMLDialogElement) return;
  var d = document.createElement('dialog'), at = 0, list = [];
  d.className = 'box'; d.setAttribute('aria-label', 'Photo');
  d.innerHTML = '<div class="bar"><span class="count"></span><button type="button" data-a="close">Close</button></div><div class="stage"><img alt=""></div><div class="bar"><button type="button" data-a="prev">Previous</button><span class="cap"></span><button type="button" data-a="next">Next</button></div>';
  document.body.appendChild(d);
  function show(i) {
    at = (i + list.length) % list.length;
    var a = list[at], img = d.querySelector('img');
    img.src = a.href; img.alt = a.querySelector('img').alt;
    d.querySelector('.cap').textContent = a.dataset.caption;
    d.querySelector('.count').textContent = (at + 1) + ' of ' + list.length;
  }
  grid.addEventListener('click', function (ev) {
    var a = ev.target.closest('a'); if (!a) return;
    ev.preventDefault();
    list = Array.prototype.filter.call(grid.querySelectorAll('a'), function (x) { return !x.hidden; });
    show(list.indexOf(a)); d.showModal();
  });
  d.addEventListener('click', function (ev) {
    var b = ev.target.closest('button'), act = b && b.dataset.a;
    if (act === 'close' || ev.target.classList.contains('stage')) d.close();
    if (act === 'prev') show(at - 1);
    if (act === 'next') show(at + 1);
  });
  d.addEventListener('keydown', function (ev) {
    if (ev.key === 'ArrowLeft') show(at - 1);
    if (ev.key === 'ArrowRight') show(at + 1);
  });
})();
