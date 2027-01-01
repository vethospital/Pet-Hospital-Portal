/* 宠爱康宠物诊所官网 · 前台交互 */
(function () {
  'use strict';

  var $ = function (s, root) { return (root || document).querySelector(s); };
  var $$ = function (s, root) { return Array.prototype.slice.call((root || document).querySelectorAll(s)); };

  /* ---------- 移动端菜单 ---------- */
  var menuToggle = $('#menuToggle'), mainNav = $('#mainNav');
  if (menuToggle && mainNav) {
    menuToggle.addEventListener('click', function () { mainNav.classList.toggle('open'); });
    $$('#mainNav a').forEach(function (a) {
      a.addEventListener('click', function () { mainNav.classList.remove('open'); });
    });
  }

  /* ---------- 首页轮播 ---------- */
  var slides = $$('.hero-slide'), dots = $$('#heroDots span');
  if (slides.length > 1) {
    var idx = 0, timer = null;
    function show(i) {
      idx = (i + slides.length) % slides.length;
      slides.forEach(function (s, k) { s.classList.toggle('active', k === idx); });
      dots.forEach(function (d, k) { d.classList.toggle('active', k === idx); });
    }
    function auto() { clearInterval(timer); timer = setInterval(function () { show(idx + 1); }, 5500); }
    var prev = $('#heroPrev'), next = $('#heroNext');
    if (prev) prev.addEventListener('click', function () { show(idx - 1); auto(); });
    if (next) next.addEventListener('click', function () { show(idx + 1); auto(); });
    dots.forEach(function (d) { d.addEventListener('click', function () { show(Number(d.dataset.slide)); auto(); }); });
    /* 手机/平板：左右滑动切换，滑动期间暂停自动播放 */
    var heroEl = $('#hero');
    if (heroEl) {
      var touchX = 0, touchY = 0;
      heroEl.addEventListener('touchstart', function (e) {
        if (!e.touches || !e.touches.length) return;
        touchX = e.touches[0].clientX;
        touchY = e.touches[0].clientY;
        clearInterval(timer);
      }, { passive: true });
      heroEl.addEventListener('touchend', function (e) {
        var t = e.changedTouches && e.changedTouches[0];
        if (t) {
          var dx = t.clientX - touchX, dy = t.clientY - touchY;
          if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) show(idx + (dx < 0 ? 1 : -1));
        }
        auto();
      }, { passive: true });
    }
    auto();
  }

  /* ---------- 预约弹窗 ---------- */
  var modal = $('#bookModal');
  function openBook(service) {
    if (modal) {
      var sel = $('[name="service_name"]', modal);
      if (sel && service) sel.value = service;
      modal.classList.add('open');
      document.body.style.overflow = 'hidden';
    }
  }
  function closeBook() { if (modal) { modal.classList.remove('open'); document.body.style.overflow = ''; } }
  $$('[data-open-book]').forEach(function (el) {
    el.addEventListener('click', function () { openBook(el.dataset.bookService || ''); });
  });
  $$('[data-close-book]').forEach(function (el) { el.addEventListener('click', closeBook); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeBook(); });

  /* ---------- 宠物殡葬预约弹窗 ---------- */
  var cModal = $('#cremationBookModal');
  var cForm = $('#cremationBookForm');
  var cWeight = $('#cremationWeight');
  var cQuote = $('#cremationQuote');
  var cqEmpty = $('#cqEmpty'), cqBody = $('#cqBody');
  var cqTier = $('#cqTier'), cqRange = $('#cqRange'), cqPrice = $('#cqPrice');
  var cqNote = $('#cqNote'), cqRitual = $('#cqRitual'), cqTotal = $('#cqTotal');
  var CQ_SERVICES = '包含：上门接宠物宝贝、宝贝遗体静置、宝贝遗容遗体清洁整理、专属佛家助念仪式、私密告别空间、无公害化处理（一炉一宠）、纪念骨灰盒、骨灰七日祈福寄存、宝贝骨灰送回、纪念视频。';
  var CQ_PRICES = [0, 588, 688, 788, 888, 988, 1088, 1188, 1288];
  var CQ_RANGES = ['', '≤10 斤', '11-20 斤', '21-30 斤', '31-40 斤', '41-50 斤', '51-60 斤', '61-70 斤', '71-80 斤'];

  function updateCremationQuote() {
    if (!cWeight || !cQuote || !cqBody || !cqEmpty) return;
    var w = parseFloat(cWeight.value);
    if (!(w > 0)) {
      cQuote.classList.remove('active');
      cqEmpty.hidden = false;
      cqBody.hidden = true;
      return;
    }
    var tier, range, base, extraNote = '';
    if (w <= 80) {
      var idx = Math.min(8, Math.max(1, Math.ceil(w / 10)));
      tier = '套餐 0' + idx;
      range = CQ_RANGES[idx];
      base = CQ_PRICES[idx];
    } else {
      var steps = Math.ceil((w - 80) / 10 - 1e-9);
      tier = '套餐 09';
      range = '超过 80 斤';
      base = 1288 + steps * 100;
      extraNote = '已含超重加收 ¥' + (steps * 100) + '（80 斤以上每增加 10 斤加收 100 元）。';
    }
    cqTier.textContent = tier;
    cqRange.textContent = range;
    cqPrice.textContent = base;
    cqNote.textContent = CQ_SERVICES + extraNote;
    cqNote.innerHTML = cqNote.innerHTML.replace(/每增加 10 斤加收 100 元/g, '<strong style="color:#E53935;font-weight:700">每增加 10 斤加收 100 元</strong>');
    var total = base + (cqRitual && cqRitual.checked ? 300 : 0);
    cqTotal.textContent = total;
    cqEmpty.hidden = true;
    cqBody.hidden = false;
    cQuote.classList.add('active');
  }
  if (cWeight) cWeight.addEventListener('input', updateCremationQuote);
  if (cqRitual) cqRitual.addEventListener('change', updateCremationQuote);
  if (cForm) cForm.addEventListener('reset', function () { setTimeout(updateCremationQuote, 0); });

  function openCremation(service) {
    if (cModal) {
      var cSel = $('[name="service_name"]', cModal);
      if (cSel) {
        cSel.value = service || '宠物殡葬服务';
        if (cSel.selectedIndex < 0) cSel.selectedIndex = 0;
      }
      cModal.classList.add('open');
      document.body.style.overflow = 'hidden';
      updateCremationQuote();
    }
  }
  function closeCremation() { if (cModal) { cModal.classList.remove('open'); document.body.style.overflow = ''; } }
  $$('[data-open-cremation]').forEach(function (el) {
    el.addEventListener('click', function () { openCremation(el.dataset.cremationService || ''); });
  });
  $$('[data-close-cremation]').forEach(function (el) { el.addEventListener('click', closeCremation); });

  /* ---------- 通用表单 AJAX 提交 ---------- */
  function submitForm(form, msgEl, action, onSuccess) {
    if (!form) return;
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var btn = form.querySelector('button[type="submit"]');
      var oldText = btn ? btn.textContent : '';
      if (btn) { btn.disabled = true; btn.textContent = '提交中...'; }
      msgEl.className = 'form-msg';
      msgEl.textContent = '';
      var fd = new FormData(form);
      fd.append('action', action);
      fetch('/api.php', { method: 'POST', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          msgEl.className = 'form-msg ' + (res.ok ? 'ok' : 'err');
          msgEl.textContent = res.msg || (res.ok ? '提交成功！' : '提交失败');
          if (res.ok) {
            form.reset();
            if (typeof onSuccess === 'function') onSuccess(res);
          }
        })
        .catch(function () {
          msgEl.className = 'form-msg err';
          msgEl.textContent = '网络异常，请稍后重试';
        })
        .finally(function () {
          if (btn) { btn.disabled = false; btn.textContent = oldText; }
        });
    });
  }
  submitForm($('#bookForm'), $('#bookMsg'), 'appointment');
  submitForm($('#cremationBookForm'), $('#cremationBookMsg'), 'appointment', function () {
    setTimeout(closeCremation, 1600);
  });
  submitForm($('#messageForm'), $('#messageMsg'), 'message');
  submitForm($('#reviewForm'), $('#reviewMsg'), 'review', function () {
    if (reviewModal) setTimeout(closeReview, 1600);
  });
  submitForm($('#cremationReviewForm'), $('#cremationReviewMsg'), 'review', function () {
    if (cremationReviewModal) setTimeout(closeCremationReview, 1600);
  });
  submitForm($('#applyFormEl'), $('#applyMsg'), 'application');

  /* ---------- 资质荣誉轮播 ---------- */
  var honorCarousel = $('#honorCarousel');
  if (honorCarousel) {
    var hViewport = $('#honorViewport', honorCarousel);
    var hTrack = $('#honorTrack', honorCarousel);
    var hSlides = $$('.honor-slide', hTrack);
    var hDots = $('[data-honor-dots]', honorCarousel);
    var hTimer = null, hCur = 0, hScrollTick = null;
    function hGap() {
      var g = parseFloat(getComputedStyle(hTrack).gap || getComputedStyle(hTrack).columnGap);
      return isNaN(g) ? 24 : g;
    }
    function hStep() { return hSlides[0].offsetWidth + hGap(); }
    function hVisible() {
      return Math.max(1, Math.round((hViewport.clientWidth + hGap()) / hStep()));
    }
    function hMax() { return Math.max(0, hSlides.length - hVisible()); }
    function hSetActive(i) {
      $$('button', hDots).forEach(function (d, k) { d.classList.toggle('active', k === i); });
    }
    function hBuildDots() {
      hDots.innerHTML = '';
      for (var i = 0; i <= hMax(); i++) {
        var b = document.createElement('button');
        b.type = 'button';
        b.setAttribute('aria-label', '查看第 ' + (i + 1) + ' 项资质');
        (function (n) {
          b.addEventListener('click', function () { hGo(n); hRestart(); });
        })(i);
        hDots.appendChild(b);
      }
    }
    function hGo(i) {
      var max = hMax();
      i = Math.max(0, Math.min(max, i));
      hCur = i;
      hViewport.scrollTo({ left: i * hStep(), behavior: 'smooth' });
      hSetActive(i);
    }
    function hRestart() {
      clearInterval(hTimer);
      hTimer = setInterval(function () {
        hGo(hCur >= hMax() ? 0 : hCur + 1);
      }, 4500);
    }
    function hStop() { clearInterval(hTimer); }
    function hSync() {
      var i = Math.min(hMax(), Math.round(hViewport.scrollLeft / hStep()));
      if (i !== hCur) { hCur = i; hSetActive(i); }
    }
    hViewport.addEventListener('scroll', function () {
      clearTimeout(hScrollTick);
      hScrollTick = setTimeout(hSync, 80);
    }, { passive: true });
    $$('[data-honor-prev]', honorCarousel).forEach(function (b) {
      b.addEventListener('click', function () { hGo(hCur <= 0 ? hMax() : hCur - 1); hRestart(); });
    });
    $$('[data-honor-next]', honorCarousel).forEach(function (b) {
      b.addEventListener('click', function () { hGo(hCur >= hMax() ? 0 : hCur + 1); hRestart(); });
    });
    honorCarousel.addEventListener('mouseenter', hStop);
    honorCarousel.addEventListener('mouseleave', hRestart);
    honorCarousel.addEventListener('touchstart', hStop, { passive: true });
    honorCarousel.addEventListener('touchend', hRestart, { passive: true });
    var hResize = null;
    window.addEventListener('resize', function () {
      clearTimeout(hResize);
      hResize = setTimeout(function () { hBuildDots(); hGo(0); }, 150);
    });
    hBuildDots();
    hSetActive(0);
    hRestart();
  }

  /* ---------- 在线投递弹窗 ---------- */
  var applyModal = $('#applyModal');
  function openApply(jobId) {
    if (!applyModal) return;
    var sel = $('#applyJobSelect');
    if (sel && jobId) sel.value = jobId;
    applyModal.classList.add('open');
    document.body.style.overflow = 'hidden';
  }
  function closeApply() {
    if (!applyModal) return;
    applyModal.classList.remove('open');
    document.body.style.overflow = '';
  }
  $$('[data-open-apply]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      openApply(el.dataset.applyJob || '');
    });
  });
  $$('[data-close-apply]').forEach(function (el) { el.addEventListener('click', closeApply); });

  /* ---------- 客户评价弹窗 ---------- */
  var reviewModal = $('#reviewModal');
  function openReview() {
    if (!reviewModal) return;
    var rm = $('#reviewMsg');
    if (rm) { rm.className = 'form-msg'; rm.textContent = ''; }
    reviewModal.classList.add('open');
    document.body.style.overflow = 'hidden';
  }
  function closeReview() {
    if (!reviewModal) return;
    reviewModal.classList.remove('open');
    document.body.style.overflow = '';
  }
  $$('[data-open-review]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      openReview();
    });
  });
  $$('[data-close-review]').forEach(function (el) {
    el.addEventListener('click', closeReview);
  });

  /* ---------- 殡葬客户反馈弹窗 ---------- */
  var cremationReviewModal = $('#cremationReviewModal');
  function openCremationReview() {
    if (!cremationReviewModal) return;
    var cm = $('#cremationReviewMsg');
    if (cm) { cm.className = 'form-msg'; cm.textContent = ''; }
    cremationReviewModal.classList.add('open');
    document.body.style.overflow = 'hidden';
  }
  function closeCremationReview() {
    if (!cremationReviewModal) return;
    cremationReviewModal.classList.remove('open');
    document.body.style.overflow = '';
  }
  $$('[data-open-cremation-review]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      e.preventDefault();
      openCremationReview();
    });
  });
  $$('[data-close-cremation-review]').forEach(function (el) {
    el.addEventListener('click', closeCremationReview);
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeBook(); closeCremation(); closeApply(); closeReview(); closeCremationReview(); }
  });
  var applyAuto = $('#applyModal[data-auto-open]');
  if (applyAuto) openApply('');

  /* ---------- 殡葬服务详情展开 ---------- */
  $$('[data-cremation-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var card = btn.closest('.cremation-service-card');
      if (!card) return;
      var open = card.classList.toggle('open');
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      var txt = $('.cremation-toggle-text', btn), ico = $('i', btn);
      if (txt) txt.textContent = open ? '收起' : '了解详情';
      if (ico) ico.textContent = open ? '−' : '+';
    });
  });

  /* ---------- 滚动显现 & 数字滚动动画 ---------- */
  (function () {
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduceMotion || !('IntersectionObserver' in window)) return;

    /* 数字滚动：保留前后缀与小数位，如 28000+、99.2% */
    function countUp(el) {
      if (el.dataset.counted) return;
      var raw = (el.textContent || '').trim();
      var m = raw.match(/^([^0-9]*)([0-9]+(?:\.[0-9]+)?)(.*)$/);
      if (!m) return;
      el.dataset.counted = '1';
      var prefix = m[1], numStr = m[2], suffix = m[3];
      var target = parseFloat(numStr);
      var decimals = (numStr.split('.')[1] || '').length;
      var start = null, dur = 1400, done = false;
      function finish() {
        if (done) return;
        done = true;
        el.textContent = prefix + numStr + suffix;
      }
      function frame(ts) {
        if (done) return;
        if (start === null) start = ts;
        var p = Math.min(1, (ts - start) / dur);
        var eased = 1 - Math.pow(1 - p, 3);
        el.textContent = prefix + (target * eased).toFixed(decimals) + suffix;
        if (p < 1) requestAnimationFrame(frame);
        else finish();
      }
      el.textContent = prefix + (0).toFixed(decimals) + suffix;
      requestAnimationFrame(frame);
      setTimeout(finish, dur + 150);
    }
    var counters = $$('.stat-row strong, .about-badge strong');
    if (counters.length) {
      var cObs = new IntersectionObserver(function (entries, obs) {
        entries.forEach(function (en) {
          if (!en.isIntersecting) return;
          obs.unobserve(en.target);
          countUp(en.target);
        });
      }, { threshold: 0.4 });
      counters.forEach(function (el) { cObs.observe(el); });
    }

    /* 滚动显现：按分组顺序错峰进入 */
    var revealGroups = [
      ['.section-head', 'reveal-zoom'],
      ['.feature-item', ''],
      ['.service-card', ''],
      ['.process-item', ''],
      ['.case-card', ''],
      ['.review-card', ''],
      ['.news-feature', ''],
      ['.news-item', ''],
      ['.news-card', ''],
      ['.doctor-card', ''],
      ['.about-pic', 'reveal-left'],
      ['.about-text', 'reveal-right'],
      ['.about-story-img', 'reveal-left'],
      ['.about-story-text', 'reveal-right'],
      ['.honor-card', ''],
      ['.honor-slide', 'reveal-zoom'],
      ['.facility-card', ''],
      ['.cremation-feature-card', ''],
      ['.cremation-service-card', ''],
      ['.cremation-package', ''],
      ['.cremation-stats-panel', 'reveal-zoom'],
      ['.cremation-closing-inner', ''],
      ['.job-item', ''],
      ['.guide-card', ''],
      ['.contact-card', ''],
      ['.contact-map-wrap', ''],
      ['.contact-form-wrap', ''],
      ['.detail-main > *', ''],
      ['.detail-side .side-box', ''],
      ['.section-more', ''],
      ['.booking-benefit-card', ''],
      ['.booking-form-card', ''],
      ['.booking-side-card', ''],
      ['.booking-tip-card', '']
    ];
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        var el = en.target;
        io.unobserve(el);
        var delay = parseInt(el.dataset.revealDelay || '0', 10);
        if (delay > 0) el.style.transitionDelay = delay + 'ms,' + delay + 'ms,0s,0s,0s';
        requestAnimationFrame(function () {
          requestAnimationFrame(function () { el.classList.add('in'); });
        });
        var cleared = false;
        function clear() {
          if (cleared) return;
          cleared = true;
          el.classList.remove('reveal', 'in', 'reveal-left', 'reveal-right', 'reveal-zoom');
          el.style.transitionDelay = '';
          el.removeEventListener('transitionend', onEnd);
        }
        function onEnd(e) {
          if (e.target === el && e.propertyName === 'opacity') clear();
        }
        el.addEventListener('transitionend', onEnd);
        setTimeout(clear, delay + 1100);
      });
    }, { threshold: 0.01, rootMargin: '0px 0px -40px 0px' });

    revealGroups.forEach(function (item) {
      var sel = item[0], mod = item[1];
      var nodes = $$(sel).filter(function (el) {
        return !el.closest('.modal') && !el.classList.contains('reveal');
      });
      nodes.forEach(function (el, i) {
        el.classList.add('reveal');
        if (mod) el.classList.add(mod);
        else if (el.classList.contains('timeline-item')) el.classList.add(i % 2 ? 'reveal-right' : 'reveal-left');
        el.dataset.revealDelay = String(Math.min(i, 6) * 80);
        io.observe(el);
      });
    });
  })();

  /* ---------- 详情页工具栏：关闭 / 打印 / 返回顶部 / 分享 ---------- */
  var shareToast = $('#shareToast'), shareToastTimer = null;
  function showShareToast(msg) {
    if (!shareToast) return;
    shareToast.textContent = msg;
    shareToast.classList.add('show');
    clearTimeout(shareToastTimer);
    shareToastTimer = setTimeout(function () { shareToast.classList.remove('show'); }, 2200);
  }
  function copyShareLink(text, cb) {
    function fallback() {
      var ta = document.createElement('textarea');
      ta.value = text;
      ta.style.position = 'fixed';
      ta.style.opacity = '0';
      document.body.appendChild(ta);
      ta.select();
      var ok = false;
      try { ok = document.execCommand('copy'); } catch (err) { ok = false; }
      document.body.removeChild(ta);
      cb(ok);
    }
    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(text).then(function () { cb(true); }, fallback);
    } else {
      fallback();
    }
  }
  function backToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }
  $$('[data-back-top]').forEach(function (btn) { btn.addEventListener('click', backToTop); });
  $$('[data-print-article]').forEach(function (btn) { btn.addEventListener('click', function () { window.print(); }); });
  $$('[data-close-window]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      window.close();
      setTimeout(function () {
        if (window.history.length > 1) window.history.back();
        else window.location.href = btn.getAttribute('data-list-url') || '/';
      }, 120);
    });
  });

  function headMeta(prop) {
    var el = document.querySelector('meta[property="' + prop + '"]');
    return el ? (el.getAttribute('content') || '') : '';
  }
  function shareInfo(btn) {
    var group = btn.closest('[data-share-group]') || $('.detail-toolbar');
    var get = function (k) { return group ? (group.getAttribute('data-share-' + k) || '') : ''; };
    return {
      url:     get('url')     || headMeta('og:url')       || window.location.href.split('#')[0],
      title:   get('title')   || headMeta('og:title')     || document.title,
      summary: get('summary') || headMeta('og:description') || '',
      pic:     get('pic')     || headMeta('og:image')     || ''
    };
  }

  var wechatModal = $('#wechatShareModal');
  var wcQrBox = $('#wechatShareQr'), wcUrl = $('#wechatShareUrl'), wcMsg = $('#wechatShareMsg');
  var activeShareTitle = '';
  function openWechatShare(url, title) {
    if (!wechatModal) return;
    activeShareTitle = title || headMeta('og:title') || document.title;
    wcUrl.value = url;
    wcMsg.textContent = '也可以直接复制链接，粘贴到微信聊天窗口分享';
    wcQrBox.innerHTML = '';
    if (typeof QRCode !== 'undefined') {
      try {
        new QRCode(wcQrBox, { text: url, width: 190, height: 190, colorDark: '#000000', colorLight: '#ffffff', correctLevel: QRCode.CorrectLevel.M });
      } catch (err) {
        wcQrBox.textContent = '二维码生成失败，请复制链接分享';
      }
    } else {
      wcQrBox.textContent = '请复制下方链接到微信分享';
    }
    wechatModal.classList.add('open');
    wechatModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }
  function closeWechatShare() {
    if (!wechatModal) return;
    wechatModal.classList.remove('open');
    wechatModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }
  $$('[data-close-wechat-share]').forEach(function (el) { el.addEventListener('click', closeWechatShare); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeWechatShare(); });
  var wcCopyBtn = $('#wechatShareCopy');
  if (wcCopyBtn) {
    wcCopyBtn.addEventListener('click', function () {
      var text = (activeShareTitle ? activeShareTitle + '\n' : '') + wcUrl.value;
      copyShareLink(text, function (ok) {
        wcMsg.textContent = ok ? '标题和链接已复制，打开微信粘贴发送即可' : '自动复制失败，请长按或选中输入框网址复制';
      });
    });
  }
  $$('[data-share]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var info = shareInfo(btn);
      var url = info.url, title = info.title, summary = info.summary, pic = info.pic;
      var kind = btn.getAttribute('data-share');
      if (kind === 'wechat') {
        openWechatShare(url, title);
      } else if (kind === 'weibo') {
        var wb = 'https://service.weibo.com/share/share.php?url=' + encodeURIComponent(url) + '&title=' + encodeURIComponent(title);
        if (pic) wb += '&pic=' + encodeURIComponent(pic);
        window.open(wb, '_blank', 'width=640,height=540,menubar=no,toolbar=no');
      } else if (kind === 'qzone') {
        var qz = 'https://sns.qzone.qq.com/cgi-bin/qzshare/cgi_qzshare_onekey?url=' + encodeURIComponent(url) + '&title=' + encodeURIComponent(title) + '&summary=' + encodeURIComponent(summary);
        if (pic) qz += '&pics=' + encodeURIComponent(pic);
        window.open(qz, '_blank', 'width=700,height=580,menubar=no,toolbar=no');
      } else if (kind === 'copy') {
        copyShareLink(title + '\n' + url, function (ok) {
          if (ok) {
            var old = btn.textContent;
            btn.classList.add('copied');
            btn.textContent = '已复制';
            showShareToast('标题和链接已复制，可直接粘贴分享');
            setTimeout(function () { btn.classList.remove('copied'); btn.textContent = old; }, 1800);
          } else {
            showShareToast('复制失败，请点击「微信」扫码或手动复制地址栏网址');
          }
        });
      }
    });
  });

  /* ---------- 设为首页 / 添加收藏 ---------- */
  var siteToolModal = $('#siteToolModal');
  var stTitle = $('#siteToolTitle'), stContent = $('#siteToolContent');
  var stUrl = $('#siteToolUrl'), stTip = $('#siteToolTip'), stCopy = $('#siteToolCopy');
  var homeUrl = window.location.protocol + '//' + window.location.host + '/';
  function openSiteTool(type) {
    if (!siteToolModal) return;
    stTip.textContent = '';
    stUrl.value = type === 'home' ? homeUrl : window.location.href.split('#')[0];
    if (type === 'home') {
      stTitle.textContent = '设为首页';
      stContent.innerHTML = '<p>现代浏览器已限制网页自动修改首页，您可以按以下步骤手动设置：</p>' +
        '<ol><li>点击下方「复制网址」，复制本站首页地址。</li>' +
        '<li>打开浏览器「设置」→「启动时」（或「外观」中的主页设置）。</li>' +
        '<li>选择「打开特定网页」，粘贴刚复制的网址并保存。</li></ol>';
    } else {
      stTitle.textContent = '添加收藏';
      var isMac = /Mac|iPhone|iPad|iPod/i.test(navigator.platform || navigator.userAgent);
      stContent.innerHTML = '<p>按键盘快捷键即可快速收藏当前页面：</p>' +
        '<div class="site-tool-shortcut">' + (isMac ? '⌘ Command + D' : 'Ctrl + D') + '</div>' +
        '<p class="site-tool-muted">也可以点击浏览器地址栏右侧的 ☆ 星形图标完成收藏。</p>';
    }
    siteToolModal.classList.add('open');
    siteToolModal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }
  function closeSiteTool() {
    if (!siteToolModal) return;
    siteToolModal.classList.remove('open');
    siteToolModal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }
  $$('[data-set-home]').forEach(function (el) {
    el.addEventListener('click', function (e) { e.preventDefault(); openSiteTool('home'); });
  });
  $$('[data-add-favorite]').forEach(function (el) {
    el.addEventListener('click', function (e) { e.preventDefault(); openSiteTool('favorite'); });
  });
  $$('[data-close-site-tool]').forEach(function (el) { el.addEventListener('click', closeSiteTool); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeSiteTool(); });
  if (stCopy) {
    stCopy.addEventListener('click', function () {
      var text = stUrl.value;
      function done(ok) {
        stTip.textContent = ok ? '网址已复制，可直接粘贴使用。' : '自动复制失败，请选中输入框中的网址手动复制。';
        stTip.classList.toggle('ok', ok);
      }
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(function () { done(true); }, function () { fallbackCopy(text, done); });
      } else {
        fallbackCopy(text, done);
      }
    });
  }
  function fallbackCopy(text, cb) {
    stUrl.focus();
    stUrl.select();
    var ok = false;
    try { ok = document.execCommand('copy'); } catch (err) { ok = false; }
    cb(ok);
  }

  /* ---------- 手机端按钮组折叠（Element 主题） ---------- */
  if (document.documentElement.getAttribute('data-theme') === 'element') {
    $$('.tab-bar').forEach(function (bar) {
      var items = $$('.tab-item', bar);
      if (items.length < 3) return;
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'tab-toggle';
      btn.setAttribute('aria-expanded', 'true');
      btn.setAttribute('aria-label', '收起分类');
      btn.innerHTML = '<span>收起</span><svg viewBox="0 0 1024 1024" width="11" height="11" aria-hidden="true"><path fill="currentColor" d="M512 674.3 213.5 375.8l60.1-60.1L512 554.1l238.4-238.4 60.1 60.1z"/></svg>';
      function apply(collapsed) {
        bar.classList.toggle('is-collapsed', collapsed);
        btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        btn.setAttribute('aria-label', collapsed ? '展开全部分类' : '收起分类');
        var txt = btn.querySelector('span'), svg = btn.querySelector('svg');
        if (txt) txt.textContent = collapsed ? '更多' : '收起';
        if (svg) svg.style.transform = collapsed ? '' : 'rotate(180deg)';
      }
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        apply(!bar.classList.contains('is-collapsed'));
      });
      bar.appendChild(btn);
      apply(false);
    });
  }

  /* ---------- 关于我们：发展历程横向轮播 ---------- */
  var tlWrap = document.getElementById('historyTimeline');
  if (tlWrap) {
    var tlTrack = tlWrap.querySelector('.timeline-track');
    var tlItems = Array.prototype.slice.call(tlWrap.querySelectorAll('.timeline-item'));
    var tlPrev = tlWrap.querySelector('[data-tl-prev]');
    var tlNext = tlWrap.querySelector('[data-tl-next]');
    var tlIndex = 0;
    function tlVisible() {
      var w = window.innerWidth;
      return w <= 600 ? 1 : (w <= 900 ? 2 : 4);
    }
    function tlMax() { return Math.max(0, tlItems.length - tlVisible()); }
    function tlUpdate() {
      tlIndex = Math.max(0, Math.min(tlIndex, tlMax()));
      var cs = getComputedStyle(tlTrack);
      var gap = parseFloat(cs.columnGap || cs.gap || '20') || 20;
      var step = tlItems.length ? tlItems[0].getBoundingClientRect().width + gap : 0;
      tlTrack.style.transform = 'translateX(' + (-tlIndex * step) + 'px)';
      if (tlPrev) tlPrev.disabled = tlIndex <= 0;
      if (tlNext) tlNext.disabled = tlIndex >= tlMax();
    }
    if (tlPrev) tlPrev.addEventListener('click', function () { tlIndex--; tlUpdate(); });
    if (tlNext) tlNext.addEventListener('click', function () { tlIndex++; tlUpdate(); });
    window.addEventListener('resize', tlUpdate);
    tlUpdate();
  }
})();
