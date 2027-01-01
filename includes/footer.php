<?php
$svc_cats = array('医疗服务', '检验检测');
$logo_src = isset($logo_src) ? $logo_src : trim((string)cfg('logo'));
$fs_qr = function ($key, $default) {
    $v = trim((string)cfg($key));
    return $v !== '' ? $v : '/assets/images/' . $default;
};
$footer_socials = array(
    'wechat' => array(
        'label' => '微信', 'name' => trim((string)cfg('wechat')), 'qr' => $fs_qr('wechat_qr', 'wechat-qr.png'),
        'icon'  => 'M8.691 2.188C3.891 2.188 0 5.476 0 9.53c0 2.212 1.17 4.203 3.002 5.55a.59.59 0 0 1 .213.665l-.39 1.48c-.019.07-.048.141-.048.213 0 .163.13.295.29.295a.326.326 0 0 0 .167-.054l1.903-1.114a.864.864 0 0 1 .717-.098 10.16 10.16 0 0 0 2.837.403c.276 0 .543-.027.811-.05-.857-2.578.157-4.972 1.932-6.446 1.703-1.415 3.882-1.98 5.853-1.838-.576-3.583-4.196-6.348-8.596-6.348zM5.785 5.991c.642 0 1.162.529 1.162 1.18a1.17 1.17 0 0 1-1.162 1.178A1.17 1.17 0 0 1 4.623 7.17c0-.651.52-1.18 1.162-1.18zm5.813 0c.642 0 1.162.529 1.162 1.18a1.17 1.17 0 0 1-1.162 1.178 1.17 1.17 0 0 1-1.162-1.178c0-.651.52-1.18 1.162-1.18zm5.34 2.867c-1.797-.052-3.746.512-5.28 1.786-1.72 1.428-2.687 3.72-1.78 6.22.942 2.453 3.666 4.229 6.884 4.229.826 0 1.622-.12 2.361-.336a.722.722 0 0 1 .598.082l1.584.926a.272.272 0 0 0 .14.047c.134 0 .24-.111.24-.247 0-.06-.023-.12-.038-.177l-.327-1.233a.582.582 0 0 1-.023-.156.49.49 0 0 1 .201-.398C23.024 18.48 24 16.82 24 14.98c0-3.21-2.931-5.837-6.656-6.088V8.89c-.135-.01-.27-.027-.407-.03zm-2.53 3.274c.535 0 .969.44.969.982a.976.976 0 0 1-.969.983.976.976 0 0 1-.969-.983c0-.542.434-.982.97-.982zm4.844 0c.535 0 .969.44.969.982a.976.976 0 0 1-.969.983.976.976 0 0 1-.969-.983c0-.542.434-.982.969-.982z'
    ),
    'douyin' => array(
        'label' => '抖音', 'name' => trim((string)cfg('douyin')), 'qr' => $fs_qr('douyin_qr', 'douyin-qr.png'),
        'icon'  => 'M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z'
    ),
    'xiaohongshu' => array(
        'label' => '小红书', 'name' => trim((string)cfg('xiaohongshu')), 'qr' => $fs_qr('xiaohongshu_qr', 'xiaohongshu-qr.png'),
        'icon'  => 'M22.405 9.879c.002.016.01.02.07.019h.725a.797.797 0 0 0 .78-.972.794.794 0 0 0-.884-.618.795.795 0 0 0-.692.794c0 .101-.002.666.001.777zm-11.509 4.808c-.203.001-1.353.004-1.685.003a2.528 2.528 0 0 1-.766-.126.025.025 0 0 0-.03.014L7.7 16.127a.025.025 0 0 0 .01.032c.111.06.336.124.495.124.66.01 1.32.002 1.981 0 .01 0 .02-.006.023-.015l.712-1.545a.025.025 0 0 0-.024-.036zM.477 9.91c-.071 0-.076.002-.076.01a.834.834 0 0 0-.01.08c-.027.397-.038.495-.234 3.06-.012.24-.034.389-.135.607-.026.057-.033.042.003.112.046.092.681 1.523.787 1.74.008.015.011.02.017.02.008 0 .033-.026.047-.044.147-.187.268-.391.371-.606.306-.635.44-1.325.486-1.706.014-.11.021-.22.03-.33l.204-2.616.022-.293c.003-.029 0-.033-.03-.034zm7.203 3.757a1.427 1.427 0 0 1-.135-.607c-.004-.084-.031-.39-.235-3.06a.443.443 0 0 0-.01-.082c-.004-.011-.052-.008-.076-.008h-1.48c-.03.001-.034.005-.03.034l.021.293c.076.982.153 1.964.233 2.946.05.4.186 1.085.487 1.706.103.215.223.419.37.606.015.018.037.051.048.049.02-.003.742-1.642.804-1.765.036-.07.03-.055.003-.112zm3.861-.913h-.872a.126.126 0 0 1-.116-.178l1.178-2.625a.025.025 0 0 0-.023-.035l-1.318-.003a.148.148 0 0 1-.135-.21l.876-1.954a.025.025 0 0 0-.023-.035h-1.56c-.01 0-.02.006-.024.015l-.926 2.068c-.085.169-.314.634-.399.938a.534.534 0 0 0-.02.191.46.46 0 0 0 .23.378.981.981 0 0 0 .46.119h.59c.041 0-.688 1.482-.834 1.972a.53.53 0 0 0-.023.172.465.465 0 0 0 .23.398c.15.092.342.12.475.12l1.66-.001c.01 0 .02-.006.023-.015l.575-1.28a.025.025 0 0 0-.024-.035zm-6.93-4.937H3.1a.032.032 0 0 0-.034.033c0 1.048-.01 2.795-.01 6.829 0 .288-.269.262-.28.262h-.74c-.04.001-.044.004-.04.047.001.037.465 1.064.555 1.263.01.02.03.033.051.033.157.003.767.009.938-.014.153-.02.3-.06.438-.132.3-.156.49-.419.595-.765.052-.172.075-.353.075-.533.002-2.33 0-4.66-.007-6.991a.032.032 0 0 0-.032-.032zm11.784 6.896c0-.014-.01-.021-.024-.022h-1.465c-.048-.001-.049-.002-.05-.049v-4.66c0-.072-.005-.07.07-.07h.863c.08 0 .075.004.075-.074V8.393c0-.082.006-.076-.08-.076h-3.5c-.064 0-.075-.006-.075.073v1.445c0 .083-.006.077.08.077h.854c.075 0 .07-.004.07.07v4.624c0 .095.008.084-.085.084-.37 0-1.11-.002-1.304 0-.048.001-.06.03-.06.03l-.697 1.519s-.014.025-.008.036c.006.011.013.008.058.008 1.748.003 3.495.002 5.243.002.03-.001.034-.006.035-.033v-1.539zm4.177-3.43c0 .013-.007.023-.02.024-.346.006-.692.004-1.037.004-.014-.002-.022-.01-.022-.024-.005-.434-.007-.869-.01-1.303 0-.072-.006-.071.07-.07l.733-.003c.041 0 .081.002.12.015.093.025.16.107.165.204.006.431.002 1.153.001 1.153zm2.67.244a1.953 1.953 0 0 0-.883-.222h-.18c-.04-.001-.04-.003-.042-.04V10.21c0-.132-.007-.263-.025-.394a1.823 1.823 0 0 0-.153-.53 1.533 1.533 0 0 0-.677-.71 2.167 2.167 0 0 0-1-.258c-.153-.003-.567 0-.72 0-.07 0-.068.004-.068-.065V7.76c0-.031-.01-.041-.046-.039H17.93s-.016 0-.023.007c-.006.006-.008.012-.008.023v.546c-.008.036-.057.015-.082.022h-.95c-.022.002-.028.008-.03.032v1.481c0 .09-.004.082.082.082h.913c.082 0 .072.128.072.128V11.19s.003.117-.06.117h-1.482c-.068 0-.06.082-.06.082v1.445s-.01.068.064.068h1.457c.082 0 .076-.006.076.079v3.225c0 .088-.007.081.082.081h1.43c.09 0 .082.007.082-.08v-3.27c0-.029.006-.035.033-.035l2.323-.003c.098 0 .191.02.28.061a.46.46 0 0 1 .274.407c.008.395.003.79.003 1.185 0 .259-.107.367-.33.367h-1.218c-.023.002-.029.008-.028.033.184.437.374.871.57 1.303a.045.045 0 0 0 .04.026c.17.005.34.002.51.003.15-.002.517.004.666-.01a2.03 2.03 0 0 0 .408-.075c.59-.18.975-.698.976-1.313v-1.981c0-.128-.01-.254-.034-.38 0 .078-.029-.641-.724-.998z'
    ),
    'weibo' => array(
        'label' => '微博', 'name' => trim((string)cfg('weibo')), 'qr' => $fs_qr('weibo_qr', 'weibo-qr.png'),
        'icon'  => 'M10.098 20.323c-3.977.391-7.414-1.406-7.672-4.02-.259-2.609 2.759-5.047 6.74-5.441 3.979-.394 7.413 1.404 7.671 4.018.259 2.6-2.759 5.049-6.737 5.439l-.002.004zM9.05 17.219c-.384.616-1.208.884-1.829.602-.612-.279-.793-.991-.406-1.593.379-.595 1.176-.861 1.793-.601.622.263.82.972.442 1.592zm1.27-1.627c-.141.237-.449.353-.689.253-.236-.09-.313-.361-.177-.586.138-.227.436-.346.672-.24.239.09.315.36.18.601l.014-.028zm.176-2.719c-1.893-.493-4.033.45-4.857 2.118-.836 1.704-.026 3.591 1.886 4.21 1.983.64 4.318-.341 5.132-2.179.8-1.793-.201-3.642-2.161-4.149zm7.563-1.224c-.346-.105-.57-.18-.405-.615.375-.977.42-1.804 0-2.404-.781-1.112-2.915-1.053-5.364-.03 0 0-.766.331-.571-.271.376-1.217.315-2.224-.27-2.809-1.338-1.337-4.869.045-7.888 3.08C1.309 10.87 0 13.273 0 15.348c0 3.981 5.099 6.395 10.086 6.395 6.536 0 10.888-3.801 10.888-6.82 0-1.822-1.547-2.854-2.915-3.284v.01zm1.908-5.092c-.766-.856-1.908-1.187-2.96-.962-.436.09-.706.511-.616.932.09.42.511.691.932.602.511-.105 1.067.044 1.442.465.376.421.466.977.316 1.473-.136.406.089.856.51.992.405.119.857-.105.992-.512.33-1.021.12-2.178-.646-3.035l.03.045zm2.418-2.195c-1.576-1.757-3.905-2.419-6.054-1.968-.496.104-.812.587-.706 1.081.104.496.586.813 1.082.707 1.532-.331 3.185.15 4.296 1.383 1.112 1.246 1.429 2.943.947 4.416-.165.48.106 1.007.586 1.157.479.165.991-.104 1.157-.586.675-2.088.241-4.478-1.338-6.235l.03.045z'
    ),
);
?>
<!-- 页脚 -->
<footer class="site-footer">
  <div class="container footer-main">
    <div class="footer-col footer-brand">
      <div class="footer-logo">
        <span class="footer-logo-mark">
          <?php if ($logo_src !== ''): ?>
          <img src="<?php echo e($logo_src); ?>" alt="<?php echo e(cfg('site_name')); ?>">
          <?php else: ?>
          <svg viewBox="0 0 48 48" width="38" height="38">
            <rect x="2" y="2" width="44" height="44" rx="12" fill="#fff"/>
            <path d="M24 36c-6.2-4.1-10.5-7.7-10.5-13.1 0-3.4 2.4-5.8 5.6-5.8 2.1 0 3.8 1.1 4.9 2.7 1.1-1.6 2.8-2.7 4.9-2.7 3.2 0 5.6 2.4 5.6 5.8C34.5 28.3 30.2 31.9 24 36z" fill="#1F8CEB"/>
            <path d="M24 19v10M19 24H10" stroke="#fff" stroke-width="2.6" stroke-linecap="round"/>
          </svg>
          <?php endif; ?>
        </span>
        <span><strong><?php echo e(cfg('site_name')); ?></strong><small><?php echo e(cfg('site_en')); ?></small></span>
      </div>
      <?php
      $hot_phone_raw  = preg_replace('/[^\d+]/', '', (string)cfg('phone'));
      $hot_phone_show = preg_replace('/[^\d]/', '', (string)cfg('phone'));
      $hot_hours      = trim((string)cfg('service_hours'));
      if ($hot_phone_show !== ''):
      ?>
      <div class="footer-hotline">
        <span class="fh-label">全国服务热线</span>
        <a class="fh-phone" href="tel:<?php echo e($hot_phone_raw); ?>"><?php echo e(cfg('phone')); ?></a>
        <?php if ($hot_hours !== ''): ?>
        <span class="fh-label">服务热线工作时间</span>
        <span class="fh-hours"><?php echo e($hot_hours); ?></span>
        <?php endif; ?>
      </div>
      <?php endif; ?>
      <div class="footer-social">
        <?php foreach ($footer_socials as $sk => $so):
          $s_name = trim((string)$so['name']);
          $s_qr   = trim((string)$so['qr']);
          if ($s_name === '' && $s_qr === '') continue;
          $s_pop = $so['label'] . ($s_name !== '' ? '：' . $s_name : '');
        ?>
        <a href="javascript:;" class="footer-social-item footer-<?php echo e($sk); ?>" title="<?php echo e($s_pop); ?>" aria-label="<?php echo e($s_pop); ?>"><svg class="ico" viewBox="0 0 24 24"><path d="<?php echo e($so['icon']); ?>"/></svg><span class="social-pop<?php echo $s_qr !== '' ? ' has-qr' : ''; ?>"><?php if ($s_qr !== ''): ?><img src="<?php echo e($s_qr); ?>" alt="<?php echo e($so['label']); ?>二维码"><?php endif; ?><em><?php echo e($s_pop); ?></em></span></a>
        <?php endforeach; ?>
        <a href="tel:<?php echo e(cfg('phone')); ?>" title="电话咨询" aria-label="电话咨询"><svg class="ico" viewBox="0 0 24 24"><path d="M6.6 10.8a15 15 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25c1.1.37 2.3.57 3.5.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.6 21 3 13.4 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.2.2 2.4.57 3.5a1 1 0 0 1-.25 1z"/></svg></a>
      </div>
    </div>
    <div class="footer-col">
      <h4>快速导航</h4>
      <ul>
        <li><a href="/about.html">关于我们</a></li>
        <li><a href="/services.html">服务项目</a></li>
        <li><a href="/doctors.html">医生风采</a></li>
        <li><a href="/news.html">信息资讯</a></li>
        <li><a href="/reviews.html">客户评价</a></li> 
		<li><a href="/jobs.html">人才招聘</a></li>
      </ul>
    </div>
    <div class="footer-col">
      <h4>重点服务</h4>
      <ul>
        <?php foreach ($svc_cats as $cat): ?>
        <li><a href="/services.html?category=<?php echo urlencode($cat); ?>"><?php echo e($cat); ?></a></li>
        <?php endforeach; ?>
		<li><a href="/cremation.html">宠物殡葬</a></li>
        <li><a href="javascript:;" data-open-book>预约挂号</a></li>
        <li><a href="/contact.html#message">留言咨询</a></li>
        <li><a href="/time.html">疫苗计算</a></li>
		 
      </ul>
    </div>
    <div class="footer-col footer-contact">
      <h4>联系我们</h4>
      <p><svg class="ico" viewBox="0 0 24 24"><path d="M6.6 10.8a15 15 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25c1.1.37 2.3.57 3.5.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.6 21 3 13.4 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.2.2 2.4.57 3.5a1 1 0 0 1-.25 1z"/></svg> <?php echo e(cfg('phone')); ?></p>
      <p><svg class="ico" viewBox="0 0 24 24"><path d="M12 2C8.1 2 5 5.1 5 9c0 5.2 7 13 7 13s7-7.8 7-13c0-3.9-3.1-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg> <?php echo e(cfg('address')); ?></p>
      <p><svg class="ico" viewBox="0 0 24 24"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm.75 4.5h-1.5v6l5 3 .75-1.23-4.25-2.52V6.5z"/></svg> <?php echo e(cfg('business_hours')); ?></p>
      <p><svg class="ico" viewBox="0 0 24 24"><path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2zm0 2v.5l8 5.5 8-5.5V6H4z"/></svg> <?php echo e(cfg('email')); ?></p>
    </div>
  </div>
  <?php
  /* 全站社交分享条：详情页已有正文工具栏，此处不重复输出 */
  if (empty($page_og_type) || $page_og_type !== 'article'):
    $fs_title = isset($page_og_title) ? $page_og_title : ((isset($nav_active) && $nav_active === 'index') ? cfg('site_name') : (isset($page_title) ? $page_title . ' - ' . cfg('site_name') : cfg('site_name')));
    $fs_desc  = isset($page_desc) ? $page_desc : cfg('slogan');
    $fs_img   = isset($page_share_image) && trim((string)$page_share_image) !== '' ? $page_share_image : (isset($page_image) ? $page_image : default_share_image());
  ?>
  <div class="footer-share-row">
    <div class="container footer-share" data-share-group
         data-share-url="<?php echo e(current_page_url()); ?>"
         data-share-title="<?php echo e($fs_title); ?>"
         data-share-summary="<?php echo e($fs_desc); ?>"
         data-share-pic="<?php echo e(abs_url($fs_img)); ?>">
      <span class="fs-label">分享本页：</span>
      <button type="button" class="fs-btn" data-share="wechat" title="分享到微信">微信</button>
      <button type="button" class="fs-btn" data-share="weibo" title="分享到新浪微博">微博</button>
      <button type="button" class="fs-btn" data-share="qzone" title="分享到QQ空间">QQ空间</button>
      <button type="button" class="fs-btn" data-share="copy" title="复制标题与链接">复制链接</button>
    </div>
  </div>
  <?php endif; ?>
  <div class="footer-bottom">
    <div class="container">
      <?php
      $cur_host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : (isset($_SERVER['SERVER_NAME']) ? $_SERVER['SERVER_NAME'] : '');
      $cur_host = preg_replace('/:\d+$/', '', (string)$cur_host);
      $cur_host = preg_replace('/^www\./i', '', $cur_host);
      $cur_domain = $cur_host !== '' ? 'WWW.' . strtoupper($cur_host) : 'WWW.ACKPET.COM';
      ?>
      <span>Copyright © 2022 - <?php echo date('Y'); ?> <?php echo e($cur_domain); ?> <?php echo e(cfg('site_name')); ?> 版权所有  
	  <a href="/sitemap.xml" target="_blank" rel="noopener">网站地图</a>
	  <a>|</a>
	  <a href="javascript:;" data-set-home>设为首页</a>
	  <span aria-hidden="true">|</span>
	  <a href="javascript:;" data-add-favorite>添加收藏</a></span>
      <span class="footer-beian">
        <?php $icp_rec = trim((string)cfg('icp')); if ($icp_rec !== ''): ?>
        <a href="https://beian.miit.gov.cn/" target="_blank" rel="noopener">ICP备案号：<?php echo e($icp_rec); ?></a>
        <?php endif; ?>
        <?php
        $police_rec  = trim((string)cfg('police_record'));
        $police_code = trim((string)cfg('police_code'));
        $police_code = preg_match('/\d{6,}/', $police_code, $cm) ? $cm[0] : '';
        if ($police_rec === '' && $police_code !== '') $police_rec = '贵公网安备' . $police_code . '号';
        if ($police_code === '' && $police_rec !== '' && preg_match('/\d{6,}/', $police_rec, $pm)) $police_code = $pm[0];
        if ($police_rec !== ''):
        ?>
        <?php if ($police_code !== ''): ?>
        <a href="https://beian.mps.gov.cn/#/query/webSearch?code=<?php echo e($police_code); ?>" target="_blank" rel="noopener"><?php echo e($police_rec); ?></a>
        <?php else: ?>
        <span><?php echo e($police_rec); ?></span>
        <?php endif; ?>
        <?php endif; ?>
      </span>
    </div>
  </div>
