<?php
$pb_title     = isset($page_title) ? $page_title : '';
$pb_crumb     = isset($crumb) && $crumb !== '' ? $crumb : $pb_title;
$pb_en        = isset($page_en) ? $page_en : '';
$pb_desc      = isset($page_desc) ? $page_desc : '';
$pb_image     = isset($banner_image) ? $banner_image : '/assets/images/page-banner.jpg';
$pb_btn_text  = isset($banner_btn['text']) ? $banner_btn['text'] : '';
$pb_btn_attr  = isset($banner_btn['attr']) && $banner_btn['attr'] !== '' ? ' ' . $banner_btn['attr'] : '';
$pb_btn_class = isset($banner_btn['class']) ? $banner_btn['class'] : 'btn btn-white';
$pb_btn_href  = isset($banner_btn['href']) && $banner_btn['href'] !== '' ? $banner_btn['href'] : 'javascript:;';
$pb_class     = isset($banner_class) && trim((string)$banner_class) !== '' ? ' ' . trim((string)$banner_class) : '';

/* 面包屑层级：默认为「首页 > 当前栏目」，详情页可通过 $crumb_items 传入完整层级 */
$pb_crumbs = array(array('url' => '/', 'text' => '首页'));
if (isset($crumb_items) && is_array($crumb_items) && $crumb_items) {
    foreach ($crumb_items as $ci) {
        if (!empty($ci['text'])) $pb_crumbs[] = array('url' => $ci['url'] ?? '', 'text' => $ci['text']);
    }
} elseif ($pb_crumb !== '' && $pb_crumb !== '首页') {
    $pb_crumbs[] = array('url' => '', 'text' => $pb_crumb);
}
$pb_last = count($pb_crumbs) - 1;
?>
<section class="page-banner<?php echo e($pb_class); ?>" style="background-image:url('<?php echo e($pb_image); ?>')">
  <div class="page-banner-mask"></div>
  <div class="container page-banner-inner">
    <h1><?php echo e($pb_title); ?></h1>
    <?php if ($pb_desc): ?><p><?php echo e($pb_desc); ?></p><?php endif; ?>
    <?php if ($pb_btn_text): ?>
    <div class="page-banner-actions"><a href="<?php echo e($pb_btn_href); ?>" class="<?php echo e($pb_btn_class); ?>"<?php echo $pb_btn_attr; ?>><?php echo e($pb_btn_text); ?></a></div>
    <?php endif; ?>
  </div>
</section>

<div class="crumb-bar">
  <div class="container">
    <nav class="breadcrumb" aria-label="当前位置">
      <span class="crumb-label">当前位置：</span>
      <?php foreach ($pb_crumbs as $i => $c): ?>
      <?php if ($i > 0): ?><span class="crumb-sep" aria-hidden="true">&gt;</span><?php endif; ?>
      <?php if ($i === 0): ?>
      <a href="<?php echo e($c['url'] ?: '/'); ?>"><?php echo e($c['text']); ?></a>
      <?php elseif ($i < $pb_last && !empty($c['url'])): ?>
      <a href="<?php echo e($c['url']); ?>"><?php echo e($c['text']); ?></a>
      <?php else: ?>
      <span class="crumb-current" aria-current="page"><?php echo e($c['text']); ?></span>
      <?php endif; ?>
      <?php endforeach; ?>
    </nav>
  </div>
</div>
