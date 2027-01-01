<?php
require_once __DIR__ . '/includes/functions.php';
$nav_active = 'index';
$page_title = '贵阳动物诊所,贵阳宠物诊所,贵阳动物治疗,贵阳宠物诊所';
$seo        = page_seo('index');
$page_desc  = $seo['description'];
$page_keywords = $seo['keywords'];

$banners  = fetch_all('SELECT * FROM banners WHERE status=1 ORDER BY sort ASC, id ASC');
$services = fetch_all('SELECT * FROM services WHERE status=1 ORDER BY sort ASC, id ASC LIMIT 6');
$cases    = fetch_all('SELECT * FROM cases WHERE status=1 ORDER BY sort ASC, id ASC LIMIT 6');
$doctors  = fetch_all('SELECT * FROM doctors WHERE status=1 ORDER BY sort ASC, id ASC LIMIT 6');
$news     = fetch_all('SELECT * FROM news WHERE status=1 ORDER BY published_at DESC, id DESC LIMIT 6');
$reviews  = fetch_all("SELECT * FROM reviews WHERE status=1 AND category='general' ORDER BY sort ASC, id ASC LIMIT 4");
$case_cats = fetch_all("SELECT DISTINCT category FROM cases WHERE status=1 ORDER BY category");
?>
<?php include __DIR__ . '/includes/header.php'; ?>

<!-- 首页 Hero 轮播 -->
<section class="hero" id="hero">
  <div class="hero-slides">
    <?php foreach ($banners as $i => $b): ?>
    <div class="hero-slide<?php echo $i === 0 ? ' active' : ''; ?>" style="background-image:url('<?php echo e($b['image']); ?>')">
      <div class="hero-mask"></div>
      <div class="container hero-content">
        <span class="hero-tag">PET CARE · 专业守护</span>
        <h2><?php echo e($b['title']); ?></h2>
        <p><?php echo e($b['subtitle']); ?></p>
        <div class="hero-btns">
          <a href="<?php echo e($b['link'] ?: '/services.html'); ?>" class="btn btn-primary">了解详情 <span>→</span></a>
          <a href="javascript:;" class="btn btn-outline-white" data-open-book>立即预约</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php if (count($banners) > 1): ?>
  <button class="hero-arrow hero-prev" id="heroPrev" aria-label="上一张">‹</button>
  <button class="hero-arrow hero-next" id="heroNext" aria-label="下一张">›</button>
  <div class="hero-dots" id="heroDots">
    <?php foreach ($banners as $i => $b): ?>
    <span class="<?php echo $i === 0 ? 'active' : ''; ?>" data-slide="<?php echo $i; ?>"></span>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>

<!-- 诊所优势速览 -->
<section class="section section-light">
  <div class="container">
    <div class="feature-row">
      <div class="feature-item">
        <div class="feature-icon"><svg viewBox="0 0 24 24"><path d="M12 21s-7-4.6-9.2-9C1 8.3 3.2 4.5 7 4.5c2.2 0 3.9 1.2 5 2.8 1.1-1.6 2.8-2.8 5-2.8 3.8 0 6 3.8 4.2 7.5C19 16.4 12 21 12 21z"/></svg></div>
        <div><h3>诊所介绍</h3><p>创立于贵州，专注高品质小动物医疗</p></div>
        <a href="/about.html" class="feature-more">了解详情 &gt;&gt;</a>
      </div>
      <div class="feature-item">
        <div class="feature-icon"><svg viewBox="0 0 24 24"><path d="M12 2l2.4 6.6L21 11l-6.6 2.4L12 20l-2.4-6.6L3 11l6.6-2.4z"/></svg></div>
        <div><h3>资质荣誉</h3><p>行业用户喜爱医疗机构品牌，多项资质认证</p></div>
        <a href="/about.html#honor" class="feature-more">了解详情 &gt;&gt;</a>
      </div>
      <div class="feature-item">
        <div class="feature-icon"><svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 5h-2v6l5 3 1-1.7-4-2.3z"/></svg></div>
        <div><h3>发展历程</h3><p><?php echo e(cfg('stat_years')); ?>余年深耕，持续升级设备与服务标准</p></div>
        <a href="/about.html#history" class="feature-more">了解详情 &gt;&gt;</a>
      </div>
    </div>
  </div>
