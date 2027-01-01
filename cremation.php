<?php
require_once __DIR__ . '/includes/functions.php';
$nav_active = 'cremation';
$page_title = '宠物殡葬';
$page_en    = 'PET CREMATION & MEMORIAL';
$seo        = page_seo('cremation');
$page_desc  = $seo['description'];
$page_keywords = $seo['keywords'];
$banner_image = trim((string)cfg('cremation_banner_image', '/assets/images/page-cremation.jpg'));
if ($banner_image === '') $banner_image = '/assets/images/page-cremation.jpg';
$banner_btn   = array('text' => '预约殡葬服务', 'attr' => 'data-open-cremation data-cremation-service="宠物殡葬服务"');

/* 殡葬服务图标（线性 SVG） */
function cremation_icon_svg($key) {
    $icons = array(
        'shield'  => '<path d="M12 3l7 3v5c0 4.4-2.9 8.3-7 9.8C7.9 19.3 5 15.4 5 11V6l7-3z"/><path d="M9 12l2 2 4-4"/>',
        'clock'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'heart'   => '<path d="M12 20s-7-4.4-9-9c-1.3-3 1-6.5 4.5-6.5 2 0 3.5 1 4.5 2.5 1-1.5 2.5-2.5 4.5-2.5 3.5 0 5.8 3.5 4.5 6.5-2 4.6-9 9-9 9z"/><path d="M7.8 12h2l1-2 1.4 4 1-2h3"/>',
        'eye'     => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'truck'   => '<path d="M2 7h11v9H2z"/><path d="M13 10h4l3 3v3h-7z"/><circle cx="6" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/>',
        'snow'    => '<path d="M12 2v20M3.5 7l17 10M20.5 7l-17 10"/><path d="M9 4l3 2 3-2M9 20l3-2 3 2"/>',
        'sparkle' => '<path d="M11 3l1.7 4.5L17 9.2l-4.3 1.7L11 15.4 9.3 10.9 5 9.2l4.3-1.7L11 3z"/><path d="M18 14l.9 2.3 2.3.9-2.3.9-.9 2.3-.9-2.3-2.3-.9 2.3-.9.9-2.3z"/>',
        'flame'   => '<path d="M12 3c2.5 3.2 5 5.7 5 9.4A5 5 0 0 1 7 12.4c0-1.8.8-3.2 2-4.6.4 1.4 1.2 2.2 2.2 2.8C11.4 8 11.5 5.5 12 3z"/><path d="M12 21a2.6 2.6 0 0 0 2.6-2.6c0-1.4-1-2.5-2.6-4.2-1.6 1.7-2.6 2.8-2.6 4.2A2.6 2.6 0 0 0 12 21z"/>',
        'urn'     => '<path d="M8 4h8M9 4v2.5c-2 1.3-3.5 3.6-3.5 6.5 0 3.8 2.9 6.5 6.5 6.5s6.5-2.7 6.5-6.5c0-2.9-1.5-5.2-3.5-6.5V4"/><path d="M9.5 13.5c1.7 1 3.3 1 5 0"/>',
    );
    $inner = isset($icons[$key]) ? $icons[$key] : $icons['heart'];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $inner . '</svg>';
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page_banner.php';

$intro_title  = trim((string)cfg('cremation_intro_title', '做一个有温度的灵魂摆渡'));
$intro_text   = trim((string)cfg('cremation_intro_text', '做一个有温度的灵魂摆渡，为失宠主人和萌宝提供宠物殡葬、骨灰寄存、宠物纪念首饰、骨灰钻石定制等全套宠物善后服务。所有萌宝都是至亲家人，以体面送走爱宠为己任，圆满牠的一程，决不辜负您的期许，帮助失宠主人减轻失宠的痛楚。'));
$features     = fetch_all('SELECT * FROM cremation_features WHERE status=1 ORDER BY sort ASC, id ASC');
$services     = fetch_all('SELECT * FROM cremation_services WHERE status=1 ORDER BY sort ASC, id ASC');
$packages     = fetch_all('SELECT * FROM cremation_packages WHERE status=1 ORDER BY sort ASC, id ASC');
$reviews      = fetch_all("SELECT * FROM reviews WHERE status=1 AND category='cremation' ORDER BY sort ASC, id ASC LIMIT 3");
$perks = array(
    '价格透明，一次性收费',
    '免费咨询及上门接取',
    '宠物美容、告别服务',
    '宠物火化及后续服务',
    '骨灰寄存、纪念品定制',
    '宠物安乐及善后关怀',
);
$steps = array(
    array('01', '电话 / 在线预约', '24 小时专线随时接听，了解爱宠情况并预约接取时间。'),
    array('02', '专车上门接取', '一对一专车准时抵达，轻抬轻放，妥善护送至服务中心。'),
    array('03', '清洁与告别', '为爱宠擦拭梳理、整理遗容，安排独立空间好好告别。'),
    array('04', '遗体火化', '一宠一炉，单独火化可全程陪同观看，安心送别。'),
    array('05', '骨灰收装与纪念', '按家属意愿收装骨灰，可寄存、带回家或定制纪念品。'),
);
$cta_title  = trim((string)cfg('cremation_cta_title', '我们的出现并非偶然'));
$cta_text   = trim((string)cfg('cremation_cta_text', '因为见证过太多鲜活的小生命存在的意义，所以倍感珍惜它们与人类并存的当下。宠爱康宠物殡葬愿做有温度的灵魂摆渡人，用专业与敬意，陪您走完这段最难的路。'));
$cta_image  = trim((string)cfg('cremation_cta_image', '/assets/images/about-bg.jpg'));
if ($cta_image === '') $cta_image = '/assets/images/about-bg.jpg';
?>

<!-- 我们是谁 / 为什么选择我们 -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="section-en">WHO WE ARE</span>
      <h2>为什么选择我们 <em>- <?php echo e($intro_title); ?></em></h2>
      <p><?php echo e($intro_text); ?></p>
    </div>
    <?php if ($features): ?>
    <div class="cremation-features">
      <?php foreach ($features as $i => $f): ?>
      <div class="cremation-feature-card">
        <span class="cremation-feature-num"><?php echo str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT); ?></span>
        <span class="cremation-feature-ico"><?php echo cremation_icon_svg($f['icon']); ?></span>
        <h3><?php echo e($f['title']); ?></h3>
        <p><?php echo e($f['description']); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- 我们为你提供 -->
