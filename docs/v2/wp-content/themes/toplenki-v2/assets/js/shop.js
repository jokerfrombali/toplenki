/* ТОП плёнки: корзина, оформление заказа, покупка в 1 клик. Корзина хранится в браузере (localStorage). */
(function () {
  var KEY = 'tl_cart_v1', S = window.TLSHOP || {};
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return [].slice.call((c || document).querySelectorAll(s)); };
  var goal = function (n) { if (window.ym && window.__ym) { try { ym(window.__ym, 'reachGoal', n); } catch (e) {} } };
  var rub = function (n) { return Math.round(n).toLocaleString('ru-RU').replace(/ /g, ' ') + ' ₽'; };
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };
  var load = function () { try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { return []; } };
  var cart = load();
  var save = function () { try { localStorage.setItem(KEY, JSON.stringify(cart)); } catch (e) {} paintBadge(); };
  var total = function () { return cart.reduce(function (a, i) { return a + i.price * i.qty; }, 0); };
  var count = function () { return cart.reduce(function (a, i) { return a + i.qty; }, 0); };

  function paintBadge() {
    var n = count();
    $$('.hcart__n').forEach(function (b) { b.textContent = n; b.hidden = !n; });
    $$('.hcart').forEach(function (b) { b.classList.toggle('has', n > 0); });
  }
  function add(it, qty) {
    var f = cart.filter(function (c) { return c.id == it.id && c.size === it.size; })[0];
    if (f) f.qty = Math.min(999, f.qty + qty); else cart.push({ id: it.id, name: it.name, size: it.size, price: it.price, qty: qty, url: it.url, tone: it.tone });
    save(); renderCart(); goal('add_to_cart');
  }

  /* ---------- оболочка: корзина и модалки ---------- */
  var root = document.createElement('div');
  root.innerHTML =
    '<div class="sh-ov" data-close></div>' +
    '<aside class="sh-drawer" id="sh-cart" role="dialog" aria-modal="true" aria-label="Корзина" tabindex="-1"></aside>' +
    '<div class="sh-modal" id="sh-modal" role="dialog" aria-modal="true" tabindex="-1"></div>' +
    '<div class="sh-toast" id="sh-toast" role="status" aria-live="polite"></div>';
  document.body.appendChild(root);
  var ov = $('.sh-ov'), drawer = $('#sh-cart'), modal = $('#sh-modal'), toast = $('#sh-toast'), lastFocus = null;

  function lock(on) { document.documentElement.style.overflow = on ? 'hidden' : ''; }
  function openLayer(el) { lastFocus = document.activeElement; ov.classList.add('on'); el.classList.add('on'); lock(true); setTimeout(function () { el.focus(); }, 30); }
  function closeAll() { ov.classList.remove('on'); drawer.classList.remove('on'); modal.classList.remove('on'); lock(false); if (lastFocus && lastFocus.focus) lastFocus.focus(); }
  function say(t) { toast.textContent = t; toast.classList.add('on'); clearTimeout(say.t); say.t = setTimeout(function () { toast.classList.remove('on'); }, 2600); }
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeAll(); });
  ov.addEventListener('click', closeAll);

  /* ---------- корзина ---------- */
  function renderCart() {
    if (!cart.length) {
      drawer.innerHTML = head('Корзина') + '<div class="sh-empty"><div class="sh-empty__i">🛒</div><b>В корзине пока пусто</b><p>Выберите плёнку в каталоге: рулон или отрез нужного размера.</p><a class="btn" href="' + esc(base() + 'catalog/') + '">Открыть каталог</a></div>';
      return;
    }
    var rows = cart.map(function (i, k) {
      return '<li class="sh-row"><span class="sh-sw" style="background:' + esc(i.tone || '#dde7ef') + '"></span><div class="sh-row__t"><a href="' + esc(i.url) + '">' + esc(i.name) + '</a><small>' + esc(i.size) + ' · ' + rub(i.price) + '</small>' +
        '<div class="qty qty--s"><button type="button" data-cq="' + k + '" data-d="-1" aria-label="Меньше">−</button><span>' + i.qty + '</span><button type="button" data-cq="' + k + '" data-d="1" aria-label="Больше">+</button></div></div>' +
        '<div class="sh-row__p"><b>' + rub(i.price * i.qty) + '</b><button type="button" class="sh-x" data-cd="' + k + '" aria-label="Удалить">×</button></div></li>';
    }).join('');
    drawer.innerHTML = head('Корзина · ' + count() + ' шт.') + '<ul class="sh-list">' + rows + '</ul>' +
      '<div class="sh-foot"><div class="sh-sum"><span>Итого</span><b>' + rub(total()) + '</b></div><p class="sh-hint">Цены ориентировочные. Менеджер подтвердит наличие и итоговую сумму после заказа.</p>' +
      '<button type="button" class="btn btn--lg sh-wide" data-checkout>Оформить заказ</button><button type="button" class="sh-link" data-close>Продолжить покупки</button></div>';
  }
  function head(t) { return '<div class="sh-head"><h2>' + t + '</h2><button type="button" class="sh-close" data-close aria-label="Закрыть">×</button></div>'; }
  function base() { var m = location.pathname.match(/^(.*?\/v2\/)/); return m ? m[1] : '/'; }

  /* ---------- оформление ---------- */
  var DELIVERY = [
    ['pickup', 'Самовывоз со склада', 'Москва, бесплатно'],
    ['courier', 'Курьер по Москве и МО', 'стоимость назовёт менеджер'],
    ['tk', 'ТК по России', 'СДЭК, «Деловые Линии»; расчёт менеджером']
  ];
  var PAY = [
    ['sbp', 'СБП', 'по QR-коду или ссылке'],
    ['card', 'Банковская карта', 'ссылка на оплату после подтверждения'],
    ['cash', 'Наличными', 'при получении (самовывоз и курьер)'],
    ['invoice', 'Безналичный расчёт, счёт с НДС', 'для юрлиц и ИП, договор и закрывающие документы']
  ];
  var st = { type: 'phys', delivery: 'pickup', pay: 'sbp', items: null, kind: 'cart' };

  function checkout(items, kind) {
    st.items = items; st.kind = kind || 'cart';
    openModal(formHtml());
    syncForm();
  }
  function formHtml() {
    var lines = st.items.map(function (i) { return '<li><span>' + esc(i.name) + '<small>' + esc(i.size) + ' × ' + i.qty + '</small></span><b>' + rub(i.price * i.qty) + '</b></li>'; }).join('');
    return '<div class="sh-modal__in sh-modal__in--wide"><div class="sh-head"><h2>Оформление заказа</h2><button type="button" class="sh-close" data-close aria-label="Закрыть">×</button></div>' +
      '<form class="sh-form" id="sh-form" novalidate><div class="sh-cols"><div class="sh-main">' +
      '<fieldset><legend>Кто покупает</legend><div class="seg" role="radiogroup"><button type="button" class="on" data-type="phys">Физическое лицо</button><button type="button" data-type="org">Юрлицо или ИП</button></div></fieldset>' +
      '<fieldset><legend>Контакты</legend><div class="sh-grid"><label>Имя<input name="name" id="f-name" autocomplete="name" required placeholder="Как к вам обращаться"></label><label>Телефон<input name="phone" id="f-phone" type="tel" autocomplete="tel" required placeholder="+7 (___) ___-__-__"></label><label>E-mail<input name="email" id="f-email" type="email" autocomplete="email" placeholder="для чека и счёта"></label></div>' +
      '<div class="sh-grid sh-org" hidden><label>Компания<input name="company" id="f-company" autocomplete="organization" placeholder="ООО «Ромашка»"></label><label>ИНН<input name="inn" id="f-inn" inputmode="numeric" maxlength="12" placeholder="10 или 12 цифр"></label></div></fieldset>' +
      '<fieldset><legend>Доставка</legend><div class="opts" id="o-del">' + opts(DELIVERY, 'delivery') + '</div><label class="sh-addr" hidden>Адрес доставки<input name="address" id="f-addr" autocomplete="street-address" placeholder="Город, улица, дом, офис"></label></fieldset>' +
      '<fieldset><legend>Оплата</legend><div class="opts" id="o-pay">' + opts(PAY, 'pay') + '</div><p class="sh-note" id="pay-note"></p></fieldset>' +
      '<label class="sh-msg">Комментарий<textarea name="msg" rows="2" placeholder="Размеры окон, пожелания, удобное время звонка"></textarea></label>' +
      '<input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">' +
      '</div><aside class="sh-side"><h3>Ваш заказ</h3><ul class="sh-lines">' + lines + '</ul><div class="sh-sum"><span>Итого</span><b>' + rub(sumOf(st.items)) + '</b></div><div class="sh-vat" id="sh-vat" hidden></div>' +
      '<label class="chk"><input type="checkbox" id="f-agree" required> Согласен на обработку персональных данных</label><p class="sh-err" id="sh-err" role="alert" hidden></p>' +
      '<button class="btn btn--lg sh-wide" type="submit" id="sh-send">Подтвердить заказ</button><p class="sh-hint">Онлайн-оплата не списывается сразу: менеджер подтвердит наличие и пришлёт ссылку на оплату или счёт.</p></aside></div></form></div>';
  }
  function opts(list, name) {
    return list.map(function (o, i) { return '<label class="opt" data-v="' + o[0] + '"><input type="radio" name="' + name + '" value="' + o[0] + '"' + (i === 0 ? ' checked' : '') + '><span><b>' + o[1] + '</b><small>' + o[2] + '</small></span></label>'; }).join('');
  }
  function sumOf(items) { return items.reduce(function (a, i) { return a + i.price * i.qty; }, 0); }
  function syncForm() {
    var f = $('#sh-form'); if (!f) return;
    var org = st.type === 'org';
    $$('.seg button', f).forEach(function (b) { b.classList.toggle('on', b.dataset.type === st.type); });
    $('.sh-org', f).hidden = !org;
    $$('#o-pay .opt', f).forEach(function (o) {
      var v = o.dataset.v, off = (v === 'invoice' && !org) || (v === 'cash' && st.delivery === 'tk');
      o.classList.toggle('off', off); o.querySelector('input').disabled = off;
    });
    var cur = $('#o-pay input:checked', f);
    if (!cur || cur.disabled) { var first = $$('#o-pay input', f).filter(function (i) { return !i.disabled; })[0]; if (org && !st.touchedPay) first = $('#o-pay input[value=invoice]', f); if (first) { first.checked = true; } }
    st.pay = ($('#o-pay input:checked', f) || {}).value;
    $$('#o-del .opt', f).forEach(function (o) { o.classList.toggle('on', o.querySelector('input').checked); });
    $$('#o-pay .opt', f).forEach(function (o) { o.classList.toggle('on', o.querySelector('input').checked); });
    $('.sh-addr', f).hidden = st.delivery === 'pickup';
    var vat = $('#sh-vat', f), t = sumOf(st.items);
    if (st.pay === 'invoice') { vat.hidden = false; vat.innerHTML = 'В том числе НДС 20%: <b>' + rub(t * 20 / 120) + '</b><br><small>Оформим договор и закрывающие документы. Точную сумму укажем в счёте.</small>'; } else vat.hidden = true;
    $('#pay-note', f).textContent = { sbp: 'Пришлём QR-код или ссылку СБП после подтверждения заказа.', card: 'Пришлём ссылку на безопасную оплату картой после подтверждения.', cash: 'Оплата курьеру или в пункте самовывоза при получении.', invoice: 'Счёт на оплату придёт на e-mail после подтверждения заказа.' }[st.pay] || '';
  }

  function oneClick(b) {
    var box = b.closest('.buy'), it = readBuy(box);
    st.items = [it]; st.kind = 'oneclick';
    openModal('<div class="sh-modal__in"><div class="sh-head"><h2>Купить в 1 клик</h2><button type="button" class="sh-close" data-close aria-label="Закрыть">×</button></div>' +
      '<div class="sh-one"><span class="sh-sw sh-sw--l" style="background:' + esc(it.tone) + '"></span><div><b>' + esc(it.name) + '</b><small>' + esc(it.size) + ' × ' + it.qty + '</small><strong>' + rub(it.price * it.qty) + '</strong></div></div>' +
      '<form class="sh-form" id="sh-one" novalidate><div class="sh-grid"><label>Имя<input name="name" id="o-name" autocomplete="name" placeholder="Как к вам обращаться"></label><label>Телефон<input name="phone" id="o-phone" type="tel" autocomplete="tel" required placeholder="+7 (___) ___-__-__"></label></div>' +
      '<input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true"><label class="chk"><input type="checkbox" id="o-agree" required> Согласен на обработку персональных данных</label><p class="sh-err" id="sh-err" role="alert" hidden></p>' +
      '<button class="btn btn--lg sh-wide" type="submit">Заказать</button><p class="sh-hint">Перезвоним в рабочее время, уточним размер, доставку и способ оплаты: СБП, карта, наличные или счёт с НДС.</p></form></div>');
    goal('oneclick_open');
  }
  function openModal(html) { modal.innerHTML = html; drawer.classList.remove('on'); openLayer(modal); var p = $('input[type=tel]', modal); if (p) bindPhone(p); }
  function bindPhone(i) {
    i.addEventListener('input', function () {
      var d = i.value.replace(/\D/g, ''); if (d[0] === '8') d = '7' + d.slice(1); if (d[0] !== '7') d = '7' + d; d = d.slice(0, 11);
      var o = '+7'; if (d.length > 1) o += ' (' + d.slice(1, 4); if (d.length >= 4) o += ') ' + d.slice(4, 7); if (d.length >= 7) o += '-' + d.slice(7, 9); if (d.length >= 9) o += '-' + d.slice(9, 11);
      i.value = o;
    });
  }

  function send(form, extra) {
    var err = $('#sh-err', modal), btn = $('button[type=submit]', modal);
    var fail = function (t) { err.textContent = t; err.hidden = false; };
    err.hidden = true;
    var phone = ($('[name=phone]', form).value || '').replace(/\D/g, '');
    if (phone.length < 11) return fail('Введите телефон полностью: +7 и 10 цифр.');
    var nm = $('[name=name]', form); if (st.kind === 'cart' && (nm.value || '').trim().length < 2) return fail('Укажите имя, чтобы менеджер знал, как к вам обращаться.');
    if (st.type === 'org' && st.kind === 'cart') { var inn = ($('[name=inn]', form).value || '').replace(/\D/g, ''); if (inn.length !== 10 && inn.length !== 12) return fail('ИНН состоит из 10 или 12 цифр.'); if (!($('[name=company]', form).value || '').trim()) return fail('Укажите название компании.'); }
    if (!$('input[type=checkbox]', form).checked) return fail('Подтвердите согласие на обработку персональных данных.');
    var fd = new FormData(form);
    fd.append('action', 'tl_order'); fd.append('nonce', S.nonce || ''); fd.append('kind', st.kind); fd.append('items', JSON.stringify(st.items));
    fd.append('type', st.type === 'org' ? 'Юрлицо или ИП' : 'Физлицо');
    var dl = DELIVERY.filter(function (d) { return d[0] === st.delivery; })[0]; fd.append('delivery', st.kind === 'cart' ? dl[1] : 'уточнит менеджер');
    var pl = PAY.filter(function (d) { return d[0] === st.pay; })[0]; fd.append('pay', st.kind === 'cart' && pl ? pl[1] : 'уточнит менеджер');
    btn.disabled = true; btn.textContent = 'Отправляем…';
    var done = function (num, demo) {
      var sum = sumOf(st.items);
      if (st.kind === 'cart') { cart = []; save(); renderCart(); }
      goal('order_submit');
      modal.innerHTML = '<div class="sh-modal__in"><div class="sh-done"><div class="sh-done__i">✓</div><h2>Заказ № ' + esc(num) + ' принят</h2><p>Менеджер позвонит в рабочее время, подтвердит наличие и сумму ' + rub(sum) + ', вышлет ' + (st.pay === 'invoice' && st.kind === 'cart' ? 'счёт с НДС' : 'ссылку на оплату или уточнит детали') + '.</p>' +
        (demo ? '<p class="sh-demo">Это демо-версия на статическом хостинге: заказ сохранён только в вашем браузере и никуда не отправлен. На рабочем WordPress заказ придёт на почту и появится в разделе «Заявки».</p>' : '') +
        '<button type="button" class="btn" data-close>Хорошо</button></div></div>';
    };
    var ajax = S.ajax;
    var run = ajax && location.hostname !== 'jokerfrombali.github.io' && !/github\.io$/.test(location.hostname) ? fetch(ajax, { method: 'POST', body: fd, credentials: 'same-origin' }).then(function (r) { return r.json().then(function (j) { if (!r.ok || !j.ok) throw j; return j; }); }) : Promise.reject({ demo: true });
    run.then(function (j) { done(j.num); }).catch(function (e) {
      if (e && e.demo) { var o = JSON.parse(localStorage.getItem('tl_orders_demo') || '[]'); o.push({ t: Date.now(), items: st.items }); try { localStorage.setItem('tl_orders_demo', JSON.stringify(o)); } catch (x) {} done(new Date().toISOString().slice(2, 10).replace(/-/g, '') + '-' + (100 + Math.floor(Math.random() * 900)), true); return; }
      btn.disabled = false; btn.textContent = st.kind === 'cart' ? 'Подтвердить заказ' : 'Заказать';
      fail(e && e.err === 'rate' ? 'Слишком часто. Повторите через несколько секунд.' : 'Не удалось отправить. Проверьте данные или позвоните: ' + (S.phone || ''));
    });
  }

  /* ---------- карточка товара ---------- */
  function readBuy(box) {
    var r = $('input[type=radio]:checked', box);
    return { id: box.dataset.id, name: box.dataset.name, url: box.dataset.url, tone: box.dataset.tone, size: r.value, price: +r.dataset.price, qty: Math.max(1, Math.min(999, parseInt($('.buy__qty', box).value, 10) || 1)) };
  }
  function recalcBuy(box) { var it = readBuy(box); $('.buy__sum', box).textContent = rub(it.price * it.qty); }

  /* ---------- события ---------- */
  document.addEventListener('click', function (e) {
    var t = e.target;
    var el;
    if ((el = t.closest('[data-cart-open]'))) { e.preventDefault(); renderCart(); openLayer(drawer); return; }
    if (t.closest('[data-close]')) { closeAll(); return; }
    if ((el = t.closest('[data-add]'))) {
      e.preventDefault(); var d = el.dataset;
      add({ id: d.id, name: d.name, size: d.size, price: +d.price, url: d.url, tone: d.tone }, 1);
      el.classList.add('done'); var lab = el.querySelector('span'); if (lab) { lab.textContent = 'В корзине ✓'; setTimeout(function () { lab.textContent = 'В корзину'; el.classList.remove('done'); }, 1600); }
      say('Добавлено: ' + d.name + ', ' + d.size); return;
    }
    if ((el = t.closest('[data-buy-add]'))) { var it = readBuy(el.closest('.buy')); add(it, it.qty); say('Добавлено в корзину: ' + it.name); renderCart(); openLayer(drawer); return; }
    if ((el = t.closest('[data-oneclick]'))) { oneClick(el); return; }
    if ((el = t.closest('[data-q]'))) { var b = el.closest('.buy'), q = $('.buy__qty', b); q.value = Math.max(1, Math.min(999, (parseInt(q.value, 10) || 1) + (+el.dataset.q))); recalcBuy(b); return; }
    if ((el = t.closest('[data-cq]'))) { var i = cart[+el.dataset.cq]; if (i) { i.qty += +el.dataset.d; if (i.qty < 1) cart.splice(+el.dataset.cq, 1); save(); renderCart(); } return; }
    if ((el = t.closest('[data-cd]'))) { cart.splice(+el.dataset.cd, 1); save(); renderCart(); return; }
    if (t.closest('[data-checkout]')) { goal('checkout_start'); checkout(cart.slice(), 'cart'); return; }
    if ((el = t.closest('.seg button'))) { st.type = el.dataset.type; st.touchedPay = false; syncForm(); var pr = $('#o-pay input[value=' + (st.type === 'org' ? 'invoice' : 'sbp') + ']'); if (pr && !pr.disabled) pr.checked = true; syncForm(); return; }
  });
  document.addEventListener('change', function (e) {
    var t = e.target, box = t.closest && t.closest('.buy');
    if (box) { recalcBuy(box); return; }
    if (t.name === 'delivery') { st.delivery = t.value; syncForm(); }
    if (t.name === 'pay') { st.pay = t.value; st.touchedPay = true; syncForm(); }
  });
  document.addEventListener('input', function (e) { var box = e.target.closest && e.target.closest('.buy'); if (box && e.target.classList.contains('buy__qty')) recalcBuy(box); });
  document.addEventListener('submit', function (e) {
    var f = e.target; if (f.id === 'sh-form' || f.id === 'sh-one') { e.preventDefault(); send(f); }
  });

  paintBadge(); renderCart();
})();
