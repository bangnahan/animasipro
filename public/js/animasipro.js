/* Animasipro — skrip LP "naskah per adegan" dan /contoh. Vanilla, tanpa dependensi.
   Isi: logo · brief diketik di hero · pratinjau video bisu (gaya) · keyframe adegan & rel cara kerja ·
   bilah transport · modal pemutar contoh · penerus fbclid/UTM ke /daftar · event Lead saat klik WhatsApp.
   Semua gerak dimatikan bila pengguna memilih prefers-reduced-motion; tanpa JS, halaman tampil lengkap dan statis. */
(function () {
  var d = document, root = d.documentElement;
  root.classList.add('js');
  var calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
  var conn = navigator.connection;
  var hemat = !!(conn && conn.saveData);
  var hasIO = 'IntersectionObserver' in window;

  /* logo: tampilkan gambar hanya setelah benar-benar termuat; kalau gagal, nama brand tetap tampil */
  d.querySelectorAll('.logo-img').forEach(function (i) {
    var u = (i.getAttribute('data-src') || i.getAttribute('src') || '').trim();
    if (!u) return i.remove();
    var tampil = function () { if (i.parentNode) i.parentNode.classList.add('has-img'); };
    i.addEventListener('load', tampil);
    i.addEventListener('error', function () { i.remove(); });
    if (i.getAttribute('data-src')) { i.src = u; }
    if (i.complete && i.naturalWidth > 0) tampil();
  });

  var modal = d.getElementById('video-modal');
  var modalVideo = d.getElementById('vmodal-video');
  var modalTitle = d.getElementById('vmodal-title');
  var modalDesc = d.getElementById('vmodal-desc');
  var modalClose = d.getElementById('vmodal-close');
  var lastTrigger = null;

  /* ---------- pratinjau video bisu (hero + gaya) ----------
     Video hanya diambil saat terlihat, diputar tanpa suara, dijeda saat keluar layar.
     Video hero menunggu brief selesai diketik dan event load, supaya tidak ikut membebani muat awal. */
  var heroSec = d.querySelector('.hero');
  var heroReady = false;
  var pageLoaded = d.readyState === 'complete';
  var autoOk = !calm && !hemat;
  var vids = [].slice.call(d.querySelectorAll('video[data-src]')).filter(function (v) { return v.getAttribute('data-src').trim(); });
  var load = function (v) { if (!v.getAttribute('src')) v.src = v.getAttribute('data-src'); };
  var gateOpen = function (v) { return !v.hasAttribute('data-hero') || (heroReady && pageLoaded); };
  var play = function (v) {
    if (modal && modal.open) return;
    load(v);
    var p = v.play();
    if (p && p.catch) p.catch(function () {});
  };
  var tryAuto = function (v) { if (v._in && autoOk && !v._off && gateOpen(v) && v.paused) play(v); };

  var ICON_PAUSE = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z" fill="currentColor"/></svg>';
  var ICON_PLAY = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M7 4.5v15l12.5-7.5z" fill="currentColor"/></svg>';

  vids.forEach(function (v) {
    var frame = v.closest('.frame');
    if (!frame) return;
    var name = '';
    var tile = frame.closest('.tile');
    if (tile && tile.querySelector('b')) name = tile.querySelector('b').textContent.trim();
    else if (v.hasAttribute('data-hero')) name = 'contoh hasil';
    /* tombol jeda/putar menutupi bingkai: bisa diketuk, bisa dipakai dari keyboard */
    var btn = d.createElement('button');
    btn.type = 'button';
    btn.className = 'toggle';
    var sync = function () {
      var main = v.paused;
      btn.setAttribute('aria-label', (main ? 'Putar' : 'Jeda') + ' pratinjau ' + name);
      btn.innerHTML = '<span>' + (main ? ICON_PLAY : ICON_PAUSE) + '</span>';
    };
    sync();
    v.addEventListener('play', sync);
    v.addEventListener('pause', sync);
    btn.addEventListener('click', function () {
      if (v.paused) { v._off = false; if (v.hasAttribute('data-hero')) heroReady = true; play(v); }
      else { v._off = true; v.pause(); }
    });
    frame.appendChild(btn);
  });

  if (hasIO && vids.length) {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        var v = e.target;
        v._in = e.isIntersecting;
        if (v._in) tryAuto(v); else if (!v.paused) v.pause();
      });
    }, { threshold: .35 });
    vids.forEach(function (v) { io.observe(v); });
  }
  /* iOS kadang menolak autoplay sebelum ada sentuhan pertama */
  d.addEventListener('touchend', function () { vids.forEach(tryAuto); }, { passive: true });

  /* ---------- hero: brief diketik, keyframe menyala, lalu bingkai "jadi" ---------- */
  var finishHero = function () {
    if (!heroSec) return;
    heroSec.classList.remove('is-typing');
    heroSec.classList.add('is-done');
    setTimeout(function () { heroReady = true; vids.forEach(tryAuto); }, calm ? 0 : 1100);
  };
  var typed = heroSec && heroSec.querySelector('[data-type]');
  if (typed && !calm) {
    var full = typed.textContent;
    var i = 0;
    typed.textContent = '';
    heroSec.classList.add('is-typing');
    var t = setInterval(function () {
      i += 2;
      typed.textContent = full.slice(0, i);
      if (i >= full.length) { clearInterval(t); typed.textContent = full; finishHero(); }
    }, 30);
  } else {
    finishHero();
  }
  window.addEventListener('load', function () { pageLoaded = true; vids.forEach(tryAuto); });

  /* ---------- adegan & rel cara kerja: keyframe menyala setelah dilewati ---------- */
  var scenes = [].slice.call(d.querySelectorAll('[data-scene]'));
  var rail = d.querySelector('.rail');
  var keys = rail ? [].slice.call(rail.querySelectorAll('.key')) : [];
  var updateRail = function () {
    if (!rail) return;
    var last = null;
    keys.forEach(function (k) { if (k.classList.contains('on')) last = k; });
    rail.style.setProperty('--fill', last ? (last.offsetTop + 10) + 'px' : '0px');
    rail.style.setProperty('--fill-x', last ? (last.offsetLeft + 10) + 'px' : '0px');
  };
  if (hasIO && !calm) {
    var seen = new IntersectionObserver(function (es) {
      es.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('on'); seen.unobserve(e.target); updateRail(); }
      });
    }, { rootMargin: '0px 0px -20% 0px' });
    scenes.concat(keys).forEach(function (el) { seen.observe(el); });
    updateRail();
    window.addEventListener('resize', updateRail, { passive: true });
  } else {
    scenes.concat(keys).forEach(function (el) { el.classList.add('on'); });
    if (rail) { rail.style.removeProperty('--fill'); rail.style.removeProperty('--fill-x'); }
  }

  /* ---------- bilah transport: playhead = posisi gulir, keyframe = awal tiap adegan ---------- */
  var bar = d.getElementById('sticky-cta');
  var barClose = d.getElementById('sticky-cta-close');
  var barN = d.getElementById('transport-n');
  var barT = d.getElementById('transport-t');
  var barKeys = bar && bar.querySelector('.transport-keys');
  var endSec = d.getElementById('gabung');
  var barDismissed = false;
  var marks = [];
  var curIdx = -1;
  var placeKeys = function () {
    if (!barKeys) return;
    var span = Math.max(1, root.scrollHeight - innerHeight);
    if (!marks.length) {
      scenes.forEach(function () { var k = d.createElement('i'); barKeys.appendChild(k); marks.push(k); });
    }
    scenes.forEach(function (s, n) {
      var top = s.getBoundingClientRect().top + scrollY;
      marks[n].style.left = Math.min(100, Math.max(0, top / span * 100)) + '%';
    });
  };
  var updateBar = function () {
    if (!bar || !heroSec || !endSec) return;
    var vh = innerHeight || root.clientHeight;
    var show = !barDismissed && !(modal && modal.open) &&
      heroSec.getBoundingClientRect().bottom < 0 && endSec.getBoundingClientRect().top > vh - 40;
    bar.hidden = !show;
    if (!show) return;
    var span = Math.max(1, root.scrollHeight - vh);
    var p = Math.min(1, Math.max(0, scrollY / span));
    bar.style.setProperty('--p', p.toFixed(4));
    var idx = 0;
    scenes.forEach(function (s, n) { if (s.getBoundingClientRect().top <= vh * .45) idx = n; });
    marks.forEach(function (k, n) { k.classList.toggle('on', n <= idx); });
    if (idx !== curIdx) {
      curIdx = idx;
      var pad = function (x) { return (x < 10 ? '0' : '') + x; };
      if (barN) barN.textContent = pad(idx + 1) + '/' + pad(scenes.length);
      if (barT) barT.textContent = scenes[idx].getAttribute('data-scene');
    }
  };
  if (bar && heroSec && endSec) {
    var ticking = false;
    var onScroll = function () {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(function () { ticking = false; updateBar(); });
    };
    if (barClose) barClose.addEventListener('click', function () { barDismissed = true; bar.hidden = true; });
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', function () { placeKeys(); onScroll(); }, { passive: true });
    window.addEventListener('load', function () { placeKeys(); updateBar(); });
    placeKeys();
    updateBar();
  }

  /* ---------- modal pemutar contoh (src baru dipasang saat Putar ditekan, suara menyala) ---------- */
  var stopAllVideos = function (except) {
    d.querySelectorAll('video').forEach(function (v) {
      if (v !== except && !v.paused) {
        v.pause();
        if (v.hasAttribute('data-src')) v._off = true;
      }
    });
  };
  if (modal && modalVideo) {
    var closeModal = function () {
      modalVideo.pause();
      modalVideo.removeAttribute('src');
      modalVideo.removeAttribute('poster');
      modalVideo.load();
      if (modal.open && modal.close) modal.close();
      else modal.removeAttribute('open');
      if (lastTrigger && typeof lastTrigger.focus === 'function') lastTrigger.focus();
      lastTrigger = null;
      updateBar();
    };

    d.querySelectorAll('[data-video-open]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var src = btn.getAttribute('data-video-src') || '';
        if (!src) return;
        lastTrigger = btn;
        stopAllVideos(modalVideo);
        if (modalTitle) modalTitle.textContent = btn.getAttribute('data-video-title') || 'Contoh video';
        if (modalDesc) modalDesc.textContent = btn.getAttribute('data-video-desc') || '';
        modalVideo.poster = btn.getAttribute('data-video-poster') || '';
        modalVideo.src = src;
        modalVideo.muted = false;
        if (modal.showModal) modal.showModal();
        else modal.setAttribute('open', '');
        updateBar();
        if (modalClose) modalClose.focus();
        var p = modalVideo.play();
        if (p && p.catch) p.catch(function () {});
      });
    });

    if (modalClose) modalClose.addEventListener('click', closeModal);
    modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
    modal.addEventListener('cancel', function (e) { e.preventDefault(); closeModal(); });
  }

  /* teruskan query (fbclid, utm_*) dari LP ke tautan /daftar supaya fbc bisa dibentuk saat form dikirim */
  if (location.search) {
    d.querySelectorAll('a[data-buy]').forEach(function (a) {
      try { var u = new URL(a.href, location.href); new URLSearchParams(location.search).forEach(function (v, k) { if (!u.searchParams.has(k)) u.searchParams.set(k, v); }); a.href = u.toString(); } catch (e) {}
    });
  }

  /* klik tautan WhatsApp: kirim event Lead supaya Meta tetap punya sinyal konversi */
  d.querySelectorAll('[data-wa]').forEach(function (a) {
    a.addEventListener('click', function () {
      if (window.fbq) window.fbq('track', 'Lead', { content_name: 'grup-whatsapp', content_category: 'whatsapp' });
    });
  });
})();
