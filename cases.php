<?php
require_once __DIR__ . '/includes/functions.php';
$nav_active = 'cases';
$page_title = '专家案例';
$page_en    = 'CLASSIC CASE';
$seo        = page_seo('cases');
$page_desc  = $seo['description'];
$page_keywords = $seo['keywords'];
$banner_image = '/assets/images/page-cases.jpg';
$banner_btn   = array('text' => '预约专家看诊', 'attr' => 'data-open-book');

$cats = front_categories('cases');
$cat = trim($_GET['category'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$per = 9;
$where = 'status=1';
$params = array();
if ($cat !== '') { $where .= ' AND category=?'; $params[] = $cat; }
$total = db_count('cases', $where, $params);
$list = fetch_all('SELECT * FROM cases WHERE ' . $where . ' ORDER BY sort ASC, id DESC LIMIT ' . (($page-1)*$per) . ',' . $per, $params);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page_banner.php';
?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="section-en">SUCCESS STORIES</span>
      <h2>真实案例 <em>- 用专业见证康复</em></h2>
      <p>每一个案例都是一次全力以赴的守护，我们记录诊疗过程，也分享给更多爱宠家庭。</p>
    </div>
    <div class="tab-bar">
      <a href="/cases.html" class="tab-item<?php echo $cat === '' ? ' active' : ''; ?>">全部案例</a>
      <?php foreach ($cats as $c): ?>
      <a href="/cases.html?category=<?php echo urlencode($c['category']); ?>" class="tab-item<?php echo $cat === $c['category'] ? ' active' : ''; ?>"><?php echo e($c['category']); ?></a>
      <?php endforeach; ?>
    </div>
    <div class="case-grid case-grid-3">
      <?php foreach ($list as $c): ?>
      <a class="case-card" href="<?php echo detail_url('case', $c['id']); ?>">
        <div class="case-img">
          <img src="<?php echo e($c['image'] ?: '/assets/images/case-default.jpg'); ?>" alt="<?php echo e($c['title']); ?>" loading="lazy">
          <span class="case-cat"><?php echo e($c['category']); ?></span>
        </div>
        <div class="case-body">
          <h3><?php echo e($c['title']); ?></h3>
          <p><?php echo e(cut_str($c['summary'], 85)); ?></p>
          <div class="case-meta"><span>患宠：<?php echo e($c['pet_type'] ?: '宠物'); ?></span><span>查看详情 →</span></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php echo pagination($page, $total, $per, '/cases.html' . ($cat !== '' ? '?category=' . urlencode($cat) : '')); ?>
    <div class="section-more"><a href="javascript:;" class="btn btn-primary" data-open-book>爱宠有类似症状？立即咨询</a></div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
