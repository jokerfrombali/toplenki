/* Витрина: фильтры, сортировка, «показать ещё». Работает на клиенте. */
(function () {
  var shop = document.getElementById('shop'); if (!shop) return;
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return [].slice.call((c || document).querySelectorAll(s)); };
  var grid = $('#prodgrid'), cards = $$('.card--shop', grid), per = +shop.dataset.per || 24, shown = per;
  var f = $('#shopf'), q = $('#sf-q'), pmin = $('#sf-pmin'), pmax = $('#sf-pmax'), sort = $('#sf-sort'), more = $('#sf-more'), none = $('#sf-none');
  var orig = cards.slice();
  var norm = function (s) { return String(s).toLowerCase().replace(/ё/g, 'е'); };
  var plural = function (n) { var a = n % 100, b = n % 10; return (a > 10 && a < 15) ? 'плёнок' : b === 1 ? 'плёнка' : (b > 1 && b < 5) ? 'плёнки' : 'плёнок'; };

  function state() {
    var cat = $('input[name=sf-cat]:checked'), tones = $$('.sf-tone[aria-pressed=true]').map(function (b) { return b.dataset.tone; }), fm = $$('[data-fmt]', f).filter(function (c) { return c.checked; }).map(function (c) { return c.dataset.fmt; });
    return { q: norm(q.value.trim()), cat: cat ? cat.value : '', min: parseInt(pmin.value, 10) || 0, max: parseInt(pmax.value, 10) || 0, tones: tones, fmt: fm };
  }
  function active(s) { return (s.q ? 1 : 0) + (s.cat ? 1 : 0) + (s.min || s.max ? 1 : 0) + (s.tones.length ? 1 : 0) + (s.fmt.length ? 1 : 0); }
  function apply(reset) {
    if (reset) shown = per;
    var s = state(), list = orig.filter(function (c) {
      var p = +c.dataset.price;
      if (s.q && c.dataset.n.indexOf(s.q) < 0) return false;
      if (s.cat && c.dataset.cat !== s.cat) return false;
      if (s.min && p < s.min) return false;
      if (s.max && p > s.max) return false;
      if (s.tones.length && s.tones.indexOf(c.dataset.tone) < 0) return false;
      if (s.fmt.length && !s.fmt.some(function (x) { return (' ' + c.dataset.fmt + ' ').indexOf(' ' + x + ' ') > -1; })) return false;
      return true;
    });
    var v = sort.value;
    if (v) list = list.slice().sort(function (a, b) { return v === 'pa' ? a.dataset.price - b.dataset.price : v === 'pd' ? b.dataset.price - a.dataset.price : a.dataset.n.localeCompare(b.dataset.n, 'ru'); });
    list.forEach(function (c) { grid.appendChild(c); });
    cards.forEach(function (c) { c.hidden = true; });
    list.forEach(function (c, i) { c.hidden = i >= shown; });
    $('#sf-n').textContent = list.length; $('#sf-w').textContent = plural(list.length);
    none.hidden = list.length > 0;
    var left = list.length - shown; more.hidden = left <= 0; more.textContent = 'Показать ещё ' + Math.min(per, left) + ' из ' + left;
    var n = active(s), b = $('#sf-badge'); b.hidden = !n; b.textContent = n;
    if (shop.dataset.scope === 'all') { try { var u = new URL(location.href); s.cat ? u.searchParams.set('cat', s.cat) : u.searchParams.delete('cat'); history.replaceState(null, '', u); } catch (e) {} }
  }
  function reset() { q.value = ''; pmin.value = ''; pmax.value = ''; sort.value = ''; $$('.sf-tone').forEach(function (b) { b.setAttribute('aria-pressed', 'false'); }); $$('[data-fmt]', f).forEach(function (c) { c.checked = false; }); var a = $('input[name=sf-cat][value=""]'); if (a) a.checked = true; apply(true); }

  f.addEventListener('input', function (e) { apply(true); });
  f.addEventListener('change', function () { apply(true); });
  $$('.sf-tone').forEach(function (b) { b.addEventListener('click', function () { b.setAttribute('aria-pressed', b.getAttribute('aria-pressed') !== 'true'); apply(true); }); });
  sort.addEventListener('change', function () { apply(true); });
  more.addEventListener('click', function () { shown += per; apply(false); });
  $('#sf-reset').addEventListener('click', reset); $('#sf-reset2').addEventListener('click', reset);
  document.addEventListener('click', function (e) {
    if (e.target.closest('[data-sf-open]')) { f.classList.add('on'); document.querySelector('.sh-ov') && document.querySelector('.sh-ov').classList.add('on'); }
    if (e.target.classList && e.target.classList.contains('sh-ov')) f.classList.remove('on');
    if (e.target.closest('[data-sf-close]')) { f.classList.remove('on'); var o = document.querySelector('.sh-ov'); if (o && !document.querySelector('.sh-drawer.on,.sh-modal.on')) o.classList.remove('on'); }
  });
  var pre = new URLSearchParams(location.search).get('cat'); if (pre) { var r = $('input[name=sf-cat][value="' + pre + '"]'); if (r) r.checked = true; }
  apply(true);
})();
