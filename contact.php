<?php
require_once __DIR__ . '/includes/functions.php';
$nav_active = 'contact';
$page_title = '联系我们';
$page_en    = 'CONTACT US';
$seo        = page_seo('contact');
$page_desc  = $seo['description'];
$page_keywords = $seo['keywords'];
$banner_image = '/assets/images/page-contact.jpg';
$banner_btn   = array('text' => '在线留言咨询', 'href' => '#message');

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page_banner.php';
?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="section-en">GET IN TOUCH</span>
      <h2>联系我们 <em>- 随时为您守候</em></h2>
      <p>无论是预约就诊、急诊求助还是合作咨询，欢迎通过以下方式与我们联系。</p>
    </div>
    <div class="contact-grid">
      <div class="contact-left">
        <div class="contact-cards">
          <div class="contact-card">
            <span class="contact-ico"><svg viewBox="0 0 24 24"><path d="M6.6 10.8a15 15 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25c1.1.37 2.3.57 3.5.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.6 21 3 13.4 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.2.2 2.4.57 3.5a1 1 0 0 1-.25 1z"/></svg></span>
            <div><h3>咨询热线</h3><p><?php echo e(cfg('phone')); ?></p><small>门诊预约与业务咨询</small></div>
          </div>
          <div class="contact-card">
            <span class="contact-ico"><svg viewBox="0 0 24 24"><path d="M9 3C4.6 3 1 6 1 9.8c0 2.1 1.2 4 3 5.2L3.3 18l3-1.5c.8.2 1.7.4 2.7.4.3 0 .6 0 .9-.1A6.4 6.4 0 0 1 9 14c0-3.6 3.4-6.5 7.6-6.5.3 0 .6 0 .9.1C16.6 4.6 13.1 3 9 3z"/></svg></span>
            <div><h3>官方微信</h3><p><?php echo e(cfg('wechat')); ?></p><small>添加好友，获取养宠指南与预约提醒</small></div>
          </div>
          <div class="contact-card">
            <span class="contact-ico"><svg viewBox="0 0 24 24"><path d="M12 2C8.1 2 5 5.1 5 9c0 5.2 7 13 7 13s7-7.8 7-13c0-3.9-3.1-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg></span>
            <div><h3>诊所地址</h3><p><?php echo e(cfg('address')); ?></p><small>南明区文昌南路，临街独立院区</small></div>
          </div>
          <div class="contact-card">
            <span class="contact-ico"><svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 5h-2v6l5 3 1-1.7-4-2.3z"/></svg></span>
            <div><h3>营业时间</h3><p><?php echo e(cfg('business_hours')); ?></p><small>节假日正常接诊</small></div>
          </div>
        </div>

        <!-- 地图导航 -->
        <div class="contact-map-wrap">
          <div id="tencent-map" class="map-box"></div>
        </div>
      </div>

      <div class="contact-form-wrap" id="message">
        <h3>在线留言</h3>
        <p>请留下您的联系方式与问题，导诊人员将在工作时间内尽快回复。</p>
        <form id="messageForm" class="form-grid">
          <div class="form-row">
            <label>您的称呼 <em>*</em></label>
            <input type="text" name="name" required maxlength="30" placeholder="如：王先生">
          </div>
          <div class="form-row">
            <label>联系电话 <em>*</em></label>
            <input type="tel" name="phone" required placeholder="手机号码">
          </div>
          <div class="form-row full">
            <label>电子邮箱</label>
            <input type="email" name="email" placeholder="选填">
          </div>
          <div class="form-row full">
            <label>咨询主题</label>
            <input type="text" name="subject" maxlength="100" placeholder="如：疫苗接种咨询 / 寄养预约">
          </div>
          <div class="form-row full">
            <label>留言内容 <em>*</em></label>
            <textarea name="content" rows="5" required maxlength="800" placeholder="请简要描述您的问题..."></textarea>
          </div>
          <div class="form-row full">
            <button type="submit" class="btn btn-primary btn-block">发送留言</button>
          </div>
        </form>
        <div class="form-msg" id="messageMsg"></div>
      </div>
    </div>
  </div>
</section>

<section class="section section-light">
  <div class="container">
    <div class="section-head">
      <span class="section-en">HOW TO FIND US</span>
      <h2>来院指引 <em>- 便捷抵达，安心就诊</em></h2>
    </div>
    <div class="guide-grid">
      <div class="guide-card">
        <span class="guide-num">公交</span>
        <h3>公共交通</h3>
        <p>乘坐 8、14、26、45 路公交车至「文昌南路」站下车，向南步行约 150 米即到，院区设有醒目蓝色招牌。</p>
      </div>
      <div class="guide-card">
        <span class="guide-num">停车</span>
        <h3>自驾停车</h3>
        <p>院区周边设有公共停车场，就诊凭停车票可享受 2 小时免费停车优惠；门口即停即走区域方便爱宠上下车。</p>
      </div>
      <div class="guide-card">
        <span class="guide-num">急诊</span>
        <h3>夜间急诊入口</h3>
        <p>20:00 至次日 09:00 请由诊所东侧急诊通道进入，值班医护将第一时间接诊，建议提前电话沟通病情。</p>
      </div>
    </div>
    <div class="section-more"><a href="javascript:;" class="btn btn-primary" data-open-book>在线预约，到院免排队</a></div>
  </div>