<?php if ($services): ?>
<section class="section section-light">
  <div class="container">
    <div class="section-head">
      <span class="section-en">OUR SERVICES</span>
      <h2>我们为你提供 <em>- 让告别体面而温柔</em></h2>
      <p>价格透明，一次性收费。用心服务，用行动证明，让主人和爱宠好好告别，彼此留下美好回忆。</p>
    </div>
    <div class="cremation-services">
      <?php foreach ($services as $s): ?>
      <article class="cremation-service-card" id="cremation-service-<?php echo (int)$s['id']; ?>">
        <div class="cremation-service-head">
          <span class="cremation-service-ico"><?php echo cremation_icon_svg($s['icon']); ?></span>
          <div class="cremation-service-title">
            <h3><?php echo e($s['title']); ?></h3>
            <p><?php echo e($s['description']); ?></p>
          </div>
        </div>
        <?php if (trim((string)$s['content']) !== ''): ?>
        <div class="cremation-service-more" id="cremation-more-<?php echo (int)$s['id']; ?>">
          <p><?php echo nl2br(e($s['content'])); ?></p>
        </div>
        <button type="button" class="cremation-more-btn" data-cremation-toggle aria-expanded="false" aria-controls="cremation-more-<?php echo (int)$s['id']; ?>">
          <span class="cremation-toggle-text">了解详情</span><i>+</i>
        </button>
        <?php endif; ?>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 服务套餐 -->
