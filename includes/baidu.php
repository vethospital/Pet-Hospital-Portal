<?php
/**
 * 百度收录主动推送（百度搜索资源平台 API）
 * 普通收录：http://data.zz.baidu.com/urls?site=xxx&token=xxx
 * 快速收录：在普通收录地址后追加 &type=daily（需站点已开通快速收录权益）
 */

/** 自动检测当前访问站点根地址（协议 + 域名，去端口与尾斜杠） */
function baidu_detect_site() {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $host = preg_replace('/:\d+$/', '', $host);
    return $scheme . '://' . $host;
}

/** 规范化站点根地址：去尾斜杠；仅填域名时自动补协议 */
function baidu_normalize_site($site) {
    $site = trim((string)$site);
    if ($site === '') $site = baidu_detect_site();
    if (!preg_match('#^https?://#i', $site)) $site = 'http://' . $site;
    return rtrim($site, '/');
}

/** 读取百度推送配置（含默认值，实时读库避免静态缓存） */
function baidu_get_config() {
    $vals = array();
    try {
        foreach (fetch_all("SELECT cfg_key, cfg_value FROM site_config WHERE cfg_group='baidu'") as $r) {
            $vals[$r['cfg_key']] = $r['cfg_value'];
        }
    } catch (Exception $e) {}
    return array(
        'site'    => baidu_normalize_site(isset($vals['baidu_site']) && $vals['baidu_site'] !== '' ? $vals['baidu_site'] : baidu_detect_site()),
        'token'   => isset($vals['baidu_token']) ? trim($vals['baidu_token']) : '',
        'type'    => (isset($vals['baidu_type']) && $vals['baidu_type'] === 'daily') ? 'daily' : 'normal',
        'auto'    => (isset($vals['baidu_auto']) && (string)$vals['baidu_auto'] === '1') ? '1' : '0',
        'sitemap' => (isset($vals['baidu_sitemap_auto']) && (string)$vals['baidu_sitemap_auto'] === '1') ? '1' : '0',
    );
}

/** 保存配置到 site_config（不存在的键自动插入） */
function baidu_save_config($cfg) {
    $map = array(
        'baidu_site'         => isset($cfg['site']) ? baidu_normalize_site($cfg['site']) : baidu_detect_site(),
        'baidu_token'        => isset($cfg['token']) ? trim($cfg['token']) : '',
        'baidu_type'         => (isset($cfg['type']) && $cfg['type'] === 'daily') ? 'daily' : 'normal',
        'baidu_auto'         => !empty($cfg['auto']) ? '1' : '0',
        'baidu_sitemap_auto' => !empty($cfg['sitemap']) ? '1' : '0',
    );
    $sort = 201;
    $stmt = db()->prepare('INSERT INTO site_config (cfg_key, cfg_value, cfg_group, sort) VALUES (?, ?, \'baidu\', ?) ON DUPLICATE KEY UPDATE cfg_value = VALUES(cfg_value)');
    foreach ($map as $k => $v) {
        $stmt->execute(array($k, $v, $sort));
        $sort++;
    }
    baidu_sync_robots($map['baidu_site']);
}

/** 同步根目录 robots.txt 中的 Sitemap 地址（保留已有自定义规则，文件不存在则创建默认内容） */
function baidu_sync_robots($site = '') {
    $site = baidu_normalize_site($site);
    $file = ROOT_PATH . '/robots.txt';
    $content = is_file($file) ? @file_get_contents($file) : '';
    if ($content === false || trim($content) === '') {
        $content = "# robots.txt\nUser-agent: *\nAllow: /\nDisallow: /backend/\nDisallow: /admin/\nDisallow: /api.php\n";
    }
    $lines = preg_split('/\r\n|\r|\n/', str_replace("\xEF\xBB\xBF", '', $content));
    $kept = array();
    foreach ($lines as $line) {
        if (preg_match('/^\s*Sitemap\s*:/i', $line)) continue;
        $kept[] = rtrim($line);
    }
    while (!empty($kept) && end($kept) === '') array_pop($kept);
    $kept[] = '';
    $kept[] = 'Sitemap: ' . $site . '/sitemap.xml';
    @file_put_contents($file, implode("\r\n", $kept) . "\r\n", LOCK_EX);
}

