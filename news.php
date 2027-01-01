<?php
require_once __DIR__ . '/includes/functions.php';
$nav_active = 'news';
$page_title = '信息资讯';
$page_en    = 'NEWS AND INFORMATION';
$seo        = page_seo('news');
$page_desc  = $seo['description'];
$page_keywords = $seo['keywords'];
$banner_image = '/assets/images/page-news.jpg';
$banner_btn   = array('text' => '在线预约看诊', 'attr' => 'data-open-book');

$cats = front_categories('news');
$cat = trim($_GET['category'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$per = 6;
$where = 'status=1';
$params = array();
if ($cat !== '') { $where .= ' AND category=?'; $params[] = $cat; }
$total = db_count('news', $where, $params);
$pages = max(1, (int)ceil($total / $per));
if ($page > $pages) $page = $pages;
$list = fetch_all('SELECT * FROM news WHERE ' . $where . ' ORDER BY published_at DESC, id DESC LIMIT ' . (($page-1)*$per) . ',' . $per, $params);

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page_banner.php';
?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="section-en">LATEST NEWS</span>
      <h2>资讯动态 <em>- 科普与诊所新闻</em></h2>
      <p>以严谨的医学态度，分享科学养宠知识与诊所最新动态。</p>
    </div>
    <div class="tab-bar">
      <a href="/news.html" class="tab-item<?php echo $cat === '' ? ' active' : ''; ?>">全部资讯</a>
      <?php foreach ($cats as $c): ?>
      <a href="/news.html?category=<?php echo urlencode($c['category']); ?>" class="tab-item<?php echo $cat === $c['category'] ? ' active' : ''; ?>"><?php echo e($c['category']); ?></a>
      <?php endforeach; ?>
    </div>
    <div class="news-list-page">
      <?php foreach ($list as $n): ?>
      <a class="news-row" href="<?php echo detail_url('news', $n['id']); ?>">
        <div class="news-row-img"><img src="<?php echo e($n['cover'] ?: '/assets/images/news-default.jpg'); ?>" alt="<?php echo e($n['title']); ?>" loading="lazy"></div>
        <div class="news-row-body">
          <div class="news-row-meta"><span class="news-cat"><?php echo e($n['category']); ?></span><span class="news-row-date"><?php echo e($n['published_at']); ?></span></div>
          <h3><?php echo e($n['title']); ?></h3>
          <p><?php echo e(cut_str($n['summary'], 120)); ?></p>
          <span class="read-more">阅读全文 →</span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php echo pagination($page, $total, $per, '/news.html' . ($cat !== '' ? '?category=' . urlencode($cat) : '')); ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
