<?php
/**
 * AI 智能客服 · DeepSeek 服务端核心库
 * API Key 仅保存在后台 site_config，绝不下发到前端。
 */

/** 读取 AI 客服配置 */
function ai_get_config() {
    $vals = array();
    try {
        foreach (fetch_all("SELECT cfg_key, cfg_value FROM site_config WHERE cfg_group='ai'") as $r) {
            $vals[$r['cfg_key']] = $r['cfg_value'];
        }
    } catch (Exception $e) {}
    return array(
        'enabled'     => isset($vals['ai_enabled']) && (string)$vals['ai_enabled'] === '1',
        'api_key'     => isset($vals['ai_api_key']) ? trim((string)$vals['ai_api_key']) : '',
        'api_base'    => isset($vals['ai_base_url']) && trim((string)$vals['ai_base_url']) !== '' ? rtrim(trim((string)$vals['ai_base_url']), '/') : 'https://api.deepseek.com',
        'model'       => isset($vals['ai_model']) && trim((string)$vals['ai_model']) !== '' ? trim((string)$vals['ai_model']) : 'deepseek-chat',
        'temperature' => isset($vals['ai_temperature']) && is_numeric($vals['ai_temperature']) ? max(0, min(1, (float)$vals['ai_temperature'])) : 0.6,
        'prompt'      => isset($vals['ai_prompt']) ? trim((string)$vals['ai_prompt']) : '',
        'welcome'     => isset($vals['ai_welcome']) && trim((string)$vals['ai_welcome']) !== '' ? trim((string)$vals['ai_welcome']) : '您好，我是 ' . cfg('site_name') . ' AI 助理，7×24 在线为您解答，无需登录。',
    );
}

/** 保存 AI 客服配置（空 key 表示保留原密钥） */
function ai_save_config($cfg) {
    $old = ai_get_config();
    $key = isset($cfg['api_key']) ? trim((string)$cfg['api_key']) : '';
    if ($key === '' || $key === ai_mask_key($old['api_key'])) $key = $old['api_key'];
    $map = array(
        'ai_enabled'     => !empty($cfg['enabled']) && (string)$cfg['enabled'] === '1' ? '1' : '0',
        'ai_api_key'     => $key,
        'ai_base_url'    => isset($cfg['api_base']) && trim((string)$cfg['api_base']) !== '' ? rtrim(trim((string)$cfg['api_base']), '/') : 'https://api.deepseek.com',
        'ai_model'       => isset($cfg['model']) && trim((string)$cfg['model']) !== '' ? trim((string)$cfg['model']) : 'deepseek-chat',
        'ai_temperature' => isset($cfg['temperature']) && is_numeric($cfg['temperature']) ? number_format(max(0, min(1, (float)$cfg['temperature'])), 1) : '0.6',
        'ai_prompt'      => isset($cfg['prompt']) ? trim((string)$cfg['prompt']) : '',
        'ai_welcome'     => isset($cfg['welcome']) ? trim((string)$cfg['welcome']) : '',
    );
    $sort = 301;
    $stmt = db()->prepare("INSERT INTO site_config (cfg_key, cfg_value, cfg_group, sort) VALUES (?, ?, 'ai', ?) ON DUPLICATE KEY UPDATE cfg_value = VALUES(cfg_value)");
    foreach ($map as $k => $v) {
        $stmt->execute(array($k, $v, $sort));
        $sort++;
    }
}

/** 后台展示用密钥脱敏 */
function ai_mask_key($key) {
    $key = trim((string)$key);
    if ($key === '') return '';
    if (strlen($key) <= 10) return substr($key, 0, 3) . '****';
    return substr($key, 0, 6) . '****' . substr($key, -4);
}

/** 自动生成包含本站真实信息的系统提示词 */
function ai_system_prompt($cfg = null) {
    if ($cfg === null) $cfg = ai_get_config();
    if ($cfg['prompt'] !== '') return $cfg['prompt'];
    $site    = cfg('site_name');
    $phone   = cfg('phone');
    $emerg   = cfg('emergency_phone') ?: $phone;
    $hours   = cfg('business_hours');
    $shours  = cfg('service_hours');
    $addr    = cfg('address');
    $email   = cfg('email');
    $wechat  = cfg('wechat');

    $services = array();
    foreach (fetch_all('SELECT title,price FROM services WHERE status=1 ORDER BY sort ASC, id ASC LIMIT 12') as $s) {
        $services[] = $s['title'] . '（' . ($s['price'] ?: '到院评估') . '）';
    }
    $doctors = array();
    foreach (fetch_all('SELECT name,title,specialty FROM doctors WHERE status=1 ORDER BY sort ASC, id ASC LIMIT 8') as $d) {
        $doctors[] = $d['name'] . '（' . $d['title'] . '，擅长：' . $d['specialty'] . '）';
    }

    $lines = array(
        '你是「' . $site . '」官网的在线智能客服，面向养宠用户提供服务咨询，无需登录即可对话。',
        '请用简洁、亲切的简体中文回答，一般控制在 150 字以内，必要时可分点；不要编造本站未提供的价格、地址或承诺。',
        '【本站信息】',
        '服务热线：' . $phone . '；24 小时急诊：' . $emerg,
        '门诊时间：' . $hours . '；热线服务时间：' . $shours,
        '地址：' . $addr,
        '邮箱：' . $email . ($wechat ? '；微信号：' . $wechat : ''),
        '【服务项目与参考价】' . ($services ? implode('、', $services) : '请查看服务项目页面'),
        '【医师团队】' . ($doctors ? implode('、', $doctors) : '请查看医生风采页面'),
        '【站内页面】预约挂号（可引导点击「立即预约挂号」按钮）、服务项目、宠物殡葬、疫苗计算器、专家案例、医生风采、客户评价、人才招聘、联系我们、在线留言、新闻资讯、关于我们。回复中提及站内页面时，请直接写出上述中文页面名称（如「宠物殡葬」「在线留言」），系统会自动转为可点击链接；不要输出 .html 路径或网址。',
        '【边界】仅做信息咨询与导诊，不替代执业兽医诊断；遇急症（中毒、外伤、呼吸困难、大出血等）必须第一时间提示拨打急诊电话 ' . $emerg . ' 并到院；不讨论政治、违法或无关话题，遇到无关问题礼貌引导回宠物诊疗服务。',
    );
    return implode("\n", $lines);
}