</footer>

<!-- 在线预约弹窗 -->
<div class="modal" id="bookModal" aria-hidden="true">
  <div class="modal-mask" data-close-book></div>
  <div class="modal-box">
    <button class="modal-close" data-close-book aria-label="关闭">×</button>
    <h3>在线预约挂号</h3>
    <p class="modal-sub">填写信息后我们将尽快与您确认，急症请直接拨打 <?php echo e(cfg('emergency_phone')); ?></p>
    <form id="bookForm" class="form-grid">
      <div class="form-row">
        <label>您的称呼 <em>*</em></label>
        <input type="text" name="name" required placeholder="如：林女士">
      </div>
      <div class="form-row">
        <label>联系电话 <em>*</em></label>
        <input type="tel" name="phone" required placeholder="手机号码">
      </div>
      <div class="form-row">
        <label>爱宠昵称</label>
        <input type="text" name="pet_name" placeholder="如：奶糖">
      </div>
      <div class="form-row">
        <label>宠物类型</label>
        <select name="pet_type">
          <option value="猫">猫</option>
          <option value="狗">狗</option>
          <option value="异宠">异宠</option>
        </select>
      </div>
      <div class="form-row">
        <label>预约服务</label>
        <select name="service_name">
          <option value="">请选择服务项目</option>
          <?php foreach (fetch_all('SELECT title FROM services WHERE status=1 ORDER BY sort ASC, id ASC') as $s): ?>
          <option value="<?php echo e($s['title']); ?>"><?php echo e($s['title']); ?></option>
          <?php endforeach; ?>
          <option value="宠物殡葬服务">宠物殡葬服务</option>
          <option value="其他/不确定">其他 / 不确定</option>
        </select>
      </div>
      <div class="form-row">
        <label>预约日期</label>
        <input type="date" name="appointment_date" value="<?php echo date('Y-m-d'); ?>" min="<?php echo date('Y-m-d'); ?>">
      </div>
      <div class="form-row full">
        <label>症状描述 / 备注</label>
        <textarea name="message" rows="3" placeholder="简要描述爱宠情况，便于医生提前准备"></textarea>
      </div>
      <div class="form-row full">
        <button type="submit" class="btn btn-primary btn-block">提交预约</button>
      </div>
    </form>
    <div class="form-msg" id="bookMsg"></div>
  </div>
