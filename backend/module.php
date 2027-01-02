<?php
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/schema.php';
require_once __DIR__ . '/../includes/ai.php';

$mod = $_GET['m'] ?? 'services';
$admin_title = '内容管理';

/** 关于我们页面内的切换标签 */
function about_tabs($current) {
    $tabs = array(
        'about'            => array('基本介绍', '/backend/module.php?m=about'),
        'about_honors'     => array('资质荣誉', '/backend/module.php?m=about_honors'),
        'about_history'    => array('发展历程', '/backend/module.php?m=about_history'),
        'about_facilities' => array('设备与环境', '/backend/module.php?m=about_facilities'),
    );
    $h = '<nav class="about-tabs" aria-label="关于我们管理标签">';
    foreach ($tabs as $k => $t) {
        $h .= '<a href="' . e($t[1]) . '"' . ($current === $k ? ' class="on"' : '') . '>' . e($t[0]) . '</a>';
    }
    return $h . '</nav>';
}

/** 宠物殡葬页面内的切换标签 */
function cremation_tabs($current) {
    $tabs = array(
        'cremation'           => array('页面设置', '/backend/module.php?m=cremation'),
        'cremation_features'  => array('服务优势', '/backend/module.php?m=cremation_features'),
        'cremation_services'  => array('服务项目', '/backend/module.php?m=cremation_services'),
        'cremation_packages'  => array('服务套餐', '/backend/module.php?m=cremation_packages'),
    );
    $h = '<nav class="about-tabs" aria-label="宠物殡葬管理标签">';
    foreach ($tabs as $k => $t) {
        $h .= '<a href="' . e($t[1]) . '"' . ($current === $k ? ' class="on"' : '') . '>' . e($t[0]) . '</a>';
    }
    return $h . '</nav>';
}