/** 收集前台相对路径（基于伪静态 URL） */
function baidu_collect_paths($scope = 'all') {
    $paths = array();
    if ($scope === 'all' || $scope === 'column') {
        foreach (seo_pages() as $p) {
            if (!empty($p['path'])) $paths[] = $p['path'];
        }
    }
    if ($scope === 'all' || $scope === 'detail') {
        $map = array('services' => 'service', 'cases' => 'case', 'doctors' => 'doctor', 'news' => 'news');
        foreach ($map as $table => $type) {
            try {
                foreach (fetch_all("SELECT id FROM `$table` WHERE status=1 ORDER BY id DESC") as $r) {
                    $paths[] = detail_url($type, (int)$r['id']);
                }
            } catch (Exception $e) {}
        }
    }
    $out = array();
    foreach ($paths as $p) {
        if ($p === '' || $p === null) continue;
        $out[$p] = $p;
    }
    return array_values($out);
}

/** 组装完整绝对 URL 列表（去重、校验格式） */
function baidu_full_urls($paths, $site) {
    $site = baidu_normalize_site($site);
    $out = array();
    foreach ((array)$paths as $p) {
        $p = trim((string)$p);
        if ($p === '') continue;
        $u = preg_match('#^https?://#i', $p) ? $p : ($site . '/' . ltrim($p, '/'));
        if (preg_match('#^https?://[^\s"<>]+$#i', $u)) $out[$u] = $u;
    }
    return array_values($out);
}

/** 推送日志路径与读写（存 uploads/baidu_push_logs.json，无需建表） */
function baidu_log_file() {
    $dir = defined('UPLOAD_PATH') ? UPLOAD_PATH : (ROOT_PATH . '/uploads');
    return $dir . '/baidu_push_logs.json';
}

function baidu_get_logs() {
    $f = baidu_log_file();
    if (!is_file($f)) return array();
    $data = json_decode((string)file_get_contents($f), true);
    return is_array($data) ? $data : array();
}

function baidu_add_log($entry) {
    $logs = baidu_get_logs();
    array_unshift($logs, $entry);
    if (count($logs) > 50) $logs = array_slice($logs, 0, 50);
    @file_put_contents(baidu_log_file(), json_encode($logs, JSON_UNESCAPED_UNICODE), LOCK_EX);
}

function baidu_clear_logs() {
    @file_put_contents(baidu_log_file(), '[]', LOCK_EX);
}

/** 百度常见错误码/信息中文化辅助 */
function baidu_error_hint($msg, $code = 0) {
    $map = array(
        'site error'                        => '站点未在百度搜索资源平台验证，或推送域名与验证站点不一致',
        'site init fail'                    => '站点域名未在百度搜索资源平台验证，或验证域名与填写站点不一致',
        'token is not valid'                => '准入密钥 token 错误，请核对资源平台 API 推送页面的 token',
        'over quota'                        => '已超过今日推送配额，请明日再试（重复推送旧链接会占用配额）',
        'empty content'                     => '推送内容为空',
        'only 2000 urls are allowed once'   => '单次最多提交 2000 条 URL',
        'not found'                         => '接口地址错误（404）',
        'internal error, please try later'  => '百度服务器暂时异常，请稍后重试',
    );
    $lower = strtolower((string)$msg);
    foreach ($map as $k => $cn) {
        if (stripos($lower, $k) !== false) return $cn . '（' . $msg . '）';
    }
    return (string)$msg;
}

/**
 * 执行百度主动推送（自动按 2000 条/批分批提交）
 * 返回 array('ok'=>bool, 'success'=>int, 'remain'=>int|null, 'submitted'=>int, 'message'=>string, 'not_same_site'=>array, 'not_valid'=>array)
 */