<?php if ($packages): ?>
<section class="section" id="packages">
  <div class="container">
    <div class="section-head">
      <span class="section-en">SERVICE PACKAGES</span>
      <h2>服务套餐 <em>- 明明白白，安心托付</em></h2>
      <p>异宠、猫咪、狗狗均有专属善终套餐，按爱宠体重分档计价，十项服务一价全含。</p>
    </div>
    <ul class="cremation-perks">
      <?php foreach ($perks as $perk): ?>
      <li><?php echo cremation_icon_svg('shield'); ?><span><?php echo e($perk); ?></span></li>
      <?php endforeach; ?>
    </ul>
    <div class="cremation-packages">
      <?php foreach ($packages as $p): $is_hot = (int)$p['featured'] === 1; ?>
      <div class="cremation-package<?php echo $is_hot ? ' featured' : ''; ?>">
        <?php if (trim((string)$p['badge']) !== ''): ?><span class="cremation-package-badge"><?php echo e($p['badge']); ?></span><?php endif; ?>
        <h3><?php echo e($p['title']); ?></h3>
        <p class="cremation-package-sub"><?php echo e($p['subtitle']); ?></p>
        <div class="cremation-package-price"><small>¥</small><strong><?php echo e($p['price']); ?></strong><span>起</span></div>
        <ul class="cremation-package-list">
          <?php foreach (preg_split('/\r\n|\r|\n/', (string)$p['features']) as $line): if (trim($line) === '') continue; ?>
          <li><?php echo cremation_icon_svg('shield'); ?><span><?php echo e(trim($line)); ?></span></li>
          <?php endforeach; ?>
        </ul>
        <button type="button" class="btn <?php echo $is_hot ? 'btn-primary' : 'btn-outline'; ?> btn-block" data-open-cremation data-cremation-service="<?php echo e($p['title']); ?>">预约此套餐</button>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="cremation-extras">
      <div class="cremation-ritual-box">
        <div class="cremation-ritual-head">
          <span class="cr-tag">可选加购</span>
          <h3>佛家超度仪式 <em>额外收取 ¥300 元服务费</em></h3>
        </div>
        <ul class="cremation-ritual-list">
          <li><span>01</span>佛家净化往生被</li>
          <li><span>02</span>宠物宝贝毛发纪念罐</li>
          <li><span>03</span>宠物宝贝纪念爪印</li>
          <li><span>04</span>宠物宝贝纪念相框</li>
          <li><span>05</span>佛家诵经超度</li>
        </ul>
        <p class="cremation-ritual-note">如有特殊告别仪式需求，可提供专属定制化服务。</p>
      </div>
      <div class="cremation-price-notes">
        <h3>服务说明</h3>
        <ul>
          <li>贵阳市观山湖、白云、南明、云岩、小河、乌当、花溪等指定区域内免费上门接送；其余地区按地方远近酌情收取费用（有高速的收取过路费）。</li>
          <li>按爱宠体重分档计价：≤10 斤 588 元、11-20 斤 688 元、21-30 斤 788 元、31-40 斤 888 元、41-50 斤 988 元；<strong class="note-red">每增加 10 斤加收 100 元</strong>。</li>
          <li>白天晚上一个价，线上线下一价；先善终，后收费，不满意，不收费。</li>
          <li>以上为参考价格，具体以殡葬专员根据爱宠体重与接取地点现场确认为准。</li>
        </ul>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 服务流程 -->
<section class="section section-light">
  <div class="container">
    <div class="section-head">
      <span class="section-en">SERVICE PROCESS</span>
      <h2>服务流程 <em>- 每一步都认真对待</em></h2>
      <p>从一通电话开始，我们陪您走完每一个环节，让告别从容、不留遗憾。</p>
    </div>
    <div class="process-grid cremation-process">
      <?php foreach ($steps as $st): ?>
      <div class="process-item">
        <span><?php echo e($st[0]); ?></span>
        <h3><?php echo e($st[1]); ?></h3>
        <p><?php echo e($st[2]); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 数据展示 -->
<section class="cremation-stats-wrap">
  <div class="container">
    <div class="cremation-stats-panel">
      <div class="stat-row">
        <div><strong><?php echo e(cfg('cremation_stat_families', '6800')); ?>+</strong><span>服务家庭</span></div>
        <div><strong><?php echo e(cfg('cremation_stat_staff', '36')); ?></strong><span>专业礼仪师</span></div>
        <div><strong><?php echo e(cfg('cremation_stat_hours', '24')); ?>h</strong><span>专线全天响应</span></div>
        <div><strong><?php echo e(cfg('cremation_stat_rate', '99.6')); ?>%</strong><span>客户满意度</span></div>
      </div>
    </div>
  </div>
</section>

