(function(){
  var $$=function(s){return [].slice.call(document.querySelectorAll(s))};
  var io='IntersectionObserver' in window?new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);if(e.target.dataset.count)count(e.target)}})},{threshold:.15}):null;
  $$('.cat,.card,.task,.trio figure,.works a,.block,.people,.split,.contacts').forEach(function(el){el.classList.add('rv')});
  function count(el){var to=parseFloat(el.dataset.count),suf=el.dataset.suf||'',t0=null,d=1600;
    (function f(t){t0=t0||t;var k=Math.min(1,(t-t0)/d),v=Math.round(to*(1-Math.pow(1-k,3)));el.innerHTML=(el.dataset.plain?String(v):v.toLocaleString('ru-RU'))+'<span>'+suf+'</span>';if(k<1)requestAnimationFrame(f)})(0)}
  $$('.rv,[data-count]').forEach(function(el){if(io)io.observe(el);else{el.classList.add('in');if(el.dataset.count)count(el)}});
  var hdr=document.querySelector('.hdr'),bg=document.querySelector('[data-par]'),proc=document.querySelector('.process'),line=document.querySelector('.process .line i');
  var tt=document.createElement('button');tt.className='totop';tt.setAttribute('aria-label','Наверх');
  tt.innerHTML='<svg class="ring" viewBox="0 0 58 58"><circle class="bg" cx="29" cy="29" r="26"/><circle class="fg" cx="29" cy="29" r="26" stroke-dasharray="163.4" stroke-dashoffset="163.4"/></svg><svg class="ar" viewBox="0 0 24 24"><path fill="currentColor" d="M12 5l7 7-1.4 1.4L13 8.8V20h-2V8.8l-4.6 4.6L5 12z"/></svg>';
  document.body.appendChild(tt);var fg=tt.querySelector('.fg');tt.onclick=function(){scrollTo({top:0,behavior:'smooth'})};
  function onScroll(){
    if(hdr)hdr.classList.toggle('solid',scrollY>50);
    if(bg&&scrollY<innerHeight)bg.style.transform='translateY('+(scrollY*.18)+'px)';
    if(line&&proc){var r=proc.getBoundingClientRect(),k=Math.max(0,Math.min(1,(innerHeight*.7-r.top)/(r.height+120)));line.style.width=(k*100)+'%'}
    var h=document.documentElement.scrollHeight-innerHeight,k2=h>0?scrollY/h:0;
    tt.classList.toggle('on',scrollY>Math.min(h*.3,innerHeight*1.2));fg.style.strokeDashoffset=163.4*(1-k2);
  }
  addEventListener('scroll',onScroll,{passive:true});onScroll();
  document.addEventListener('mousemove',function(e){var b=e.target.closest&&e.target.closest('.btn');if(b){var r=b.getBoundingClientRect();b.style.setProperty('--mx',(e.clientX-r.left)+'px');b.style.setProperty('--my',(e.clientY-r.top)+'px')}});
  var imgs=$$('.works img,.trio img,.people__img img,.split__img img');
  if(imgs.length){var lb=document.createElement('div');lb.className='lb';lb.innerHTML='<button class="lbx" aria-label="Закрыть">✕</button><button class="lbp" aria-label="Назад">‹</button><img alt=""><p></p><button class="lbn" aria-label="Вперёд">›</button>';document.body.appendChild(lb);
    var cur=0,im=lb.querySelector('img'),cp=lb.querySelector('p');
    var show=function(i){cur=(i+imgs.length)%imgs.length;im.src=imgs[cur].currentSrc||imgs[cur].src;cp.textContent=imgs[cur].alt;lb.classList.add('on');document.documentElement.style.overflow='hidden'};
    var hide=function(){lb.classList.remove('on');document.documentElement.style.overflow=''};
    imgs.forEach(function(el,i){el.classList.add('zoomable');el.addEventListener('click',function(e){e.preventDefault();e.stopPropagation();show(i)})});
    lb.addEventListener('click',function(e){if(e.target===lb||e.target.classList.contains('lbx'))hide()});
    lb.querySelector('.lbp').onclick=function(){show(cur-1)};lb.querySelector('.lbn').onclick=function(){show(cur+1)};
    document.addEventListener('keydown',function(e){if(!lb.classList.contains('on'))return;if(e.key==='Escape')hide();if(e.key==='ArrowLeft')show(cur-1);if(e.key==='ArrowRight')show(cur+1)});
  }
})();
