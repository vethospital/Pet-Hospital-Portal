<?php
/**
 * 前台提交消息提醒：SMTP 邮件 + 阿里云 / 腾讯云短信
 * 所有发送失败都不会影响前台正常提交，失败原因会写入 notify_logs 表。
 */

function notify_esc($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function notify_parse_list($raw) {
    $out = array();
    foreach (preg_split('/[\s,;，；]+/', (string)$raw) as $item) {
        $item = trim($item);
        if ($item !== '' && !in_array($item, $out, true)) $out[] = $item;
    }
    return $out;
}

/** 写入提醒发送日志（表不存在时静默跳过） */
function notify_log($event, $channel, $target, $ok, $error = '') {
    try {
        db_insert('notify_logs', array(
            'event'      => cut_str($event, 30, ''),
            'channel'    => $channel,
            'target'     => cut_str($target, 240, ''),
            'status'     => $ok ? 1 : 0,
            'error'      => cut_str($error, 480, ''),
        ));
    } catch (Exception $e) {
        // 忽略日志写入异常
    }
}

function notify_event_names() {
    return array(
        'appointment' => '在线预约',
        'message'     => '留言咨询',
        'review'      => '客户评价',
        'application' => '简历投递',
        'test'        => '测试消息',
    );
}

function notify_event_label($event) {
    $names = notify_event_names();
    return isset($names[$event]) ? $names[$event] : '官网消息';
}

/** 将事件数据整理为「字段 => 值」列表 */
function notify_event_rows($event, $data) {
    $map = array(
        'appointment' => array(
            'name' => '称呼', 'phone' => '联系电话', 'pet_name' => '爱宠昵称', 'pet_type' => '宠物类型',
            'pet_weight' => '体重（斤）', 'estimate_price' => '预估价格（元）', 'service_name' => '预约服务 / 套餐',
            'appointment_date' => '预约日期', 'appointment_time' => '预约时段', 'message' => '备注说明',
        ),
        'message' => array(
            'name' => '称呼', 'phone' => '联系电话', 'email' => '电子邮箱', 'subject' => '留言主题', 'content' => '留言内容',
        ),
        'review' => array(
            'customer_name' => '称呼', 'pet_name' => '爱宠昵称', 'category' => '评价归属', 'rating' => '评分',
            'tag' => '印象标签', 'content' => '评价内容',
        ),
        'application' => array(
            'name' => '称呼', 'phone' => '联系电话', 'email' => '电子邮箱', 'job_title' => '应聘岗位',
            'resume_file' => '简历附件', 'note' => '个人说明',
        ),
        'test' => array('content' => '测试内容'),
    );
    $fields = isset($map[$event]) ? $map[$event] : $map['test'];
    $rows = array();
    foreach ($fields as $key => $label) {
        $val = isset($data[$key]) ? trim((string)$data[$key]) : '';
        if ($event === 'review' && $key === 'category') {
            $val = $val === 'cremation' ? '殡葬评价（宠物殡葬页）' : '综合好评（客户评价页）';
        }
        if ($val === '') continue;
        $rows[$label] = $val;
    }
    return $rows;
}

/** 生成简短短信内容（单变量 content） */
function notify_sms_summary($event, $rows) {
    $label = notify_event_label($event);
    $parts = array();
    if ($event === 'test') {
        $text = '官网消息提醒测试：配置正常，提交线索后将第一时间通知您。';
        return $text;
    }
    foreach ($rows as $k => $v) {
        if (in_array($k, array('备注说明', '留言内容', '评价内容', '个人说明'), true)) continue;
        $parts[] = $k . '：' . $v;
    }
    $text = '【' . $label . '】' . implode('，', $parts);
    if (mb_strlen($text, 'UTF-8') > 100) $text = mb_substr($text, 0, 99, 'UTF-8') . '…';
    return $text;
}

/** 生成邮件 HTML */
function notify_email_html($event, $rows) {
    $label = notify_event_label($event);
    $h = '<div style="margin:0;padding:24px;background:#F3F8FE;font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',\'PingFang SC\',\'Microsoft YaHei\',sans-serif;color:#23384D;">';
    $h .= '<div style="max-width:640px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;border:1px solid #DCEBFA;">';
    $h .= '<div style="padding:20px 24px;background:linear-gradient(120deg,#00296F,#0052D9);color:#fff;">';
    $h .= '<div style="font-size:12px;letter-spacing:1px;opacity:.85;">' . notify_esc(cfg('site_name', '宠物诊所官网')) . ' · 官网消息提醒</div>';
    $h .= '<div style="font-size:20px;font-weight:700;margin-top:6px;">新' . notify_esc($label) . '提醒</div></div>';
    $h .= '<div style="padding:22px 24px;">';
    $h .= '<p style="margin:0 0 16px;font-size:14px;color:#55697F;">前台收到一条新的「' . notify_esc($label) . '」提交，请及时登录后台查看处理。</p>';
    $h .= '<table cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;font-size:14px;">';
    foreach ($rows as $label2 => $val) {
        $h .= '<tr><td style="width:118px;padding:10px 12px;background:#F7FAFD;border:1px solid #E3E6EB;color:#5A7288;vertical-align:top;white-space:nowrap;">' . notify_esc($label2) . '</td>';
        $h .= '<td style="padding:10px 12px;border:1px solid #E3E6EB;color:#1F2329;line-height:1.7;word-break:break-all;">' . nl2br(notify_esc($val)) . '</td></tr>';
    }
    $h .= '</table>';
    $h .= '<p style="margin:18px 0 0;font-size:12px;color:#8AA0B5;">提交时间：' . date('Y-m-d H:i:s') . '　|　此邮件由系统自动发送</p>';
    $h .= '<div style="margin-top:18px;"><a href="' . notify_esc(notify_base_url() . '/backend/index.php') . '" style="display:inline-block;padding:10px 22px;background:#0052D9;color:#fff;border-radius:6px;text-decoration:none;font-size:14px;font-weight:600;">进入后台处理</a></div>';
    $h .= '</div></div></div>';
    return $h;
}

function notify_base_url() {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? '';
    if ($host === '') return '';
    return $scheme . '://' . $host;
}

/* ==================== SMTP 邮件 ==================== */

function notify_smtp_read($fp, $timeout = 8) {
    stream_set_timeout($fp, $timeout);
    $data = '';
    while (($line = fgets($fp, 515)) !== false) {
        $data .= $line;
        if (strlen($line) < 4 || $line[3] !== '-') break;
    }
    return $data;
}

function notify_smtp_cmd($fp, $cmd, $expect, &$err) {
    if ($cmd !== null) fwrite($fp, $cmd . "\r\n");
    $resp = notify_smtp_read($fp);
    $code = substr(ltrim($resp), 0, 3);
    if (!in_array($code, (array)$expect, true)) {
        $err = trim(preg_replace('/\s+/', ' ', strip_tags($resp)));
        return false;
    }
    return true;
}

function notify_mime_header_name($name) {
    return '=?UTF-8?B?' . base64_encode($name) . '?=';
}

function notify_smtp_send($toList, $subject, $text, $html) {
    $host = trim((string)cfg('smtp_host', ''));
    $port = (int)cfg('smtp_port', 465);
    $secure = strtolower(trim((string)cfg('smtp_secure', 'ssl')));
    $user = trim((string)cfg('smtp_user', ''));
    $pass = (string)cfg('smtp_pass', '');
    $from = trim((string)cfg('smtp_from', ''));
    $fromName = trim((string)cfg('smtp_from_name', cfg('site_name', '官网提醒')));
    if ($from === '') $from = $user;
    if ($host === '' || $from === '') return array(false, '未配置 SMTP 服务器或发件邮箱');
    if (!$toList) return array(false, '未配置收件邮箱');
    if (!filter_var($from, FILTER_VALIDATE_EMAIL)) return array(false, '发件邮箱格式不正确');
    foreach ($toList as $t) {
        if (!filter_var($t, FILTER_VALIDATE_EMAIL)) return array(false, '收件邮箱格式不正确：' . $t);
    }
    if (!function_exists('stream_socket_client')) return array(false, '服务器不支持 stream_socket_client');
    if ($port <= 0) $port = ($secure === 'ssl') ? 465 : ($secure === 'tls' ? 587 : 25);

    $remote = ($secure === 'ssl' ? 'ssl://' : 'tcp://') . $host . ':' . $port;
    $ctx = stream_context_create(array(
        'ssl' => array('verify_peer' => false, 'verify_peer_name' => false, 'allow_self_signed' => true),
    ));
    $errno = 0; $errstr = '';
    $fp = @stream_socket_client($remote, $errno, $errstr, 8, STREAM_CLIENT_CONNECT, $ctx);
    if (!$fp) return array(false, '连接 SMTP 失败：' . trim($errstr !== '' ? $errstr : ('错误码 ' . $errno)));

    $err = '';
    $ehloHost = 'localhost';
    if (!empty($_SERVER['SERVER_NAME']) && preg_match('/^[A-Za-z0-9.\-]+$/', $_SERVER['SERVER_NAME'])) $ehloHost = $_SERVER['SERVER_NAME'];
    $ok = notify_smtp_cmd($fp, null, '220', $err)
        && notify_smtp_cmd($fp, 'EHLO ' . $ehloHost, '250', $err);
    if ($ok && $secure === 'tls') {
        $ok = notify_smtp_cmd($fp, 'STARTTLS', '220', $err);
        if ($ok) {
            $crypto = STREAM_CRYPTO_METHOD_TLS_CLIENT;
            if (defined('STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT')) $crypto |= STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT;
            $ok = @stream_socket_enable_crypto($fp, true, $crypto);
            if (!$ok) $err = 'STARTTLS 握手失败';
        }
        if ($ok) $ok = notify_smtp_cmd($fp, 'EHLO ' . $ehloHost, '250', $err);
    }
    if ($ok && $user !== '') {
        $ok = notify_smtp_cmd($fp, 'AUTH LOGIN', '334', $err)
            && notify_smtp_cmd($fp, base64_encode($user), '334', $err)
            && notify_smtp_cmd($fp, base64_encode($pass), '235', $err);
        if (!$ok && $err === '') $err = 'SMTP 认证失败';
    }
    if ($ok) $ok = notify_smtp_cmd($fp, 'MAIL FROM:<' . $from . '>', '250', $err);
    if ($ok) {
        foreach ($toList as $to) {
            if (!notify_smtp_cmd($fp, 'RCPT TO:<' . $to . '>', array('250', '251'), $err)) { $ok = false; break; }
        }
    }
    if ($ok) {
        $ok = notify_smtp_cmd($fp, 'DATA', '354', $err);
        if ($ok) {
            $boundary = '----=_Notify_' . bin2hex(random_bytes(8));
            $domain = substr(strrchr($from, '@'), 1);
            $headers = array(
                'Date: ' . date('r'),
                'From: ' . notify_mime_header_name($fromName) . ' <' . $from . '>',
                'To: ' . implode(', ', $toList),
                'Subject: ' . notify_mime_header_name($subject),
                'Message-ID: <' . bin2hex(random_bytes(8)) . '@' . $domain . '>',
                'MIME-Version: 1.0',
                'Content-Type: multipart/alternative; boundary="' . $boundary . '"',
            );
            $body = '--' . $boundary . "\r\n"
                . "Content-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
                . chunk_split(base64_encode($text), 76, "\r\n") . "\r\n"
                . '--' . $boundary . "\r\n"
                . "Content-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
                . chunk_split(base64_encode($html), 76, "\r\n") . "\r\n"
                . '--' . $boundary . "--\r\n";
            $raw = implode("\r\n", $headers) . "\r\n\r\n" . $body;
            $raw = str_replace("\r\n.", "\r\n..", $raw);
            fwrite($fp, $raw . "\r\n.\r\n");
            $resp = notify_smtp_read($fp);
            if (substr(ltrim($resp), 0, 3) !== '250') {
                $ok = false;
                $err = trim(preg_replace('/\s+/', ' ', strip_tags($resp)));
            }
        }
    }
    if ($ok) @fwrite($fp, "QUIT\r\n");
    @fclose($fp);
    if (!$ok) {
        $errClean = trim(preg_replace('/\s+/', ' ', strip_tags($err)));
        return array(false, '邮件发送失败：' . ($errClean !== '' ? $errClean : '未知错误'));
    }
    return array(true, '邮件发送成功');
}

/* ==================== 短信（阿里云 / 腾讯云） ==================== */

function notify_http_post($url, $body, $headers, $timeout = 8) {
    if (!function_exists('curl_init')) return array(false, 'cURL 扩展未开启');
    $ch = curl_init($url);
    curl_setopt_array($ch, array(
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $body,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_TIMEOUT        => $timeout,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
    ));
    $resp = curl_exec($ch);
    $err  = curl_error($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($resp === false) return array(false, '网络请求失败：' . $err);
    if ($code < 200 || $code >= 300) return array(false, '接口返回 HTTP ' . $code . '：' . cut_str($resp, 160));
    return array(true, $resp);
}

function notify_aliyun_encode($str) {
    return str_replace(array('+', '*', '%7E'), array('%20', '%2A', '~'), rawurlencode($str));
}

function notify_sms_aliyun($phones, $content) {
    $ak = trim((string)cfg('aliyun_access_key_id', ''));
    $secret = trim((string)cfg('aliyun_access_key_secret', ''));
    $sign = trim((string)cfg('aliyun_sms_sign', ''));
    $tpl = trim((string)cfg('aliyun_sms_template_code', ''));
    if ($ak === '' || $secret === '' || $sign === '' || $tpl === '') return array(false, '阿里云短信配置不完整（AccessKey / 签名 / 模板）');
    $params = array(
        'AccessKeyId'      => $ak,
        'Action'           => 'SendSms',
        'Format'           => 'JSON',
        'PhoneNumbers'     => implode(',', $phones),
        'RegionId'         => 'cn-hangzhou',
        'SignName'         => $sign,
        'SignatureMethod'  => 'HMAC-SHA1',
        'SignatureNonce'   => bin2hex(random_bytes(8)),
        'SignatureVersion' => '1.0',
        'TemplateCode'     => $tpl,
        'TemplateParam'    => json_encode(array('content' => $content), JSON_UNESCAPED_UNICODE),
        'Timestamp'        => gmdate('Y-m-d\TH:i:s\Z'),
        'Version'          => '2017-05-25',
    );
    ksort($params);
    $pairs = array();
    foreach ($params as $k => $v) $pairs[] = notify_aliyun_encode($k) . '=' . notify_aliyun_encode($v);
    $canonical = implode('&', $pairs);
    $stringToSign = 'POST&' . notify_aliyun_encode('/') . '&' . notify_aliyun_encode($canonical);
    $signature = base64_encode(hash_hmac('sha1', $stringToSign, $secret . '&', true));
    $body = $canonical . '&Signature=' . notify_aliyun_encode($signature);
    $res = notify_http_post('https://dysmsapi.aliyuncs.com/', $body, array('Content-Type: application/x-www-form-urlencoded'));
    if (!$res[0]) return array(false, $res[1]);
    $json = json_decode($res[1], true);
    if (!is_array($json)) return array(false, '阿里云短信返回格式异常');
    if (($json['Code'] ?? '') === 'OK') return array(true, '短信发送成功');
    return array(false, '阿里云短信失败：' . ($json['Message'] ?? ($json['Code'] ?? '未知错误')));
}

function notify_sms_tencent($phones, $content) {
    $sid = trim((string)cfg('tencent_secret_id', ''));
    $skey = trim((string)cfg('tencent_secret_key', ''));
    $appid = trim((string)cfg('tencent_sms_sdk_app_id', ''));
    $sign = trim((string)cfg('tencent_sms_sign', ''));
    $tpl = trim((string)cfg('tencent_sms_template_id', ''));
    $region = trim((string)cfg('tencent_sms_region', 'ap-guangzhou')) ?: 'ap-guangzhou';
    if ($sid === '' || $skey === '' || $appid === '' || $sign === '' || $tpl === '') return array(false, '腾讯云短信配置不完整（SecretId / SecretKey / SdkAppId / 签名 / 模板）');
    $numbers = array();
    foreach ($phones as $p) {
        $digits = preg_replace('/[^0-9]/', '', $p);
        if ($digits === '') continue;
        if (strpos($digits, '86') !== 0) $digits = '86' . $digits;
        $numbers[] = '+' . $digits;
    }
    if (!$numbers) return array(false, '短信接收手机号格式不正确');
    $payload = json_encode(array(
        'PhoneNumberSet'   => $numbers,
        'SmsSdkAppId'      => $appid,
        'SignName'         => $sign,
        'TemplateId'       => $tpl,
        'TemplateParamSet' => array($content),
    ), JSON_UNESCAPED_UNICODE);
    $host = 'sms.tencentcloudapi.com';
    $service = 'sms';
    $action = 'SendSms';
    $version = '2021-01-11';
    $timestamp = time();
    $date = gmdate('Y-m-d', $timestamp);
    $hashedPayload = hash('sha256', $payload);
    $canonicalHeaders = "content-type:application/json; charset=utf-8\nhost:" . $host . "\nx-tc-action:" . strtolower($action) . "\n";
    $signedHeaders = 'content-type;host;x-tc-action';
    $canonicalRequest = "POST\n/\n\n" . $canonicalHeaders . "\n" . $signedHeaders . "\n" . $hashedPayload;
    $credentialScope = $date . '/' . $service . '/tc3_request';
    $stringToSign = "TC3-HMAC-SHA256\n" . $timestamp . "\n" . $credentialScope . "\n" . hash('sha256', $canonicalRequest);
    $secretDate = hash_hmac('sha256', $date, 'TC3' . $skey, true);
    $secretService = hash_hmac('sha256', $service, $secretDate, true);
    $secretSigning = hash_hmac('sha256', 'tc3_request', $secretService, true);
    $signature = hash_hmac('sha256', $stringToSign, $secretSigning);
    $auth = 'TC3-HMAC-SHA256 Credential=' . $sid . '/' . $credentialScope . ', SignedHeaders=' . $signedHeaders . ', Signature=' . $signature;
    $headers = array(
        'Authorization: ' . $auth,
        'Content-Type: application/json; charset=utf-8',
        'Host: ' . $host,
        'X-TC-Action: ' . $action,
        'X-TC-Timestamp: ' . $timestamp,
        'X-TC-Version: ' . $version,
        'X-TC-Region: ' . $region,
    );
    $res = notify_http_post('https://' . $host, $payload, $headers);
    if (!$res[0]) return array(false, $res[1]);
    $json = json_decode($res[1], true);
    if (!is_array($json)) return array(false, '腾讯云短信返回格式异常');
    $resp = $json['Response'] ?? array();
    if (!empty($resp['Error'])) return array(false, '腾讯云短信失败：' . ($resp['Error']['Message'] ?? $resp['Error']['Code'] ?? '未知错误'));
    $status = $resp['SendStatusSet'][0] ?? array();
    if (($status['Code'] ?? '') === 'Ok') return array(true, '短信发送成功');
    return array(false, '腾讯云短信失败：' . ($status['Message'] ?? ($status['Code'] ?? '未知错误')));
}

function notify_sms_send($phones, $content) {
    $provider = trim((string)cfg('sms_provider', 'aliyun'));
    if ($provider === 'tencent') return notify_sms_tencent($phones, $content);
    return notify_sms_aliyun($phones, $content);
}

/* ==================== 统一入口 ==================== */

/**
 * 推送提醒给管理员：邮件 + 短信，各自独立发送并记录日志。
 * 返回 array('email' => array(ok,msg), 'sms' => array(ok,msg))
 */
function notify_admin($event, $data, $force = false) {
    $result = array();
    try {
        $rows = notify_event_rows($event, $data);
        $label = notify_event_label($event);
        $submitter = isset($data['name']) && $data['name'] !== '' ? $data['name'] : (isset($data['customer_name']) ? $data['customer_name'] : '');
        $subject = '[' . cfg('site_name', '官网') . '] 新' . $label . '提醒' . ($submitter !== '' ? ' - ' . $submitter : '');
        $plain = '新' . $label . "提醒\n\n";
        foreach ($rows as $k => $v) $plain .= $k . '：' . $v . "\n";
        $plain .= "\n提交时间：" . date('Y-m-d H:i:s');

        $channels = $force === true ? array('email', 'sms') : (is_array($force) ? $force : array());
        $emailOn = in_array('email', $channels, true) || ($force === false && (string)cfg('notify_email_enabled', '0') === '1');
        $smsOn   = in_array('sms', $channels, true) || ($force === false && (string)cfg('notify_sms_enabled', '0') === '1');

        if ($emailOn) {
            $to = notify_parse_list(cfg('notify_email', ''));
            if (!$to) {
                $res = array(false, '未配置管理员接收邮箱');
            } else {
                $res = notify_smtp_send($to, $subject, $plain, notify_email_html($event, $rows));
            }
            notify_log($event, 'email', implode(',', $to), $res[0], $res[0] ? '' : $res[1]);
            $result['email'] = array('ok' => $res[0], 'msg' => $res[1]);
        }

        if ($smsOn) {
            $phones = notify_parse_list(cfg('notify_sms_phone', ''));
            if (!$phones) {
                $res = array(false, '未配置管理员接收手机号');
            } else {
                $res = notify_sms_send($phones, notify_sms_summary($event, $rows));
            }
            notify_log($event, 'sms', implode(',', $phones), $res[0], $res[0] ? '' : $res[1]);
            $result['sms'] = array('ok' => $res[0], 'msg' => $res[1]);
        }
    } catch (Exception $e) {
        // 通知异常不影响主流程
    } catch (Throwable $e) {
        // PHP 7 兼容
    }
    return $result;
}

/** 后台「发送测试提醒」：忽略开关，直接测试当前已填写渠道 */
function notify_test() {
    $rows = array('content' => '这是一条来自后台的测试提醒，收到即表示配置正常。');
    $data = array('name' => '配置测试', 'content' => $rows['content']);
    $out = array();
    // 邮件测试
    $to = notify_parse_list(cfg('notify_email', ''));
    if (!$to) {
        $res = array(false, '未配置管理员接收邮箱');
    } elseif (trim((string)cfg('smtp_host', '')) === '') {
        $res = array(false, '未配置 SMTP 服务器');
    } else {
        $res = notify_admin('test', $data, array('email'));
    }
    if (isset($res['email'])) {
        $out['email'] = $res['email'];
    } else {
        notify_log('test', 'email', implode(',', $to), false, $res[1]);
        $out['email'] = array('ok' => false, 'msg' => $res[1]);
    }
    // 短信测试
    $phones = notify_parse_list(cfg('notify_sms_phone', ''));
    if (!$phones) {
        $res = array(false, '未配置管理员接收手机号');
    } else {
        $res = notify_admin('test', $data, array('sms'));
    }
    if (isset($res['sms'])) {
        $out['sms'] = $res['sms'];
    } else {
        notify_log('test', 'sms', implode(',', $phones), false, $res[1]);
        $out['sms'] = array('ok' => false, 'msg' => $res[1]);
    }
    return $out;
}
