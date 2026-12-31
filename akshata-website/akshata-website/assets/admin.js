(function () {
  // Make big phone photos smaller in the browser, so they upload quickly and fit hosting limits.
  function shrink(file) {
    var MAX = 1800;
    if (!/^image\//.test(file.type) && !/\.hei[cf]$/i.test(file.name)) return Promise.reject(new Error('is not a photo.'));
    return new Promise(function (ok, no) {
      var url = URL.createObjectURL(file), img = new Image();
      img.onload = function () {
        var k = Math.min(1, MAX / Math.max(img.naturalWidth, img.naturalHeight));
        if (k === 1 && file.size < 1500000 && /(jpeg|png|webp)$/.test(file.type)) { URL.revokeObjectURL(url); return ok(file); }
        var c = document.createElement('canvas');
        c.width = Math.round(img.naturalWidth * k); c.height = Math.round(img.naturalHeight * k);
        c.getContext('2d').drawImage(img, 0, 0, c.width, c.height);
        URL.revokeObjectURL(url);
        var png = file.type === 'image/png';
        c.toBlob(function (b) { b ? ok(new File([b], png ? 'photo.png' : 'photo.jpg', { type: b.type })) : ok(file); }, png ? 'image/png' : 'image/jpeg', 0.88);
      };
      img.onerror = function () { URL.revokeObjectURL(url); no(new Error('cannot be opened by this browser. iPhone HEIC photos need to be saved as JPG first.')); };
      img.src = url;
    });
  }

  // Single photo fields: shrink on choose, then show a preview
  document.querySelectorAll('[data-shrink]').forEach(function (input) {
    input.addEventListener('change', function () {
      var f = input.files[0]; if (!f) return;
      var btn = input.form.querySelector('.save button'), pre = document.querySelector('[data-preview="' + input.id + '"]');
      var old = input.parentNode.querySelector('.note'); if (old) old.remove();
      btn.disabled = true;
      shrink(f).then(function (s) {
        var dt = new DataTransfer(); dt.items.add(s); input.files = dt.files;
        pre.src = URL.createObjectURL(s); pre.hidden = false;
      }).catch(function (x) {
        input.value = '';
        var p = document.createElement('p'); p.className = 'note bad'; p.setAttribute('role', 'alert');
        p.textContent = f.name + ' ' + x.message; input.parentNode.appendChild(p);
      }).then(function () { btn.disabled = false; });
    });
  });

  // Gallery: send photos one after another
  var form = document.querySelector('[data-upload]');
  if (form) form.addEventListener('submit', function (ev) {
    ev.preventDefault();
    var files = Array.prototype.slice.call(form.photo.files), out = form.querySelector('.progress'), btn = form.querySelector('button'), done = 0, bad = 0;
    var album = form.album.value;
    if (!files.length) return;
    btn.disabled = true; out.innerHTML = '<p></p>';
    // Sent last to first, so the first photo chosen ends up first in the gallery.
    files.reverse().reduce(function (chain, f) {
      return chain.then(function () {
        out.firstChild.textContent = 'Uploading ' + (done + bad + 1) + ' of ' + files.length + '. Keep this page open.';
        return shrink(f).then(function (s) {
          var d = new FormData(); d.append('token', form.token.value); d.append('do', 'upload'); d.append('album', album); d.append('photo', s);
          return fetch('index.php?p=gallery', { method: 'POST', body: d, headers: { 'X-Requested-With': 'fetch' }, credentials: 'same-origin' });
        }).then(function (r) { return r.text().then(function (t) { if (!r.ok || t !== 'ok') throw new Error('was not uploaded. ' + (r.ok || r.status >= 500 || r.status === 413 ? 'The server refused it.' : t)); done++; }); })
          .catch(function (x) { bad++; var p = document.createElement('p'); p.className = 'note bad'; p.textContent = f.name + ' ' + x.message; out.appendChild(p); });
      });
    }, Promise.resolve()).then(function () {
      if (!bad) return location.assign('index.php?p=gallery&added=' + done);
      btn.disabled = false; form.photo.value = '';
      out.firstChild.textContent = done + ' uploaded, ' + bad + ' not uploaded.' + (done ? ' Reload the page to see the new photos.' : '');
    });
  });

  // Delete buttons ask for a second press
  document.querySelectorAll('[data-sure]').forEach(function (b) {
    var text = b.textContent;
    b.addEventListener('click', function (ev) {
      if (b.classList.contains('sure')) return;
      ev.preventDefault(); b.classList.add('sure'); b.textContent = b.dataset.sure;
      setTimeout(function () { b.classList.remove('sure'); b.textContent = text; }, 4000);
    });
  });
})();