/* ============ 站点设置 ============ */
if ($mod === 'config') {
    $admin_title = '站点设置';
    $groups = array( 
        'basic'   => '基础信息',
        'contact' => '联系方式与页脚',
        'stat'    => '首页展示数据',
        'theme'   => '主题配色',
    );
    $labels = array(
        'site_name' => '诊所名称', 'site_en' => '英文名称', 'slogan' => '宣传标语', 'logo' => '诊所 LOGO',
        'og_image' => '默认分享缩略图（社交分享 OG 图片）',
        'hero_title' => '首页主标题', 'hero_subtitle' => '首页副标题', 'about_intro' => '诊所简介',
        'phone' => '咨询电话', 'emergency_phone' => '24小时急诊电话', 'email' => '电子邮箱',
        'address' => '诊所地址', 'business_hours' => '营业时间', 'service_hours' => '服务热线工作时间',
        'wechat' => '官方微信', 'wechat_qr' => '微信二维码',
        'douyin' => '抖音账号', 'douyin_qr' => '抖音二维码',
        'xiaohongshu' => '小红书账号', 'xiaohongshu_qr' => '小红书二维码',
        'weibo' => '微博账号', 'weibo_qr' => '微博二维码',
        'friend_links' => '友情链接',
        'icp' => 'ICP备案号', 'police_record' => '公安备案号', 'police_code' => '公安备案编号（纯数字）', 'stat_pets' => '累计服务爱宠数', 'stat_doctors' => '医护团队人数',
        'stat_years' => '成立年限', 'stat_satisfaction' => '宠主满意度(%)',
        'site_theme' => '主题配色',
    );
    $cfg_select = array();
    $cfg_password = array();
    $cfg_full = array('about_intro','hero_subtitle','address','business_hours','logo','og_image','friend_links');
    $cfg_textarea = array('friend_links');
    $cfg_ph = array(
        'icp' => '如：黔ICP备2022000000号-1',
        'police_record' => '如：贵公网安备52011302004984号',
        'police_code' => '如：52011302004984',
    );
    $cfg_tips = array(
        'service_hours' => '显示在页脚 LOGO 下方“工作时间”，如：周一至周日：09:00-18:00',
        'wechat' => '显示在页脚微信图标悬浮层：微信：xxx',
        'wechat_qr' => '显示在页脚微信图标悬浮层；留空使用默认二维码图片，也可上传新的正方形二维码图',
        'douyin' => '显示在页脚抖音图标悬浮层：抖音：xxx',
        'douyin_qr' => '显示在页脚抖音图标悬浮层；留空使用默认二维码图片，也可上传新的正方形二维码图',
        'xiaohongshu' => '显示在页脚小红书图标悬浮层：小红书：xxx',
        'xiaohongshu_qr' => '显示在页脚小红书图标悬浮层；留空使用默认二维码图片，也可上传新的正方形二维码图',
        'weibo' => '显示在页脚微博图标悬浮层：微博：xxx',
        'weibo_qr' => '显示在页脚微博图标悬浮层；留空使用默认二维码图片，也可上传新的正方形二维码图',
        'police_record' => '页脚显示的完整备案文字；留空则不显示公安备案信息',
        'police_code' => '纯数字编号，用于生成公安备案查询链接；留空时将尝试从上方备案号中自动提取数字',
        'friend_links' => '显示在页脚「友情链接」一行；每行一条，格式：名称|网址，如：波奇网|https://www.boqii.com，网址可留空只显示名称',
    );
    /* 兼容已安装站点：首次进入站点设置时补齐友情链接配置项 */
    if (!fetch_one('SELECT 1 FROM site_config WHERE cfg_key=?', array('friend_links'))) {
        db_insert('site_config', array('cfg_key' => 'friend_links', 'cfg_value' => "中国兽医协会|https://www.cvma.org.cn\n波奇网|https://www.boqii.com\n狗民网|https://www.goumin.com", 'cfg_group' => 'contact', 'sort' => 14));
    }
    /* 兼容已安装站点：首次进入站点设置时补齐社交分享默认缩略图配置项 */
    if (!fetch_one('SELECT 1 FROM site_config WHERE cfg_key=?', array('og_image'))) {
        db_insert('site_config', array('cfg_key' => 'og_image', 'cfg_value' => '', 'cfg_group' => 'basic', 'sort' => 7));
    }
    $configs = fetch_all('SELECT * FROM site_config ORDER BY cfg_group, sort, id');
    ?>
    <div class="page-head"><div><h1>站点设置</h1><p>修改后将实时同步至官网前台对应位置。</p></div></div>
    <nav class="cfg-tabs" role="tablist" aria-label="站点设置分组切换">
      <?php $first = true; foreach ($groups as $gk => $gt): ?>
      <a href="javascript:;" role="tab" class="cfg-tab<?php echo $first ? ' on' : ''; ?>" data-cfg-tab="<?php echo e($gk); ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>"><?php echo e($gt); ?></a>
      <?php $first = false; endforeach; ?>
    </nav>
    <form id="configForm" class="panel config-panel">
      <?php $first = true; foreach ($groups as $gk => $gt): ?>
      <div class="config-group cfg-panel" id="cfg-panel-<?php echo e($gk); ?>" data-cfg-panel="<?php echo e($gk); ?>" role="tabpanel"<?php echo $first ? '' : ' hidden'; ?>>
        <h2><?php echo e($gt); ?></h2>
        <div class="config-grid">
          <?php foreach ($configs as $c): if ($c['cfg_group'] !== $gk) continue;
            $ck = $c['cfg_key'];
          ?>
          <?php if ($ck === 'site_theme'): $cur_theme = site_theme(); ?>
          <div class="form-item full theme-field">
            <label>前台主题配色</label>
            <div class="theme-options">
              <?php foreach (site_themes() as $tk => $t): ?>
              <label class="theme-option<?php echo $tk === $cur_theme ? ' on' : ''; ?>">
                <input type="radio" name="cfg[site_theme]" value="<?php echo e($tk); ?>"<?php echo $tk === $cur_theme ? ' checked' : ''; ?>>
                <span class="theme-preview" style="background:<?php echo e($t['bg']); ?>;border-color:#E3E6EB">
                  <span class="theme-bar" style="background:<?php echo e($t['primary']); ?>"></span>
                  <span class="theme-line" style="background:<?php echo e($t['text']); ?>"></span>
                  <span class="theme-line short" style="background:<?php echo e($t['text']); ?>"></span>
                  <span class="theme-foot">
                    <span class="theme-btn" style="background:<?php echo e($t['primary']); ?>"></span>
                    <span class="theme-accent" style="background:<?php echo e($t['accent'] ?? '#FF8A2B'); ?>"></span>
                  </span>
                </span>
                <span class="theme-info">
                  <strong><?php echo e($t['name']); ?></strong>
                  <small><?php echo e($t['desc']); ?></small>
                  <span class="theme-tags"><?php foreach ($t['tags'] as $tg): ?><i><?php echo e($tg); ?></i><?php endforeach; ?></span>
                </span>
              </label>
              <?php endforeach; ?>
            </div>
            <small class="field-tip">选中后点击下方「保存设置」即可生效：官网前台所有页面（页头、按钮、链接、卡片、表单、页脚）同步切换配色；后台界面不受影响。</small>
          </div>
          <?php continue; endif; ?>
          <div class="form-item<?php echo in_array($ck, $cfg_full, true) ? ' full' : ''; ?><?php echo (substr($ck, -3) === '_qr') ? ' qr-item' : ''; ?>">
            <label><?php echo e($labels[$ck] ?? $ck); ?></label>
            <?php if (in_array($ck, array('logo', 'og_image', 'wechat_qr', 'douyin_qr', 'xiaohongshu_qr', 'weibo_qr'), true)):
              $img_val = trim((string)$c['cfg_value']);
              $is_qr = in_array($ck, array('wechat_qr', 'douyin_qr', 'xiaohongshu_qr', 'weibo_qr'), true);
              $qr_defaults = array('wechat_qr' => 'wechat-qr.png', 'douyin_qr' => 'douyin-qr.png', 'xiaohongshu_qr' => 'xiaohongshu-qr.png', 'weibo_qr' => 'weibo-qr.png');
              $qr_default = isset($qr_defaults[$ck]) ? '/assets/images/' . $qr_defaults[$ck] : '';
              $qr_label = str_replace('二维码', '', $labels[$ck] ?? '二维码');
              if ($ck === 'og_image') {
                $img_preview = $img_val !== '' ? $img_val : '/assets/images/banner-1.jpg';
                $img_ph = '留空使用默认分享图，或点击上传（建议 JPG/PNG，≥300×300）';
                $img_btn = '上传分享图';
                $img_tip = '用于微信、微博、QQ 等平台分享本站页面时显示的缩略图；留空则使用默认横幅图，详情页优先使用各自封面图';
              } else {
                $img_preview = $img_val !== '' ? $img_val : ($is_qr ? $qr_default : '');
                $img_ph = $is_qr ? '留空使用默认二维码，或点击上传' : '留空则使用默认 LOGO，也可点击右侧上传';
                $img_btn = $is_qr ? '上传' : '上传 LOGO';
                $img_tip = $is_qr ? '留空使用默认二维码；保存后同步至页脚悬浮层' : '建议上传透明底 PNG（JPG / WEBP / GIF 亦可），尺寸不小于 96×96，保存后前台页头、页脚同步更新；留空保存则恢复默认 LOGO';
              }
              if ($is_qr): ?>
            <div class="qr-field">
              <div class="img-preview qr-preview"><?php echo $img_preview !== '' ? '<img src="' . e($img_preview) . '" alt="' . e($labels[$ck] ?? '二维码') . '预览">' : '<span>默认</span>'; ?></div>
              <div class="qr-side">
                <div class="image-field">
                  <input type="text" name="cfg[<?php echo e($ck); ?>]" class="img-url" value="<?php echo e($img_val); ?>" placeholder="<?php echo e($img_ph); ?>">
                  <label class="img-upload-btn"><?php echo e($img_btn); ?><input type="file" class="img-upload-input" accept="image/png,image/jpeg,image/webp,image/gif" hidden></label>
                </div>
                <small class="field-tip"><?php echo e($img_tip); ?></small>
              </div>
            </div>
              <?php else: ?>
            <div class="image-field">
              <input type="text" name="cfg[<?php echo e($ck); ?>]" class="img-url" value="<?php echo e($img_val); ?>" placeholder="<?php echo e($img_ph); ?>">
              <label class="img-upload-btn"><?php echo e($img_btn); ?><input type="file" class="img-upload-input" accept="image/png,image/jpeg,image/webp,image/gif" hidden></label>
            </div>
            <div class="img-preview"><?php echo $img_preview !== '' ? '<img src="' . e($img_preview) . '" alt="预览">' : ('<span>' . ($ck === 'og_image' ? '当前使用默认分享图' : '当前使用默认 LOGO') . '</span>'); ?></div>
            <small class="field-tip"><?php echo e($img_tip); ?></small>
              <?php endif; ?>
            <?php elseif (in_array($ck, array('about_intro','hero_subtitle'), true)): ?>
            <textarea name="cfg[<?php echo e($ck); ?>]" rows="3"><?php echo e($c['cfg_value']); ?></textarea>
            <?php elseif (isset($cfg_textarea[$ck])): ?>
            <textarea name="cfg[<?php echo e($ck); ?>]" rows="4"<?php echo ($cfg_ph[$ck] ?? '') !== '' ? ' placeholder="' . e($cfg_ph[$ck]) . '"' : ''; ?>><?php echo e($c['cfg_value']); ?></textarea>
            <?php if (!empty($cfg_tips[$ck])): ?><small class="field-tip"><?php echo e($cfg_tips[$ck]); ?></small><?php endif; ?>
            <?php elseif (isset($cfg_select[$ck])): ?>
            <select name="cfg[<?php echo e($ck); ?>]">
              <?php foreach ($cfg_select[$ck] as $ok => $ov): ?>
              <option value="<?php echo e($ok); ?>"<?php echo (string)$c['cfg_value'] === (string)$ok ? ' selected' : ''; ?>><?php echo e($ov); ?></option>
              <?php endforeach; ?>
            </select>
            <?php if (!empty($cfg_tips[$ck])): ?><small class="field-tip"><?php echo e($cfg_tips[$ck]); ?></small><?php endif; ?>
            <?php else:
              $ph = $cfg_ph[$ck] ?? '';
              $tip = $cfg_tips[$ck] ?? '';
              $is_pwd = in_array($ck, $cfg_password, true);
            ?>
            <input type="<?php echo $is_pwd ? 'password' : 'text'; ?>" name="cfg[<?php echo e($ck); ?>]" value="<?php echo e($c['cfg_value']); ?>" autocomplete="<?php echo $is_pwd ? 'new-password' : 'off'; ?>"<?php echo $ph !== '' ? ' placeholder="' . e($ph) . '"' : ''; ?>>
            <?php if ($tip !== ''): ?><small class="field-tip"><?php echo e($tip); ?></small><?php endif; ?>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php $first = false; endforeach; ?>
      <div class="form-actions"><button type="submit" class="btn-primary">保存设置</button></div>
    </form>
    <script>
    (function () {
      var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-cfg-tab]'));
      var panels = Array.prototype.slice.call(document.querySelectorAll('[data-cfg-panel]'));
      function activate(key) {
        tabs.forEach(function (t) {
          var on = t.getAttribute('data-cfg-tab') === key;
          t.classList.toggle('on', on);
          t.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        panels.forEach(function (p) {
          var on = p.getAttribute('data-cfg-panel') === key;
          p.hidden = !on;
          p.classList.toggle('on', on);
        });
        if (history.replaceState) history.replaceState(null, '', '#cfg-' + key);
      }
      tabs.forEach(function (t) {
        t.addEventListener('click', function () { activate(t.getAttribute('data-cfg-tab')); });
      });
      var init = (location.hash || '').replace(/^#cfg-/, '');
      if (init && document.querySelector('[data-cfg-panel="' + init + '"]')) activate(init);
      Array.prototype.forEach.call(document.querySelectorAll('.theme-option input'), function (r) {
        r.addEventListener('change', function () {
          Array.prototype.forEach.call(document.querySelectorAll('.theme-option'), function (o) {
            o.classList.toggle('on', o.querySelector('input').checked);
          });
        });
      });
    })();
    </script>
    <?php
    echo '<script>window.ADMIN_MODULE = "config";</script>';
    include __DIR__ . '/footer.php';
    exit;
}

/* ============ 消息提醒（独立页面：邮件提醒 / 短信提醒 两个 Tab） ============ */
if ($mod === 'notify') {
    $admin_title = '消息提醒';
    $notify_tabs = array(
        'email' => '邮件提醒',
        'sms'   => '短信提醒',
    );
    $notify_keys = array(
        'email' => array('notify_email_enabled', 'notify_email', 'smtp_host', 'smtp_port', 'smtp_secure', 'smtp_user', 'smtp_pass', 'smtp_from', 'smtp_from_name'),
        'sms'   => array('notify_sms_enabled', 'notify_sms_phone', 'sms_provider', 'aliyun_access_key_id', 'aliyun_access_key_secret', 'aliyun_sms_sign', 'aliyun_sms_template_code', 'tencent_secret_id', 'tencent_secret_key', 'tencent_sms_sdk_app_id', 'tencent_sms_sign', 'tencent_sms_template_id', 'tencent_sms_region'),
    );
    $n_labels = array(
        'notify_email_enabled' => '邮件提醒开关', 'notify_email' => '管理员接收邮箱',
        'notify_sms_enabled' => '短信提醒开关', 'notify_sms_phone' => '管理员接收短信手机号',
        'smtp_host' => 'SMTP 服务器地址', 'smtp_port' => 'SMTP 端口', 'smtp_secure' => 'SMTP 加密方式',
        'smtp_user' => 'SMTP 账号', 'smtp_pass' => 'SMTP 密码 / 授权码', 'smtp_from' => '发件邮箱', 'smtp_from_name' => '发件人名称',
        'sms_provider' => '短信服务商',
        'aliyun_access_key_id' => '阿里云 AccessKey ID', 'aliyun_access_key_secret' => '阿里云 AccessKey Secret',
        'aliyun_sms_sign' => '阿里云短信签名', 'aliyun_sms_template_code' => '阿里云短信模板 CODE',
        'tencent_secret_id' => '腾讯云 SecretId', 'tencent_secret_key' => '腾讯云 SecretKey',
        'tencent_sms_sdk_app_id' => '腾讯云 SdkAppId', 'tencent_sms_sign' => '腾讯云短信签名',
        'tencent_sms_template_id' => '腾讯云模板 ID', 'tencent_sms_region' => '腾讯云地域',
    );
    $n_select = array(
        'notify_email_enabled' => array('0' => '关闭', '1' => '开启'),
        'notify_sms_enabled'   => array('0' => '关闭', '1' => '开启'),
        'smtp_secure'          => array('ssl' => 'SSL（推荐，端口通常 465）', 'tls' => 'STARTTLS（端口通常 587）', 'none' => '不加密（端口通常 25）'),
        'sms_provider'         => array('aliyun' => '阿里云短信', 'tencent' => '腾讯云短信'),
    );
    $n_password = array('smtp_pass', 'aliyun_access_key_secret', 'tencent_secret_key');
    $n_full = array('notify_email', 'notify_sms_phone');
    $n_ph = array(
        'notify_email' => '如：admin@example.com，多个邮箱用英文逗号分隔',
        'notify_sms_phone' => '如：13800138000，多个手机号用英文逗号分隔',
        'smtp_host' => '如：smtp.qq.com、smtp.163.com',
        'smtp_user' => '完整的邮箱账号，如 123456@qq.com',
        'smtp_from' => '留空则默认与 SMTP 账号相同',
        'smtp_from_name' => '如：宠爱康宠物诊所官网',
        'aliyun_sms_sign' => '阿里云短信控制台已审核通过的签名',
        'aliyun_sms_template_code' => '如：SMS_123456789',
        'tencent_sms_sdk_app_id' => '如：1400000000',
        'tencent_sms_sign' => '腾讯云短信控制台已审核通过的签名',
        'tencent_sms_template_id' => '如：1234567',
        'tencent_sms_region' => '默认 ap-guangzhou',
        'smtp_port' => '如：465',
    );
    $n_tips = array(
        'notify_email' => '前台提交预约、留言、评价、简历后，向该邮箱发送提醒邮件',
        'notify_sms_phone' => '前台提交预约、留言、评价、简历后，向该手机号发送提醒短信',
        'smtp_user' => 'QQ 邮箱 / 163 邮箱等一般需要填写 SMTP 授权码（不是登录密码）作为 SMTP 密码',
        'smtp_from' => '一般与 SMTP 账号一致；需为邮箱服务商允许的发件地址',
        'aliyun_sms_template_code' => '模板内容需包含变量 ${content}，例如：您有新的官网消息：${content}',
        'tencent_sms_template_id' => '模板内容需包含 1 个变量 {1}，例如：您有新的官网消息：{1}',
        'smtp_from_name' => '提醒邮件的发件人显示名称',
        'tencent_sms_region' => '腾讯云短信默认地域 ap-guangzhou',
    );
    $n_vals = array();
    foreach (fetch_all("SELECT cfg_key, cfg_value FROM site_config WHERE cfg_group='notify'") as $r) {
        $n_vals[$r['cfg_key']] = $r['cfg_value'];
    }
    $notify_logs = array();
    try { $notify_logs = fetch_all('SELECT * FROM notify_logs ORDER BY id DESC LIMIT 8'); } catch (Exception $e) { $notify_logs = array(); }
    $provider_cur = $n_vals['sms_provider'] ?? 'aliyun';
    ?>
    <div class="page-head"><div><h1>消息提醒</h1><p>前台提交数据后通过邮件与短信提醒管理员，可按需单独开启；保存后立即生效。</p></div></div>
    <nav class="cfg-tabs" role="tablist" aria-label="消息提醒渠道切换">
      <?php $first = true; foreach ($notify_tabs as $nk => $nt): ?>
      <a href="javascript:;" role="tab" class="cfg-tab<?php echo $first ? ' on' : ''; ?>" data-notify-tab="<?php echo e($nk); ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>"><?php echo e($nt); ?></a>
      <?php $first = false; endforeach; ?>
    </nav>
    <form id="configForm" class="panel config-panel">
      <?php $first = true; foreach ($notify_tabs as $nk => $nt): ?>
      <div class="config-group cfg-panel" id="notify-panel-<?php echo e($nk); ?>" data-notify-panel="<?php echo e($nk); ?>" role="tabpanel"<?php echo $first ? '' : ' hidden'; ?>>
        <h2><?php echo e($nt); ?></h2>
        <div class="config-grid">
          <?php foreach ($notify_keys[$nk] as $ck):
            $val = $n_vals[$ck] ?? '';
            $prov = '';
            if (strpos($ck, 'aliyun_') === 0) $prov = 'aliyun';
            elseif (strpos($ck, 'tencent_') === 0) $prov = 'tencent';
          ?>
          <div class="form-item<?php echo in_array($ck, $n_full, true) ? ' full' : ''; ?>"<?php echo $prov !== '' ? ' data-provider="' . $prov . '"' : ''; ?><?php echo ($prov !== '' && $prov !== $provider_cur) ? ' style="display:none"' : ''; ?>>
            <label><?php echo e($n_labels[$ck] ?? $ck); ?></label>
            <?php if (isset($n_select[$ck])): ?>
            <select name="cfg[<?php echo e($ck); ?>]"<?php echo $ck === 'sms_provider' ? ' id="notifyProvider"' : ''; ?>>
              <?php foreach ($n_select[$ck] as $ok => $ov): ?>
              <option value="<?php echo e($ok); ?>"<?php echo (string)$val === (string)$ok ? ' selected' : ''; ?>><?php echo e($ov); ?></option>
              <?php endforeach; ?>
            </select>
            <?php else:
              $is_pwd = in_array($ck, $n_password, true);
              $ph = $n_ph[$ck] ?? '';
              $tip = $n_tips[$ck] ?? '';
            ?>
            <input type="<?php echo $is_pwd ? 'password' : 'text'; ?>" name="cfg[<?php echo e($ck); ?>]" value="<?php echo e($val); ?>" autocomplete="<?php echo $is_pwd ? 'new-password' : 'off'; ?>"<?php echo $ph !== '' ? ' placeholder="' . e($ph) . '"' : ''; ?>>
            <?php endif; ?>
            <?php if (!empty($n_tips[$ck])): ?><small class="field-tip"><?php echo e($n_tips[$ck]); ?></small><?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php $first = false; endforeach; ?>
      <div class="form-actions">
        <button type="submit" class="btn-primary">保存设置</button>
        <button type="button" class="btn-secondary" id="btnNotifyTest">发送测试提醒</button>
      </div>
      <p class="field-tip notify-test-tip" id="notifyTestMsg">开启对应开关并保存后，前台提交预约、留言、评价、简历时会自动发送提醒；可先点此测试当前已填写的邮箱 / 短信配置</p>
    </form>
    <?php if ($notify_logs): ?>
    <div class="panel notify-log-panel">
      <h2>最近提醒记录</h2>
      <div class="table-wrap">
        <table class="data-table">
          <thead><tr><th>时间</th><th>类型</th><th>渠道</th><th>接收对象</th><th>状态</th><th>说明</th></tr></thead>
          <tbody>
            <?php foreach ($notify_logs as $lg): ?>
            <tr>
              <td><?php echo e($lg['created_at']); ?></td>
              <td><?php echo e(notify_event_label($lg['event'])); ?></td>
              <td><?php echo $lg['channel'] === 'sms' ? '短信' : '邮箱'; ?></td>
              <td><?php echo e($lg['target'] ?: '-'); ?></td>
              <td><span class="pill <?php echo (int)$lg['status'] ? 'pill-1' : 'pill-0'; ?>"><?php echo (int)$lg['status'] ? '成功' : '失败'; ?></span></td>
              <td><?php echo e($lg['error'] ?: '-'); ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php endif; ?>
    <script>
    (function () {
      var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-notify-tab]'));
      var panels = Array.prototype.slice.call(document.querySelectorAll('[data-notify-panel]'));
      function activate(key) {
        tabs.forEach(function (t) {
          var on = t.getAttribute('data-notify-tab') === key;
          t.classList.toggle('on', on);
          t.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        panels.forEach(function (p) {
          var on = p.getAttribute('data-notify-panel') === key;
          p.hidden = !on;
          p.classList.toggle('on', on);
        });
        if (history.replaceState) history.replaceState(null, '', '#notify-' + key);
      }
      tabs.forEach(function (t) {
        t.addEventListener('click', function () { activate(t.getAttribute('data-notify-tab')); });
      });
      var init = (location.hash || '').replace(/^#notify-/, '');
      if (init && document.querySelector('[data-notify-panel="' + init + '"]')) activate(init);

      var prov = document.getElementById('notifyProvider');
      if (prov) {
        var toggleProv = function () {
          var v = prov.value;
          Array.prototype.forEach.call(document.querySelectorAll('[data-provider]'), function (el) {
            el.style.display = el.getAttribute('data-provider') === v ? '' : 'none';
          });
        };
        prov.addEventListener('change', toggleProv);
        toggleProv();
      }

      var testBtn = document.getElementById('btnNotifyTest');
      if (testBtn) {
        testBtn.addEventListener('click', function () {
          var msg = document.getElementById('notifyTestMsg');
          testBtn.disabled = true;
          if (msg) { msg.className = 'field-tip notify-test-tip'; msg.textContent = '正在发送测试提醒，请稍候...'; }
          var fd = new FormData();
          fd.append('_token', window.ADMIN_CSRF || '');
          fd.append('act', 'notify_test');
          fetch('/backend/ajax.php', { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (res) {
              if (msg) {
                msg.className = 'field-tip notify-test-tip ' + (res.ok ? 'ok' : 'err');
                msg.textContent = res.msg || (res.ok ? '测试提醒已发送' : '测试失败');
              }
            })
            .catch(function () {
              if (msg) { msg.className = 'field-tip notify-test-tip err'; msg.textContent = '请求失败，请检查网络后重试'; }
            })
            .then(function () { testBtn.disabled = false; });
        });
      }
    })();
    </script>
    <?php
    echo '<script>window.ADMIN_MODULE = "notify";</script>';
    include __DIR__ . '/footer.php';
    exit;
}

/* ============ SEO 设置（每个页面独立 keywords / description） ============ */
if ($mod === 'seo') {
    $admin_title = 'SEO 设置';
    $seo_pages = seo_pages();
    ?>
    <div class="page-head"><div><h1>SEO 设置</h1><p>为每个页面单独设置搜索关键词（keywords）与页面描述（description），保存后前台对应页面的 meta 标签实时生效。</p></div></div>
    <nav class="seo-tabs" role="tablist" aria-label="SEO 页面切换">
      <?php $first = true; foreach ($seo_pages as $pk => $p): ?>
      <a href="javascript:;" role="tab" class="seo-tab<?php echo $first ? ' on' : ''; ?>" data-seo-tab="<?php echo e($pk); ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>"><?php echo e($p['name']); ?></a>
      <?php $first = false; endforeach; ?>
    </nav>
    <form id="configForm" class="panel config-panel">
      <?php $first = true; foreach ($seo_pages as $pk => $p):
        $sd = seo_defaults($pk);
        $kw_val   = trim((string)cfg('seo_' . $pk . '_keywords', ''));
        $desc_val = trim((string)cfg('seo_' . $pk . '_description', ''));
      ?>
      <div class="config-group seo-panel" id="seo-panel-<?php echo e($pk); ?>" data-seo-panel="<?php echo e($pk); ?>" role="tabpanel"<?php echo $first ? '' : ' hidden'; ?>>
        <h2><?php echo e($p['name']); ?> <span class="seo-path"><?php echo e($p['path']); ?></span></h2>
        <div class="config-grid">
          <div class="form-item full">
            <label>Keywords（页面关键词）</label>
            <input type="text" name="cfg[seo_<?php echo e($pk); ?>_keywords]" value="<?php echo e($kw_val); ?>" placeholder="<?php echo e($sd['keywords']); ?>">
            <small class="field-tip">多个关键词用英文逗号分隔，建议 4-8 个；留空则使用默认关键词</small>
          </div>
          <div class="form-item full">
            <label>Description（页面描述）</label>
            <textarea name="cfg[seo_<?php echo e($pk); ?>_description]" rows="3" placeholder="<?php echo e($sd['description']); ?>"><?php echo e($desc_val); ?></textarea>
            <small class="field-tip">建议 80-160 字，简要概括本页内容；留空则使用默认描述</small>
          </div>
        </div>
      </div>
      <?php $first = false; endforeach; ?>
      <div class="config-group seo-note">
        <small class="field-tip">服务项目、专家案例、医生风采、信息资讯的详情页会自动读取当前内容的标题、分类与摘要，生成各自独立的 keywords 与 description，无需单独填写。</small>
      </div>
      <div class="form-actions"><button type="submit" class="btn-primary">保存设置</button></div>
    </form>
    <script>
    (function () {
      var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-seo-tab]'));
      var panels = Array.prototype.slice.call(document.querySelectorAll('[data-seo-panel]'));
      function activate(key) {
        tabs.forEach(function (t) {
          var on = t.getAttribute('data-seo-tab') === key;
          t.classList.toggle('on', on);
          t.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        panels.forEach(function (p) {
          var on = p.getAttribute('data-seo-panel') === key;
          p.hidden = !on;
          p.classList.toggle('on', on);
        });
        if (history.replaceState) history.replaceState(null, '', '#seo-' + key);
      }
      tabs.forEach(function (t) {
        t.addEventListener('click', function () { activate(t.getAttribute('data-seo-tab')); });
      });
      var init = (location.hash || '').replace(/^#seo-/, '');
      if (init && document.querySelector('[data-seo-panel="' + init + '"]')) activate(init);
    })();
    </script>
    <?php
    echo '<script>window.ADMIN_MODULE = "seo";</script>';
    include __DIR__ . '/footer.php';
    exit;
}

/* ============ 宠物殡葬 · 页面设置 ============ */
if ($mod === 'cremation') {
    $admin_title = '宠物殡葬';
    $banner_img = trim((string)cfg('cremation_banner_image', '/assets/images/page-cremation.jpg'));
    $intro_title = cfg('cremation_intro_title', '做一个有温度的灵魂摆渡');
    $intro_text = cfg('cremation_intro_text');
    $cta_title = cfg('cremation_cta_title', '我们的出现并非偶然');
    $cta_text = cfg('cremation_cta_text');
    $cta_img = trim((string)cfg('cremation_cta_image', '/assets/images/about-bg.jpg'));
    ?>
    <div class="page-head"><div><h1>宠物殡葬 · 页面设置</h1><p>管理宠物殡葬页的 Banner、导语、数据展示与结尾寄语；服务优势、服务项目和套餐可在下方标签切换管理。</p></div></div>
    <?php echo cremation_tabs('cremation'); ?>
    <form id="configForm" class="panel config-panel">
      <div class="config-group">
        <h2>页面 Banner</h2>
        <div class="config-grid">
          <div class="form-item full">
            <label>Banner 背景图</label>
            <div class="image-field">
              <input type="text" name="cfg[cremation_banner_image]" class="img-url" value="<?php echo e($banner_img); ?>" placeholder="图片路径，或点击右侧上传">
              <label class="img-upload-btn">上传图片<input type="file" class="img-upload-input" accept="image/jpeg,image/png,image/webp,image/gif" hidden></label>
            </div>
            <div class="img-preview"><?php echo $banner_img !== '' ? '<img src="' . e($banner_img) . '" alt="Banner 预览">' : '<span>暂无图片</span>'; ?></div>
            <small class="field-tip">建议横向图片，尺寸 1600×700 以上；留空保存则使用默认图</small>
          </div>
        </div>
      </div>
      <div class="config-group">
        <h2>页面导语（为什么选择我们）</h2>
        <div class="config-grid">
          <div class="form-item full">
            <label>导语标题</label>
            <input type="text" name="cfg[cremation_intro_title]" value="<?php echo e($intro_title); ?>" placeholder="如：做一个有温度的灵魂摆渡">
          </div>
          <div class="form-item full">
            <label>导语正文</label>
            <textarea name="cfg[cremation_intro_text]" rows="4" placeholder="展示在「为什么选择我们」标题下方"><?php echo e($intro_text); ?></textarea>
          </div>
        </div>
      </div>
      <div class="config-group">
        <h2>数据展示</h2>
        <div class="config-grid">
          <div class="form-item"><label>服务家庭（+）</label><input type="text" name="cfg[cremation_stat_families]" value="<?php echo e(cfg('cremation_stat_families', '6800')); ?>"></div>
          <div class="form-item"><label>专业礼仪师（人）</label><input type="text" name="cfg[cremation_stat_staff]" value="<?php echo e(cfg('cremation_stat_staff', '36')); ?>"></div>
          <div class="form-item"><label>专线响应（小时）</label><input type="text" name="cfg[cremation_stat_hours]" value="<?php echo e(cfg('cremation_stat_hours', '24')); ?>"></div>
          <div class="form-item"><label>客户满意度（%）</label><input type="text" name="cfg[cremation_stat_rate]" value="<?php echo e(cfg('cremation_stat_rate', '99.6')); ?>"></div>
        </div>
      </div>
      <div class="config-group">
        <h2>结尾寄语</h2>
        <div class="config-grid">
          <div class="form-item full">
            <label>寄语标题</label>
            <input type="text" name="cfg[cremation_cta_title]" value="<?php echo e($cta_title); ?>" placeholder="如：我们的出现并非偶然">
          </div>
          <div class="form-item full">
            <label>寄语正文</label>
            <textarea name="cfg[cremation_cta_text]" rows="3"><?php echo e($cta_text); ?></textarea>
          </div>
          <div class="form-item full">
            <label>寄语背景图</label>
            <div class="image-field">
              <input type="text" name="cfg[cremation_cta_image]" class="img-url" value="<?php echo e($cta_img); ?>" placeholder="图片路径，或点击右侧上传">
              <label class="img-upload-btn">上传图片<input type="file" class="img-upload-input" accept="image/jpeg,image/png,image/webp,image/gif" hidden></label>
            </div>
            <div class="img-preview"><?php echo $cta_img !== '' ? '<img src="' . e($cta_img) . '" alt="寄语背景预览">' : '<span>暂无图片</span>'; ?></div>
            <small class="field-tip">建议横向图片，尺寸 1600×800 以上；留空保存则使用默认图</small>
          </div>
        </div>
      </div>
      <div class="form-actions"><button type="submit" class="btn-primary">保存设置</button></div>
    </form>
    <?php
    echo '<script>window.ADMIN_MODULE = "cremation";</script>';
    include __DIR__ . '/footer.php';
    exit;
}

/* ============ 关于我们 · 基本介绍 ============ */
if ($mod === 'about') {
    $admin_title = '关于我们';
    $story_title = cfg('about_story_title', '追求精品医疗，提供优质服务');
    $story_extra = cfg('about_story_extra');
    $story_image = cfg('about_story_image', '/assets/images/about-hospital.jpg');
    ?>
    <div class="page-head"><div><h1>关于我们 · 基本介绍</h1><p>管理诊所故事图文；资质荣誉、发展历程、设备与环境可在下方标签切换管理。</p></div></div>
    <?php echo about_tabs('about'); ?>
    <form id="configForm" class="panel config-panel">
      <div class="config-group">
        <h2>诊所故事（OUR STORY）</h2>
        <div class="config-grid">
          <div class="form-item full">
            <label>故事标题</label>
            <input type="text" name="cfg[about_story_title]" value="<?php echo e($story_title); ?>" placeholder="如：追求精品医疗，提供优质服务">
          </div>
          <div class="form-item full">
            <label>故事配图</label>
            <div class="image-field">
              <input type="text" name="cfg[about_story_image]" class="img-url" value="<?php echo e($story_image); ?>" placeholder="图片路径，或点击右侧上传">
              <label class="img-upload-btn">上传图片<input type="file" class="img-upload-input" accept="image/jpeg,image/png,image/webp,image/gif" hidden></label>
            </div>
            <div class="img-preview"><?php echo $story_image !== '' ? '<img src="' . e($story_image) . '" alt="故事配图预览">' : '<span>暂无图片</span>'; ?></div>
            <small class="field-tip">建议横向图片，尺寸 800×600 以上；保存后关于我们页「诊所故事」配图同步更新</small>
          </div>
          <div class="form-item full">
            <label>补充段落</label>
            <textarea name="cfg[about_story_extra]" rows="4" placeholder="展示在诊所简介下方的第二段文字"><?php echo e($story_extra); ?></textarea>
          </div>
        </div>
        <small class="field-tip">「诊所简介」首段与首页统计数据请在 <a href="/backend/module.php?m=config" style="color:var(--pri)">站点设置</a> 中修改。</small>
      </div>
      <div class="form-actions"><button type="submit" class="btn-primary">保存设置</button></div>
    </form>
    <?php
    echo '<script>window.ADMIN_MODULE = "about";</script>';
    include __DIR__ . '/footer.php';
    exit;
}

/* ============ 百度推送（主动推送 + Sitemap） ============ */
if ($mod === 'linkpush') {
    $admin_title = '百度推送';
    $bcfg = baidu_get_config();
    $b_paths_all    = baidu_collect_paths('all');
    $b_paths_detail = baidu_collect_paths('detail');
    $b_paths_column = baidu_collect_paths('column');
    $b_init_urls    = baidu_full_urls($b_paths_all, $bcfg['site']);
    $b_url_sets = array(
        'all'    => $b_paths_all,
        'detail' => $b_paths_detail,
        'column' => $b_paths_column,
    );
    $sm_file = ROOT_PATH . '/sitemap.xml';
    $sm_info = '尚未生成 sitemap.xml';
    if (is_file($sm_file)) {
        $sm_cnt = substr_count((string)file_get_contents($sm_file), '<url>');
        $sm_info = '已生成（' . $sm_cnt . ' 条链接，更新于 ' . date('Y-m-d H:i:s', filemtime($sm_file)) . '）';
    }
    $b_logs = array_slice(baidu_get_logs(), 0, 30);
    $mode_text = array('manual' => '手动推送', 'auto' => '自动推送');
    ?>
    <div class="page-head">
      <div>
        <h1>百度推送</h1>
        <p>对接百度搜索资源平台主动推送 API，实时提交站内链接缩短收录时间，并支持一键生成 Sitemap。</p>
      </div>
    </div>

    <?php $bd_tabs = array('config' => '推送配置', 'push' => '手动推送', 'sitemap' => 'Sitemap 地图', 'logs' => '推送记录'); ?>
    <nav class="cfg-tabs" role="tablist" aria-label="百度推送功能切换">
      <?php foreach ($bd_tabs as $bk => $bt): ?>
      <a href="#bd-<?php echo $bk; ?>" role="tab" class="cfg-tab<?php echo $bk === 'push' ? ' on' : ''; ?>" data-bd-tab="<?php echo $bk; ?>" aria-selected="<?php echo $bk === 'push' ? 'true' : 'false'; ?>"><?php echo $bt; ?></a>
      <?php endforeach; ?>
    </nav>

    <!-- 标签 1：手动推送 -->
    <div class="cfg-panel bd-pane" data-bd-panel="push" role="tabpanel">
      <div class="panel">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:14px">
          <h2 style="margin:0">手动推送 URL</h2>
          <div style="display:flex;gap:8px;flex-wrap:wrap">
            <button type="button" class="btn-secondary bd-fill" data-scope="all">填入全站链接（<?php echo count($b_paths_all); ?>）</button>
            <button type="button" class="btn-secondary bd-fill" data-scope="detail">仅详情页（<?php echo count($b_paths_detail); ?>）</button>
            <button type="button" class="btn-secondary bd-fill" data-scope="column">首页与栏目（<?php echo count($b_paths_column); ?>）</button>
          </div>
        </div>
        <div class="form-item full">
          <textarea id="bdUrls" rows="9" style="width:100%;height:260px;font-family:monospace;line-height:1.6" placeholder="每行一个完整 URL，例如：https://www.example.com/news/1.html"><?php echo e(implode("\n", $b_init_urls)); ?></textarea>
          <small class="field-tip">当前共 <b id="bdUrlCount"><?php echo count($b_init_urls); ?></b> 条 URL（单次最多 2000 条/批，超过自动分批提交）。推送时会读取「推送配置」中填写的站点地址与 Token。</small>
        </div>
        <div class="form-actions" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
          <button type="button" class="btn-primary" id="bdPushBtn">立即推送到百度</button>
          <button type="button" class="btn-secondary" data-bd-goto="config">修改接口配置</button>
        </div>
        <div id="bdResult" style="margin-top:14px"></div>
      </div>
    </div>

    <!-- 标签 2：推送配置 -->
    <div class="cfg-panel bd-pane" data-bd-panel="config" role="tabpanel" hidden>
      <form id="bdCfgForm" class="panel config-panel">
        <div class="config-group">
        <h2>推送接口配置</h2>
        <div class="config-grid">
          <div class="form-item">
            <label>站点根地址（site）</label>
            <input type="text" id="bdSite" name="cfg[site]" value="<?php echo e($bcfg['site']); ?>" placeholder="如：https://www.example.com">
            <small class="field-tip">必须与百度搜索资源平台已验证的站点地址一致（含 https/http 与 www），推送链接也以该地址为前缀。</small>
          </div>
          <div class="form-item">
            <label>准入密钥 Token</label>
            <input type="password" id="bdToken" name="cfg[token]" value="<?php echo e($bcfg['token']); ?>" autocomplete="new-password" placeholder="在资源平台「API 提交」页面获取">
            <small class="field-tip">在 <a href="https://ziyuan.baidu.com/" target="_blank" rel="noopener" style="color:var(--pri)">百度搜索资源平台 ↗</a> 完成站点验证后，进入「资源提交 → 普通收录 → API 提交」复制接口地址中的 token。</small>
          </div>
          <div class="form-item">
            <label>推送类型</label>
            <select id="bdType" name="cfg[type]">
              <option value="normal"<?php echo $bcfg['type'] === 'normal' ? ' selected' : ''; ?>>普通收录（主动推送）</option>
              <option value="daily"<?php echo $bcfg['type'] === 'daily' ? ' selected' : ''; ?>>快速收录（type=daily，需已开通权益）</option>
            </select>
            <small class="field-tip">普通收录有站点每日配额；快速收录接口返回配额独立，未开通快速收录权益的站点请选择普通收录。</small>
          </div>
          <div class="form-item">
            <label>内容发布自动推送</label>
            <select id="bdAuto" name="cfg[auto]">
              <option value="0"<?php echo $bcfg['auto'] !== '1' ? ' selected' : ''; ?>>关闭</option>
              <option value="1"<?php echo $bcfg['auto'] === '1' ? ' selected' : ''; ?>>开启（保存/上架资讯、服务、案例、医生时自动推送）</option>
            </select>
            <small class="field-tip">仅对已上架（显示状态）内容推送；频繁重复推送旧链接会被百度扣减配额，建议开启后正常维护新内容。</small>
          </div>
          <div class="form-item">
            <label>自动更新 Sitemap</label>
            <select id="bdSitemapAuto" name="cfg[sitemap]">
              <option value="0"<?php echo $bcfg['sitemap'] !== '1' ? ' selected' : ''; ?>>关闭</option>
              <option value="1"<?php echo $bcfg['sitemap'] === '1' ? ' selected' : ''; ?>>开启（内容变动后自动重新生成 sitemap.xml）</option>
            </select>
            <small class="field-tip">保存配置后可在「Sitemap 地图」标签页手动生成一次，并将 sitemap 地址提交到百度资源平台「Sitemap」工具。</small>
          </div>
        </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn-primary">保存配置</button>
        </div>
      </form>
    </div>

    <!-- 标签 3：Sitemap 地图 -->
    <div class="cfg-panel bd-pane" data-bd-panel="sitemap" role="tabpanel" hidden>
      <div class="panel">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:14px">
          <h2 style="margin:0">Sitemap 站点地图</h2>
          <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
            <a class="btn-secondary" href="<?php echo e($bcfg['site'] . '/sitemap.xml'); ?>" target="_blank" rel="noopener">查看 sitemap.xml ↗</a>
            <button type="button" class="btn-primary" id="bdSitemapBtn">生成 / 更新 sitemap.xml</button>
          </div>
        </div>
        <p class="field-tip" style="margin:0 0 8px">当前状态：<span id="bdSitemapStatus"><?php echo e($sm_info); ?></span></p>
        <p class="field-tip" style="margin:0">包含首页、全部栏目页及已上架的服务/案例/医生/资讯详情页，使用伪静态 .html 链接。生成后可将 <b>sitemap.xml</b> 提交到百度搜索资源平台「资源提交 → Sitemap」。</p>
      </div>
    </div>

    <!-- 标签 4：推送记录 -->
    <div class="cfg-panel bd-pane" data-bd-panel="logs" role="tabpanel" hidden>
      <div class="panel notify-log-panel" style="margin-top:0">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:14px">
          <h2 style="margin:0">最近推送记录（最多保留 50 条）</h2>
          <button type="button" class="btn-secondary" id="bdClearLogsBtn">清空记录</button>
        </div>
        <div class="table-wrap">
          <table class="data-table">
            <thead><tr><th>时间</th><th>方式</th><th>提交数</th><th>成功数</th><th>剩余配额</th><th>结果</th><th style="width:36%">说明</th></tr></thead>
            <tbody id="bdLogBody">
              <?php if (!$b_logs): ?>
              <tr><td colspan="7" style="text-align:center;color:var(--muted)">暂无推送记录</td></tr>
              <?php else: foreach ($b_logs as $lg): ?>
              <tr>
                <td><?php echo e($lg['time']); ?></td>
                <td><?php echo e($mode_text[$lg['mode']] ?? '手动推送'); ?><?php echo ($lg['type'] ?? '') === 'daily' ? '<br><small style="color:var(--muted)">快速收录</small>' : ''; ?></td>
                <td><?php echo (int)$lg['count']; ?></td>
                <td><?php echo (int)$lg['success']; ?></td>
                <td><?php echo $lg['remain'] !== null ? (int)$lg['remain'] : '-'; ?></td>
                <td><span class="pill <?php echo !empty($lg['ok']) ? 'pill-1' : 'pill-0'; ?>"><?php echo !empty($lg['ok']) ? '成功' : '失败'; ?></span></td>
                <td title="<?php echo e($lg['message']); ?>" style="white-space:normal;word-break:break-all"><?php echo e(cut_str($lg['message'], 80, '')); ?></td>
              </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>    <script>
    window.ADMIN_MODULE = "linkpush";
    window.BAIDU_PATHS = <?php echo json_encode($b_url_sets, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
    (function () {
      var $ = function (id) { return document.getElementById(id); };
      var toastTimer = null;
      function toast(msg, isErr) {
        var el = $('adminToast');
        if (!el) return;
        el.textContent = msg;
        el.className = 'admin-toast show' + (isErr ? ' err' : '');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { el.className = 'admin-toast'; }, 3200);
      }
      function bdPost(params, cb) {
        var fd = new FormData();
        fd.append('_token', window.ADMIN_CSRF || '');
        fd.append('m', 'linkpush');
        Object.keys(params).forEach(function (k) {
          var v = params[k];
          if (Object.prototype.toString.call(v) === '[object Array]') {
            v.forEach(function (item) { fd.append(k + '[]', item); });
          } else {
            fd.append(k, v);
          }
        });
        fetch('/backend/ajax.php', { method: 'POST', body: fd })
          .then(function (r) { return r.json(); })
          .then(cb)
          .catch(function () { toast('请求失败，请检查网络或登录状态', true); });
      }
      function esc(s) {
        return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
      }
      function cut(s, n) { s = String(s || ''); return s.length > n ? s.slice(0, n) + '...' : s; }
      function renderLogs(logs) {
        var tb = $('bdLogBody');
        if (!tb) return;
        if (!logs || !logs.length) {
          tb.innerHTML = '<tr><td colspan="7" style="text-align:center;color:var(--muted)">暂无推送记录</td></tr>';
          return;
        }
        var html = '';
        logs.slice(0, 30).forEach(function (lg) {
          var mode = lg.mode === 'auto' ? '自动推送' : '手动推送';
          var fast = lg.type === 'daily' ? '<br><small style="color:var(--muted)">快速收录</small>' : '';
          var ok = !!parseInt(lg.ok, 10);
          html += '<tr>'
            + '<td>' + esc(lg.time) + '</td>'
            + '<td>' + mode + fast + '</td>'
            + '<td>' + parseInt(lg.count, 10) + '</td>'
            + '<td>' + parseInt(lg.success, 10) + '</td>'
            + '<td>' + (lg.remain !== null && lg.remain !== '' && typeof lg.remain !== 'undefined' ? parseInt(lg.remain, 10) : '-') + '</td>'
            + '<td><span class="pill ' + (ok ? 'pill-1' : 'pill-0') + '">' + (ok ? '成功' : '失败') + '</span></td>'
            + '<td title="' + esc(lg.message) + '" style="white-space:normal;word-break:break-all">' + esc(cut(lg.message, 80)) + '</td>'
            + '</tr>';
        });
        tb.innerHTML = html;
      }
      var bdTabs = Array.prototype.slice.call(document.querySelectorAll('[data-bd-tab]'));
      var bdPanes = Array.prototype.slice.call(document.querySelectorAll('[data-bd-panel]'));
      function activateBdTab(key, updateHash) {
        var found = false;
        bdTabs.forEach(function (t) {
          var on = t.getAttribute('data-bd-tab') === key;
          if (on) found = true;
          t.classList.toggle('on', on);
          t.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        if (!found) return;
        bdPanes.forEach(function (p) {
          p.hidden = (p.getAttribute('data-bd-panel') !== key);
        });
        if (updateHash !== false && history.replaceState) history.replaceState(null, '', '#bd-' + key);
      }
      bdTabs.forEach(function (t) {
        t.addEventListener('click', function (e) {
          e.preventDefault();
          activateBdTab(t.getAttribute('data-bd-tab'));
        });
      });
      Array.prototype.forEach.call(document.querySelectorAll('[data-bd-goto]'), function (b) {
        b.addEventListener('click', function () { activateBdTab(b.getAttribute('data-bd-goto')); });
      });
      (function () {
        var h = (location.hash || '').replace(/^#bd-/, '');
        if (h && document.querySelector('[data-bd-panel="' + h + '"]')) activateBdTab(h, false);
      })();
      window.addEventListener('hashchange', function () {
        var h = (location.hash || '').replace(/^#bd-/, '');
        if (h) activateBdTab(h, false);
      });

      function getOrigin() {
        var s = ($('bdSite').value || '').trim();
        if (!s) return '';
        if (!/^https?:\/\//i.test(s)) s = 'http://' + s;
        return s.replace(/\/+$/, '');
      }
      function updateCount() {
        var lines = $('bdUrls').value.split(/\r?\n/).map(function (s) { return s.trim(); }).filter(Boolean);
        $('bdUrlCount').textContent = lines.length;
        return lines;
      }

      $('bdCfgForm').addEventListener('submit', function (e) {
        e.preventDefault();
        bdPost({
          act: 'baidu_save',
          'cfg[site]': $('bdSite').value,
          'cfg[token]': $('bdToken').value,
          'cfg[type]': $('bdType').value,
          'cfg[auto]': $('bdAuto').value,
          'cfg[sitemap]': $('bdSitemapAuto').value
        }, function (res) { toast(res.msg || '已保存', !res.ok); });
      });

      Array.prototype.forEach.call(document.querySelectorAll('.bd-fill'), function (btn) {
        btn.addEventListener('click', function () {
          var scope = btn.getAttribute('data-scope') || 'all';
          var origin = getOrigin();
          var paths = window.BAIDU_PATHS[scope] || [];
          if (!origin) { toast('请先填写站点根地址', true); return; }
          var urls = paths.map(function (p) { return origin + '/' + String(p).replace(/^\/+/, ''); });
          $('bdUrls').value = urls.join('\n');
          updateCount();
          toast('已填入 ' + urls.length + ' 条链接');
        });
      });

      $('bdUrls').addEventListener('input', updateCount);

      $('bdPushBtn').addEventListener('click', function () {
        var btn = this;
        var urls = [];
        var seen = {};
        updateCount().forEach(function (u) { if (!seen[u]) { seen[u] = 1; urls.push(u); } });
        var token = $('bdToken').value.trim();
        if (!token) { toast('请先填写百度准入密钥 Token', true); activateBdTab('config'); setTimeout(function () { $('bdToken').focus(); }, 50); return; }
        if (!urls.length) { toast('请至少输入一条要推送的 URL', true); return; }
        if (urls.length > 100 && !confirm('本次将提交 ' + urls.length + ' 条链接到百度，为避免占用配额，重复提交旧链接无效。确认推送？')) return;
        btn.disabled = true;
        btn.textContent = '推送中，请稍候...';
        bdPost({
          act: 'baidu_push',
          urls: urls,
          site: $('bdSite').value,
          token: token,
          type: $('bdType').value
        }, function (res) {
          btn.disabled = false;
          btn.textContent = '立即推送到百度';
          var d = res.data || {};
          var html = '<div class="alert ' + (res.ok ? 'alert-ok' : 'alert-error') + '" style="display:block"><div>' + esc(res.msg) + '</div>';
          if (d.not_same_site && d.not_same_site.length) {
            html += '<div style="margin-top:6px;font-size:12px;word-break:break-all">非本站 URL（未推送）：' + esc(d.not_same_site.slice(0, 20).join('、')) + (d.not_same_site.length > 20 ? ' 等 ' + d.not_same_site.length + ' 条' : '') + '</div>';
          }
          if (d.not_valid && d.not_valid.length) {
            html += '<div style="margin-top:6px;font-size:12px;word-break:break-all">格式不合法的 URL：' + esc(d.not_valid.slice(0, 20).join('、')) + (d.not_valid.length > 20 ? ' 等 ' + d.not_valid.length + ' 条' : '') + '</div>';
          }
          html += '</div>';
          $('bdResult').innerHTML = html;
          if (res.logs) renderLogs(res.logs);
          toast(res.ok ? '推送成功：' + d.success + ' 条' : (res.msg || '推送失败'), !res.ok);
        });
      });

      $('bdSitemapBtn').addEventListener('click', function () {
        var btn = this;
        btn.disabled = true;
        bdPost({ act: 'baidu_sitemap', site: $('bdSite').value }, function (res) {
          btn.disabled = false;
          if (res.ok) {
            $('bdSitemapStatus').textContent = '已生成（' + res.count + ' 条链接，更新于 ' + res.time + '）';
          }
          toast(res.msg || '操作完成', !res.ok);
        });
      });

      $('bdClearLogsBtn').addEventListener('click', function () {
        if (!confirm('确定清空全部推送记录？')) return;
        bdPost({ act: 'baidu_clear_logs' }, function (res) {
          renderLogs([]);
          toast(res.msg || '已清空', !res.ok);
        });
      });
    })();
    </script>
    <?php
    include __DIR__ . '/footer.php';
    exit;
}

/* ============ AI 智能客服（DeepSeek） ============ */
/* ============ AI 文章发布 ============ */
if ($mod === 'aiarticle') {
    require_once __DIR__ . '/../includes/ai.php';
    $admin_title = 'AI 文章发布';
    $acfg = ai_get_config();
    $ready = $acfg['enabled'] && $acfg['api_key'] !== '';
    $cat_opts = category_options('news', array('诊所动态' => '诊所动态', '养宠科普' => '养宠科普'));
    $styles = ai_article_styles();
    ?>
    <div class="page-head">
      <div>
        <h1>AI 文章发布</h1>
        <p>接入 DeepSeek 大模型一键生成资讯文章，可直接保存草稿或发布到官网「信息资讯」栏目；API Key 仅保存在服务端。</p>
      </div>
    </div>

    <?php if (!$ready): ?>
    <div class="panel config-panel">
      <div class="alert alert-error" style="display:block">
        当前未启用 DeepSeek 或未填写 API Key，无法生成文章。请先前往 <a href="/backend/module.php?m=aichat" style="color:var(--pri)">AI 智能客服</a> 完成配置并保存。
      </div>
    </div>
    <?php endif; ?>

    <div class="panel config-panel">
      <div class="config-group">
        <h2>第一步 · 生成设置</h2>
        <div class="config-grid">
          <div class="form-item full">
            <label>文章主题 / 关键词 <em>*</em></label>
            <input type="text" id="aiTopic" placeholder="如：夏季犬猫中暑的预防与急救处理" maxlength="60">
            <small class="field-tip">一句话描述想写的主题，越具体生成效果越好。</small>
          </div>
          <div class="form-item">
            <label>文章风格</label>
            <select id="aiStyle">
              <?php foreach ($styles as $sk => $sv): ?><option value="<?php echo e($sk); ?>"><?php echo e($sv); ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="form-item">
            <label>目标字数</label>
            <select id="aiWords">
              <option value="800">约 800 字（短文）</option>
              <option value="1200" selected>约 1200 字（推荐）</option>
              <option value="1500">约 1500 字（深度）</option>
            </select>
          </div>
          <div class="form-item full">
            <label>补充要求（可选）</label>
            <textarea id="aiExtra" rows="2" style="width:100%" placeholder="如：结合贵阳夏季气候特点，重点面向新手养猫人群"></textarea>
          </div>
        </div>
        <div class="form-actions" style="display:flex;gap:10px;flex-wrap:wrap;margin-top:6px">
          <button type="button" class="btn-primary" id="aiGenBtn" <?php echo $ready ? '' : 'disabled'; ?>>✨ AI 生成文章</button>
          <span id="aiGenTip" class="field-tip" style="align-self:center">生成约需 20～60 秒，请耐心等待</span>
        </div>
      </div>

      <div class="config-group">
        <h2>第二步 · 编辑与发布</h2>
        <div class="config-grid">
          <div class="form-item full">
            <label>资讯标题 <em>*</em></label>
            <input type="text" id="aiTitle" maxlength="120">
          </div>
          <div class="form-item">
            <label>资讯分类</label>
            <select id="aiCategory">
              <?php foreach ($cat_opts as $ck2 => $cv2): ?><option value="<?php echo e($ck2); ?>"><?php echo e($cv2); ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="form-item">
            <label>发布日期</label>
            <input type="date" id="aiPubDate" value="<?php echo date('Y-m-d'); ?>">
          </div>
          <div class="form-item full">
            <label>摘要</label>
            <textarea id="aiSummary" rows="3" maxlength="300" style="width:100%"></textarea>
            <small class="field-tip">显示在列表与分享卡片中，建议 60～100 字。</small>
          </div>
          <div class="form-item full">
            <label>封面图片</label>
            <div class="image-field"><input type="text" id="aiCover" class="img-url" value="/assets/images/news-default.jpg" placeholder="可填写图片路径，或点击右侧上传"><label class="img-upload-btn">上传图片<input type="file" id="aiCoverFile" accept="image/*" hidden></label></div>
            <div class="img-preview"><img src="/assets/images/news-default.jpg" alt="预览"></div>
            <small class="field-tip">默认使用站内通用资讯配图，可上传或替换后保存；发布后也可在「信息资讯」中修改。</small>
          </div>
          <div class="form-item full">
            <label>正文内容 <em>*</em></label>
            <div class="we-editor"><div class="we-toolbar"></div><div class="we-body"></div><textarea id="aiContent" class="we-value" hidden></textarea></div>
          </div>
        </div>
        <div class="form-actions" style="display:flex;gap:10px;flex-wrap:wrap;margin-top:6px">
          <button type="button" class="btn-primary" id="aiPublishBtn" disabled>✅ 立即发布</button>
          <button type="button" class="btn-secondary" id="aiDraftBtn" disabled>保存为隐藏草稿</button>
          <span class="field-tip" style="align-self:center">发布后可在「信息资讯」中继续编辑、上传封面与配图</span>
        </div>
      </div>
    </div>

    <script>
    window.ADMIN_MODULE = "aiarticle";
    (function () {
      var $ = function (id) { return document.getElementById(id); };
      var timer = null;
      var editor = null;
      function toast(msg, isErr) {
        var el = $('adminToast'); if (!el) return;
        el.textContent = msg;
        el.className = 'admin-toast show' + (isErr ? ' err' : '');
        clearTimeout(timer);
        timer = setTimeout(function () { el.className = 'admin-toast'; }, 4200);
      }
      function initEditor() {
        if (typeof window.wangEditor === 'undefined' || editor) return;
        var wrap = $('aiContent').parentNode;
        var tb = wrap ? wrap.querySelector('.we-toolbar') : null;
        var bd = wrap ? wrap.querySelector('.we-body') : null;
        if (!tb || !bd) return;
        editor = new window.wangEditor(tb, bd);
        editor.config.focus = false;
        editor.config.zIndex = 10;
        editor.config.height = 320;
        editor.config.menus = ['head','bold','fontSize','fontName','italic','underline','strikeThrough','foreColor','backColor','link','list','justify','quote','image','table','undo','redo'];
        editor.config.fontNames = ['微软雅黑','宋体','黑体','楷体','Arial','Verdana'];
        editor.config.pasteFilterStyle = true;
        editor.config.customUploadImg = function (files, insert) {
          Array.prototype.slice.call(files).forEach(function (file) {
            var fd = new FormData();
            fd.append('act', 'upload');
            fd.append('m', 'news');
            fd.append('_token', window.ADMIN_CSRF || '');
            fd.append('file', file);
            fetch('/backend/ajax.php', { method: 'POST', body: fd })
              .then(function (r) { return r.json(); })
              .then(function (res) {
                if (res.ok && res.url) insert(res.url); else toast(res.msg || '图片上传失败', true);
              })
              .catch(function () { toast('图片上传请求失败，请重试', true); });
          });
        };
        editor.create();
        /* 若 AI 生成结果先于编辑器就绪，初始化后回填内容 */
        if ($('aiContent').value) editor.txt.html($('aiContent').value);
      }
      function bootEditor() {
        if (typeof window.wangEditor === 'undefined') { setTimeout(bootEditor, 120); return; }
        initEditor();
      }
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootEditor);
      } else {
        bootEditor();
      }

      /* 封面上传 */
      $('aiCoverFile').addEventListener('change', function () {
        var file = this.files[0]; if (!file) return;
        var fd = new FormData();
        fd.append('act', 'upload');
        fd.append('m', 'news');
        fd.append('_token', window.ADMIN_CSRF || '');
        fd.append('file', file);
        toast('图片上传中…');
        fetch('/backend/ajax.php', { method: 'POST', body: fd })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            if (!res.ok) { toast(res.msg || '上传失败', true); return; }
            $('aiCover').value = res.url;
            document.querySelector('.img-preview').innerHTML = '<img src="' + res.url + '" alt="">';
            toast('封面图片上传成功');
          })
          .catch(function () { toast('上传请求失败，请重试', true); });
        this.value = '';
      });

      /* AI 生成 */
      var genBtn = $('aiGenBtn');
      genBtn.addEventListener('click', function () {
        var topic = $('aiTopic').value.trim();
        if (!topic) { toast('请先填写文章主题或关键词', true); $('aiTopic').focus(); return; }
        genBtn.disabled = true;
        $('aiGenTip').textContent = 'AI 正在撰写文章，约需 20～60 秒…';
        var fd = new FormData();
        fd.append('_token', window.ADMIN_CSRF || '');
        fd.append('act', 'ai_article');
        fd.append('topic', topic);
        fd.append('style', $('aiStyle').value);
        fd.append('words', $('aiWords').value);
        fd.append('extra', $('aiExtra').value.trim());
        fetch('/backend/ajax.php', { method: 'POST', body: fd })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            genBtn.disabled = false;
            $('aiGenTip').textContent = res.ok ? '生成完成，可直接编辑后发布' : '生成失败';
            if (!res.ok) { toast(res.msg || '生成失败，请重试', true); return; }
            $('aiTitle').value = res.title || '';
            $('aiSummary').value = res.summary || '';
            if (editor) editor.txt.html(res.content || '');
            $('aiContent').value = res.content || '';
            $('aiPublishBtn').disabled = false;
            $('aiDraftBtn').disabled = false;
            toast('文章生成成功，请检查内容后发布');
          })
          .catch(function () {
            genBtn.disabled = false;
            $('aiGenTip').textContent = '生成失败';
            toast('请求失败，请检查网络或登录状态', true);
          });
      });

      /* 发布 / 草稿 */
      function submitArticle(status) {
        var title = $('aiTitle').value.trim();
        var html = editor ? (editor.txt.html() || '') : $('aiContent').value;
        var plain = (editor ? editor.txt.text() : '').replace(/\s+/g, '');
        if (!title) { toast('请填写资讯标题', true); $('aiTitle').focus(); return; }
        if (!plain && !/<img\b/i.test(html)) { toast('正文内容为空，请先生成或编辑正文', true); return; }
        var fd = new FormData();
        fd.append('_token', window.ADMIN_CSRF || '');
        fd.append('act', 'save');
        fd.append('m', 'news');
        fd.append('id', '0');
        fd.append('title', title);
        fd.append('category', $('aiCategory').value);
        fd.append('summary', $('aiSummary').value.trim());
        fd.append('content', html);
        fd.append('cover', $('aiCover').value.trim());
        fd.append('published_at', $('aiPubDate').value);
        fd.append('sort', '0');
        fd.append('status', String(status));
        var btn = status === 1 ? $('aiPublishBtn') : $('aiDraftBtn');
        btn.disabled = true;
        fetch('/backend/ajax.php', { method: 'POST', body: fd })
          .then(function (r) { return r.json(); })
          .then(function (res) {
            btn.disabled = false;
            if (res.ok) {
              toast(status === 1 ? '文章已发布到「信息资讯」' : '已保存为隐藏草稿');
              setTimeout(function () { location.href = '/backend/module.php?m=news'; }, 900);
            } else {
              toast(res.msg || '保存失败，请重试', true);
            }
          })
          .catch(function () { btn.disabled = false; toast('请求失败，请检查网络或登录状态', true); });
      }
      $('aiPublishBtn').addEventListener('click', function () { submitArticle(1); });
      $('aiDraftBtn').addEventListener('click', function () { submitArticle(0); });
    })();
    </script>
    <?php
    echo '<script>window.ADMIN_MODULE = "aiarticle";</script>';
    include __DIR__ . '/footer.php';
    exit;
}

if ($mod === 'aichat') {
    $admin_title = 'AI 智能客服';
    $acfg = ai_get_config();
    $masked = ai_mask_key($acfg['api_key']);
    $ready = $acfg['enabled'] && $acfg['api_key'] !== '';
    ?>
    <div class="page-head">
      <div>
        <h1>AI 智能客服</h1>
        <p>接入 DeepSeek 大模型，前台访客无需登录即可咨询；API Key 仅保存在服务端，不会下发到浏览器。</p>
      </div>
    </div>

    <div class="panel config-panel">
      <div class="alert <?php echo $ready ? 'alert-ok' : 'alert-error'; ?>" style="display:block;margin-bottom:18px">
        <?php echo $ready ? '当前状态：已启用 DeepSeek（模型 ' . e($acfg['model']) . '），前台客服可直接对话。' : '当前状态：未启用或未填写 API Key，前台自动使用本地知识库问答。填写下方密钥并保存即可切换为 DeepSeek AI 回复。'; ?>
      </div>
      <form id="aiCfgForm">
        <div class="config-group">
        <h2>DeepSeek 接口配置</h2>
        <div class="config-grid">
          <div class="form-item">
            <label>启用 AI 客服</label>
            <select name="cfg[enabled]">
              <option value="0"<?php echo !$acfg['enabled'] ? ' selected' : ''; ?>>关闭（仅使用本地知识库）</option>
              <option value="1"<?php echo $acfg['enabled'] ? ' selected' : ''; ?>>开启（调用 DeepSeek）</option>
            </select>
            <small class="field-tip">关闭或接口异常时，前台客服自动回退为本地知识库回复，不影响访客使用。</small>
          </div>
          <div class="form-item">
            <label>DeepSeek API Key</label>
            <input type="password" id="aiKey" name="cfg[api_key]" value="<?php echo e($masked); ?>" autocomplete="new-password" placeholder="sk-...（在 DeepSeek 开放平台创建）">
            <small class="field-tip">
              <?php echo $masked !== '' ? '已保存密钥：' . e($masked) . '；留空或保持原值表示不修改。' : '在 <a href="https://platform.deepseek.com/api_keys" target="_blank" rel="noopener" style="color:var(--pri)">DeepSeek 开放平台 ↗</a> 获取 API Key，填写后点击保存。'; ?>
              密钥只用于后端请求，不会输出到前台页面。
            </small>
          </div>
          <div class="form-item">
            <label>模型名称</label>
            <input type="text" id="aiModel" name="cfg[model]" value="<?php echo e($acfg['model']); ?>" list="aiModelList" placeholder="deepseek-chat">
            <datalist id="aiModelList"><option value="deepseek-chat"><option value="deepseek-reasoner"></datalist>
            <small class="field-tip">默认 deepseek-chat（通用对话，速度快）；如需深度思考可填 deepseek-reasoner。</small>
          </div>
          <div class="form-item">
            <label>API 接口地址</label>
            <input type="text" id="aiBase" name="cfg[api_base]" value="<?php echo e($acfg['api_base']); ?>" placeholder="https://api.deepseek.com">
            <small class="field-tip">默认 https://api.deepseek.com，兼容 OpenAI 格式的中转地址也可填写（自动拼接 /chat/completions）。</small>
          </div>
          <div class="form-item">
            <label>回答随机度（temperature）</label>
            <input type="number" id="aiTemp" name="cfg[temperature]" value="<?php echo e(number_format($acfg['temperature'], 1)); ?>" min="0" max="1" step="0.1">
            <small class="field-tip">0～1，越低越稳定，客服场景建议 0.3～0.6。</small>
          </div>
          <div class="form-item">
            <label>欢迎语</label>
            <input type="text" name="cfg[welcome]" value="<?php echo e($acfg['welcome']); ?>" placeholder="留空使用默认欢迎语">
            <small class="field-tip">访客首次打开客服窗口时显示；留空则自动使用包含本站名称的默认欢迎语。</small>
          </div>
          <div class="form-item full">
            <label>自定义系统提示词（可选）</label>
            <textarea name="cfg[prompt]" rows="6" style="width:100%" placeholder="留空时自动带入本站名称、电话、地址、营业时间、服务项目与参考价、医师团队等真实信息，推荐留空"><?php echo e($acfg['prompt']); ?></textarea>
            <small class="field-tip">留空即可自动使用内置提示词（已包含本站真实数据与安全边界）；如需自定义语气或话术可在此填写。</small>
          </div>
        </div>
        </div>
        <div class="form-actions" style="display:flex;gap:10px;flex-wrap:wrap">
          <button type="submit" class="btn-primary">保存配置</button>
          <button type="button" class="btn-secondary" id="aiTestBtn">测试连接</button>
        </div>
        <div id="aiTestResult" style="margin-top:14px"></div>
      </form>
    </div>
    <script>
    window.ADMIN_MODULE = "aichat";
    (function () {
      var $ = function (id) { return document.getElementById(id); };
      var timer = null;
      function toast(msg, isErr) {
        var el = $('adminToast'); if (!el) return;
        el.textContent = msg;
        el.className = 'admin-toast show' + (isErr ? ' err' : '');
        clearTimeout(timer);
        timer = setTimeout(function () { el.className = 'admin-toast'; }, 3600);
      }
      function esc(s) {
        return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
      }
      function aiPost(params, cb) {
        var fd = new FormData();
        fd.append('_token', window.ADMIN_CSRF || '');
        fd.append('m', 'aichat');
        Object.keys(params).forEach(function (k) { fd.append(k, params[k]); });
        fetch('/backend/ajax.php', { method: 'POST', body: fd })
          .then(function (r) { return r.json(); })
          .then(cb)
          .catch(function () { toast('请求失败，请检查网络或登录状态', true); });
      }
      function collect() {
        var f = $('aiCfgForm');
        return {
          'cfg[enabled]':     f.querySelector('[name="cfg[enabled]"]').value,
          'cfg[api_key]':     $('aiKey').value.trim(),
          'cfg[model]':       $('aiModel').value.trim(),
          'cfg[api_base]':    $('aiBase').value.trim(),
          'cfg[temperature]': $('aiTemp').value.trim(),
          'cfg[welcome]':     f.querySelector('[name="cfg[welcome]"]').value.trim(),
          'cfg[prompt]':      f.querySelector('[name="cfg[prompt]"]').value.trim()
        };
      }
      $('aiCfgForm').addEventListener('submit', function (e) {
        e.preventDefault();
        var p = collect();
        aiPost(Object.assign({ act: 'ai_save' }, p), function (res) {
          toast(res.msg || '已保存', !res.ok);
          if (res.ok) {
            var v = $('aiKey').value.trim();
            if (v && v.indexOf('****') === -1) $('aiKey').value = v.slice(0, 6) + '****' + v.slice(-4);
          }
        });
      });
      $('aiTestBtn').addEventListener('click', function () {
        var btn = this, box = $('aiTestResult');
        btn.disabled = true; btn.textContent = '测试中...';
        box.innerHTML = '';
        aiPost(Object.assign({ act: 'ai_test' }, collect()), function (res) {
          btn.disabled = false; btn.textContent = '测试连接';
          box.innerHTML = '<div class="alert ' + (res.ok ? 'alert-ok' : 'alert-error') + '" style="display:block">' + esc(res.msg || '测试完成') + '</div>';
        });
      });
    })();
    </script>
    <?php
    include __DIR__ . '/footer.php';
    exit;
}

/* ============ 修改密码 ============ */
if ($mod === 'pwd') {
    $admin_title = '修改密码';
    $err = ''; $ok = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $old = $_POST['old_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $new2 = $_POST['new_password2'] ?? '';
        $u = fetch_one('SELECT * FROM admins WHERE id=?', array((int)$admin['id']));
        if (!$u || !password_verify($old, $u['password'])) $err = '原密码不正确';
        elseif (strlen($new) < 6) $err = '新密码长度不能少于 6 位';
        elseif ($new !== $new2) $err = '两次输入的新密码不一致';
        else {
            db_update('admins', array('password' => password_hash($new, PASSWORD_DEFAULT)), 'id=?', array((int)$admin['id']));
            $ok = '密码修改成功，下次登录请使用新密码';
        }
    }
    ?>
    <div class="page-head"><div><h1>修改密码</h1><p>建议定期更换密码，保障后台安全。</p></div></div>
    <div class="panel form-panel" style="max-width:480px">
      <?php if ($err): ?><div class="alert alert-error"><?php echo e($err); ?></div><?php endif; ?>
      <?php if ($ok): ?><div class="alert alert-ok"><?php echo e($ok); ?></div><?php endif; ?>
      <form method="post">
        <div class="form-item"><label>原密码</label><input type="password" name="old_password" required></div>
        <div class="form-item"><label>新密码</label><input type="password" name="new_password" required minlength="6" placeholder="至少 6 位"></div>
        <div class="form-item"><label>确认新密码</label><input type="password" name="new_password2" required minlength="6"></div>
        <div class="form-actions"><button type="submit" class="btn-primary">确认修改</button></div>
      </form>
    </div>
    <?php
    include __DIR__ . '/footer.php';
    exit;
}

/* ============ 通用内容模块 ============ */
$schema = admin_module($mod);
if (!$schema) {
    echo '<div class="panel"><h2>模块不存在</h2><a href="/backend/index.php">返回工作台</a></div>';
    include __DIR__ . '/footer.php';
    exit;
}
$about_mods = array('about_honors', 'about_history', 'about_facilities');
$cremation_mods = array('cremation_services', 'cremation_features', 'cremation_packages');
if (in_array($mod, $about_mods, true)) $admin_title = '关于我们 · ' . $schema['title'];
elseif (in_array($mod, $cremation_mods, true)) $admin_title = '宠物殡葬 · ' . $schema['title'];
else $admin_title = $schema['title'];
$table = $schema['table'];

/* 分类管理 / 客户评价：按 Tab 过滤，所属分类/归属由隐藏域提交 */
$cat_tab = '';
if (!empty($schema['tabs'])) {
    $tabs_map = $schema['tabs'];
    $cat_tab = trim($_GET['tab'] ?? '');
    if (!isset($tabs_map[$cat_tab])) { $tab_keys = array_keys($tabs_map); $cat_tab = $tab_keys[0] ?? ''; }
}
if ($mod === 'categories') {
    $schema['fields'] = array_values(array_filter($schema['fields'], function ($f) { return $f['name'] !== 'module'; }));
}
if ($mod === 'reviews') {
    $schema['fields'] = array_values(array_filter($schema['fields'], function ($f) { return $f['name'] !== 'category'; }));
}

$kw = trim($_GET['kw'] ?? '');
$cat = trim($_GET['category'] ?? '');
$status_filter = $_GET['status'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$per = 12;

$where = '1=1';
$params = array();
if ($kw !== '' && !empty($schema['search'])) {
    $ors = array();
    foreach ($schema['search'] as $f) { $ors[] = '`' . $f . '` LIKE ?'; $params[] = '%' . $kw . '%'; }
    $where .= ' AND (' . implode(' OR ', $ors) . ')';
}
if ($cat !== '' && !empty($schema['category'])) { $where .= ' AND category=?'; $params[] = $cat; }
if ($status_filter !== '' && $status_filter !== 'all') { $where .= ' AND status=?'; $params[] = (int)$status_filter; }
if ($mod === 'categories') { $where .= ' AND module=?'; $params[] = $cat_tab; }
if ($mod === 'reviews') { $where .= ' AND category=?'; $params[] = $cat_tab; }

$total = db_count($table, $where, $params);
$order = (!empty($schema['business'])) ? 'id DESC' : 'sort ASC, id DESC';
if ($mod === 'reviews') { $order = 'status ASC, sort ASC, id DESC'; }
$rows = fetch_all('SELECT * FROM `' . $table . '` WHERE ' . $where . ' ORDER BY ' . $order . ' LIMIT ' . (($page-1)*$per) . ',' . $per, $params);
if ($mod === 'categories' && $rows) {
    $cat_counts = array();
    foreach (fetch_all('SELECT category, COUNT(*) AS c FROM `' . $cat_tab . '` GROUP BY category') as $cr) {
        $cat_counts[$cr['category']] = (int)$cr['c'];
    }
    foreach ($rows as &$rr_cat) { $rr_cat['use_count'] = $cat_counts[$rr_cat['name']] ?? 0; }
    unset($rr_cat);
}
$cats = (!empty($schema['category'])) ? fetch_all('SELECT DISTINCT category FROM `' . $table . '` ORDER BY category') : array();
$doctors = ($mod === 'cases') ? fetch_all('SELECT id,name FROM doctors ORDER BY sort ASC, id ASC') : array();

function field_input($f, $val, $doctors = array()) {
    $name = e($f['name']);
    $type = $f['type'];
    $req = !empty($f['required']) ? ' required' : '';
    $tip = !empty($f['tip']) ? '<small class="field-tip">' . e($f['tip']) . '</small>' : '';
    $out = '<div class="form-item' . (in_array($type, array('editor','textarea','image'), true) ? ' full' : '') . '"><label>' . e($f['label']) . ($req ? ' <em>*</em>' : '') . '</label>';
    switch ($type) {
        case 'textarea':
            $out .= '<textarea name="' . $name . '" rows="3"' . $req . '>' . e($val) . '</textarea>';
            break;
        case 'editor':
            $out .= '<div class="we-editor"><div class="we-toolbar"></div><div class="we-body"></div><textarea name="' . $name . '" class="we-value" hidden>' . e($val) . '</textarea></div>';
            break;
        case 'image':
            $out .= '<div class="image-field"><input type="text" name="' . $name . '" class="img-url" value="' . e($val) . '" placeholder="可填写图片路径，或点击右侧上传"><label class="img-upload-btn">上传图片<input type="file" class="img-upload-input" accept="image/*" hidden></label></div><div class="img-preview">' . ($val ? '<img src="' . e($val) . '" alt="预览">' : '<span>暂无图片</span>') . '</div>';
            break;
        case 'select':
            $out .= '<select name="' . $name . '">';
            foreach ($f['options'] as $k => $v) {
                $out .= '<option value="' . e($k) . '"' . ((string)$val === (string)$k ? ' selected' : '') . '>' . e($v) . '</option>';
            }
            $out .= '</select>';
            break;
        case 'status':
            $out .= '<select name="' . $name . '"><option value="1"' . ((string)$val === '1' || $val === null ? ' selected' : '') . '>显示 / 启用</option><option value="0"' . ((string)$val === '0' ? ' selected' : '') . '>隐藏 / 停用</option></select>';
            break;
        case 'doctors':
            $out .= '<select name="' . $name . '"><option value="0">未指定</option>';
            foreach ($doctors as $d) {
                $out .= '<option value="' . (int)$d['id'] . '"' . ((int)$val === (int)$d['id'] ? ' selected' : '') . '>' . e($d['name']) . '</option>';
            }
            $out .= '</select>';
            break;
        case 'number':
            $out .= '<input type="number" name="' . $name . '" value="' . e($val !== null ? $val : ($f['default'] ?? 0)) . '">';
            break;
        case 'date':
            $out .= '<input type="date" name="' . $name . '" value="' . e($val ?: (!empty($f['default_today']) ? date('Y-m-d') : '')) . '">';
            break;
        default:
            $out .= '<input type="text" name="' . $name . '" value="' . e($val) . '"' . $req . '>';
    }
    return $out . $tip . '</div>';
}
$base_q = '/backend/module.php?m=' . urlencode($mod) . (!empty($schema['tabs']) ? '&tab=' . urlencode($cat_tab) : '');
$qs = $base_q . ($kw !== '' ? '&kw=' . urlencode($kw) : '') . ($cat !== '' ? '&category=' . urlencode($cat) : '') . ($status_filter !== '' ? '&status=' . urlencode($status_filter) : '');
?>
<div class="page-head">
  <div><h1><?php echo e($schema['title']); ?></h1><p><?php echo e($schema['desc']); ?></p></div>
  <div class="page-head-ops">
    <?php if (in_array($mod, array('services', 'cases', 'news'), true)): ?><a class="btn-secondary" href="/backend/module.php?m=categories&tab=<?php echo e($mod); ?>">管理分类</a><?php endif; ?>
    <?php if ($schema['can_add']): ?><button class="btn-primary" id="btnAdd">+ <?php echo e($schema['add_text'] ?? ('新增' . $schema['title'])); ?></button><?php endif; ?>
  </div>
</div>
<?php if (in_array($mod, $about_mods, true)) echo about_tabs($mod); ?>
<?php if (in_array($mod, $cremation_mods, true)) echo cremation_tabs($mod); ?>
<?php if (!empty($schema['tabs'])): ?>
<nav class="cfg-tabs" aria-label="<?php echo e($schema['title']); ?>标签切换">
  <?php foreach ($schema['tabs'] as $tk => $tv): ?>
  <a href="/backend/module.php?m=<?php echo e($mod); ?>&tab=<?php echo e($tk); ?>" class="<?php echo $tk === $cat_tab ? 'on' : ''; ?>"><?php echo e($tv); ?></a>
  <?php endforeach; ?>
</nav>
<?php endif; ?>

<div class="panel">
  <form class="toolbar" method="get" action="/backend/module.php">
    <input type="hidden" name="m" value="<?php echo e($mod); ?>">
    <?php if (!empty($schema['tabs'])): ?><input type="hidden" name="tab" value="<?php echo e($cat_tab); ?>"><?php endif; ?>
    <input type="text" name="kw" value="<?php echo e($kw); ?>" placeholder="搜索关键词..." class="toolbar-search">
    <?php if (!empty($schema['category'])): ?>
    <select name="category">
      <option value="">全部分类</option>
      <?php foreach ($cats as $c): ?><option value="<?php echo e($c['category']); ?>"<?php echo $cat === $c['category'] ? ' selected' : ''; ?>><?php echo e($c['category']); ?></option><?php endforeach; ?>
    </select>
    <?php endif; ?>
    <select name="status">
      <option value="all">全部状态</option>
      <?php if (!empty($schema['status_text'])): ?>
        <?php foreach ($schema['status_text'] as $k => $v): ?><option value="<?php echo (int)$k; ?>"<?php echo (string)$status_filter === (string)$k ? ' selected' : ''; ?>><?php echo e($v); ?></option><?php endforeach; ?>
      <?php else: ?>
        <option value="1"<?php echo $status_filter === '1' ? ' selected' : ''; ?>>显示 / 已审核</option>
        <option value="0"<?php echo $status_filter === '0' ? ' selected' : ''; ?>>隐藏 / 待审核</option>
      <?php endif; ?>
    </select>
    <button type="submit" class="btn-secondary">筛选</button>
    <a href="<?php echo e($base_q); ?>" class="btn-link">重置</a>
    <span class="toolbar-count">共 <?php echo (int)$total; ?> 条</span>
  </form>

  <div class="table-wrap">
    <table class="data-table">
      <thead><tr>
        <?php foreach ($schema['columns'] as $col): ?><th><?php echo e($col['label']); ?></th><?php endforeach; ?>
        <th style="width:160px">操作</th>
      </tr></thead>
      <tbody>
      <?php if (!$rows): ?><tr><td colspan="<?php echo count($schema['columns']) + 1; ?>" class="empty">暂无数据</td></tr><?php endif; ?>
      <?php foreach ($rows as $r): ?>
      <tr>
        <?php foreach ($schema['columns'] as $col):
          $k = $col['key']; $v = $r[$k] ?? ''; $t = $col['type'] ?? '';
        ?>
        <td>
          <?php if ($t === 'thumb'): ?>
            <?php if ($v): ?><img class="row-thumb" src="<?php echo e($v); ?>" alt=""><?php else: ?><span class="no-thumb">无图</span><?php endif; ?>
          <?php elseif ($t === 'status'): ?>
            <button class="status-toggle<?php echo (int)$v ? ' on' : ''; ?>" data-toggle-status="<?php echo (int)$r['id']; ?>" data-status="<?php echo (int)$v ? 0 : 1; ?>" title="点击切换状态"><i></i><?php echo (int)$v ? ($mod === 'reviews' ? '已通过' : '显示') : ($mod === 'reviews' ? '待审核' : '隐藏'); ?></button>
          <?php elseif ($t === 'biz_status'):
            $txt = $schema['status_text'][(int)$v] ?? '待处理';
            echo '<span class="pill pill-' . (int)$v . '">' . e($txt) . '</span>';
          ?>
          <?php elseif ($t === 'badge'): ?>
            <span class="tag-badge"><?php echo e($v ?: '-'); ?></span>
          <?php elseif ($t === 'map'): ?>
            <?php echo e(($col['options'][$v] ?? $v) ?: '-'); ?>
          <?php elseif ($t === 'stars'): ?>
            <span class="stars"><?php echo str_repeat('★', (int)$v); ?></span>
          <?php elseif ($t === 'cut'): ?>
            <?php echo e(cut_str($v, 48)); ?>
          <?php elseif ($t === 'file'): ?>
            <?php echo $v ? '<a href="' . e($v) . '" target="_blank">下载</a>' : '无'; ?>
          <?php elseif ($t === 'sort'): ?>
            <input type="number" class="sort-input" value="<?php echo e($v); ?>" data-sort-id="<?php echo (int)$r['id']; ?>" title="修改排序">
          <?php else: ?>
            <?php echo e($v !== '' && $v !== null ? $v : '-'); ?>
          <?php endif; ?>
        </td>
        <?php endforeach; ?>
        <td class="ops">
          <?php if (!empty($schema['business'])): ?>
            <button class="op-btn" data-view-row="<?php echo (int)$r['id']; ?>">详情</button>
            <select class="biz-status-select" data-biz-status="<?php echo (int)$r['id']; ?>">
              <?php foreach (($schema['status_text'] ?? array(0=>'未处理',1=>'已处理')) as $k => $v): ?>
              <option value="<?php echo (int)$k; ?>"<?php echo (int)$k === (int)$r['status'] ? ' selected' : ''; ?>><?php echo e($v); ?></option>
              <?php endforeach; ?>
            </select>
          <?php else: ?>
            <button class="op-btn" data-edit-row="<?php echo (int)$r['id']; ?>">编辑</button>
          <?php endif; ?>
          <button class="op-btn danger" data-del-row="<?php echo (int)$r['id']; ?>">删除</button>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="admin-pagination"><?php echo admin_pagination($page, $total, $per, $qs); ?></div>
</div>

<!-- 编辑弹窗 -->
<div class="admin-modal" id="editModal">
  <div class="admin-modal-mask" data-close-modal></div>
  <div class="admin-modal-box">
    <div class="admin-modal-head"><h3 id="editModalTitle">编辑</h3><button data-close-modal>×</button></div>
    <form id="editForm" class="admin-form-grid">
      <input type="hidden" name="id" value="0">
      <input type="hidden" name="module" id="editModule" value="">
      <?php if ($mod === 'reviews'): ?><input type="hidden" name="category" value="<?php echo e($cat_tab); ?>"><?php endif; ?>
      <div id="editFields"></div>
      <div class="form-actions"><button type="button" class="btn-secondary" data-close-modal>取消</button><button type="submit" class="btn-primary">保存</button></div>
    </form>
  </div>
</div>

<!-- 详情弹窗 -->
<div class="admin-modal" id="viewModal">
  <div class="admin-modal-mask" data-close-view></div>
  <div class="admin-modal-box">
    <div class="admin-modal-head"><h3>详细信息</h3><button data-close-view>×</button></div>
    <div id="viewContent" class="view-detail"></div>
  </div>
</div>

<script>
window.ADMIN_MODULE = <?php echo json_encode($mod, JSON_UNESCAPED_UNICODE); ?>;
window.ADMIN_FIELDS = <?php echo json_encode($schema['fields'], JSON_UNESCAPED_UNICODE); ?>;
window.ADMIN_ROWS = <?php echo json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
window.ADMIN_DOCTORS = <?php echo json_encode($doctors, JSON_UNESCAPED_UNICODE); ?>;
window.ADMIN_BUSINESS = <?php echo !empty($schema['business']) ? 'true' : 'false'; ?>;
window.ADMIN_CAT_TAB = <?php echo json_encode($cat_tab, JSON_UNESCAPED_UNICODE); ?>;
</script>
<?php include __DIR__ . '/footer.php'; ?>

<?php
function admin_pagination($page, $total, $per, $baseUrl) {
    $pages = max(1, (int)ceil($total / $per));
    if ($pages <= 1) return '';
    $sep = strpos($baseUrl, '?') === false ? '?' : '&';
    $h = '<a href="' . e($baseUrl . $sep . 'page=' . max(1, $page - 1)) . '">上一页</a>';
    for ($i = 1; $i <= $pages; $i++) {
        $h .= '<a href="' . e($baseUrl . $sep . 'page=' . $i) . '"' . ($i === $page ? ' class="on"' : '') . '>' . $i . '</a>';
    }
    $h .= '<a href="' . e($baseUrl . $sep . 'page=' . min($pages, $page + 1)) . '">下一页</a>';
    return $h;
}
