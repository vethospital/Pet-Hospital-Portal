<?php
$nav_items = array(
    'index'    => array('首页', '/', 'HOME'),
    'services' => array('服务项目', '/services.html', 'SERVICE'),
    'cases'    => array('专家案例', '/cases.html', 'ANALYSIS'),
    'doctors'  => array('医生风采', '/doctors.html', 'DOCTOR'),
    'news'     => array('信息资讯', '/news.html', 'NEWS'),
    /*'cremation'=> array('宠物殡葬', '/cremation.html', 'CREMATION'),
    'time'     => array('疫苗时间', '/time.html', 'VACCINE'),*/
    'reviews'  => array('客户评价', '/reviews.html', 'CUSTOMER'),
    'jobs'     => array('人才招聘', '/jobs.html', 'RECRUIT'),
    'contact'  => array('联系我们', '/contact.html', 'CONTACT US'),
    'about'    => array('关于我们', '/about.html', 'ABOUT US'),
);
$page_title = isset($page_title) ? $page_title : cfg('site_name');
$page_desc  = isset($page_desc) ? $page_desc : cfg('slogan');
$page_keywords = isset($page_keywords) && trim((string)$page_keywords) !== '' ? trim((string)$page_keywords) : '宠物诊所,动物诊所,宠物诊疗,宠物美容,' . cfg('site_name');
$nav_active = isset($nav_active) ? $nav_active : 'index';
$logo_src = trim((string)cfg('logo'));
?>
<!DOCTYPE html>
<html lang="zh-CN" data-theme="<?php echo e(site_theme()); ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo e($page_title); ?> - <?php echo e(cfg('site_name')); ?></title>
<meta name="keywords" content="<?php echo e($page_keywords); ?>">
<meta name="description" content="<?php echo e($page_desc); ?>">
<meta name="theme-color" content="<?php $__themes = site_themes(); echo e($__themes[site_theme()]['primary']); ?>">
<?php
/* 社交分享（Open Graph / Twitter Card）：全站覆盖，详情页可覆盖类型、缩略图与发布时间 */
$og_title     = isset($page_og_title) ? $page_og_title : (($nav_active === 'index' ? cfg('site_name') : $page_title . ' - ' . cfg('site_name')));
$og_type      = isset($page_og_type) && $page_og_type === 'article' ? 'article' : 'website';
$og_image     = isset($page_share_image) && trim((string)$page_share_image) !== '' ? $page_share_image : (isset($page_image) ? $page_image : default_share_image());
$og_url       = isset($page_url) && trim((string)$page_url) !== '' ? $page_url : current_page_url();
$og_published = isset($page_published_time) ? $page_published_time : '';
echo social_meta_tags($og_title, $page_desc, $og_image, $og_url, $og_type, $og_published) . "\n";
?>
<link rel="icon" href="/assets/images/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<!-- 顶部信息条 -->
<div class="topbar">
  <div class="container topbar-inner">
    <div class="topbar-left">
      <span><svg class="ico" viewBox="0 0 24 24"><path d="M12 21s-7-4.6-9.2-9C1 8.3 3.2 4.5 7 4.5c2.2 0 3.9 1.2 5 2.8 1.1-1.6 2.8-2.8 5-2.8 3.8 0 6 3.8 4.2 7.5C19 16.4 12 21 12 21z"/></svg> <?php echo e(cfg('slogan')); ?></span>
    </div>
    <div class="topbar-right">
      <span><svg class="ico" viewBox="0 0 24 24"><path d="M6.6 10.8a15 15 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25c1.1.37 2.3.57 3.5.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.6 21 3 13.4 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.2.2 2.4.57 3.5a1 1 0 0 1-.25 1z"/></svg> 24H急诊：<?php echo e(cfg('phone')); ?></span>
      <span class="divider">|</span>
      <span class="topbar-email"><svg class="ico" viewBox="0 0 24 24"><path d="M12 2l2.4 6.6L21 11l-6.6 2.4L12 20l-2.4-6.6L3 11l6.6-2.4z"/></svg> 给我们发送电子邮件：<?php echo e(cfg('email')); ?></span>
    </div>
  </div>
</div>

<!-- 主导航 -->
<header class="site-header" id="siteHeader">
  <div class="container header-inner">
    <a class="logo" href="/" aria-label="<?php echo e(cfg('site_name')); ?>">
      <span class="logo-mark">
        <?php if ($logo_src !== ''): ?>
        <img src="<?php echo e($logo_src); ?>" alt="<?php echo e(cfg('site_name')); ?>">
        <?php else: ?>
        <svg viewBox="0 0 48 48" width="42" height="42">
          <rect x="2" y="2" width="44" height="44" rx="12" fill="#1F8CEB"/>
          <path d="M24 36c-6.2-4.1-10.5-7.7-10.5-13.1 0-3.4 2.4-5.8 5.6-5.8 2.1 0 3.8 1.1 4.9 2.7 1.1-1.6 2.8-2.7 4.9-2.7 3.2 0 5.6 2.4 5.6 5.8C34.5 28.3 30.2 31.9 24 36z" fill="#fff"/>
          <path d="M24 19v10M19 24H10" stroke="#1F8CEB" stroke-width="2.6" stroke-linecap="round"/>
        </svg>
        <?php endif; ?>
      </span>
      <span class="logo-text">
        <strong><?php echo e(cfg('site_name')); ?></strong>
        <small><?php echo e(cfg('site_en')); ?></small>
      </span>
    </a>

    <nav class="main-nav" id="mainNav">
      <ul>
        <?php foreach ($nav_items as $k => $item): ?>
        <li><a href="<?php echo $item[1]; ?>" class="<?php echo ($nav_active === $k) ? 'active' : ''; ?>"><span class="nav-cn"><?php echo e($item[0]); ?></span><?php if (!empty($item[2])): ?><span class="nav-en"><?php echo e($item[2]); ?></span><?php endif; ?></a></li>
        <?php endforeach; ?>
      </ul>
      <a href="javascript:;" class="btn btn-primary nav-book-btn" data-open-book>立即预约</a>
    </nav>

    <button class="menu-toggle" id="menuToggle" aria-label="展开菜单"><span></span><span></span><span></span></button>
  </div>
</header>