</section>

<!-- 医疗服务 -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="section-en">MEDICAL SERVICES</span>
      <h2>医疗服务 <em>- 预防性宠物护理和兽医服务</em></h2>
      <p>我们提供广泛的健康、保健和兽医服务。如果您有任何疑问，请立即联系我们。</p>
    </div>
    <div class="service-grid">
      <?php foreach ($services as $s): ?>
      <a class="service-card" href="<?php echo detail_url('service', $s['id']); ?>">
        <div class="service-img">
          <img src="<?php echo e($s['image'] ?: '/assets/images/service-default.jpg'); ?>" alt="<?php echo e($s['title']); ?>" loading="lazy">
          <span class="service-badge"><?php echo e($s['category']); ?></span>
        </div>
        <div class="service-body">
          <h3><?php echo e($s['title']); ?></h3>
          <p><?php echo e(cut_str($s['summary'], 62)); ?></p>
          <div class="service-foot">
            <span class="service-price"><?php echo e($s['price'] ?: '欢迎咨询'); ?></span>
            <span class="service-link">查看详情 →</span>
          </div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <div class="section-more"><a href="/services.html" class="btn btn-primary">查看所有服务</a></div>
  </div>
</section>

<!-- 关于我们 -->
<section class="section section-about" style="background-image:url('/assets/images/about-bg.jpg')">
  <div class="about-mask"></div>
  <div class="container about-layout">
    <div class="about-pic">
      <img src="/assets/images/about-hospital.jpg" alt="诊所环境" loading="lazy">
      <div class="about-badge"><strong><?php echo e(cfg('stat_years')); ?>+</strong><span>年专业沉淀</span></div>
    </div>
    <div class="about-text">
      <span class="section-en">ABOUT US</span>
      <h2>以朋友的坦诚，守护每一个小生命</h2>
      <p><?php echo e(cut_str(cfg('about_intro'), 210, '...')); ?></p>
      <div class="stat-row">
        <div><strong><?php echo e(cfg('stat_pets')); ?>+</strong><span>累计服务爱宠</span></div>
        <div><strong><?php echo e(cfg('stat_doctors')); ?></strong><span>专业医护团队</span></div>
        <div><strong><?php echo e(cfg('stat_satisfaction')); ?>%</strong><span>宠主满意度</span></div>
      </div>
      <a href="/about.html" class="btn btn-primary">走进<?php echo e(cfg('site_name')); ?></a>
    </div>
  </div>
</section>

<!-- 经典案例 -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="section-en">CLASSIC CASE</span>
      <h2>经典案例 <em>- 严谨诊疗，看得见的康复</em></h2>
      <p>以高尚的医德、严谨的医学态度、严格的医疗标准和高超的诊疗技术，开展安全高效的宠物健康医疗服务。</p>
    </div>
    <div class="tab-bar" id="caseTabs">
      <a href="/cases.html" class="tab-item active">全部案例</a>
      <?php foreach ($case_cats as $c): ?>
      <a href="/cases.html?category=<?php echo urlencode($c['category']); ?>" class="tab-item"><?php echo e($c['category']); ?></a>
      <?php endforeach; ?>
    </div>
    <div class="case-grid">
      <?php foreach ($cases as $c): ?>
      <a class="case-card" href="<?php echo detail_url('case', $c['id']); ?>">
        <div class="case-img">
          <img src="<?php echo e($c['image'] ?: '/assets/images/case-default.jpg'); ?>" alt="<?php echo e($c['title']); ?>" loading="lazy">
          <span class="case-cat"><?php echo e($c['category']); ?></span>
        </div>
        <div class="case-body">
          <h3><?php echo e($c['title']); ?></h3>
          <p><?php echo e(cut_str($c['summary'], 68)); ?></p>
          <div class="case-meta"><span>患宠：<?php echo e($c['pet_type'] ?: '宠物'); ?></span><span>查看详情 →</span></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <div class="section-more"><a href="/cases.html" class="btn btn-outline">查看更多案例</a></div>
  </div>
</section>

