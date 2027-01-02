<?php
require_once __DIR__ . '/../includes/functions.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION[ADMIN_SESSION]['id'])) {
    redirect('/backend/login.php');
}
$admin = admin_user();
$cur = basename($_SERVER['PHP_SELF']);
$mod = $_GET['m'] ?? '';
$groups = array(
    array('title' => '工作台', 'items' => array(
        array('key' => 'index', 'name' => '数据概览', 'url' => '/backend/index.php'),
    )),
    array('title' => '内容管理', 'items' => array(
        array('key' => 'banners',   'name' => '轮播图管理', 'url' => '/backend/module.php?m=banners'),
        array('key' => 'services',  'name' => '服务项目',   'url' => '/backend/module.php?m=services'),
        array('key' => 'cases',     'name' => '专家案例',   'url' => '/backend/module.php?m=cases'),
        array('key' => 'doctors',   'name' => '医生风采',   'url' => '/backend/module.php?m=doctors'),
        array('key' => 'news',      'name' => '信息资讯',   'url' => '/backend/module.php?m=news'),
        array('key' => 'aiarticle', 'name' => 'AI 文章发布', 'url' => '/backend/module.php?m=aiarticle'),
        array('key' => 'jobs',      'name' => '人才招聘',   'url' => '/backend/module.php?m=jobs'),
        array('key' => 'about',     'name' => '关于我们',   'url' => '/backend/module.php?m=about'),
        array('key' => 'cremation', 'name' => '宠物殡葬',   'url' => '/backend/module.php?m=cremation'),
        array('key' => 'categories','name' => '分类管理',   'url' => '/backend/module.php?m=categories'),
    )),
    array('title' => '业务管理', 'items' => array(
        array('key' => 'appointments', 'name' => '在线预约', 'url' => '/backend/module.php?m=appointments'),
        array('key' => 'messages',     'name' => '留言咨询', 'url' => '/backend/module.php?m=messages'),
        array('key' => 'reviews',      'name' => '客户评价', 'url' => '/backend/module.php?m=reviews'),
        array('key' => 'applications', 'name' => '简历投递', 'url' => '/backend/module.php?m=applications'),
    )),
    array('title' => '系统设置', 'items' => array(
        array('key' => 'config', 'name' => '站点设置', 'url' => '/backend/module.php?m=config'),
        array('key' => 'notify', 'name' => '消息提醒', 'url' => '/backend/module.php?m=notify'),
        array('key' => 'seo',    'name' => 'SEO 设置', 'url' => '/backend/module.php?m=seo'),
        array('key' => 'linkpush', 'name' => '百度推送', 'url' => '/backend/module.php?m=linkpush'),
        array('key' => 'aichat',   'name' => 'AI 智能客服', 'url' => '/backend/module.php?m=aichat'),
        array('key' => 'pwd',    'name' => '修改密码', 'url' => '/backend/module.php?m=pwd'),
    )),
);
$pending = (int)db_count('appointments', 'status=0') + (int)db_count('messages', 'status=0') + (int)db_count('applications', 'status=0') + (int)db_count('reviews', 'status=0');
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo e($admin_title ?? '管理后台'); ?> - <?php echo e(cfg('site_name')); ?></title>
<link rel="icon" href="/assets/images/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="/assets/css/admin.css">
<?php echo admin_theme_style(); ?>
</head>
<body class="admin-body">
<div class="admin-layout">
  <aside class="admin-side" id="adminSide">
    <div class="admin-brand">
      <?php if (trim((string)cfg('logo')) !== ''): ?>
      <img src="<?php echo e(trim((string)cfg('logo'))); ?>" alt="<?php echo e(cfg('site_name')); ?>">
      <?php else: ?>
      <svg viewBox="0 0 48 48" width="34" height="34"><rect x="2" y="2" width="44" height="44" rx="12" style="fill:var(--pri)"/><path d="M24 36c-6.2-4.1-10.5-7.7-10.5-13.1 0-3.4 2.4-5.8 5.6-5.8 2.1 0 3.8 1.1 4.9 2.7 1.1-1.6 2.8-2.7 4.9-2.7 3.2 0 5.6 2.4 5.6 5.8C34.5 28.3 30.2 31.9 24 36z" fill="#fff"/><path d="M24 19v10M19 24H10" style="stroke:var(--pri)" stroke-width="2.6" stroke-linecap="round"/></svg>
      <?php endif; ?>
      <div><strong><?php echo e(cfg('site_name')); ?></strong><small>内容管理后台</small></div>
    </div>
    <nav class="admin-nav">
      <?php foreach ($groups as $g):
        $about_mods = array('about_honors', 'about_history', 'about_facilities');
        $cremation_mods = array('cremation_services', 'cremation_features', 'cremation_packages');
        $is_active_item = function ($it) use ($cur, $mod, $about_mods, $cremation_mods) {
          return ($cur === 'index.php' && $it['key'] === 'index')
            || ($cur === 'module.php' && ($mod === $it['key']
              || ($it['key'] === 'about' && in_array($mod, $about_mods, true))
              || ($it['key'] === 'cremation' && in_array($mod, $cremation_mods, true))));
        };
        $group_active = false;
        foreach ($g['items'] as $it) { if ($is_active_item($it)) { $group_active = true; break; } }
      ?>
      <div class="admin-nav-group<?php echo $group_active ? ' open' : ''; ?>">
        <button type="button" class="admin-nav-title" data-nav-toggle aria-expanded="<?php echo $group_active ? 'true' : 'false'; ?>">
          <span><?php echo e($g['title']); ?></span><i class="nav-arrow" aria-hidden="true"></i>
        </button>
        <div class="admin-nav-sub">
        <?php foreach ($g['items'] as $it):
          $active = $is_active_item($it);
        ?>
        <a href="<?php echo e($it['url']); ?>" class="<?php echo $active ? 'active' : ''; ?>">
          <span><?php echo e($it['name']); ?></span>
          <?php if (in_array($it['key'], array('appointments','messages','applications','reviews'), true) && $pending > 0): ?>
          <em class="nav-badge"><?php echo $pending; ?></em>
          <?php endif; ?>
        </a>
        <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </nav>
  </aside>

  <div class="admin-main">
    <header class="admin-top">
      <button class="admin-menu-btn" id="adminMenuBtn" aria-label="菜单">☰</button>
      <div class="admin-crumb">后台管理 / <?php echo e($admin_title ?? '数据概览'); ?></div>
      <div class="admin-top-right">
        <a href="/" target="_blank" class="admin-view-site">查看官网 ↗</a>
        <span class="admin-user"><i><?php echo e(mb_substr($admin['nickname'], 0, 1, 'UTF-8')); ?></i> <?php echo e($admin['nickname']); ?></span>
        <a href="/backend/logout.php" class="admin-logout">退出</a>
      </div>
    </header>
    <div class="admin-content">
