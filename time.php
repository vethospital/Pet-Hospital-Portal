<?php
require_once __DIR__ . '/includes/functions.php';
$nav_active = 'time';
$page_title = '犬猫疫苗接种时间计算器';
$page_en    = 'VACCINATION CALCULATOR';
$seo        = page_seo('time');
$page_desc  = $seo['description'];
$page_keywords = $seo['keywords'];
$banner_image = '/assets/images/page-services.jpg';
$banner_btn   = array('text' => '在线预约接种', 'attr' => 'data-open-book');

/** 线性图标（不使用 emoji） */
function vt_icon($name) {
    $paths = array(
        'dog'       => '<path d="M7 5.5C5 6 4 8 4.5 10.5S6 13 7.5 12"/><path d="M17 5.5c2 .5 3 2.5 2.5 5S18 13 16.5 12"/><path d="M7 8c0-2.8 2.2-4.5 5-4.5S17 5.2 17 8v5c0 3.3-2.2 6-5 6s-5-2.7-5-6z"/><circle cx="9.8" cy="11" r="1" fill="currentColor" stroke="none"/><circle cx="14.2" cy="11" r="1" fill="currentColor" stroke="none"/><path d="M12 13c-1 0-1.8.6-1.8 1.4 0 .8.8 1.3 1.8 1.3s1.8-.5 1.8-1.3C13.8 13.6 13 13 12 13z" fill="currentColor" stroke="none"/><path d="M12 15.8v1.1M12 16.9c-.7.8-2 .8-2.7.2M12 16.9c.7.8 2 .8 2.7.2"/>',
        'cat'       => '<path d="M5 4.5l4.2 2.5h5.6L19 4.5v8.5c0 4-3 7-7 7s-7-3-7-7z"/><circle cx="9.3" cy="11.6" r="1" fill="currentColor" stroke="none"/><circle cx="14.7" cy="11.6" r="1" fill="currentColor" stroke="none"/><path d="M11 14.3h2l-1 1.5z" fill="currentColor" stroke="none"/><path d="M12 15.8v.7M12 16.5c-.6.7-1.7.7-2.3.2M12 16.5c.6.7 1.7.7 2.3.2"/><path d="M4.4 13.6l2.6.5M4.6 16.2l2.5-.2M19.6 13.6l-2.6.5M19.4 16.2l-2.5-.2"/>',
        'check'     => '<path d="M5.5 12.5l4.2 4.2L18.5 7.5"/>',
        'calendar'  => '<rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path d="M3.5 9.5h17M8 3.2v3M16 3.2v3"/><path d="M8 13h2M14 13h2M8 16.5h2M14 16.5h2"/>',
        'bell'      => '<path d="M18 15.5H6c1.1-1.2 1.7-2.6 1.7-5A4.3 4.3 0 0 1 12 6a4.3 4.3 0 0 1 4.3 4.5c0 2.4.6 3.8 1.7 5z"/><path d="M12 3.5V6M9.8 18.5a2.3 2.3 0 0 0 4.4 0"/>',
        'clock'     => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
        'target'    => '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3.2"/><path d="M12 2.2v2.6M12 19.2v2.6M2.2 12h2.6M19.2 12h2.6"/>',
        'completed' => '<circle cx="12" cy="12" r="8.5"/><path d="M8.3 12.3l2.5 2.5 4.9-5.3"/>',
        'reset'     => '<path d="M4 12a8 8 0 1 0 2.4-5.7L4 8.4"/><path d="M4 3.5v5h5"/>',
        'info'      => '<circle cx="12" cy="12" r="8.5"/><path d="M12 11v5M12 7.8v.4"/>',
        'clipboard' => '<rect x="6" y="4.5" width="12" height="16" rx="2"/><rect x="9" y="3" width="6" height="3" rx="1"/><path d="M9 10h6M9 13.5h6M9 17h4"/>',
        'printer'   => '<path d="M7 8V4h10v4"/><rect x="4" y="8" width="16" height="8" rx="2"/><path d="M7 13h10v6H7z"/>',
    );
    $body = isset($paths[$name]) ? $paths[$name] : '';
    return '<svg class="vt-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $body . '</svg>';
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page_banner.php';
?>
<section class="section vt-section">
  <div class="container">
    <div class="vt-wrap">

      <div class="vt-hero">
        <div class="vt-hero-text">
          <span class="vt-kicker">VACCINATION SCHEDULE</span>
          <h2>幼犬幼猫首免接种计划</h2>
          <p>犬首针后每 21 天一针，猫首针后每 28 天一针。三针完成后 7 天接种狂犬疫苗，自动推算每一针的日期、星期与提醒时间。</p>
        </div>
        <div class="vt-facts">
          <div class="vt-fact"><b>3</b><span>首免针次</span></div>
          <div class="vt-fact"><b>21<span>/28</span></b><span>犬 / 猫间隔（天）</span></div>
          <div class="vt-fact"><b>+7</b><span>狂犬间隔（天）</span></div>
        </div>
      </div>

      <div class="vt-grid">
        <aside class="vt-panel">
          <div class="vt-block">
            <div class="vt-head"><span class="vt-step">01</span><h3>选择宠物</h3></div>
            <div class="vt-pets">
              <button type="button" class="vt-pet active" id="pet-dog" aria-pressed="true">
                <span class="vt-pet-ico"><?php echo vt_icon('dog'); ?></span>
                <span class="vt-name">犬 · 狗狗</span>
                <span class="vt-gap">每针间隔 21 天</span>
                <span class="vt-tick"><?php echo vt_icon('check'); ?></span>
              </button>
              <button type="button" class="vt-pet" id="pet-cat" aria-pressed="false">
                <span class="vt-pet-ico"><?php echo vt_icon('cat'); ?></span>
                <span class="vt-name">猫 · 猫咪</span>
                <span class="vt-gap">每针间隔 28 天</span>
                <span class="vt-tick"><?php echo vt_icon('check'); ?></span>
              </button>
            </div>
          </div>

          <div class="vt-sep"></div>

          <div class="vt-block">
            <div class="vt-head"><span class="vt-step">02</span><h3>首针接种日期</h3></div>
            <div class="vt-field">
              <label for="first-date">第 1 针接种日期</label>
              <input type="date" id="first-date">
              <div class="vt-hint">默认显示当天日期，修改后自动重算</div>
            </div>
            <button class="vt-btn vt-reset" id="btn-reset" type="button"><?php echo vt_icon('reset'); ?><span>重置为今天</span></button>
            <div class="vt-tip">
              <span class="vt-tip-ico"><?php echo vt_icon('info'); ?></span>
              <span id="pet-tip">当前为犬：首针后每 21 天接种一针，共 3 针；狂犬疫苗在第 3 针后 7 天。</span>
            </div>
          </div>
        </aside>

        <div class="vt-panel">
          <div class="vt-block">
            <div class="vt-head"><span class="vt-step">03</span><h3>三针接种计划</h3></div>
            <div class="vt-next" id="next-line" aria-live="polite"></div>
            <div class="vt-table-wrap">
              <table class="vt-table">
                <thead>
                  <tr><th>针次</th><th>接种日期</th><th>状态</th></tr>
                </thead>
                <tbody id="plan-body"></tbody>
              </table>
            </div>
            <div class="vt-booster">
              <span class="vt-booster-ico"><?php echo vt_icon('calendar'); ?></span>
              <span>年度加强针参考：<strong id="booster-date">--</strong><small>三针完成后约 1 年，仅供参考，请遵医嘱</small></span>
            </div>
          </div>

          <div class="vt-sep"></div>

          <div class="vt-block">
            <div class="vt-head"><span class="vt-step">04</span><h3>接种提醒</h3></div>
            <ul class="vt-reminders" id="reminder-list"></ul>
          </div>
        </div>
      </div>

      <div class="vt-actions">
        <button class="vt-btn vt-btn-primary" id="btn-copy" type="button"><?php echo vt_icon('clipboard'); ?><span id="btn-copy-label">复制接种计划</span></button>
        <button class="vt-btn" id="btn-print" type="button"><?php echo vt_icon('printer'); ?><span>打印计划</span></button>
      </div>

      <div class="vt-rule">
        <div class="vt-rule-title"><?php echo vt_icon('info'); ?>计算规则与免责声明</div>
        <p><b>计算规则：</b><span id="rule-text"></span></p>
        <p><b>免责声明：</b>本工具仅做日期推算，具体接种种类、次数与时间请遵从执业兽医建议。</p>
      </div>

    </div>
  </div>
</section>
<script>
(function () {
  'use strict';
  var INTERVAL = { dog: 21, cat: 28 };
  var WEEK = ['周日', '周一', '周二', '周三', '周四', '周五', '周六'];
  var NUMCH = ['一', '二', '三'];

  var SVG_OPEN = '<svg class="vt-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
  var ICO_CLOCK = SVG_OPEN + '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></svg>';
  var ICO_TARGET = SVG_OPEN + '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3.2"/><path d="M12 2.2v2.6M12 19.2v2.6M2.2 12h2.6M19.2 12h2.6"/></svg>';
  var ICO_DONE = SVG_OPEN + '<circle cx="12" cy="12" r="8.5"/><path d="M8.3 12.3l2.5 2.5 4.9-5.3"/></svg>';

  var petDog = document.getElementById('pet-dog');
  var petCat = document.getElementById('pet-cat');
  var petTip = document.getElementById('pet-tip');
  var firstDate = document.getElementById('first-date');
  var planBody = document.getElementById('plan-body');
  var nextLine = document.getElementById('next-line');
  var boosterDate = document.getElementById('booster-date');
  var reminderList = document.getElementById('reminder-list');
  var btnReset = document.getElementById('btn-reset');
  var btnCopy = document.getElementById('btn-copy');
  var btnCopyLabel = document.getElementById('btn-copy-label');
  var btnPrint = document.getElementById('btn-print');
  var ruleText = document.getElementById('rule-text');
  if (!petDog || !petCat || !firstDate || !planBody) return;

  function parseDate(s) {
    var p = s.split('-');
    return new Date(+p[0], +p[1] - 1, +p[2]);
  }
  function fmt(d) {
    var y = d.getFullYear();
    var m = ('0' + (d.getMonth() + 1)).slice(-2);
    var day = ('0' + d.getDate()).slice(-2);
    return y + '-' + m + '-' + day;
  }
  function addDays(s, n) {
    var d = parseDate(s);
    d.setDate(d.getDate() + n);
    return fmt(d);
  }
  function diffDays(a, b) {
    return Math.round((parseDate(b) - parseDate(a)) / 86400000);
  }
  function weekCN(s) {
    return WEEK[parseDate(s).getDay()];
  }
  function todayStr() {
    return fmt(new Date());
  }

  var state = { animal: 'dog', first: todayStr() };

  function setAnimal(a) {
    state.animal = a;
    petDog.classList.toggle('active', a === 'dog');
    petCat.classList.toggle('active', a === 'cat');
    petDog.setAttribute('aria-pressed', a === 'dog' ? 'true' : 'false');
    petCat.setAttribute('aria-pressed', a === 'cat' ? 'true' : 'false');
    if (petTip) {
      petTip.textContent = a === 'dog'
        ? '当前为犬：首针后每 21 天接种一针，共 3 针；狂犬疫苗在第 3 针后 7 天。'
        : '当前为猫：首针后每 28 天接种一针，共 3 针；狂犬疫苗在第 3 针后 7 天。';
    }
    render();
  }

  function statusHtml(days) {
    if (days < 0) return '<span class="vt-status vt-st-done">已接种</span>';
    if (days === 0) return '<span class="vt-status vt-st-today">今天接种</span>';
    return '<span class="vt-status vt-st-wait">剩 ' + days + ' 天</span>';
  }

  function setNext(type, text) {
    var ico = type === 'done' ? ICO_DONE : (type === 'today' ? ICO_TARGET : ICO_CLOCK);
    nextLine.className = 'vt-next' + (type === 'done' ? ' is-done' : '');
    nextLine.innerHTML = '<span class="vt-next-ico">' + ico + '</span><span class="vt-next-text">' + text + '</span>';
  }

  function render() {
    var iv = INTERVAL[state.animal];
    var first = firstDate.value || state.first;
    var today = todayStr();
    if (!first) { first = today; firstDate.value = today; }

    ruleText.textContent = '以当天为例：犬每针间隔 21 天（首针 ' + today +
      ' → 第 2 针 ' + addDays(today, 21) + '，第 3 针 ' + addDays(today, 42) + '）；' +
      '猫每针间隔 28 天（首针 ' + today + ' → 第 2 针 ' + addDays(today, 28) + '，第 3 针 ' + addDays(today, 56) + '）；' +
      '共 3 针为一个首免周期，狂犬疫苗在最后一针（第 3 针）后 7 天接种。';

    var shots = [];
    var i;
    for (i = 0; i < 3; i++) {
      shots.push({
        no: i + 1,
        date: addDays(first, iv * i),
        gap: i === 0 ? '首针' : '+' + (iv * i) + ' 天'
      });
    }

    var daysArr = shots.map(function (s) { return diffDays(today, s.date); });
    var rabiesDate = addDays(shots[2].date, 7);
    var daysR = diffDays(today, rabiesDate);

    /* 找出下一针（0-2 为三针，3 为狂犬，-1 为全部完成） */
    var next = -1;
    for (i = 0; i < 3; i++) { if (daysArr[i] >= 0) { next = i; break; } }
    if (next === -1 && daysR >= 0) next = 3;

    var html = '';
    for (i = 0; i < 3; i++) {
      var s = shots[i];
      html += '<tr' + (next === i ? ' class="is-next"' : '') + '>' +
        '<td><div class="vt-shot"><span class="vt-shot-dot">' + (i + 1) + '</span><span>第' + NUMCH[i] + '针</span><span class="vt-badge">' + s.gap + '</span></div></td>' +
        '<td><div class="vt-date-cell">' + s.date + '</div><div class="vt-sub">' + weekCN(s.date) + (i === 0 ? '' : ' · ' + s.gap) + '</div></td>' +
        '<td>' + statusHtml(daysArr[i]) + '</td>' +
      '</tr>';
    }
    html += '<tr' + (next === 3 ? ' class="is-next"' : '') + '>' +
      '<td><div class="vt-shot vt-shot-rabies"><span class="vt-shot-dot">狂</span><span>狂犬疫苗</span></div></td>' +
      '<td><div class="vt-date-cell">' + rabiesDate + '</div><div class="vt-sub">' + weekCN(rabiesDate) + ' · 第3针后7天</div></td>' +
      '<td>' + statusHtml(daysR) + '</td>' +
    '</tr>';
    planBody.innerHTML = html;

    if (next === -1) {
      setNext('done', '三针与狂犬疫苗均已完成，建议按时接种年度加强针。');
    } else if (next === 3) {
      if (daysR === 0) {
        setNext('today', '狂犬疫苗就在今天（' + rabiesDate + '），别忘了带毛孩子去打针。');
      } else {
        setNext('upcoming', '距离狂犬疫苗（' + rabiesDate + ' ' + weekCN(rabiesDate) + '）还有 ' + daysR + ' 天，记得提前预约。');
      }
    } else if (daysArr[next] === 0) {
      setNext('today', '第' + NUMCH[next] + '针就在今天（' + shots[next].date + '），别忘了带毛孩子去打针。');
    } else {
      setNext('upcoming', '距离第' + NUMCH[next] + '针（' + shots[next].date + ' ' + weekCN(shots[next].date) + '）还有 ' + daysArr[next] + ' 天，记得提前预约。');
    }

    var boost = addDays(shots[2].date, 365);
    boosterDate.textContent = boost + '（' + weekCN(boost) + '）';

    var r = '';
    function reminderRow(label, dateStr, days) {
      if (days < 0) {
        return '<li><span class="vt-lbl">' + label + '</span><span class="vt-side"><span class="vt-chip done">已于 ' + dateStr + ' 接种</span></span></li>';
      }
      var chips = '';
      if (days > 3) chips += '<span class="vt-chip">提前 3 天：' + addDays(dateStr, -3) + '</span>';
      if (days > 1) chips += '<span class="vt-chip">提前 1 天：' + addDays(dateStr, -1) + '</span>';
      if (days === 0) chips += '<span class="vt-chip">今天接种</span>';
      if (days > 0 && days <= 1) chips += '<span class="vt-chip">明天接种（' + dateStr + '）</span>';
      return '<li><span class="vt-lbl">' + label + ' · ' + dateStr + '</span><span class="vt-side">' + chips + '</span></li>';
    }
    for (i = 0; i < 3; i++) r += reminderRow('第' + NUMCH[i] + '针', shots[i].date, daysArr[i]);
    r += reminderRow('狂犬疫苗', rabiesDate, daysR);
    reminderList.innerHTML = r;
  }

  petDog.addEventListener('click', function () { setAnimal('dog'); });
  petCat.addEventListener('click', function () { setAnimal('cat'); });
  firstDate.addEventListener('change', render);
  btnReset.addEventListener('click', function () {
    firstDate.value = todayStr();
    render();
  });

  function buildPlanText() {
    var iv = INTERVAL[state.animal];
    var first = firstDate.value || state.first;
    var lines = [];
    lines.push(state.animal === 'dog' ? '[犬] 接种间隔 21 天' : '[猫] 接种间隔 28 天');
    lines.push('首针：' + first + '（' + weekCN(first) + '）');
    lines.push('第 2 针：' + addDays(first, iv) + '（' + weekCN(addDays(first, iv)) + '）');
    lines.push('第 3 针：' + addDays(first, iv * 2) + '（' + weekCN(addDays(first, iv * 2)) + '）');
    lines.push('狂犬疫苗：' + addDays(first, iv * 2 + 7) + '（最后一针后 7 天）');
    lines.push('年度加强针参考：' + addDays(first, iv * 2 + 365) + '（遵医嘱）');
    return lines.join('\n');
  }
  function fallbackCopy(txt) {
    var ta = document.createElement('textarea');
    ta.value = txt;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); } catch (e) { /* ignore */ }
    document.body.removeChild(ta);
  }
  var copyTimer = null;
  function copyDone() {
    btnCopy.classList.add('is-copied');
    btnCopyLabel.textContent = '已复制接种计划';
    clearTimeout(copyTimer);
    copyTimer = setTimeout(function () {
      btnCopy.classList.remove('is-copied');
      btnCopyLabel.textContent = '复制接种计划';
    }, 1800);
  }
  btnCopy.addEventListener('click', function () {
    var txt = buildPlanText();
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(txt).then(copyDone, function () { fallbackCopy(txt); copyDone(); });
    } else {
      fallbackCopy(txt);
      copyDone();
    }
  });
  btnPrint.addEventListener('click', function () { window.print(); });

  firstDate.value = todayStr();
  render();
})();
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
