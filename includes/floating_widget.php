<?php
/** 右侧悬浮智能客服（无需登录，DeepSeek 驱动）+ 电话 + 返回顶部 */
require_once __DIR__ . '/ai.php';
$ai_cfg           = ai_get_config();
$fw_phone_raw     = preg_replace('/[^\d+]/', '', (string)cfg('phone'));
$fw_emergency_raw = preg_replace('/[^\d+]/', '', (string)cfg('emergency_phone'));
$fw_tel           = $fw_emergency_raw !== '' ? $fw_emergency_raw : $fw_phone_raw;
$fw_services      = fetch_all('SELECT title,price FROM services WHERE status=1 ORDER BY sort ASC, id ASC LIMIT 8');
$fw_doctors       = fetch_all('SELECT name,title FROM doctors WHERE status=1 ORDER BY sort ASC, id ASC LIMIT 6');
$fw_data          = array(
    'site'         => trim((string)cfg('site_name')),
    'aiEnabled'    => $ai_cfg['enabled'] && $ai_cfg['api_key'] !== '',
    'welcome'      => $ai_cfg['welcome'],
    'phone'        => trim((string)cfg('phone')),
    'phoneHref'    => $fw_phone_raw,
    'emergency'    => trim((string)cfg('emergency_phone')),
    'emergencyHref'=> $fw_emergency_raw,
    'address'      => trim((string)cfg('address')),
    'hours'        => trim((string)cfg('business_hours')),
    'serviceHours' => trim((string)cfg('service_hours')),
    'email'        => trim((string)cfg('email')),
    'wechat'       => trim((string)cfg('wechat')),
    'wechatQr'     => trim((string)cfg('wechat_qr')) !== '' ? trim((string)cfg('wechat_qr')) : '/assets/images/wechat-qr.png',
    'services'     => $fw_services,
    'doctors'      => $fw_doctors,
);
$fw_json = json_encode($fw_data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>
<div class="fw-widget" id="fwWidget" data-config="<?php echo e($fw_json); ?>">
  <div class="fw-panel" id="fwPanel" hidden role="dialog" aria-label="智能客服" aria-modal="false">
    <div class="fw-head">
      <span class="fw-head-dot" aria-hidden="true"></span>
      <strong class="fw-head-title">爱宠康AI助理</strong>
      <div class="fw-head-tools">
        <button type="button" data-fw-new title="新会话" aria-label="新会话">
          <svg viewBox="0 0 24 24"><path d="M17.65 6.35A7.96 7.96 0 0 0 12 4a8 8 0 1 0 7.73 10h-2.08A6 6 0 1 1 12 6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35z"/></svg>
        </button>
        <button type="button" data-fw-min title="最小化" aria-label="最小化">
          <svg viewBox="0 0 24 24"><path d="M5 11h14v2H5z"/></svg>
        </button>
        <button type="button" data-fw-close title="关闭" aria-label="关闭">
          <svg viewBox="0 0 24 24"><path d="M19 6.41 17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
        </button>
      </div>
    </div>
    <div class="fw-notice">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
      <span>7×24 在线为您解答 · 无需登录，可直接提问</span>
    </div>

    <div class="fw-home" id="fwHome">
    <div class="fw-welcome" id="fwWelcome">
      <div class="fw-hero-avatar" aria-hidden="true"><i></i><i></i></div>
      <p class="fw-hero-hi">您好，我是</p>
      <p class="fw-hero-name">爱宠康AI助理</p>
      <p class="fw-hero-sub">7×24 在线为您解答</p>
      <div class="fw-hero-btns">
        <button type="button" class="fw-btn-outline" id="fwHeroBook">预约挂号</button>
        <button type="button" class="fw-btn-primary" id="fwHeroStart">立即咨询</button>
      </div>
    </div>

    <div class="fw-quick-wrap" id="fwQuickWrap">
      <div class="fw-quick-title"><strong>快捷操作</strong><span>一点直达</span></div>
      <div class="fw-quick-grid" id="fwQuick">
        <button type="button" data-fw-action="book">
          <span class="fw-qi" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 16H5V10h14v10zM5 8V6h14v2H5z"/></svg></span><span>预约挂号</span>
        </button>
        <button type="button" data-fw-q="服务项目和价格">
          <span class="fw-qi" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 5h18v2H3V5zm0 6h18v2H3v-2zm0 6h12v2H3v-2z"/></svg></span><span>服务与价格</span>
        </button>
        <button type="button" data-fw-q="营业时间和地址">
          <span class="fw-qi" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm.75 4.5h-1.5v6l5 3 .75-1.23-4.25-2.52V6.5z"/></svg></span><span>营业时间 / 地址</span>
        </button>
        <button type="button" data-fw-q="宠物殡葬服务">
          <span class="fw-qi" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 21s-7-4.6-9.2-9C1 8.3 3.2 4.5 7 4.5c2.2 0 3.9 1.2 5 2.8 1.1-1.6 2.8-2.8 5-2.8 3.8 0 6 3.8 4.2 7.5C19 16.4 12 21 12 21z"/></svg></span><span>宠物殡葬</span>
        </button>
        <button type="button" data-fw-q="疫苗接种时间计算器">
          <span class="fw-qi" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M18 2 22 6 9 19l-4 1 1-4L18 2zM7 13l4 4M3 21l3-1-2-2-1 3z"/></svg></span><span>疫苗计算器</span>
        </button>
        <button type="button" data-fw-q="转人工客服">
          <span class="fw-qi" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3a7 7 0 0 0-7 7v4a3 3 0 0 0 3 3h1v-6H7v-1a5 5 0 0 1 10 0v1h-2v6h1a3 3 0 0 0 3-3v-4a7 7 0 0 0-7-7zm-4.5 9h1v4h-1v-4zm9 0h1v4h-1v-4zM12 19a2.5 2.5 0 0 0 2.45-2h-4.9A2.5 2.5 0 0 0 12 19z"/></svg></span><span>转人工客服</span>
        </button>
      </div>
    </div>

    <div class="fw-recommend" id="fwRecommend">
      <div class="fw-rec-card">
        <div class="fw-rec-title"><strong>了解医院与服务</strong></div>
        <ul class="fw-rec-list">
          <li><button type="button" data-fw-q="宠物诊疗服务介绍"><i aria-hidden="true"></i><span>宠物诊疗服务介绍</span></button></li>
          <li><button type="button" data-fw-q="疫苗接种与驱虫"><i aria-hidden="true"></i><span>疫苗接种与驱虫</span></button></li>
          <li><button type="button" data-fw-q="宠物殡葬服务流程"><i aria-hidden="true"></i><span>宠物殡葬服务流程</span></button></li>
          <li><button type="button" data-fw-q="医生团队与专长"><i aria-hidden="true"></i><span>医生团队与专长</span></button></li>
        </ul>
      </div>
      <div class="fw-rec-card">
        <div class="fw-rec-title"><strong>相关咨询</strong><button type="button" class="fw-rec-refresh" id="fwRecRefresh" title="换一换"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17.65 6.35A7.96 7.96 0 0 0 12 4a8 8 0 1 0 7.73 10h-2.08A6 6 0 1 1 12 6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35z"/></svg>换一换</button></div>
        <ul class="fw-rec-list" id="fwRecList"></ul>
      </div>
    </div>
    </div>

    <div class="fw-messages" id="fwMessages" aria-live="polite"></div>

    <form class="fw-input-row" id="fwForm">
      <input type="text" id="fwInput" placeholder="您可以用《服务+问题》的形式描述问题" autocomplete="off" maxlength="500" aria-label="输入您的问题">
      <span class="fw-smiley" aria-hidden="true">☺</span>
      <button type="submit" id="fwSend">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.01 21 23 12 2.01 3 2 10l15 2-15 2z"/></svg>发送
      </button>
    </form>
    <div class="fw-foot">当前由爱宠康AI助理为您提供服务，内容由AI生成，仅供参考 · 急症请拨打 <a href="tel:<?php echo e($fw_tel); ?>"><?php echo e(cfg('emergency_phone') ?: cfg('phone')); ?></a></div>
  </div>

  <div class="fw-qr-modal" id="fwWechatModal" hidden role="dialog" aria-label="微信客服二维码" aria-modal="true">
    <div class="fw-qr-mask" data-fw-qr-close></div>
    <div class="fw-qr-box">
      <button type="button" class="fw-qr-close" data-fw-qr-close aria-label="关闭">×</button>
      <img src="<?php echo e($fw_data['wechatQr']); ?>" alt="微信客服二维码">
      <strong>微信客服中心</strong>
      <span>微信号：<?php echo e(cfg('wechat') ?: '请见页脚'); ?></span>
      <small>打开微信「扫一扫」添加好友，或搜索微信号咨询</small>
    </div>
  </div>

  <div class="fw-dock" id="fwDock">
    <button type="button" class="fw-ai" id="fwToggle" aria-expanded="false" aria-controls="fwPanel" title="智能客服（无需登录）">
      <span class="fw-ai-icon" aria-hidden="true"><i></i><i></i></span>
      <span class="fw-ai-text">智能客服</span>
      <span class="fw-dot show" id="fwDot" aria-hidden="true"></span>
    </button>
    <div class="fw-phone-wrap" id="fwPhoneWrap">
      <div class="fw-hover-card" id="fwHoverCard" role="group" aria-label="快捷联系方式">
        <a class="fw-hc-item" href="tel:<?php echo e($fw_tel); ?>">
          <span class="fw-hc-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.02-.24c1.12.37 2.32.57 3.57.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1.02l-2.2 2.2z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
          <span class="fw-hc-text"><strong>联系电话</strong><span><?php echo e(cfg('phone') ?: '请见页脚'); ?></span></span>
        </a>
        <div class="fw-hc-item fw-hc-wechat">
          <span class="fw-hc-icon fw-hc-wx" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8.691 2.188C3.891 2.188 0 5.476 0 9.53c0 2.212 1.17 4.203 3.002 5.55a.59.59 0 0 1 .213.665l-.39 1.48c-.019.07-.048.141-.048.213 0 .163.13.295.29.295a.326.326 0 0 0 .167-.054l1.903-1.114a.864.864 0 0 1 .717-.098 10.16 10.16 0 0 0 2.837.403c.276 0 .543-.027.811-.05-.857-2.578.157-4.972 1.932-6.446 1.703-1.415 3.882-1.98 5.853-1.838-.576-3.583-4.196-6.348-8.596-6.348zM5.785 5.991c.642 0 1.162.529 1.162 1.18a1.17 1.17 0 0 1-1.162 1.178A1.17 1.17 0 0 1 4.623 7.17c0-.651.52-1.18 1.162-1.18zm5.813 0c.642 0 1.162.529 1.162 1.18a1.17 1.17 0 0 1-1.162 1.178 1.17 1.17 0 0 1-1.162-1.178c0-.651.52-1.18 1.162-1.18zm5.34 2.867c-1.797-.052-3.746.512-5.28 1.786-1.72 1.428-2.687 3.72-1.78 6.22.942 2.453 3.666 4.229 6.884 4.229.826 0 1.622-.12 2.361-.336a.722.722 0 0 1 .598.082l1.584.926a.272.272 0 0 0 .14.047c.134 0 .24-.111.24-.247 0-.06-.023-.12-.038-.177l-.327-1.233a.582.582 0 0 1-.023-.156.49.49 0 0 1 .201-.398C23.024 18.48 24 16.82 24 14.98c0-3.21-2.931-5.837-6.656-6.088V8.89c-.135-.01-.27-.027-.407-.03zm-2.53 3.274c.535 0 .969.44.969.982a.976.976 0 0 1-.969.983.976.976 0 0 1-.969-.983c0-.542.434-.982.97-.982zm4.844 0c.535 0 .969.44.969.982a.976.976 0 0 1-.969.983.976.976 0 0 1-.969-.983c0-.542.434-.982.969-.982z"/></svg></span>
          <span class="fw-hc-text"><strong>微信客服中心</strong><span>售前客服 微信：<?php echo e(cfg('wechat') ?: '见页脚'); ?></span></span>
          <button type="button" class="fw-hc-qr-btn" id="fwWechatQrBtn">二维码</button>
        </div>
        <a class="fw-hc-item" href="/contact.html#message">
          <span class="fw-hc-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm0 16H5v-2h14v2zm0-4H5v-2h14v2zm0-4H5V7h14v4z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg></span>
          <span class="fw-hc-text"><strong>建议反馈</strong><span>您的每一条建议声音，我们都认真对待</span></span>
        </a>
      </div>
      <a class="fw-round fw-phone" href="tel:<?php echo e($fw_tel); ?>" aria-label="电话咨询" title="电话咨询 <?php echo e(cfg('phone')); ?>">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.02-.24c1.12.37 2.32.57 3.57.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1.02l-2.2 2.2z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </a>
    </div>
    <button type="button" class="fw-round fw-top" data-back-top aria-label="返回顶部" title="返回顶部">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5l7 7-1.4 1.4L13 8.8V21h-2V8.8l-4.6 4.6L5 12l7-7z"/></svg>
    </button>
  </div>
</div>
<script src="/assets/js/float-widget.js"></script>
