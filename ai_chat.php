<?php
/** 前端智能客服对话接口（无需登录，密钥仅在服务端使用） */
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/ai.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(array('ok' => false, 'msg' => '请求方式不正确'), 405);
}
// 轻量防刷：同一会话 1 秒内不重复请求，10 分钟内最多 40 次
$now = time();
if ($now - (int)($_SESSION['fw_ai_last'] ?? 0) < 1) {
    json_out(array('ok' => false, 'msg' => '提问过快，请稍后再试', 'fallback' => true), 429);
}
$_SESSION['fw_ai_last'] = $now;
$bucket = array_filter((array)($_SESSION['fw_ai_bucket'] ?? array()), function ($t) use ($now) { return $now - (int)$t < 600; });
if (count($bucket) >= 40) {
    json_out(array('ok' => false, 'msg' => '咨询过于频繁，请稍后再试或直接拨打服务热线', 'fallback' => true), 429);
}
$bucket[] = $now;
$_SESSION['fw_ai_bucket'] = array_values($bucket);

$message = trim((string)($_POST['message'] ?? ''));
if ($message === '' || mb_strlen($message, 'UTF-8') > 500) {
    json_out(array('ok' => false, 'msg' => '请输入 1～500 字的问题', 'fallback' => true), 400);
}
$history = $_POST['history'] ?? array();
if (is_string($history)) {
    $decoded = json_decode($history, true);
    $history = is_array($decoded) ? $decoded : array();
}
if (!is_array($history)) $history = array();

$cfg = ai_get_config();
if (!$cfg['enabled'] || $cfg['api_key'] === '') {
    json_out(array('ok' => false, 'msg' => 'AI 接口未启用', 'code' => 'not_configured', 'fallback' => true));
}

$res = ai_chat($message, $history);
if (!$res['ok']) {
    json_out(array('ok' => false, 'msg' => $res['msg'], 'code' => $res['code'], 'fallback' => true));
}
json_out(array('ok' => true, 'reply' => $res['reply'], 'source' => 'deepseek', 'model' => $res['model']));
