/* 右侧悬浮智能客服（无需登录 · DeepSeek + 本地知识库回退） */
(function () {
  'use strict';

  var widget = document.getElementById('fwWidget');
  if (!widget) return;
  var cfg = {};
  try { cfg = JSON.parse(widget.getAttribute('data-config') || '{}'); } catch (e) { cfg = {}; }

  var panel  = document.getElementById('fwPanel');
  var toggle = document.getElementById('fwToggle');
  var msgs   = document.getElementById('fwMessages');
  var form   = document.getElementById('fwForm');
  var input  = document.getElementById('fwInput');
  var sendBtn= document.getElementById('fwSend');
  var dot    = document.getElementById('fwDot');
  var topBtn = widget.querySelector('[data-back-top]');
  var opened = false;
  var busy   = false;
  var history = [];

  var tel = cfg.emergencyHref || cfg.phoneHref || '';
  var phone = cfg.emergency || cfg.phone || '';
  var site = cfg.site || '本医院';
  var aiEnabled = !!cfg.aiEnabled;

  function el(tag, cls, text) {
    var n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text !== undefined && text !== null) n.textContent = String(text);
    return n;
  }
  function scrollBottom() { if (msgs) msgs.scrollTop = msgs.scrollHeight; }
  /* 站内路径 / 中文页面名 自动转为「中文标题」可点击链接，不露出 .html 路径 */
  var INLINE_LINK_RE = /(https?:\/\/[^\s<>"'，。！？；：、）)】\]]+|(?:\/[\w-]+)+\.html(?:\?[^\s<>"'，。！？；：、）)】\]]*)?(?:#[^\s<>"'，。！？；：、）)】\]]*)?)/g;
  var PATH_TITLES = {
    '/': '首页', '/index.html': '首页', '/about.html': '关于我们',
    '/services.html': '服务项目', '/cremation.html': '宠物殡葬',
    '/cases.html': '专家案例', '/doctors.html': '医生风采',
    '/news.html': '新闻资讯', '/reviews.html': '客户评价',
    '/jobs.html': '人才招聘', '/contact.html': '联系我们',
    '/time.html': '疫苗计算器'
  };
  var NAME_LINKS = [
    ['在线留言', '/contact.html#message'], ['疫苗计算器', '/time.html'],
    ['宠物殡葬', '/cremation.html'], ['服务项目', '/services.html'],
    ['专家案例', '/cases.html'], ['医生风采', '/doctors.html'],
    ['客户评价', '/reviews.html'], ['人才招聘', '/jobs.html'],
    ['关于我们', '/about.html'], ['联系我们', '/contact.html'],
    ['新闻资讯', '/news.html'], ['首页', '/']
  ].sort(function (a, b) { return b[0].length - a[0].length; });
  var NAME_RE = new RegExp('(' + NAME_LINKS.map(function (x) {
    return x[0].replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  }).join('|') + ')', 'g');
  function makeLink(url, label) {
    var a = el('a', 'fw-inline-link', label);
    a.href = url;
    if (/^https?:\/\//i.test(url)) { a.target = '_blank'; a.rel = 'noopener'; }
    return a;
  }
  function labelForPath(url) {
    if (/#message/i.test(url)) return '在线留言';
    var base = url.split(/[?#]/)[0];
    if (Object.prototype.hasOwnProperty.call(PATH_TITLES, base)) return PATH_TITLES[base];
    return /^https?:\/\//i.test(url) ? url : '查看详情';
  }
  function appendLinkedText(node, text) {
    var s = String(text);
    var segs = [], last = 0, m;
    INLINE_LINK_RE.lastIndex = 0;
    while ((m = INLINE_LINK_RE.exec(s)) !== null) {
      var url = m[0].replace(/[.,;:!?]+$/, '');
      if (url === '') continue;
      if (m.index > last) segs.push({ t: s.slice(last, m.index) });
      segs.push({ url: url, label: labelForPath(url) });
      last = m.index + url.length;
      INLINE_LINK_RE.lastIndex = last;
    }
    if (last < s.length) segs.push({ t: s.slice(last) });
    var hasPathLink = segs.some(function (x) { return !!x.url; });
    segs.forEach(function (seg) {
      if (seg.url) { node.appendChild(makeLink(seg.url, seg.label)); return; }
      if (hasPathLink) { node.appendChild(document.createTextNode(seg.t)); return; }
      seg.t.split(NAME_RE).forEach(function (part) {
        if (!part) return;
        var hit = null;
        for (var i = 0; i < NAME_LINKS.length; i++) {
          if (NAME_LINKS[i][0] === part) { hit = NAME_LINKS[i]; break; }
        }
        node.appendChild(hit ? makeLink(hit[1], hit[0]) : document.createTextNode(part));
      });
    });
  }
  function appendFormatted(bubble, text) {
    String(text).split('\n').forEach(function (line, i) {
      if (i > 0) bubble.appendChild(document.createElement('br'));
      var parts = line.split(/(\*\*[^*]+\*\*)/g);
      parts.forEach(function (p) {
        if (/^\*\*[^*]+\*\*$/.test(p)) bubble.appendChild(el('strong', '', p.slice(2, -2)));
        else if (p !== '') appendLinkedText(bubble, p);
      });
    });
  }

  function addMsg(role, text, links, isTyping) {
    if (!msgs) return;
    var row = el('div', 'fw-msg fw-' + role);
    if (role === 'bot') row.appendChild(el('span', 'fw-msg-avatar', 'AI'));
    var bubble = el('div', 'fw-bubble' + (isTyping ? ' typing' : ''));
    if (isTyping) {
      bubble.textContent = '正在为您解答…';
    } else {
      appendFormatted(bubble, text);
    }
    if (links && links.length) {
      var box = el('div', 'fw-links');
      links.forEach(function (l) {
        var a;
        if (l.action === 'book') {
          a = el('button', 'fw-link-btn');
          a.type = 'button';
          a.addEventListener('click', function () {
            var btn = document.querySelector('[data-open-book]');
            if (btn) btn.click();
            else window.location.href = '/contact.html#message';
          });
        } else {
          a = el('a', 'fw-link-btn');
          a.href = l.href;
          if (l.external) { a.target = '_blank'; a.rel = 'noopener'; }
        }
        a.textContent = l.label;
        box.appendChild(a);
      });
      bubble.appendChild(box);
    }
    row.appendChild(bubble);
    msgs.appendChild(row);
    scrollBottom();
    return bubble;
  }

  /* ---------- 本地知识库（未配置 DeepSeek 或接口异常时回退） ---------- */
  function fmtServices() {
    return (cfg.services || []).slice(0, 6).map(function (s) {
      return '· ' + s.title + '：' + (s.price || '到院评估');
    }).join('\n');
  }
  function fmtDoctors() {
    return (cfg.doctors || []).slice(0, 5).map(function (d) {
      return '· ' + d.name + '（' + (d.title || '医师') + '）';
    }).join('\n');
  }
  function localAnswer(raw) {
    var q = String(raw || '').toLowerCase().replace(/[\s，。！？?！!.,、：:；;'"“”()（）]/g, '');
    var linkHome = { label: '返回首页', href: '/' };
    var linkBook = { label: '立即预约挂号', action: 'book' };
    var linkTel  = { label: '拨打 ' + phone, href: 'tel:' + tel };
    var linkMsg  = { label: '在线留言咨询', href: '/contact.html#message' };

    if (/人工|真人|客服|投诉|建议|转接/.test(q)) {
      return { text: '如需人工协助，您可以直接致电或在线留言，工作人员会尽快与您联系：\n服务热线：' + (cfg.phone || '请见页脚') + '\n急诊电话：' + (cfg.emergency || cfg.phone || '请见页脚') + '\n商务邮箱：' + (cfg.email || '请见页脚'), links: [linkTel, linkMsg] };
    }
    if (/急诊|急救|抢救|中毒|外伤|出血|呼吸困难|骨折|半夜|夜间/.test(q)) {
      return { text: '急症请第一时间联系急诊，不要等待在线答复！\n24 小时急诊：' + (cfg.emergency || cfg.phone || '请见页脚') + '\n营业时间：' + (cfg.hours || '请见页脚'), links: [linkTel, { label: '查看急诊服务', href: '/services.html?category=' + encodeURIComponent('医疗服务') }] };
    }
    if (/预约|挂号|看诊|门诊|看病|排班|面诊/.test(q)) {
      return { text: '可以为您直接打开在线预约表单，填写称呼、电话与爱宠情况即可，导诊人员会尽快与您确认时间。\n急诊热线：' + (cfg.emergency || cfg.phone || '请见页脚'), links: [linkBook, linkTel] };
    }
    if (/殡葬|火化|告别|骨灰|后事|遗体|一炉一宠/.test(q)) {
      return { text: '我们提供宠物殡葬服务：上门接宠、遗体静置与清洁整理、专属告别仪式、一炉一宠无公害化处理、纪念骨灰盒、骨灰祈福寄存及纪念视频等。\n套餐按体重分档，详情与价格请查看宠物殡葬页面。', links: [{ label: '查看宠物殡葬服务', href: '/cremation.html' }, linkTel] };
    }
    if (/疫苗|驱虫|接种|打针|狂犬|猫三联|犬四联|时间计算器/.test(q)) {
      var s = (cfg.services || []).filter(function (x) { return /疫苗/.test(x.title); })[0];
      return { text: '疫苗接种与驱虫属于常规预防保健服务，价格 ' + (s && s.price ? s.price : '¥60 起') + '。\n站内提供「犬猫疫苗接种时间计算器」，输入宠物年龄即可查看建议接种计划。', links: [{ label: '打开疫苗计算器', href: '/time.html' }, linkBook] };
    }
    if (/价格|费用|收费|多少钱|服务|项目|洗护|美容|体检|手术|绝育|寄养|住院|内科|外科/.test(q)) {
      return { text: '主要服务及参考价格如下（实际以到院评估为准）：\n' + (fmtServices() || '请查看服务项目页面') + '\n更多项目与详细说明请点击「查看全部服务」。', links: [{ label: '查看全部服务', href: '/services.html' }, linkBook] };
    }
    if (/营业|时间|几点|上班|下班|关门|周末|节假日/.test(q)) {
      return { text: '门诊营业时间：' + (cfg.hours || '请见页脚') + '\n热线服务时间：' + (cfg.serviceHours || '请见页脚') + '\n急诊 24 小时全天候值守。', links: [linkTel, { label: '联系我们', href: '/contact.html' }] };
    }
    if (/地址|在哪|位置|怎么走|导航|交通|停车|白云/.test(q)) {
      return { text: '医院地址：' + (cfg.address || '请见页脚') + '\n营业时间：' + (cfg.hours || '请见页脚') + '\n点击「查看地图与导航」可获取路线。', links: [{ label: '查看地图与导航', href: '/contact.html' }, linkTel] };
    }
    if (/电话|联系|微信|二维码|邮箱|号码/.test(q)) {
      return { text: '服务热线：' + (cfg.phone || '请见页脚') + '\n急诊电话：' + (cfg.emergency || cfg.phone || '请见页脚') + '\n邮箱：' + (cfg.email || '请见页脚') + (cfg.wechat ? '\n微信号：' + cfg.wechat + '（页脚扫码可添加）' : ''), links: [linkTel, { label: '在线留言', href: '/contact.html#message' }] };
    }
    if (/医生|专家|医师|主任|谁看|哪个医生/.test(q)) {
      return { text: '本院部分医师团队：\n' + (fmtDoctors() || '请查看医生风采页面') + '\n点击「查看医生风采」了解擅长方向与完整介绍。', links: [{ label: '查看医生风采', href: '/doctors.html' }, linkBook] };
    }
    if (/案例|治疗|康复|成功|评价|口碑|反馈/.test(q)) {
      return { text: '您可以在「专家案例」查看真实诊疗过程与康复记录，在「客户评价」了解养宠家长的反馈。', links: [{ label: '专家案例', href: '/cases.html' }, { label: '客户评价', href: '/reviews.html' }] };
    }
    if (/招聘|求职|简历|工作|岗位/.test(q)) {
      return { text: '我们长期欢迎有爱心、有经验的兽医与护理人才加入，点击「查看招聘岗位」了解任职要求并在线投递简历。', links: [{ label: '查看招聘岗位', href: '/jobs.html' }] };
    }
    if (/关于|简介|介绍|医院|诊所|资质|荣誉/.test(q)) {
      return { text: '欢迎了解 ' + site + '，我们提供宠物诊疗、预防保健、检验检测、美容洗护及宠物殡葬等一站式服务。', links: [{ label: '关于我们', href: '/about.html' }, { label: '服务项目', href: '/services.html' }] };
    }
    if (/你好|您好|在吗|嗨|hi|hello|帮助|能做什么/.test(q)) {
      return { text: '您好！我可以回答预约挂号、服务价格、营业时间、地址导航、疫苗接种、宠物殡葬、医师团队等问题，无需登录即可使用。请问想了解什么？', links: [linkBook, { label: '服务与价格', href: '/services.html' }] };
    }
    return { text: '抱歉，这个问题我暂时没能准确理解。您可以换个说法，或直接点下方「快捷操作」；如需人工协助，欢迎来电或留言。\n常用问题：预约挂号 / 服务价格 / 营业时间 / 医院地址 / 宠物殡葬 / 疫苗计算器', links: [linkTel, linkMsg, linkHome] };
  }

  /* ---------- 会话与发送 ---------- */
  function openPanel() {
    if (!panel || !toggle) return;
    panel.hidden = false;
    requestAnimationFrame(function () { panel.classList.add('open'); });
    toggle.setAttribute('aria-expanded', 'true');
    if (!opened) {
      opened = true;
      addMsg('bot', cfg.welcome || ('您好，我是 ' + site + ' AI 助理，7×24 在线为您解答，无需登录。\n您可以直接输入问题，或点击下方快捷操作。'));
    }
    if (dot) dot.classList.remove('show');
    setTimeout(function () { if (input) input.focus(); }, 220);
  }
  function closePanel() {
    if (!panel || !toggle) return;
    panel.classList.remove('open');
    toggle.setAttribute('aria-expanded', 'false');
    setTimeout(function () { if (!panel.classList.contains('open')) panel.hidden = true; }, 220);
  }
  function newSession() {
    history = [];
    if (msgs) msgs.innerHTML = '';
    if (panel) panel.classList.remove('chatting');
    addMsg('bot', cfg.welcome || ('您好，我是 ' + site + ' AI 助理，7×24 在线为您解答，无需登录。'));
    if (input) input.focus();
  }
  function openBook() {
    var btn = document.querySelector('[data-open-book]');
    if (btn) btn.click();
    else window.location.href = '/contact.html#message';
  }

  function sendQuestion(q) {
    var text = String(q || '').trim();
    if (!text || busy) return;
    busy = true;
    if (sendBtn) sendBtn.disabled = true;
    if (panel) panel.classList.add('chatting');
    addMsg('user', text);
    var typing = addMsg('bot', '', null, true);
    if (input) input.value = '';

    var prevHistory = history.slice(-8);
    history.push({ role: 'user', content: text });

    function removeTyping() {
      if (typing && typing.parentNode) typing.parentNode.parentNode.removeChild(typing.parentNode);
    }
    function finish(textOut, links, note) {
      removeTyping();
      addMsg('bot', textOut, links);
      if (note) {
        var n = el('div', 'fw-fallback-note', note);
        var last = msgs.lastElementChild;
        if (last) last.appendChild(n);
      }
      history.push({ role: 'assistant', content: textOut });
      if (history.length > 10) history = history.slice(-10);
      busy = false;
      if (sendBtn) sendBtn.disabled = false;
      if (input) input.focus();
      scrollBottom();
    }

    if (!aiEnabled) {
      setTimeout(function () {
        var res = localAnswer(text);
        finish(res.text, res.links);
      }, 260);
      return;
    }

    var fd = new FormData();
    fd.append('message', text);
    fd.append('history', JSON.stringify(prevHistory));
    fetch('/ai_chat.php', { method: 'POST', body: fd })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (res && res.ok && res.reply) {
          finish(res.reply);
        } else {
          var res2 = localAnswer(text);
          finish(res2.text, res2.links, 'AI 接口暂不可用，已切换为本地知识库答复');
        }
      })
      .catch(function () {
        var res2 = localAnswer(text);
        finish(res2.text, res2.links, '网络异常，已切换为本地知识库答复');
      });
  }

  if (toggle) toggle.addEventListener('click', function () {
    if (panel && panel.classList.contains('open')) closePanel();
    else openPanel();
  });
  var minBtn = widget.querySelector('[data-fw-min]');
  if (minBtn) minBtn.addEventListener('click', closePanel);
  var closeBtn = widget.querySelector('[data-fw-close]');
  if (closeBtn) closeBtn.addEventListener('click', closePanel);
  var newBtn = widget.querySelector('[data-fw-new]');
  if (newBtn) newBtn.addEventListener('click', newSession);
  var heroBook = document.getElementById('fwHeroBook');
  if (heroBook) heroBook.addEventListener('click', openBook);
  var heroStart = document.getElementById('fwHeroStart');
  if (heroStart) heroStart.addEventListener('click', function () { if (input) input.focus(); });
  if (form) form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (input) sendQuestion(input.value);
  });
  /* ---------- 相关咨询（换一换） ---------- */
  var REC_GROUPS = [
    ['预约挂号怎么办理？', '服务价格和收费标准？', '营业时间和地址在哪里？', '急诊电话是多少？'],
    ['猫咪疫苗多久打一次？', '狗狗绝育术前要注意什么？', '宠物寄养有什么要求？', '殡葬套餐怎么选？'],
    ['可以线上预约吗？', '体检套餐有哪些？', '洗护美容怎么预约？', '怎么添加微信客服？']
  ];
  var recIndex = 0;
  var recList = document.getElementById('fwRecList');
  function renderRec() {
    if (!recList) return;
    recList.innerHTML = '';
    REC_GROUPS[recIndex % REC_GROUPS.length].forEach(function (q) {
      var li = el('li');
      var b = el('button');
      b.type = 'button';
      b.setAttribute('data-fw-q', q);
      b.appendChild(el('i'));
      b.appendChild(el('span', '', q));
      li.appendChild(b);
      recList.appendChild(li);
    });
  }
  renderRec();
  var recRefresh = document.getElementById('fwRecRefresh');
  if (recRefresh) recRefresh.addEventListener('click', function () {
    recIndex++;
    renderRec();
  });

  var home = document.getElementById('fwHome');
  if (home) home.addEventListener('click', function (e) {
    var b = e.target.closest('button');
    if (!b || b.closest('.fw-rec-refresh')) return;
    if (b.getAttribute('data-fw-action') === 'book') { openBook(); return; }
    var q = b.getAttribute('data-fw-q');
    if (q) sendQuestion(q);
  });
  var wxModal = document.getElementById('fwWechatModal');
  var wxBtn = document.getElementById('fwWechatQrBtn');
  function closeWxModal() { if (wxModal) wxModal.hidden = true; }
  if (wxBtn) wxBtn.addEventListener('click', function () { if (wxModal) wxModal.hidden = false; });
  if (wxModal) wxModal.addEventListener('click', function (e) {
    if (e.target.closest('[data-fw-qr-close]')) closeWxModal();
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      if (wxModal && !wxModal.hidden) closeWxModal();
      else if (panel && panel.classList.contains('open')) closePanel();
    }
  });
  if (topBtn) {
    window.addEventListener('scroll', function () {
      topBtn.classList.toggle('show', (window.scrollY || document.documentElement.scrollTop) > 300);
    }, { passive: true });
  }
})();
