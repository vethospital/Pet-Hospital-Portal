<?php
require_once __DIR__ . '/layout.php';
$admin_title = '数据概览';

$stats = array(
    array('name' => '服务项目', 'n' => db_count('services'),  'url' => '/backend/module.php?m=services',  'ico' => '✚'),
    array('name' => '专家案例', 'n' => db_count('cases'),     'url' => '/backend/module.php?m=cases',     'ico' => '◈'),
    array('name' => '医生风采', 'n' => db_count('doctors'),   'url' => '/backend/module.php?m=doctors',   'ico' => '♥'),
    array('name' => '信息资讯', 'n' => db_count('news'),      'url' => '/backend/module.php?m=news',      'ico' => '✎'),
    array('name' => '客户评价', 'n' => db_count('reviews'),   'url' => '/backend/module.php?m=reviews',   'ico' => '★'),
    array('name' => '招聘岗位', 'n' => db_count('jobs'),      'url' => '/backend/module.php?m=jobs',      'ico' => '♙'),
    array('name' => '在线预约', 'n' => db_count('appointments'), 'url' => '/backend/module.php?m=appointments', 'ico' => '☎'),
    array('name' => '留言咨询', 'n' => db_count('messages'),  'url' => '/backend/module.php?m=messages',  'ico' => '✉'),
);
$todo = array(
    array('name' => '待确认预约', 'n' => db_count('appointments', 'status=0'), 'url' => '/backend/module.php?m=appointments&status=0'),
    array('name' => '未处理留言', 'n' => db_count('messages', 'status=0'),     'url' => '/backend/module.php?m=messages&status=0'),
    array('name' => '待审核评价', 'n' => db_count('reviews', 'status=0'),      'url' => '/backend/module.php?m=reviews&status=0'),
    array('name' => '待筛选简历', 'n' => db_count('applications', 'status=0'), 'url' => '/backend/module.php?m=applications&status=0'),
);
$recent_appointments = fetch_all('SELECT * FROM appointments ORDER BY id DESC LIMIT 6');
$recent_messages = fetch_all('SELECT * FROM messages ORDER BY id DESC LIMIT 5');
$recent_apps = fetch_all('SELECT * FROM applications ORDER BY id DESC LIMIT 5');
?>
<div class="page-head">
  <div><h1>数据概览</h1><p>欢迎回来，<?php echo e($admin['nickname']); ?>。以下是官网运营实时概况。</p></div>
  <div class="page-head-date"><?php echo date('Y年m月d日 H:i'); ?></div>
</div>

<div class="stat-grid">
  <?php foreach ($stats as $s): ?>
  <a class="stat-card" href="<?php echo e($s['url']); ?>">
    <div class="stat-ico"><?php echo $s['ico']; ?></div>
    <div><strong><?php echo (int)$s['n']; ?></strong><span><?php echo e($s['name']); ?></span></div>
  </a>
  <?php endforeach; ?>
</div>

<div class="todo-bar">
  <span class="todo-label">待办提醒</span>
  <?php foreach ($todo as $t): ?>
  <a href="<?php echo e($t['url']); ?>" class="todo-item"><?php echo e($t['name']); ?> <em><?php echo (int)$t['n']; ?></em></a>
  <?php endforeach; ?>
</div>

<div class="dash-grid">
  <div class="panel">
    <div class="panel-head"><h2>最新预约</h2><a href="/backend/module.php?m=appointments">查看全部 →</a></div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>预约人</th><th>电话</th><th>爱宠 / 服务</th><th>预约日期</th><th>状态</th></tr></thead>
        <tbody>
        <?php if (!$recent_appointments): ?><tr><td colspan="5" class="empty">暂无预约记录</td></tr><?php endif; ?>
        <?php foreach ($recent_appointments as $a): ?>
        <tr>
          <td><?php echo e($a['name']); ?></td>
          <td><?php echo e($a['phone']); ?></td>
          <td><?php echo e($a['pet_name'] ?: '-'); ?> / <?php echo e(cut_str($a['service_name'], 16, '')); ?></td>
          <td><?php echo e($a['appointment_date'] ?: '待定'); ?></td>
          <td><span class="pill pill-<?php echo (int)$a['status']; ?>"><?php echo array('待确认','已确认','已完成','已取消')[(int)$a['status']] ?? '待确认'; ?></span></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="panel">
    <div class="panel-head"><h2>最新留言</h2><a href="/backend/module.php?m=messages">查看全部 →</a></div>
    <div class="list-items">
      <?php if (!$recent_messages): ?><div class="empty">暂无留言</div><?php endif; ?>
      <?php foreach ($recent_messages as $m): ?>
      <div class="list-item">
        <div class="list-item-top"><strong><?php echo e($m['name']); ?></strong><span><?php echo e($m['created_at']); ?></span></div>
        <p><?php echo e(cut_str($m['content'], 70)); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<div class="panel" style="margin-top:20px">
  <div class="panel-head"><h2>最新简历投递</h2><a href="/backend/module.php?m=applications">查看全部 →</a></div>
  <div class="table-wrap">
    <table class="data-table">
      <thead><tr><th>姓名</th><th>联系电话</th><th>应聘岗位</th><th>简历</th><th>投递时间</th><th>状态</th></tr></thead>
      <tbody>
      <?php if (!$recent_apps): ?><tr><td colspan="6" class="empty">暂无投递记录</td></tr><?php endif; ?>
      <?php foreach ($recent_apps as $a): ?>
      <tr>
        <td><?php echo e($a['name']); ?></td>
        <td><?php echo e($a['phone']); ?></td>
        <td><?php echo e($a['job_title']); ?></td>
        <td><?php echo $a['resume_file'] ? '<a href="' . e($a['resume_file']) . '" target="_blank">下载附件</a>' : '无附件'; ?></td>
        <td><?php echo e($a['created_at']); ?></td>
        <td><span class="pill pill-<?php echo (int)$a['status']; ?>"><?php echo array('待筛选','已联系','不合适')[(int)$a['status']] ?? '待筛选'; ?></span></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
