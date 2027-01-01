<?php
require_once __DIR__ . '/includes/functions.php';
$nav_active = 'jobs';
$page_title = '人才招聘';
$page_en    = 'CAREERS';
$seo        = page_seo('jobs');
$page_desc  = $seo['description'];
$page_keywords = $seo['keywords'];
$banner_image = '/assets/images/page-jobs.jpg';
$banner_class = 'page-banner-jobs';
$banner_btn   = array('text' => '在线投递简历', 'attr' => 'data-open-apply');

$jobs = fetch_all('SELECT * FROM jobs WHERE status=1 ORDER BY sort ASC, id DESC');
$sel_job = (int)($_GET['job_id'] ?? 0);
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page_banner.php';
?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="section-en">WE ARE HIRING</span>
      <h2>加入我们 <em>- 让热爱成为事业</em></h2>
      <p>完善的人才培养体系、清晰的晋升通道、温暖的团队氛围，期待志同道合的你。</p>
      <p style="margin-top:16px"><a href="javascript:;" class="btn btn-primary" data-open-apply>在线投递简历</a></p>
    </div>
    <div class="job-list">
      <?php foreach ($jobs as $j): ?>
      <div class="job-item">
        <div class="job-head">
          <div>
            <span class="job-dept"><?php echo e($j['department']); ?></span>
            <h3><?php echo e($j['title']); ?></h3>
            <div class="job-tags"><span><?php echo e($j['education']); ?></span><span><?php echo e($j['experience']); ?></span><span>招 <?php echo (int)$j['headcount']; ?> 人</span></div>
          </div>
          <div class="job-right">
            <strong class="job-salary"><?php echo e($j['salary']); ?></strong>
            <a href="javascript:;" class="btn btn-primary btn-sm" data-open-apply data-apply-job="<?php echo (int)$j['id']; ?>" data-apply-title="<?php echo e($j['title']); ?>">投递简历</a>
          </div>
        </div>
        <div class="job-detail">
          <div><h4>岗位职责</h4><p><?php echo nl2br(e($j['description'])); ?></p></div>
          <div><h4>任职要求</h4><div class="job-rich"><?php echo render_rich($j['requirements']); ?></div></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 在线投递弹窗 -->
<div class="modal" id="applyModal" aria-hidden="true"<?php echo $sel_job > 0 ? ' data-auto-open="1"' : ''; ?>>
  <div class="modal-mask" data-close-apply></div>
  <div class="modal-box modal-wide">
    <button class="modal-close" data-close-apply aria-label="关闭">×</button>
    <h3>在线投递简历</h3>
    <p class="modal-sub">我们期待认识你，也可将简历发送至 <?php echo e(cfg('email')); ?>（邮件主题注明应聘岗位）。</p>
    <form id="applyFormEl" class="form-grid" enctype="multipart/form-data">
      <div class="form-row">
        <label>应聘岗位 <em>*</em></label>
        <select name="job_id" id="applyJobSelect" required>
          <?php foreach ($jobs as $j): ?>
          <option value="<?php echo (int)$j['id']; ?>"<?php echo ($sel_job === (int)$j['id']) ? ' selected' : ''; ?>><?php echo e($j['title']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-row">
        <label>姓名 <em>*</em></label>
        <input type="text" name="name" required maxlength="30" placeholder="真实姓名">
      </div>
      <div class="form-row">
        <label>联系电话 <em>*</em></label>
        <input type="tel" name="phone" required placeholder="手机号码">
      </div>
      <div class="form-row">
        <label>电子邮箱</label>
        <input type="email" name="email" placeholder="name@example.com">
      </div>
      <div class="form-row full">
        <label>简历附件（PDF / Word / 图片）</label>
        <input type="file" name="resume" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
      </div>
      <div class="form-row full">
        <label>自我介绍 / 备注</label>
        <textarea name="note" rows="3" maxlength="800" placeholder="简单介绍从业经历、资质证书或相关优势"></textarea>
      </div>
      <div class="form-row full">
        <button type="submit" class="btn btn-primary btn-block">提交应聘申请</button>
      </div>
    </form>
    <div class="form-msg" id="applyMsg"></div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