</div>

<!-- 设为首页 / 添加收藏提示弹窗 -->
<div class="modal" id="siteToolModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="siteToolTitle">
  <div class="modal-mask" data-close-site-tool></div>
  <div class="modal-box site-tool-box">
    <button type="button" class="modal-close" data-close-site-tool aria-label="关闭">×</button>
    <h3 id="siteToolTitle"></h3>
    <div class="site-tool-content" id="siteToolContent"></div>
    <div class="site-tool-url">
      <input type="text" id="siteToolUrl" readonly aria-label="网站网址">
      <button type="button" class="btn btn-primary" id="siteToolCopy">复制网址</button>
    </div>
    <p class="site-tool-tip" id="siteToolTip"></p>
  </div>
</div>

<!-- 微信扫码分享弹窗 -->
<div class="modal" id="wechatShareModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="wechatShareTitle">
  <div class="modal-mask" data-close-wechat-share></div>
  <div class="modal-box wechat-share-box">
    <button type="button" class="modal-close" data-close-wechat-share aria-label="关闭">×</button>
    <h3 id="wechatShareTitle">分享到微信</h3>
    <div class="ws-qr" id="wechatShareQr"></div>
    <p class="ws-tip">打开微信「扫一扫」，将页面分享给朋友或朋友圈</p>
    <div class="ws-url-row">
      <input type="text" id="wechatShareUrl" readonly aria-label="分享链接">
      <button type="button" class="btn btn-primary" id="wechatShareCopy">复制链接</button>
    </div>
    <p class="ws-msg" id="wechatShareMsg">也可以直接复制链接，粘贴到微信聊天窗口分享</p>
  </div>
</div>
<div class="share-toast" id="shareToast" role="status" aria-live="polite"></div>

<?php include __DIR__ . '/floating_widget.php'; ?>
<script src="/assets/vendor/qrcode/qrcode.min.js"></script>
<script src="/assets/js/main.js"></script>
</body>
</html>
