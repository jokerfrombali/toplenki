/* Живой поиск по каталогу: подсказки при вводе, стрелки, Enter, Esc */
(function () {
  var C = window.TLSEARCH || {};
  var form = document.querySelector('.hdr .search'); if (!form) return;
  var input = form.querySelector('input'), hdr = document.querySelector('.hdr');
  var btn = document.querySelector('[data-search-open]');
  var box = document.createElement('div'); box.className = 'sr'; box.setAttribute('role', 'listbox'); box.id = 'sr-box'; box.hidden = true; form.appendChild(box);
  input.setAttribute('aria-controls', 'sr-box'); input.setAttribute('aria-autocomplete', 'list');
  var data = null, loading = null, cur = -1, items = [];
  var norm = function (s) { return String(s).toLowerCase().replace(/ё/g, 'е').replace(/[“”«»"']/g, ' ').replace(/\s+/g, ' ').trim(); };
  var esc = function (s) { return String(s).replace(/[&<>"]/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]; }); };
  var rub = function (n) { return Math.round(n).toLocaleString('ru-RU').replace(/ /g, ' ') + ' ₽'; };
  var home = (C.home || '/').replace(/\/?$/, '/');
  var TYPE = { p: 'Плёнка', c: 'Раздел', s: 'Услуга', a: 'Статья', i: 'Страница' }, ORDER = { p: 0, c: 1, s: 2, i: 3, a: 4 };

  function load() {
    if (data) return Promise.resolve(data);
    if (!loading) loading = fetch(C.index).then(function (r) { return r.json(); }).then(function (j) { data = j.map(function (x) { x.k = norm(x.t + ' ' + (x.w || '')); return x; }); return data; }).catch(function () { data = []; return data; });
    return loading;
  }
  function find(q) {
    var t = norm(q).split(' ').filter(Boolean); if (!t.length) return [];
    var res = [];
    data.forEach(function (x) {
      var sc = 0; for (var i = 0; i < t.length; i++) { var p = x.k.indexOf(t[i]); if (p < 0) return; sc += p === 0 ? 3 : (x.k.charAt(p - 1) === ' ' ? 2 : 1); }
      res.push([sc * 10 - ORDER[x.y] * 4 - Math.min(x.t.length, 60) / 20, x]);
    });
    res.sort(function (a, b) { return b[0] - a[0]; });
    return res.slice(0, 9).map(function (r) { return r[1]; });
  }
  function paint(q) {
    items = find(q); cur = -1;
    if (!q.trim()) { box.hidden = true; return; }
    if (!items.length) { box.innerHTML = '<div class="sr__none">Ничего не нашли по «' + esc(q) + '». Попробуйте «Silver», «бронепленка» или откройте <a href="' + home + 'catalog/">каталог</a>.</div>'; box.hidden = false; return; }
    box.innerHTML = items.map(function (x, i) {
      var meta = x.y === 'p' && x.m ? 'от ' + rub(x.m) : TYPE[x.y];
      var pic = x.y === 'p' ? '<span class="sr__sw" style="background:' + esc(x.g || '#dde7ef') + '"></span>' : '<span class="sr__ic">' + (x.y === 'c' ? '▦' : x.y === 's' ? '✦' : '☰') + '</span>';
      return '<a class="sr__i" role="option" id="sr-' + i + '" href="' + esc(home + x.u.replace(/^\//, '')) + '" data-i="' + i + '">' + pic + '<span class="sr__t">' + esc(x.t) + '</span><span class="sr__m">' + esc(meta) + '</span></a>';
    }).join('') + '<a class="sr__all" href="' + esc(home + '?s=' + encodeURIComponent(q.trim())) + '">Все результаты по «' + esc(q.trim()) + '» →</a>';
    box.hidden = false;
  }
  function mark(n) {
    var els = box.querySelectorAll('.sr__i'); if (!els.length) return;
    cur = (n + els.length) % els.length;
    [].forEach.call(els, function (e, i) { e.classList.toggle('on', i === cur); e.setAttribute('aria-selected', i === cur); });
    els[cur].scrollIntoView({ block: 'nearest' }); input.setAttribute('aria-activedescendant', 'sr-' + cur);
  }
  var timer;
  input.addEventListener('input', function () { var q = input.value; load().then(function () { if (q === input.value) paint(q); }); });
  input.addEventListener('focus', function () { load(); if (input.value.trim() && data) paint(input.value); });
  input.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowDown') { e.preventDefault(); mark(cur + 1); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); mark(cur - 1); }
    else if (e.key === 'Enter' && cur >= 0) { e.preventDefault(); location.href = box.querySelectorAll('.sr__i')[cur].href; }
    else if (e.key === 'Escape') { box.hidden = true; hdr.classList.remove('s-open'); if (btn) btn.setAttribute('aria-expanded', 'false'); }
  });
  document.addEventListener('click', function (e) {
    if (e.target.closest('[data-search-open]')) { var o = hdr.classList.toggle('s-open'); btn.setAttribute('aria-expanded', o); if (o) { setTimeout(function () { input.focus(); }, 30); } else box.hidden = true; return; }
    if (!e.target.closest('.search')) { box.hidden = true; if (hdr.classList.contains('s-open')) { hdr.classList.remove('s-open'); if (btn) btn.setAttribute('aria-expanded', 'false'); } }
  });
  form.addEventListener('submit', function (e) { if (!input.value.trim()) e.preventDefault(); });
})();
