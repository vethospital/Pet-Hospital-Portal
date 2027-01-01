<?php
require_once __DIR__ . '/includes/functions.php';
$nav_active = 'reviews';
$page_title = '客户评价';
$page_en    = 'CUSTOMER EVALUATION';
$seo        = page_seo('reviews');
$page_desc  = $seo['description'];
$page_keywords = $seo['keywords'];
$banner_image = '/assets/images/page-reviews.jpg';
$banner_btn = array(
    'text'  => '分享您的体验',
    'attr'  => 'data-open-review',
    'class' => 'btn btn-white',
);

$reviews = fetch_all("SELECT * FROM reviews WHERE status=1 AND category='general' ORDER BY sort ASC, id DESC");
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/page_banner.php';
?>
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="section-en">VOICE OF PET OWNERS</span>
      <h2>宠主心声 <em>- 真实反馈，温暖相伴</em></h2>
      <p>始终坚持「患病动物需求至上」的核心价值观及「为动物健康保驾护航」的企业使命。</p>
    </div>
    <div class="review-grid review-grid-3">
      <?php foreach ($reviews as $r): ?>
      <div class="review-card">
        <div class="review-stars"><?php for($i=0;$i<(int)$r['rating'];$i++) echo '★'; ?></div>
        <p class="review-text">“<?php echo e($r['content']); ?>”</p>
        <div class="review-author">
          <span class="review-avatar"><?php echo e(mb_substr($r['customer_name'], 0, 1, 'UTF-8')); ?></span>
          <div><strong><?php echo e($r['customer_name']); ?></strong><small><?php echo e($r['pet_name']); ?> · <?php echo e($r['tag']); ?></small></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="section-more">
      <button type="button" class="btn btn-primary" data-open-review>分享您的体验</button>
    </div>
  </div>
</section>

<!-- 分享体验弹窗 -->
<div class="modal" id="reviewModal" aria-hidden="true">
  <div class="modal-mask" data-close-review></div>
  <div class="modal-box modal-wide">
    <button class="modal-close" data-close-review aria-label="关闭">×</button>
    <h3>分享您的体验</h3>
    <p class="modal-sub">您的每一句反馈，都是我们持续精进的动力。提交后经审核将展示在评价墙。</p>
    <form id="reviewForm" class="form-grid">
      <input type="hidden" name="category" value="general">
      <div class="form-row">
        <label>您的称呼 <em>*</em></label>
        <input type="text" name="customer_name" required maxlength="30" placeholder="如：林女士">
      </div>
      <div class="form-row">
        <label>爱宠昵称</label>
        <input type="text" name="pet_name" maxlength="30" placeholder="如：布偶猫·奶糖">
      </div>
      <div class="form-row">
        <label>评分</label>
        <select name="rating">
          <option value="5">★★★★★ 非常满意</option>
          <option value="4">★★★★ 满意</option>
          <option value="3">★★★ 一般</option>
          <option value="2">★★ 待改进</option>
          <option value="1">★ 不满意</option>
        </select>
      </div>
      <div class="form-row">
        <label>印象标签</label>
        <select name="tag">
          <option value="专业负责">专业负责</option>
          <option value="服务贴心">服务贴心</option>
          <option value="医术精湛">医术精湛</option>
          <option value="价格透明">价格透明</option>
          <option value="环境整洁">环境整洁</option>
          <option value="急诊及时">急诊及时</option>
        </select>
      </div>
      <div class="form-row full">
        <label>评价内容 <em>*</em></label>
        <textarea name="content" rows="5" required maxlength="500" placeholder="请分享您和爱宠的就诊体验..."></textarea>
      </div>
      <div class="form-row full">
        <button type="submit" class="btn btn-primary btn-block">提交评价</button>
      </div>
    </form>
    <div class="form-msg" id="reviewMsg"></div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
