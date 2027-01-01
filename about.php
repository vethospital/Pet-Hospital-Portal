<?php
require_once __DIR__ . '/includes/functions.php';
$nav_active = 'about';
$page_title = '关于我们';
$page_en    = 'ABOUT US';
$seo        = page_seo('about');
$page_desc  = $seo['description'];
$page_keywords = $seo['keywords'];
$banner_image = '/assets/images/page-about.jpg';
$banner_btn   = array('text' => '预约到院参观', 'attr' => 'data-open-book');

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page_banner.php';
?>
<section class="section">
  <div class="container about-story">
    <?php $story_image = trim((string)cfg('about_story_image', '/assets/images/about-hospital.jpg')); ?>
    <div class="about-story-img">
      <?php if ($story_image !== ''): ?><img src="<?php echo e($story_image); ?>" alt="<?php echo e(cfg('site_name')); ?>" loading="lazy"><?php endif; ?>
    </div>
    <div class="about-story-text">
      <span class="section-en">OUR STORY</span>
      <h2><?php echo e(cfg('about_story_title', '追求精品医疗，提供优质服务')); ?></h2>
      <p><?php echo e(cfg('about_intro')); ?></p>
      <?php $story_extra = trim((string)cfg('about_story_extra')); if ($story_extra !== ''): ?>
      <p><?php echo e($story_extra); ?></p>
      <?php endif; ?>
      <div class="stat-row">
        <div><strong><?php echo e(cfg('stat_pets')); ?>+</strong><span>累计服务爱宠</span></div>
        <div><strong><?php echo e(cfg('stat_doctors')); ?></strong><span>专业医护团队</span></div>
        <div><strong><?php echo e(cfg('stat_years')); ?>+</strong><span>年临床沉淀</span></div>
        <div><strong><?php echo e(cfg('stat_satisfaction')); ?>%</strong><span>宠主满意度</span></div>
      </div>
    </div>
  </div>
</section>

<?php
$honors = fetch_all('SELECT * FROM about_honors WHERE status=1 ORDER BY sort ASC, id ASC');
if ($honors):
?>
<section class="section section-light" id="honor">
  <div class="container">
    <div class="section-head">
      <span class="section-en">HONORS & QUALIFICATIONS</span>
      <h2>资质荣誉 <em>- 专业实力，行业认可</em></h2>
      <p>以规范管理与医疗质量，赢得宠主与行业的双重信赖。</p>
    </div>
    <div class="honor-carousel" id="honorCarousel">
      <button class="honor-arrow prev" type="button" aria-label="上一张" data-honor-prev>&#8249;</button>
      <div class="honor-viewport" id="honorViewport">
        <div class="honor-track" id="honorTrack">
          <?php foreach ($honors as $h): ?>
          <figure class="honor-slide">
            <img src="<?php echo e($h['image']); ?>" alt="<?php echo e($h['title']); ?>" loading="lazy">
            <figcaption><strong><?php echo e($h['title']); ?></strong><span><?php echo e($h['description']); ?></span></figcaption>
          </figure>
          <?php endforeach; ?>
        </div>
      </div>
      <button class="honor-arrow next" type="button" aria-label="下一张" data-honor-next>&#8250;</button>
      <div class="honor-dots" data-honor-dots></div>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
$milestones = fetch_all('SELECT * FROM about_history WHERE status=1 ORDER BY sort ASC, id ASC');
if ($milestones):
?>
<section class="section" id="history">
  <div class="container">
    <div class="section-head">
      <span class="section-en">OUR MILESTONES</span>
      <h2>发展历程 <em>- 一步步走到今天</em></h2>
    </div>
    <div class="timeline" id="historyTimeline">
      <div class="timeline-viewport">
        <div class="timeline-track">
          <?php foreach ($milestones as $m): ?>
          <div class="timeline-item">
            <div class="timeline-year"><?php echo e(preg_match('/^\d{4}$/', trim((string)$m['year'])) ? $m['year'] . '年' : $m['year']); ?></div>
            <span class="timeline-dot" aria-hidden="true"></span>
            <div class="timeline-body"><h3><?php echo e($m['title']); ?></h3><p><?php echo e($m['description']); ?></p></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <button type="button" class="timeline-arrow prev" data-tl-prev aria-label="上一组">&#8249;</button>
      <button type="button" class="timeline-arrow next" data-tl-next aria-label="下一组">&#8250;</button>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
$facilities = fetch_all('SELECT * FROM about_facilities WHERE status=1 ORDER BY sort ASC, id ASC');
if ($facilities):
?>
<section class="section section-light">
  <div class="container">
    <div class="section-head">
      <span class="section-en">FACILITIES & EQUIPMENT</span>
      <h2>设备与环境 <em>- 用硬件托举医疗品质</em></h2>
    </div>
    <div class="facility-grid">
      <?php foreach ($facilities as $f): ?>
      <div class="facility-card"><img src="<?php echo e($f['image']); ?>" alt="<?php echo e($f['title']); ?>" loading="lazy"><div><h3><?php echo e($f['title']); ?></h3><p><?php echo e($f['description']); ?></p></div></div>
      <?php endforeach; ?>
    </div>
    <div class="section-more"><a href="/doctors.html" class="btn btn-primary">认识我们的医疗团队</a></div>
  </div>
</section>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
