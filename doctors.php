<?php
require_once __DIR__ . '/includes/functions.php';
$nav_active = 'doctors';
$page_title = '医生风采';
$page_en    = 'DOCTOR SHOWS';
$seo        = page_seo('doctors');
$page_desc  = $seo['description'];
$page_keywords = $seo['keywords'];
$banner_image = '/assets/images/page-doctors.jpg';
$banner_btn   = array('text' => '预约医生门诊', 'attr' => 'data-open-book');

$doctors = fetch_all('SELECT * FROM doctors WHERE status=1 ORDER BY sort ASC, id ASC');
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page_banner.php';
?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="section-en">OUR VETERINARIANS</span>
      <h2>专家团队 <em>- 医术与温度并存</em></h2>
      <p>大部分拥有海外进修经历和丰富的临床经验，可独立完成各型高难度动物手术。</p>
    </div>
    <div class="doctor-grid doctor-grid-3">
      <?php foreach ($doctors as $d): ?>
      <a class="doctor-card" href="<?php echo detail_url('doctor', $d['id']); ?>">
        <div class="doctor-img">
          <img src="<?php echo e($d['avatar'] ?: '/assets/images/doctor-default.jpg'); ?>" alt="<?php echo e($d['name']); ?>" loading="lazy">
          <div class="doctor-hover"><span>查看详细履历</span></div>
        </div>
        <div class="doctor-body">
          <h3><?php echo e($d['name']); ?> <small><?php echo e($d['title']); ?></small></h3>
          <p class="doctor-spec"><?php echo e($d['specialty']); ?></p>
          <div class="doctor-tags">
            <?php foreach (array_slice(explode(',', $d['tags']), 0, 3) as $t): if (trim($t) === '') continue; ?>
            <span><?php echo e(trim($t)); ?></span>
            <?php endforeach; ?>
          </div>
          <div class="doctor-exp"><?php echo e($d['experience']); ?></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-light">
  <div class="container">
    <div class="section-head">
      <span class="section-en">JOIN OUR TEAM</span>
      <h2>加入我们 <em>- 与志同道合的人同行</em></h2>
      <p>我们期待热爱动物、敬畏生命的你，一起为小生命提供更有尊严的医疗照护。</p>
    </div>
    <div class="section-more"><a href="/jobs.html" class="btn btn-primary">查看在招岗位</a></div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