<!-- 客户反馈 -->
<section class="section cremation-reviews">
  <div class="container">
    <div class="section-head">
      <span class="section-en">FAMILY WORDS</span>
      <h2>客户反馈 <em>- 听听他们怎么评价</em></h2>
      <p>谢谢每一位愿意把最后一段路托付给我们的家人。</p>
    </div>
    <?php if ($reviews): ?>
    <div class="review-grid review-grid-3">
      <?php foreach ($reviews as $r): ?>
      <div class="review-card">
        <div class="review-stars"><?php for ($i = 0; $i < (int)$r['rating']; $i++) echo '★'; ?></div>
        <p class="review-text">“<?php echo e($r['content']); ?>”</p>
        <div class="review-author">
          <span class="review-avatar"><?php echo e(mb_substr($r['customer_name'], 0, 1, 'UTF-8')); ?></span>
          <div><strong><?php echo e($r['customer_name']); ?></strong><small><?php echo e($r['pet_name']); ?> · <?php echo e($r['tag']); ?></small></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <div class="section-more">
      <button type="button" class="btn btn-primary" data-open-cremation-review>分享您的感受</button>
    </div>
  </div>
</section>

<!-- 客户反馈提交弹窗 -->
<div class="modal" id="cremationReviewModal" aria-hidden="true">
  <div class="modal-mask" data-close-cremation-review></div>
  <div class="modal-box modal-wide">
    <button class="modal-close" data-close-cremation-review aria-label="关闭">×</button>
    <h3>分享您的感受</h3>
    <p class="modal-sub">您的每一句反馈，都是我们持续精进的动力。提交后经审核将展示在客户反馈中。</p>
    <form id="cremationReviewForm" class="form-grid">
      <input type="hidden" name="category" value="cremation">
      <div class="form-row">
        <label>您的称呼 <em>*</em></label>
        <input type="text" name="customer_name" required maxlength="30" placeholder="如：张女士">
      </div>
      <div class="form-row">
        <label>爱宠昵称</label>
        <input type="text" name="pet_name" maxlength="30" placeholder="如：金毛·大福">
      </div>
      <div class="form-row">
        <label>评分</label>
        <select name="rating">
          <option value="5">★★★★★ 非常满意</option>
          <option value="4">★★★★ 满意</option>
          <option value="3">★★★ 一般</option>
          <option value="2">★★ 待改进</option>
          <option value="1">★ 不满意</option>
        </select>
      </div>
      <div class="form-row">
        <label>印象标签</label>
        <select name="tag">
          <option value="体面告别">体面告别</option>
          <option value="温暖陪伴">温暖陪伴</option>
          <option value="细节用心">细节用心</option>
          <option value="流程透明">流程透明</option>
          <option value="接送及时">接送及时</option>
          <option value="环境安静">环境安静</option>
          <option value="价格透明">价格透明</option>
        </select>
      </div>
      <div class="form-row full">
        <label>评价内容 <em>*</em></label>
        <textarea name="content" rows="5" required maxlength="500" placeholder="请分享您在宠物殡葬服务过程中的感受..."></textarea>
      </div>
      <div class="form-row full">
        <button type="submit" class="btn btn-primary btn-block">提交评价</button>
      </div>
    </form>
    <div class="form-msg" id="cremationReviewMsg"></div>
  </div>
</div>

<!-- 结尾寄语 -->
<section class="cremation-closing" style="background-image:url('<?php echo e($cta_image); ?>')">
  <div class="cremation-closing-mask"></div>
  <div class="container cremation-closing-inner">
    <span class="section-en">ALWAYS BY YOUR SIDE</span>
    <h2><?php echo e($cta_title); ?></h2>
    <p><?php echo e($cta_text); ?></p>
    <div class="cremation-closing-btns">
      <button type="button" class="btn btn-white" data-open-cremation data-cremation-service="宠物殡葬服务">预约殡葬服务</button>
      <a href="tel:<?php echo e(cfg('emergency_phone')); ?>" class="btn btn-outline-white">24H 专线：<?php echo e(cfg('emergency_phone')); ?></a>
    </div>
  </div>
</section>