</section>

<!-- 腾讯地图 GL JS 1.7（替换为你自己的开发者Key） -->
<script charset="utf-8" src="https://map.qq.com/api/gljs?v=1.7&amp;key=PITBZ-VC7EH-HBEDZ-WXQ4J-VPCF7-VOBHI"></script>
<script>
window.addEventListener('load', function () {
  var box = document.getElementById('tencent-map');
  if (!box) return;
  if (typeof TMap === 'undefined') {
    box.innerHTML = '<div class="map-fallback">地图加载失败，请刷新页面重试，或直接拨打咨询热线获取路线指引。</div>';
    return;
  }

  // 诊所坐标（纬度在前，经度在后）
  var targetLat = 26.67455;
  var targetLng = 106.649098;
  var mapZoom = 19;
  var targetPos = new TMap.LatLng(targetLat, targetLng);

  // 地图中心比诊所坐标偏北，让标注与信息卡整体下移，避免信息卡顶部超出地图被裁切
  function mapCenter() {
    var h = box.clientHeight || 350;
    var shiftPx = Math.round(h * 0.24); // 标注落在约 74% 高度处
    var metersPerPx = 156543.03392 * Math.cos(targetLat * Math.PI / 180) / Math.pow(2, mapZoom);
    var dLat = shiftPx * metersPerPx / 111320;
    return new TMap.LatLng(targetLat + dLat, targetLng);
  }

  var map = new TMap.Map('tencent-map', {
    center: mapCenter(),
    zoom: mapZoom,
    pitch: 0,
    rotation: 0,
    showControl: window.innerWidth >= 901 || box.clientWidth >= 640
  });

  var markerLayer = new TMap.MultiMarker({
    map: map,
    geometries: [{
      id: 'company-marker',
      position: targetPos,
      icon: 'https://mapapi.qq.com/web/lbs/javascriptGL/demo/img/marker-default.png'
    }]
  });

  var infoContent = '' +
    '<div class="map-info">' +
      '<div class="map-info-head">' +
        '<span class="map-info-badge">' +
          '<svg viewBox="0 0 24 24"><path d="M12 13.2c-2.6 0-5 1.6-5 3.9 0 1.4 1.1 2.4 2.6 2.4 1 0 1.7-.4 2.4-.4s1.4.4 2.4.4c1.5 0 2.6-1 2.6-2.4 0-2.3-2.4-3.9-5-3.9zM7.2 10.2a1.7 1.7 0 1 0 0-3.4 1.7 1.7 0 0 0 0 3.4zm3.1-2.4a1.7 1.7 0 1 0 0-3.4 1.7 1.7 0 0 0 0 3.4zm3.4 0a1.7 1.7 0 1 0 0-3.4 1.7 1.7 0 0 0 0 3.4zm3.1 2.4a1.7 1.7 0 1 0 0-3.4 1.7 1.7 0 0 0 0 3.4z"/></svg>' +
        '</span>' +
        '<div class="map-info-title">' +
          '<strong><?php echo e(cfg('site_name')); ?></strong>' +
          '<span>专业宠物诊疗 · 24H 急诊守护</span>' +
        '</div>' +
      '</div>' +
      '<div class="map-info-body">' +
        '<div class="map-info-row">' +
          '<span class="map-info-ico"><svg viewBox="0 0 24 24"><path d="M6.6 10.8a15 15 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25c1.1.37 2.3.57 3.5.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.6 21 3 13.4 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.2.2 2.4.57 3.5a1 1 0 0 1-.25 1z"/></svg></span>' +
          '<div><em>咨询电话</em><b><?php echo e(cfg('phone')); ?></b></div>' +
        '</div>' +
        '<div class="map-info-row">' +
          '<span class="map-info-ico"><svg viewBox="0 0 24 24"><path d="M12 2C8.1 2 5 5.1 5 9c0 5.2 7 13 7 13s7-7.8 7-13c0-3.9-3.1-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg></span>' +
          '<div><em>诊所地址</em><span><?php echo e(cfg('address')); ?></span></div>' +
        '</div>' +
      '</div>' +
    '</div>';

  var infoWindow = new TMap.InfoWindow({
    map: map,
    position: targetPos,
    content: infoContent,
    offset: { x: 0, y: -32 }
  });
  infoWindow.open();
  map.setCenter(mapCenter());

  markerLayer.on('click', function (event) {
    infoWindow.setPosition(event.geometry.position);
    infoWindow.open();
    map.setCenter(mapCenter());
  });

  // 窗口尺寸变化时重新校正标注位置（手机/平板/桌面地图高度不同）
  var resizeTimer = null;
  window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function () {
      map.setCenter(mapCenter());
    }, 150);
  });
});
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