<!-- 客户评价 -->
<section class="section section-light">
  <div class="container">
    <div class="section-head">
      <span class="section-en">CUSTOMER EVALUATION</span>
      <h2>客户评价 <em>- 每一份信任都是责任</em></h2>
      <p>始终坚持「患病动物需求至上」的核心价值观及「为动物健康保驾护航」的企业使命。</p>
    </div>
    <div class="review-grid">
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
    <div class="section-more"><a href="/reviews.html" class="btn btn-outline">查看全部评价</a></div>
  </div>
</section>

<!-- 信息资讯 -->
<section class="section">
  <div class="container">
    <div class="section-head">
      <span class="section-en">NEWS AND INFORMATION</span>
      <h2>信息资讯 <em>- 养宠知识与诊所动态</em></h2>
      <p>分享科学养宠理念，记录诊所成长，让每一次陪伴都更安心。</p>
    </div>
    <div class="news-layout">
      <?php if ($news): $lead = array_shift($news); ?>
      <a class="news-feature" href="<?php echo detail_url('news', $lead['id']); ?>">
        <img src="<?php echo e($lead['cover'] ?: '/assets/images/news-default.jpg'); ?>" alt="<?php echo e($lead['title']); ?>" loading="lazy">
        <div class="news-feature-body">
          <h3><?php echo e($lead['title']); ?></h3>
          <p><?php echo e(cut_str($lead['summary'], 100)); ?></p>
          <span class="news-date"><span class="news-cat"><?php echo e($lead['category']); ?></span><?php echo e($lead['published_at']); ?></span>
        </div>
      </a>
      <?php endif; ?>
      <div class="news-list">
        <?php foreach ($news as $n): ?>
        <a class="news-item" href="<?php echo detail_url('news', $n['id']); ?>">
          <div class="news-item-date"><strong><?php echo date('d', strtotime($n['published_at'] ?: $n['created_at'])); ?></strong><span><?php echo date('Y-m', strtotime($n['published_at'] ?: $n['created_at'])); ?></span></div>
          <div class="news-item-text">
            <h3><span class="news-cat"><?php echo e($n['category']); ?></span><?php echo e($n['title']); ?></h3>
            <p><?php echo e(cut_str($n['summary'], 70)); ?></p>
          </div>
        </a>
        <?php endforeach; ?>
        <!--<a href="/news.html" class="news-more">查看更多资讯 →</a>-->
      </div>
    </div>
  </div>
</section>

<!-- 医生风采 -->
<section class="section section-light">
  <div class="container">
    <div class="section-head">
      <span class="section-en">DOCTOR SHOWS</span>
      <h2>医生风采 <em>- 经验丰富，温柔专注</em></h2>
      <p>团队大部分拥有海外进修经历与丰富临床经验，可独立完成各型高难度动物手术。</p>
    </div>
    <div class="doctor-grid">
      <?php foreach ($doctors as $d): ?>
      <a class="doctor-card" href="<?php echo detail_url('doctor', $d['id']); ?>">
        <div class="doctor-img">
          <img src="<?php echo e($d['avatar'] ?: '/assets/images/doctor-default.jpg'); ?>" alt="<?php echo e($d['name']); ?>" loading="lazy">
          <div class="doctor-hover"><span>查看简介</span></div>
        </div>
        <div class="doctor-body">
          <h3><?php echo e($d['name']); ?> <small><?php echo e($d['title']); ?></small></h3>
          <p><?php echo e(cut_str($d['specialty'], 44)); ?></p>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <div class="section-more"><a href="/doctors.html" class="btn btn-outline">认识全部专家</a></div>
  </div>
</section>

<!-- CTA 预约 -->
<section class="cta-bar" style="background-image:url('/assets/images/cta-bg.jpg')">
  <div class="cta-mask"></div>
  <div class="container cta-inner">
    <div><h2>爱宠不舒服？别犹豫，让我们来帮忙</h2><p>在线预约免排队，24 小时急诊守护，专业医师团队随时待命</p></div>
    <div class="cta-btns">
      <a href="javascript:;" class="btn btn-white" data-open-book>立即在线预约</a>
      <a href="tel:<?php echo e(cfg('phone')); ?>" class="btn btn-outline-white">拨打 <?php echo e(cfg('phone')); ?></a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