/** 获取可用的 CA 根证书包（优先项目自带的官方证书，避免 Windows PHP 证书库过旧导致 SSL 报错） */
function ai_ca_bundle() {
    $local = __DIR__ . '/cacert.pem';
    if (is_file($local) && is_readable($local)) return $local;
    foreach (array(ini_get('curl.cainfo'), ini_get('openssl.cafile')) as $p) {
        if ($p && is_file($p) && is_readable($p)) return $p;
    }
    return '';
}

/** 调用 DeepSeek Chat Completions（OpenAI 兼容接口） */
function ai_chat($message, $history = array(), $override = array()) {
    $cfg = ai_get_config();
    $api_key = isset($override['api_key']) && $override['api_key'] !== '' ? trim($override['api_key']) : $cfg['api_key'];
    $model   = isset($override['model']) && $override['model'] !== '' ? trim($override['model']) : $cfg['model'];
    $base    = isset($override['api_base']) && $override['api_base'] !== '' ? rtrim(trim($override['api_base']), '/') : $cfg['api_base'];
    $temp    = isset($override['temperature']) && is_numeric($override['temperature']) ? (float)$override['temperature'] : $cfg['temperature'];

    if ($api_key === '') {
        return array('ok' => false, 'msg' => '尚未在后台填写 DeepSeek API Key', 'code' => 'no_key');
    }
    if (!function_exists('curl_init')) {
        return array('ok' => false, 'msg' => '服务器未启用 PHP cURL 扩展', 'code' => 'no_curl');
    }

    $messages = array(array('role' => 'system', 'content' => ai_system_prompt($cfg)));
    if (is_array($history)) {
        foreach (array_slice($history, -8) as $h) {
            if (!is_array($h) || !isset($h['role'], $h['content'])) continue;
            $role = $h['role'] === 'assistant' ? 'assistant' : 'user';
            $content = trim((string)$h['content']);
            if ($content === '') continue;
            $messages[] = array('role' => $role, 'content' => mb_substr($content, 0, 500, 'UTF-8'));
        }
    }
    $messages[] = array('role' => 'user', 'content' => mb_substr(trim((string)$message), 0, 500, 'UTF-8'));

    $payload = array(
        'model'       => $model,
        'messages'    => $messages,
        'temperature' => $temp,
        'max_tokens'  => 600,
        'stream'      => false,
    );
    $url = $base . '/chat/completions';
    $ch = curl_init();
    $opts = array(
        CURLOPT_URL            => $url,
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_HTTPHEADER     => array(
            'Content-Type: application/json',
            'Authorization: Bearer ' . $api_key,
            'Accept: application/json',
        ),
        CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_USERAGENT      => 'PetHospitalAIChat/1.0',
    );
    $ca = ai_ca_bundle();
    if ($ca !== '') $opts[CURLOPT_CAINFO] = $ca;
    curl_setopt_array($ch, $opts);
    $raw = curl_exec($ch);
    $http = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err  = curl_error($ch);
    curl_close($ch);

    if ($raw === false) {
        $reason = $err ?: '网络不可达';
        if (stripos($reason, 'SSL certificate') !== false || stripos($reason, 'certificate verify') !== false) {
            $reason = '服务器 SSL 证书校验失败，请确认 includes/cacert.pem 存在或 php.ini 已配置 curl.cainfo';
        }
        return array('ok' => false, 'msg' => '连接 DeepSeek 失败：' . $reason, 'code' => 'network');
    }
    $data = json_decode($raw, true);
    if (!is_array($data)) {
        return array('ok' => false, 'msg' => 'DeepSeek 返回格式异常（HTTP ' . $http . '）', 'code' => 'bad_response');
    }
    if ($http >= 400 || isset($data['error'])) {
        $apiMsg = isset($data['error']['message']) ? (string)$data['error']['message'] : (isset($data['message']) ? (string)$data['message'] : '');
        $hint = 'DeepSeek 接口错误（HTTP ' . $http . '）';
        if ($http === 401) $hint = 'DeepSeek API Key 无效或已过期，请在后台「AI 智能客服」重新填写';
        elseif ($http === 402) $hint = 'DeepSeek 账户余额不足，请充值后重试';
        elseif ($http === 404) $hint = '接口地址或模型名称不正确，请检查后台配置';
        elseif ($http === 429) $hint = '请求过于频繁或额度受限，请稍后再试';
        if ($apiMsg !== '' && $http >= 500) $hint .= '：' . mb_substr($apiMsg, 0, 120, 'UTF-8');
        return array('ok' => false, 'msg' => $hint, 'code' => 'api_error');
    }
    $reply = isset($data['choices'][0]['message']['content']) ? trim((string)$data['choices'][0]['message']['content']) : '';
    if ($reply === '') {
        return array('ok' => false, 'msg' => 'DeepSeek 未返回有效回复内容', 'code' => 'empty_reply');
    }
    return array('ok' => true, 'reply' => $reply, 'model' => $model, 'code' => 'ok');
}