function baidu_push_urls($urls, $cfgOverride = null, $mode = 'manual') {
    @set_time_limit(120);
    $cfg = baidu_get_config();
    if (is_array($cfgOverride)) {
        if (isset($cfgOverride['site']) && trim($cfgOverride['site']) !== '') $cfg['site'] = baidu_normalize_site($cfgOverride['site']);
        if (isset($cfgOverride['token'])) $cfg['token'] = trim($cfgOverride['token']);
        if (isset($cfgOverride['type']) && $cfgOverride['type'] === 'daily') $cfg['type'] = 'daily';
        elseif (isset($cfgOverride['type']) && $cfgOverride['type'] === 'normal') $cfg['type'] = 'normal';
    }
    $site = baidu_normalize_site($cfg['site']);
    $token = trim($cfg['token']);
    if ($token === '') {
        return array('ok' => false, 'success' => 0, 'remain' => null, 'submitted' => 0, 'message' => '请先填写并保存百度推送准入密钥 token');
    }
    $urls = baidu_full_urls($urls, $site);
    if (empty($urls)) {
        return array('ok' => false, 'success' => 0, 'remain' => null, 'submitted' => 0, 'message' => '没有可推送的有效 URL，请检查输入');
    }

    // 百度接口的 site 参数仅接受域名（如 www.example.com，不带 http:// 协议头），否则报 site init fail
    $apiSite = parse_url($site, PHP_URL_HOST) ?: preg_replace('#^https?://#i', '', $site);
    $api = 'http://data.zz.baidu.com/urls?site=' . urlencode($apiSite) . '&token=' . urlencode($token);
    if ($cfg['type'] === 'daily') $api .= '&type=daily';

    $batches = array_chunk($urls, 2000);
    $totalSuccess = 0;
    $lastRemain = null;
    $allNotSame = array();
    $allNotValid = array();
    $errors = array();
    $httpLast = 0;

    foreach ($batches as $batch) {
        $body = implode("\n", $batch);
        if (!function_exists('curl_init')) {
            $errors[] = '服务器未启用 PHP cURL 扩展，无法推送';
            break;
        }
        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL            => $api,
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_HTTPHEADER     => array('Content-Type: text/plain; charset=utf-8'),
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (compatible; BaiduPushClient/1.0)',
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_TIMEOUT        => 25,
        ));
        $raw = curl_exec($ch);
        $httpLast = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($raw === false) {
            $errors[] = '网络请求失败：' . ($curlErr ?: '无法连接 data.zz.baidu.com');
            continue;
        }
        $data = json_decode($raw, true);
        if (!is_array($data)) {
            $errors[] = '百度接口返回异常（HTTP ' . $httpLast . '）：' . cut_str(trim(strip_tags((string)$raw)), 120, '');
            continue;
        }
        if (isset($data['error']) || $httpLast >= 400 || isset($data['message'])) {
            $msg = isset($data['message']) ? $data['message'] : '推送失败';
            $errCode = isset($data['error']) ? (int)$data['error'] : $httpLast;
            $errors[] = 'HTTP ' . $httpLast . ' ' . baidu_error_hint($msg, $errCode);
        }
        if (isset($data['success'])) $totalSuccess += (int)$data['success'];
        if (isset($data['remain'])) $lastRemain = (int)$data['remain'];
        if (!empty($data['not_same_site']) && is_array($data['not_same_site'])) $allNotSame = array_merge($allNotSame, $data['not_same_site']);
        if (!empty($data['not_valid']) && is_array($data['not_valid'])) $allNotValid = array_merge($allNotValid, $data['not_valid']);
    }

    $allNotSame = array_values(array_unique($allNotSame));
    $allNotValid = array_values(array_unique($allNotValid));
    $submitted = count($urls);
    $ok = empty($errors);

    if ($ok) {
        $modeLabel = ($cfg['type'] === 'daily') ? '快速收录' : '普通收录';
        $msg = '提交 ' . $submitted . ' 条，百度受理 ' . $totalSuccess . ' 条（' . $modeLabel . '）'
            . ($lastRemain !== null ? '，今日剩余配额 ' . $lastRemain . ' 条' : '');
        if (!empty($allNotSame)) $msg .= '；' . count($allNotSame) . ' 条因非本站 URL 被跳过';
        if (!empty($allNotValid)) $msg .= '；' . count($allNotValid) . ' 条 URL 不合法';
    } else {
        $msg = implode('；', $errors);
        if ($totalSuccess > 0) $msg .= '（其中成功受理 ' . $totalSuccess . ' 条）';
    }

    baidu_add_log(array(
        'time'    => date('Y-m-d H:i:s'),
        'mode'    => $mode,
        'type'    => $cfg['type'],
        'count'   => $submitted,
        'success' => $totalSuccess,
        'remain'  => $lastRemain,
        'ok'      => $ok ? 1 : 0,
        'message' => $msg,
        'sample'  => implode("\n", array_slice($urls, 0, 3)),
    ));

    return array(
        'ok'            => $ok,
        'success'       => $totalSuccess,
        'remain'        => $lastRemain,
        'submitted'     => $submitted,
        'message'       => $msg,
        'not_same_site' => $allNotSame,
        'not_valid'     => $allNotValid,
    );
}

