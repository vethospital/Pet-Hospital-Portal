<?php
require_once __DIR__ . '/includes/functions.php';
$type = $_GET['type'] ?? '';
$id   = max(0, (int)($_GET['id'] ?? 0));
$map  = detail_type_map();
if (!isset($map[$type]) || $id <= 0) {
    http_response_code(404);
    include __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container empty-state"><h2>页面不存在</h2><p>您访问的内容可能已下线或链接有误。</p><a href="/" class="btn btn-primary">返回首页</a></div></section>';
    include __DIR__ . '/includes/footer.php';
    exit;
}
$info = $map[$type];
$row = fetch_one('SELECT * FROM `' . $info['table'] . '` WHERE id=? AND status=1', array($id));
if (!$row) {
    http_response_code(404);
    include __DIR__ . '/includes/header.php';
    echo '<section class="section"><div class="container empty-state"><h2>内容不存在</h2><p>该内容可能已被删除或暂时隐藏。</p><a href="' . e($info['list']) . '" class="btn btn-primary">返回' . e($info['name']) . '</a></div></section>';
    include __DIR__ . '/includes/footer.php';
    exit;
}
if ($type === 'news') {
    db_update('news', array('views' => (int)$row['views'] + 1), 'id=?', array($id));
    $row['views'] = (int)$row['views'] + 1;
}
$nav_active   = $type;
$page_title   = $type === 'doctor'
    ? trim($row['name'] . ($row['title'] ? ' - ' . $row['title'] : ''))
    : ($row['title'] ?: $row['name']);
/* 详情页按当前内容生成独立的 keywords / description */
$kw_parts = array($type === 'doctor' ? $row['name'] : $row['title']);
if ($type === 'doctor') {
    if (!empty($row['title'])) $kw_parts = array_merge($kw_parts, preg_split('/[,，、\/／|｜·\s]+/u', $row['title']));
    if (!empty($row['specialty'])) $kw_parts = array_merge($kw_parts, preg_split('/[,，、\/／|｜·\s]+/u', $row['specialty']));
    $kw_parts[] = '宠物医生';
} elseif ($type === 'service') {
    if (!empty($row['category'])) $kw_parts[] = $row['category'];
    $kw_parts[] = '宠物诊所服务';
} elseif ($type === 'case') {
    if (!empty($row['category'])) $kw_parts[] = $row['category'];
    if (!empty($row['pet_type'])) $kw_parts[] = $row['pet_type'];
    $kw_parts[] = '宠物诊所案例';
} else {
    if (!empty($row['category'])) $kw_parts[] = $row['category'];
    $kw_parts[] = '养宠科普';
}
$kw_parts[] = cfg('site_name');
$page_keywords = implode(',', array_unique(array_filter(array_map('trim', $kw_parts), 'strlen')));

$raw_desc = trim(strip_tags((string)($row['summary'] ?? $row['bio'] ?? '')));
if ($raw_desc === '') $raw_desc = trim(strip_tags((string)($row['content'] ?? '')));
$page_desc    = cut_str(preg_replace('/\s+/u', ' ', $raw_desc), 100, '');
$banner_image = $row['image'] ?: ($row['avatar'] ?: ($row['cover'] ?: '/assets/images/page-banner.jpg'));

$related = fetch_all('SELECT id,title FROM `' . $info['table'] . '` WHERE status=1 AND id<>? ORDER BY sort ASC, id DESC LIMIT 6', array($id));
/* 上一篇 / 下一篇：按对应栏目的列表顺序查找相邻内容 */
$prev_item = null;
$next_item = null;
if ($type === 'news') {
    $pager_order = 'published_at DESC, id DESC';
} elseif ($type === 'case') {
    $pager_order = 'sort ASC, id DESC';
} else {
    $pager_order = 'sort ASC, id ASC';
}
$pager_title_col = $type === 'doctor' ? 'name' : 'title';
$pager_rows = fetch_all('SELECT id,' . $pager_title_col . ' AS title FROM `' . $info['table'] . '` WHERE status=1 ORDER BY ' . $pager_order);
$pager_pos = -1;
foreach ($pager_rows as $pk => $po) {
    if ((int)$po['id'] === (int)$row['id']) { $pager_pos = $pk; break; }
}
if ($pager_pos > 0) $prev_item = $pager_rows[$pager_pos - 1];
if ($pager_pos >= 0 && isset($pager_rows[$pager_pos + 1])) $next_item = $pager_rows[$pager_pos + 1];
$side_services = fetch_all('SELECT id,title FROM services WHERE status=1 ORDER BY sort ASC LIMIT 6');
$side_news = fetch_all('SELECT id,title,published_at FROM news WHERE status=1 ORDER BY published_at DESC LIMIT 5');
$doctor_name = '';
if ($type === 'case' && !empty($row['doctor_id'])) {
    $d = fetch_one('SELECT name FROM doctors WHERE id=?', array($row['doctor_id']));
    $doctor_name = $d['name'] ?? '';
}

