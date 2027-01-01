<?php
require_once __DIR__ . '/includes/functions.php';
$nav_active = 'services';
$page_title = '服务项目';
$page_en    = 'MEDICAL SERVICES';
$seo        = page_seo('services');
$page_desc  = $seo['description'];
$page_keywords = $seo['keywords'];
$banner_image = '/assets/images/page-services.jpg';
$banner_btn   = array('text' => '在线预约挂号', 'attr' => 'data-open-book');

$cats = front_categories('services');
$cat = trim($_GET['category'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$per = 9;
$where = 'status=1';
$params = array();
if ($cat !== '') { $where .= ' AND category=?'; $params[] = $cat; }
$total = db_count('services', $where, $params);
$list = fetch_all('SELECT * FROM services WHERE ' . $where . ' ORDER BY sort ASC, id ASC LIMIT ' . (($page-1)*$per) . ',' . $per, $params);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page_banner.php';
?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="section-en">WHAT WE OFFER</span>
      <h2>全方位守护 <em>- 预防、诊疗与养护</em></h2>
      <p>我们提供广泛的健康、保健和兽医服务，以标准化流程与温柔陪伴，照顾每一位毛孩子。</p>
    </div>
    <div class="tab-bar">
      <a href="/services.html" class="tab-item<?php echo $cat === '' ? ' active' : ''; ?>">全部服务</a>
      <?php foreach ($cats as $c): ?>
      <a href="/services.html?category=<?php echo urlencode($c['category']); ?>" class="tab-item<?php echo $cat === $c['category'] ? ' active' : ''; ?>"><?php echo e($c['category']); ?></a>
      <?php endforeach; ?>
    </div>
    <div class="service-grid service-grid-3">
      <?php foreach ($list as $s): ?>
      <a class="service-card" href="<?php echo detail_url('service', $s['id']); ?>">
        <div class="service-img">
          <img src="<?php echo e($s['image'] ?: '/assets/images/service-default.jpg'); ?>" alt="<?php echo e($s['title']); ?>" loading="lazy">
          <span class="service-badge"><?php echo e($s['category']); ?></span>
        </div>
        <div class="service-body">
          <h3><?php echo e($s['title']); ?></h3>
          <p><?php echo e(cut_str($s['summary'], 82)); ?></p>
          <div class="service-foot">
            <span class="service-price"><?php echo e($s['price'] ?: '欢迎咨询'); ?><?php if ($s['duration']) echo ' · ' . e($s['duration']); ?></span>
            <span class="service-link">查看详情 →</span>
          </div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php echo pagination($page, $total, $per, '/services.html' . ($cat !== '' ? '?category=' . urlencode($cat) : '')); ?>
  </div>
</section>

<section class="section section-light">
  <div class="container">
    <div class="section-head">
      <span class="section-en">SERVICE PROCESS</span>
      <h2>就诊流程 <em>- 清晰透明，安心无忧</em></h2>
    </div>
    <div class="process-grid">
      <div class="process-item"><span>01</span><h3>在线预约 / 到院登记</h3><p>提前预约免排队，急症可直接走绿色通道，先救治后办手续。</p></div>
      <div class="process-item"><span>02</span><h3>基础体检与问诊</h3><p>医师详细了解病史，完成体温、心肺听诊等基础检查。</p></div>
      <div class="process-item"><span>03</span><h3>精准检测与诊断</h3><p>必要时进行血液、影像、超声等检查，联合研判病因。</p></div>
      <div class="process-item"><span>04</span><h3>方案沟通与治疗</h3><p>充分告知费用与方案，经宠主确认后规范实施治疗。</p></div>
      <div class="process-item"><span>05</span><h3>康复随访与档案</h3><p>建立专属健康档案，定期回访复查，提供喂养护理建议。</p></div>
    </div>
    <div class="section-more"><a href="javascript:;" class="btn btn-primary" data-open-book>立即预约就诊</a></div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