/** 生成站点根目录 sitemap.xml */
function baidu_generate_sitemap($site = '') {
    $cfg = baidu_get_config();
    if ($site === '') $site = $cfg['site'];
    $site = baidu_normalize_site($site);
    $paths = baidu_collect_paths('all');
    $today = date('Y-m-d');
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($paths as $p) {
        $loc = htmlspecialchars($site . '/' . ltrim($p, '/'), ENT_XML1, 'UTF-8');
        if ($p === '/') $loc = htmlspecialchars($site . '/', ENT_XML1, 'UTF-8');
        $pri = ($p === '/') ? '1.0' : (substr($p, -5) === '.html' && substr_count($p, '/') === 1 ? '0.8' : '0.6');
        $xml .= "  <url>\n    <loc>{$loc}</loc>\n    <lastmod>{$today}</lastmod>\n    <changefreq>weekly</changefreq>\n    <priority>{$pri}</priority>\n  </url>\n";
    }
    $xml .= '</urlset>' . "\n";
    $file = ROOT_PATH . '/sitemap.xml';
    $ok = @file_put_contents($file, $xml, LOCK_EX);
    if ($ok === false) return array('ok' => false, 'count' => 0, 'message' => 'sitemap.xml 写入失败，请检查网站根目录写入权限');
    baidu_sync_robots($site);
    return array('ok' => true, 'count' => count($paths), 'file' => $file, 'message' => 'sitemap.xml 生成成功，共 ' . count($paths) . ' 条链接');
}

/** 后台保存/上架内容后自动触发：返回追加到提示消息后的文字 */
function baidu_auto_after_save($mod, $id, $isStatusOne = true) {
    $map = array('services' => 'service', 'cases' => 'case', 'doctors' => 'doctor', 'news' => 'news');
    if (!isset($map[$mod]) || (int)$id <= 0) return '';
    $cfg = baidu_get_config();
    $notes = array();
    if ($cfg['auto'] === '1' && $isStatusOne) {
        if ($cfg['token'] === '') {
            $notes[] = '百度自动推送未生效：未配置 token';
        } else {
            $url = $cfg['site'] . detail_url($map[$mod], (int)$id);
            $res = baidu_push_urls(array($url), null, 'auto');
            $notes[] = $res['ok'] ? ('已自动推送百度（成功 ' . $res['success'] . ' 条）') : ('百度自动推送失败：' . $res['message']);
        }
    }
    if ($cfg['sitemap'] === '1') {
        $sm = baidu_generate_sitemap($cfg['site']);
        if (!$sm['ok']) $notes[] = $sm['message'];
    }
    return implode('；', $notes);
}
