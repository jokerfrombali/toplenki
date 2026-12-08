(function () {
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };
  var goal = function (n) { if (window.ym && window.__ym) { try { ym(window.__ym, 'reachGoal', n); } catch (e) {} } };
  var cb = $('.catbtn button');
  if (cb) {
    cb.addEventListener('click', function (e) { e.stopPropagation(); var o = cb.parentNode.classList.toggle('open'); cb.setAttribute('aria-expanded', o); });
    document.addEventListener('click', function (e) { if (!e.target.closest('.catbtn')) { cb.parentNode.classList.remove('open'); cb.setAttribute('aria-expanded', 'false'); } });
  }
  var f = $('#prodfilter');
  if (f) f.addEventListener('input', function () {
    var q = f.value.toLowerCase().trim();
    $$('#prodgrid .card').forEach(function (c) { c.style.display = c.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none'; });
  });
  $$('[data-rfq]').forEach(function (a) { a.addEventListener('click', function () { goal('rfq_click'); }); });
  $$('form.form').forEach(function (fm) { fm.addEventListener('submit', function () { goal('rfq_submit'); }); });
  $$('a[href^="tel:"]').forEach(function (a) { a.addEventListener('click', function () { goal('phone_click'); }); });
  $$('input[type=tel]').forEach(function (i) {
    i.addEventListener('input', function () {
      var d = i.value.replace(/\D/g, ''); if (d[0] === '8') d = '7' + d.slice(1); if (d[0] !== '7') d = '7' + d; d = d.slice(0, 11);
      var o = '+7'; if (d.length > 1) o += ' (' + d.slice(1, 4); if (d.length >= 4) o += ') ' + d.slice(4, 7); if (d.length >= 7) o += '-' + d.slice(7, 9); if (d.length >= 9) o += '-' + d.slice(9, 11);
      i.value = o;
    });
  });
  var wf = $('#wfilter');
  if (wf) wf.addEventListener('click', function (e) {
    var b = e.target.closest('button'); if (!b) return;
    $$('#wfilter .chip').forEach(function (x) { x.classList.toggle('is-on', x === b); });
    $$('#gallery .gal').forEach(function (g) { g.classList.toggle('hide', !!b.dataset.c && g.dataset.c !== b.dataset.c); });
  });
  var gal = $('#gallery');
  if (gal) {
    var lb = document.createElement('div'); lb.className = 'lb'; lb.innerHTML = '<button type="button" aria-label="Закрыть">×</button><img alt=""><p></p>'; document.body.appendChild(lb);
    gal.addEventListener('click', function (e) { var a = e.target.closest('.gal'); if (!a) return; e.preventDefault(); $('img', lb).src = a.href; $('p', lb).textContent = a.dataset.cap; lb.classList.add('on'); });
    lb.addEventListener('click', function () { lb.classList.remove('on'); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') lb.classList.remove('on'); });
  }
  var calc = $('#calc');
  if (calc) {
    var rows = $('#calcrows');
    var add = function (w, h, n) {
      var d = document.createElement('div'); d.className = 'crow';
      d.innerHTML = '<label>Ширина, см<input type="number" min="1" value="' + (w || 120) + '" class="cw"></label><label>Высота, см<input type="number" min="1" value="' + (h || 140) + '" class="ch"></label><label>Кол-во<input type="number" min="1" value="' + (n || 1) + '" class="cn"></label><button type="button" class="x" aria-label="Удалить">×</button>';
      rows.appendChild(d);
    };
    var num = function (el) { return parseFloat(el.value) || 0; };
    var fmt = function (v, u) { return (Math.round(v * 100) / 100).toString().replace('.', ',') + ' ' + u; };
    var recalc = function () {
      var area = 0, len = 0, roll = num($('#roll')), res = 1 + num($('#reserve')) / 100;
      $$('.crow', rows).forEach(function (r) {
        var w = num($('.cw', r)) / 100, h = num($('.ch', r)) / 100, n = num($('.cn', r));
        area += w * h * n;
        var side = w <= roll ? w : (h <= roll ? h : roll), other = w <= roll ? h : (h <= roll ? w : w);
        len += Math.ceil(other * 10) / 10 * n * (w <= roll || h <= roll ? 1 : Math.ceil(side / roll));
      });
      var a2 = area * res, l2 = len * res;
      $('#r_area').textContent = fmt(area, 'м²'); $('#r_res').textContent = fmt(a2, 'м²'); $('#r_len').textContent = fmt(l2, 'м');
      var m3 = roll * 3, m30 = roll * 30;
      $('#r_m3').textContent = Math.ceil(a2 / m3) + ' шт. (по площади)'; $('#r_m30').textContent = (a2 / m30 > 0 ? Math.ceil(a2 / m30) : 0) + ' шт. (по площади)';
    };
    add(); add(100, 120, 2);
    $('#addrow').addEventListener('click', function () { add(); recalc(); });
    calc.addEventListener('input', recalc);
    calc.addEventListener('click', function (e) { if (e.target.classList.contains('x')) { e.target.parentNode.remove(); recalc(); } });
    recalc();
  }
})();
