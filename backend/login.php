<?php
require_once __DIR__ . '/../includes/functions.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (admin_logged()) redirect('/backend/index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $fails = (int)($_SESSION['login_fails'] ?? 0);
    if ($fails >= 8 && time() - (int)($_SESSION['login_lock'] ?? 0) < 300) {
        $error = '登录尝试过于频繁，请 5 分钟后再试';
    } else {
        $user = fetch_one('SELECT * FROM admins WHERE username=?', array($username));
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION[ADMIN_SESSION] = array(
                'id'       => (int)$user['id'],
                'username' => $user['username'],
                'nickname' => $user['nickname'],
                'role'     => $user['role'],
            );
            $_SESSION['login_fails'] = 0;
            db_update('admins', array('last_login_at' => date('Y-m-d H:i:s')), 'id=?', array((int)$user['id']));
            redirect('/backend/index.php');
        } else {
            $_SESSION['login_fails'] = $fails + 1;
            if ($_SESSION['login_fails'] >= 8) $_SESSION['login_lock'] = time();
            $error = '账号或密码不正确';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>后台登录 - <?php echo e(cfg('site_name')); ?></title>
<link rel="icon" href="/assets/images/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="/assets/css/admin.css">
<?php echo admin_theme_style(); ?>
</head>
<body class="login-body">
<div class="login-wrap">
  <div class="login-card">
    <div class="login-logo">
      <?php if (trim((string)cfg('logo')) !== ''): ?>
      <img src="<?php echo e(trim((string)cfg('logo'))); ?>" alt="<?php echo e(cfg('site_name')); ?>">
      <?php else: ?>
      <svg viewBox="0 0 48 48" width="48" height="48"><rect x="2" y="2" width="44" height="44" rx="12" style="fill:var(--pri)"/><path d="M24 36c-6.2-4.1-10.5-7.7-10.5-13.1 0-3.4 2.4-5.8 5.6-5.8 2.1 0 3.8 1.1 4.9 2.7 1.1-1.6 2.8-2.7 4.9-2.7 3.2 0 5.6 2.4 5.6 5.8C34.5 28.3 30.2 31.9 24 36z" fill="#fff"/><path d="M24 19v10M19 24H10" style="stroke:var(--pri)" stroke-width="2.6" stroke-linecap="round"/></svg>
      <?php endif; ?>
      <h1><?php echo e(cfg('site_name')); ?></h1>
      <p>内容管理后台 · ADMIN PANEL</p>
    </div>
    <?php if ($error): ?><div class="login-error"><?php echo e($error); ?></div><?php endif; ?>
    <form method="post" autocomplete="off">
      <div class="login-field">
        <label>管理员账号</label>
        <input type="text" name="username" required placeholder="请输入账号" value="<?php echo e($_POST['username'] ?? ''); ?>">
      </div>
      <div class="login-field">
        <label>登录密码</label>
        <input type="password" name="password" required placeholder="请输入密码">
      </div>
      <button type="submit" class="login-btn">登 录</button>
    </form>
    <div class="login-tip">默认账号：admin　默认密码：admin123（可在后台修改）</div>
  </div>
  <div class="login-footer"><a href="/">← 返回官网首页</a></div>
</div>
</body>
</html>