<!-- 宠物殡葬预约弹窗 -->
<div class="modal" id="cremationBookModal" aria-hidden="true">
  <div class="modal-mask" data-close-cremation></div>
  <div class="modal-box modal-wide">
    <button class="modal-close" data-close-cremation aria-label="关闭">×</button>
    <h3>宠物殡葬预约</h3>
    <p class="modal-sub">填写爱宠体重即可自动推算对应套餐与预估价格，提交后殡葬专员将尽快与您联系确认；紧急接取请直接拨打 24 小时专线 <?php echo e(cfg('emergency_phone')); ?></p>
    <form id="cremationBookForm" class="form-grid" method="post" action="/api.php">
      <div class="form-row">
        <label>您的称呼 <em>*</em></label>
        <input type="text" name="name" required maxlength="50" placeholder="如：林女士">
      </div>
      <div class="form-row">
        <label>联系电话 <em>*</em></label>
        <input type="tel" name="phone" required maxlength="30" placeholder="手机号码，方便专员确认">
      </div>
      <div class="form-row">
        <label>爱宠昵称</label>
        <input type="text" name="pet_name" maxlength="50" placeholder="如：奶糖">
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
        <label>爱宠体重（斤） <em>*</em></label>
        <input type="number" name="pet_weight" id="cremationWeight" required min="0.1" max="500" step="0.1" inputmode="decimal" placeholder="如：12.5（填写后自动推算价格）">
      </div>
      <div class="form-row">
        <label>预约服务 / 套餐</label>
        <select name="service_name">
          <option value="宠物殡葬服务">宠物殡葬服务</option>
          <?php foreach ($packages as $p): $pt = trim((string)$p['title']); if ($pt === '' || $pt === '宠物殡葬服务') continue; ?>
          <option value="<?php echo e($pt); ?>"><?php echo e($pt); ?></option>
          <?php endforeach; ?>
          <option value="其他/不确定">其他 / 不确定</option>
        </select>
      </div>
      <div class="form-row">
        <label>接取日期</label>
        <input type="date" name="appointment_date" value="<?php echo date('Y-m-d'); ?>" min="<?php echo date('Y-m-d'); ?>">
      </div>
      <div class="form-row">
        <label>接取时段</label>
        <select name="appointment_time">
          <option value="尽快安排（24小时接取）">尽快安排（24小时接取）</option>
          <option value="上午 09:00-12:00">上午 09:00-12:00</option>
          <option value="下午 14:00-18:00">下午 14:00-18:00</option>
          <option value="晚间 18:00-21:00">晚间 18:00-21:00</option>
          <option value="时间灵活，请客服安排">时间灵活，请客服安排</option>
        </select>
      </div>
      <div class="form-row full">
        <div class="cremation-quote" id="cremationQuote">
          <div class="cq-empty" id="cqEmpty">
            <span class="cq-empty-ico">¥</span>
            <span>填写爱宠体重（斤），自动为您推算对应套餐与参考价格</span>
          </div>
          <div class="cq-body" id="cqBody" hidden>
            <div class="cq-head">
              <div class="cq-plan">
                <span class="cq-plan-label">体重对应套餐</span>
                <strong class="cq-tier" id="cqTier">套餐 01</strong>
                <span class="cq-range" id="cqRange">≤10 斤</span>
              </div>
              <div class="cq-price"><small>¥</small><strong id="cqPrice">588</strong></div>
            </div>
            <p class="cq-note" id="cqNote"></p>
            <label class="cq-ritual">
              <input type="checkbox" name="ritual" value="1" id="cqRitual">
              <span class="cq-ritual-text"><strong>加选佛家超度仪式（+¥300）</strong><small>含佛家净化往生被、宠物宝贝毛发纪念罐、宠物宝贝纪念爪印、宠物宝贝纪念相框、佛家诵经超度</small></span>
            </label>
            <div class="cq-total">
              <span>预估总价</span>
              <strong>¥<span id="cqTotal">588</span></strong>
              <small>最终以专员现场确认为准 · 白天晚上一个价，线上线下一价</small>
            </div>
          </div>
        </div>
      </div>
      <div class="form-row full">
        <label>爱宠情况 / 备注</label>
        <textarea name="message" rows="3" maxlength="500" placeholder="简要说明所在区域、接取地址及特殊告别仪式、骨灰寄存等需求"></textarea>
      </div>
      <div class="form-row full">
        <button type="submit" class="btn btn-primary btn-block">提交预约</button>
      </div>
    </form>
    <div class="form-msg" id="cremationBookMsg" role="status" aria-live="polite"></div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
