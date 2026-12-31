
(function(){
  var src = document.getElementById('cartCount'), dst = document.querySelector('.mbar-count');
  if (!src || !dst) return;
  new MutationObserver(function(){ dst.textContent = src.textContent; dst.parentNode.classList.remove('pop'); void dst.offsetWidth; dst.parentNode.classList.add('pop'); }).observe(src, { childList: true, characterData: true, subtree: true });
})();


(function(){
  var bn = function(n){ return String(n).replace(/\d/g, function(d){ return '0123456789'[d]; }); };

  var cd = document.getElementById('countdown');
  function tick(){
    var now = new Date(), end = new Date(now); end.setHours(24, 0, 0, 0);
    var s = Math.floor((end - now) / 1000);
    var v = { h: Math.floor(s / 3600), m: Math.floor(s % 3600 / 60), s: s % 60 };
    cd.querySelectorAll('b').forEach(function(b){ b.textContent = bn(String(v[b.dataset.u]).padStart(2, '0')); });
  }
  tick(); setInterval(tick, 1000);

  document.getElementById('tabs').addEventListener('click', function(e){
    var b = e.target.closest('button'); if (!b) return;
    this.querySelectorAll('button').forEach(function(x){ x.classList.toggle('is-active', x === b); });
    document.querySelectorAll('#grid .card').forEach(function(c){ c.hidden = b.dataset.f !== 'all' && c.dataset.cat !== b.dataset.f; });
  });

  document.getElementById('pickTabs').addEventListener('click', function(e){
    var b = e.target.closest('button'); if (!b) return;
    this.querySelectorAll('button').forEach(function(x){ x.classList.toggle('is-active', x === b); });
    document.querySelectorAll('.pick-set').forEach(function(s){ s.classList.toggle('is-active', s.dataset.p === b.dataset.p); });
  });

  var count = window.PA_CART || 0, wish = 0, cc = document.getElementById('cartCount'), wc = document.getElementById('wishCount');
  document.querySelectorAll('.add').forEach(function(b){
    b.addEventListener('click', function(){ cc.textContent = bn(++count); cc.parentNode.classList.remove('pop'); void cc.offsetWidth; cc.parentNode.classList.add('pop'); b.classList.add('done'); setTimeout(function(){ b.classList.remove('done'); }, 900); });
  });
  document.querySelectorAll('.wish').forEach(function(b){
    b.addEventListener('click', function(){ b.classList.toggle('on'); wish += b.classList.contains('on') ? 1 : -1; wc.textContent = bn(wish); });
  });

  document.getElementById('menuBtn').addEventListener('click', function(){ document.getElementById('nav').classList.toggle('open'); });
})();