$crumb_items  = array(
    array('url' => $info['list'], 'text' => $info['name']),
    array('url' => '', 'text' => cut_str($page_title, 34)),
);
$detail_btn_map = array(
    'service' => '在线预约此服务',
    'case'    => '预约专家面诊',
    'doctor'  => '预约该医生门诊',
    'news'    => '在线预约看诊',
);
$banner_btn = array('text' => $detail_btn_map[$type] ?? '立即在线预约', 'attr' => 'data-open-book');
$share_url  = abs_url(detail_url($type, $id));
$share_img  = abs_url($banner_image);
$page_og_type        = 'article';
$page_og_title       = $page_title . ' - ' . cfg('site_name');
$page_share_image    = $share_img;
$page_url            = $share_url;
$page_published_time = ($type === 'news' && !empty($row['published_at'])) ? $row['published_at'] : '';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page_banner.php';
?>
<section class="section">
  <div class="container detail-layout">
    <main class="detail-main" id="articleMain">
      <div class="detail-print-head">
        <strong><?php echo e(cfg('site_name')); ?></strong>
        <span><?php echo e($page_title); ?></span>
        <small><?php echo e($share_url); ?></small>
      </div>

      <?php if ($type === 'doctor'): ?>
      <div class="doctor-detail-head">
        <img src="<?php echo e($row['avatar'] ?: '/assets/images/doctor-default.jpg'); ?>" alt="<?php echo e($row['name']); ?>">
        <div>
          <span class="detail-cat"><?php echo e($row['title']); ?></span>
          <h1><?php echo e($row['name']); ?></h1>
          <p class="doctor-detail-spec">擅长：<?php echo e($row['specialty']); ?></p>
          <div class="doctor-tags">
            <?php foreach (explode(',', $row['tags']) as $t): if (trim($t) === '') continue; ?><span><?php echo e(trim($t)); ?></span><?php endforeach; ?>
          </div>
          <div class="doctor-detail-meta"><span><?php echo e($row['experience']); ?></span><?php if ($row['education']) echo '<span>' . e($row['education']) . '</span>'; ?></div>
        </div>
      </div>
      <div class="detail-content">
        <h2>医师简介</h2>
        <?php echo render_rich($row['bio']); ?>
      </div>

      <?php else: ?>
      <div class="detail-title-box">
        <h1><?php echo e($row['title']); ?></h1>
        <div class="detail-meta">
          <?php if ($type === 'news'): ?><span>发布日期：<?php echo e($row['published_at']); ?></span><span>阅读 <?php echo (int)$row['views']; ?> 次</span><?php endif; ?>
          <?php if ($type === 'service'): ?><span>参考价格：<?php echo e($row['price'] ?: '欢迎咨询'); ?></span><?php if ($row['duration']) echo '<span>耗时：' . e($row['duration']) . '</span>'; endif; ?>
          <?php if ($type === 'case' && $doctor_name): ?><span>主诊医师：<?php echo e($doctor_name); ?></span><?php endif; ?>
		  <?php if ($type === 'case' && $row['pet_type']) echo ' · ' . e($row['pet_type']); ?><span>分类：<?php echo e($row['category'] ?? $info['name']); ?></span>
        </div>
      </div>
      <?php if ($row['image'] || $row['cover']): ?>
      <div class="detail-cover"><img src="<?php echo e($row['image'] ?: $row['cover']); ?>" alt="<?php echo e($row['title']); ?>"></div>
      <?php endif; ?>
      <?php if ($row['summary']): ?><div class="detail-lead"><?php echo e($row['summary']); ?></div><?php endif; ?>
      <div class="detail-content"><?php echo render_rich($row['content']); ?></div>
      <?php endif; ?>

      <div class="detail-toolbar" data-share-url="<?php echo e($share_url); ?>" data-share-title="<?php echo e($page_title); ?>" data-share-summary="<?php echo e($page_desc); ?>" data-share-pic="<?php echo e($share_img); ?>">
        <div class="dt-actions">
          <button type="button" class="dt-btn" data-close-window data-list-url="<?php echo e($info['list']); ?>" title="关闭当前窗口">
            <svg class="ico" viewBox="0 0 24 24"><path d="M19 6.41 17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>关闭窗口
          </button>
          <button type="button" class="dt-btn" data-print-article title="打印正文内容">
            <svg class="ico" viewBox="0 0 24 24"><path d="M6 2h12v6H6V2zm-2 6h16a2 2 0 0 1 2 2v8h-4v4H6v-4H2v-8a2 2 0 0 1 2-2zm4 6v4h8v-4H8z"/></svg>打印文章
          </button>
          <button type="button" class="dt-btn" data-back-top title="返回页面顶部">
            <svg class="ico" viewBox="0 0 24 24"><path d="M12 5l7 7-1.4 1.4L13 8.8V21h-2V8.8l-4.6 4.6L5 12l7-7z"/></svg>返回顶部
          </button>
        </div>
        <div class="dt-share">
          <span class="dt-share-label">分享到：</span>
          <button type="button" class="ds-btn ds-wechat" data-share="wechat" title="分享到微信">微信</button>
          <button type="button" class="ds-btn ds-weibo" data-share="weibo" title="分享到新浪微博">微博</button>
          <button type="button" class="ds-btn ds-qzone" data-share="qzone" title="分享到QQ空间">QQ空间</button>
          <button type="button" class="ds-btn ds-copy" data-share="copy" title="复制本文链接">复制链接</button>
        </div>
      </div>

      <div class="detail-cta">
        <div><h3>想为爱宠预约这项服务？</h3><p>专业医师一对一评估，给您清晰的建议与报价</p></div>
        <a href="javascript:;" class="btn btn-primary" data-open-book>立即预约</a>
      </div>

      <?php if ($prev_item || $next_item): ?>
      <nav class="detail-pager" aria-label="上一篇与下一篇">
        <?php if ($prev_item): ?>
        <a class="pager-item pager-prev" href="<?php echo detail_url($type, $prev_item['id']); ?>">
          <span class="pager-label">‹ 上一篇</span>
          <strong><?php echo e($prev_item['title']); ?></strong>
        </a>
        <?php else: ?>
        <span class="pager-item pager-prev is-disabled">
          <span class="pager-label">‹ 上一篇</span>
          <strong>已经是第一篇</strong>
        </span>
        <?php endif; ?>
        <?php if ($next_item): ?>
        <a class="pager-item pager-next" href="<?php echo detail_url($type, $next_item['id']); ?>">
          <span class="pager-label">下一篇 ›</span>
          <strong><?php echo e($next_item['title']); ?></strong>
        </a>
        <?php else: ?>
        <span class="pager-item pager-next is-disabled">
          <span class="pager-label">下一篇 ›</span>
          <strong>已经是最后一篇</strong>
        </span>
        <?php endif; ?>
      </nav>
      <?php endif; ?>

      <?php if ($related): ?>
      <div class="related-box">
        <h3>相关推荐</h3>
        <ul>
          <?php foreach ($related as $r): ?>
          <li><a href="<?php echo detail_url($type, $r['id']); ?>"><?php echo e($r['title']); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <?php endif; ?>
    </main>

    <aside class="detail-side">
      <div class="side-box">
        <h3>快速预约</h3>
        <p>在线填写信息，导诊人员将尽快与您确认时间。</p>
        <a href="javascript:;" class="btn btn-primary btn-block" data-open-book>立即在线预约</a>
        <div class="side-phone">急诊热线：<strong><?php echo e(cfg('emergency_phone')); ?></strong></div>
      </div>
      <div class="side-box side-box-extra">
        <h3>热门服务</h3>
        <ul class="side-links">
          <?php foreach ($side_services as $s): ?>
          <li><a href="<?php echo detail_url('service', $s['id']); ?>"><?php echo e($s['title']); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="side-box side-box-extra">
        <h3>最新资讯</h3>
        <ul class="side-links">
          <?php foreach ($side_news as $n): ?>
          <li><a href="<?php echo detail_url('news', $n['id']); ?>"><?php echo e(cut_str($n['title'], 26)); ?></a><small><?php echo e($n['published_at']); ?></small></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </aside>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
