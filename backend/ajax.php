<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/ai.php';
require_once __DIR__ . '/schema.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!admin_logged()) json_out(array('ok' => false, 'msg' => '登录已过期，请重新登录'), 401);
if (!csrf_check()) json_out(array('ok' => false, 'msg' => '安全校验失败，请刷新页面重试'), 403);

$act = $_POST['act'] ?? $_GET['act'] ?? '';
$mod = $_POST['m'] ?? $_GET['m'] ?? '';
$schema = admin_module($mod);
if (!$schema && !in_array($act, array('config_save', 'upload', 'notify_test', 'baidu_save', 'baidu_push', 'baidu_sitemap', 'baidu_clear_logs', 'ai_save', 'ai_test', 'ai_article'), true)) json_out(array('ok' => false, 'msg' => '无效模块'), 400);
$table = $schema['table'] ?? '';

/** 获取表真实字段，避免写入不存在的列 */
function table_columns($table) {
    static $cols = array();
    if (!isset($cols[$table])) {
        $cols[$table] = array();
        foreach (fetch_all('SHOW COLUMNS FROM `' . $table . '`') as $r) {
            $cols[$table][$r['Field']] = $r['Type'];
        }
    }
    return $cols[$table];
}

try {
    switch ($act) {
        case 'save':
            $id = (int)($_POST['id'] ?? 0);
            if (!$schema['can_add'] && $id <= 0) json_out(array('ok' => false, 'msg' => '该模块不支持新增'));
            $old_cat = ($mod === 'categories' && $id > 0) ? fetch_one('SELECT * FROM categories WHERE id=?', array($id)) : null;
            $real_cols = table_columns($table);
            $allowed = array();
            foreach ($schema['fields'] as $f) {
                if ($f['name'] === 'note') continue; // 内部备注字段暂不落库
                if (isset($real_cols[$f['name']])) $allowed[] = $f['name'];
            }
            $data = array();
            foreach ($allowed as $f) {
                if (!array_key_exists($f, $_POST)) {
                    if ($id === 0 && !empty($schema['fields'])) {
                        foreach ($schema['fields'] as $fd) {
                            if ($fd['name'] === $f && isset($fd['default'])) $data[$f] = $fd['default'];
                        }
                    }
                    continue;
                }
                $v = $_POST[$f];
                if (in_array($f, array('status','rating','sort','headcount','doctor_id','views'), true)) {
                    $v = (int)$v;
                } elseif (in_array($f, array('content','bio','summary','description','requirements','message','note'), true)) {
                    $v = safe_html($v);
                } else {
                    $v = trim((string)$v);
                }
                $data[$f] = $v;
            }
            // 客户评价：按当前标签页固定归属，防止跨页写入
            if ($mod === 'reviews') {
                $rev_cat = (string)($_POST['category'] ?? 'general');
                if (!in_array($rev_cat, array('general', 'cremation'), true)) $rev_cat = 'general';
                $data['category'] = $rev_cat;
            }
            // 必填校验
            foreach ($schema['fields'] as $fd) {
                if (!empty($fd['required']) && isset($data[$fd['name']]) && $data[$fd['name']] === '') {
                    json_out(array('ok' => false, 'msg' => '请填写：' . $fd['label']));
                }
            }
            // 分类管理：校验所属模块、重名与改名同步
            $cat_modules = array('services', 'cases', 'news');
            if ($mod === 'categories') {
                $cat_module = $data['module'] ?? ($old_cat['module'] ?? '');
                if (!in_array($cat_module, $cat_modules, true)) json_out(array('ok' => false, 'msg' => '所属模块无效，请刷新页面重试'));
                if ($old_cat && $old_cat['module'] !== $cat_module) json_out(array('ok' => false, 'msg' => '所属模块不可修改'));
                $data['module'] = $cat_module;
                $cat_name = trim((string)($data['name'] ?? ''));
                if ($cat_name === '') json_out(array('ok' => false, 'msg' => '请填写分类名称'));
                $data['name'] = $cat_name;
                $dup = fetch_one('SELECT id FROM categories WHERE module=? AND name=? AND id<>? LIMIT 1', array($cat_module, $cat_name, $id));
                if ($dup) json_out(array('ok' => false, 'msg' => '该模块下已存在同名分类：' . $cat_name));
            }
            if ($id > 0) {
                db_update($table, $data, 'id=?', array($id));
                if ($mod === 'categories' && $old_cat && $old_cat['name'] !== $data['name'] && in_array($old_cat['module'], $cat_modules, true)) {
                    db_update($old_cat['module'], array('category' => $data['name']), 'category=?', array($old_cat['name']));
                }
                $msg = '保存成功';
            } else {
                $id = db_insert($table, $data);
                $msg = '新增成功';
            }
            if (in_array($mod, array('services', 'cases', 'doctors', 'news'), true)) {
                $stRow = fetch_one("SELECT status FROM `$table` WHERE id=?", array((int)$id));
                $pushNote = baidu_auto_after_save($mod, (int)$id, $stRow ? ((int)$stRow['status'] === 1) : true);
                if ($pushNote !== '') $msg .= '（' . $pushNote . '）';
            }
            json_out(array('ok' => true, 'msg' => $msg, 'id' => $id));

        case 'delete':
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) json_out(array('ok' => false, 'msg' => '参数错误'));
            if ($mod === 'categories') {
                $cat_row = fetch_one('SELECT * FROM categories WHERE id=?', array($id));
                if ($cat_row && in_array($cat_row['module'], array('services', 'cases', 'news'), true)) {
                    $used = (int)db_count($cat_row['module'], 'category=?', array($cat_row['name']));
                    if ($used > 0) json_out(array('ok' => false, 'msg' => '该分类下还有 ' . $used . ' 条内容，请先调整这些内容的分类后再删除'));
                }
            }
            db_delete($table, 'id=?', array($id));
            json_out(array('ok' => true, 'msg' => '删除成功'));

        case 'toggle':
            $id = (int)($_POST['id'] ?? 0);
            $status = (int)($_POST['status'] ?? 0) ? 1 : 0;
            db_update($table, array('status' => $status), 'id=?', array($id));
            $pushNote = baidu_auto_after_save($mod, $id, $status === 1);
            json_out(array('ok' => true, 'msg' => '状态已更新' . ($pushNote !== '' ? '（' . $pushNote . '）' : '')));

        case 'biz_status':
            $id = (int)($_POST['id'] ?? 0);
            $status = max(0, (int)($_POST['status'] ?? 0));
            db_update($table, array('status' => $status), 'id=?', array($id));
            json_out(array('ok' => true, 'msg' => '处理状态已更新'));

        case 'sort':
            $id = (int)($_POST['id'] ?? 0);
            $sort = (int)($_POST['sort'] ?? 0);
            db_update($table, array('sort' => $sort), 'id=?', array($id));
            json_out(array('ok' => true, 'msg' => '排序已更新'));

        case 'upload':
            $res = upload_image($_FILES['file'] ?? null, 'admin');
            if (isset($res['error'])) json_out(array('ok' => false, 'msg' => $res['error']));
            json_out(array('ok' => true, 'url' => $res));

        case 'config_save':
            $cfg = $_POST['cfg'] ?? array();
            if (!is_array($cfg)) json_out(array('ok' => false, 'msg' => '参数错误'));
            foreach ($cfg as $k => $v) {
                db_update('site_config', array('cfg_value' => trim((string)$v)), 'cfg_key=?', array($k));
            }
            json_out(array('ok' => true, 'msg' => '站点设置已保存'));

        case 'notify_test':
            $res = notify_test();
            $okAll = true;
            $parts = array();
            foreach ($res as $channel => $r) {
                if (!$r['ok']) $okAll = false;
                $parts[] = ($channel === 'email' ? '邮箱' : '短信') . '：' . $r['msg'];
            }
            json_out(array('ok' => $okAll, 'msg' => implode('；', $parts)));

        case 'baidu_save':
            $bc = isset($_POST['cfg']) && is_array($_POST['cfg']) ? $_POST['cfg'] : array();
            baidu_save_config(array(
                'site'    => $bc['site'] ?? '',
                'token'   => $bc['token'] ?? '',
                'type'    => $bc['type'] ?? 'normal',
                'auto'    => !empty($bc['auto']) && (string)$bc['auto'] === '1',
                'sitemap' => !empty($bc['sitemap']) && (string)$bc['sitemap'] === '1',
            ));
            json_out(array('ok' => true, 'msg' => '百度推送配置已保存'));

        case 'baidu_push':
            $urls = array();
            if (!empty($_POST['urls']) && is_array($_POST['urls'])) $urls = $_POST['urls'];
            elseif (!empty($_POST['urls_text'])) $urls = preg_split('/\r\n|\r|\n/', (string)$_POST['urls_text']);
            $urls = array_values(array_filter(array_map('trim', $urls), 'strlen'));
            if (count($urls) > 10000) json_out(array('ok' => false, 'msg' => '单次操作最多 10000 条 URL，请分批提交'));
            $res = baidu_push_urls($urls, array(
                'site'  => $_POST['site'] ?? '',
                'token' => $_POST['token'] ?? '',
                'type'  => $_POST['type'] ?? 'normal',
            ), 'manual');
            json_out(array('ok' => $res['ok'], 'msg' => $res['message'], 'data' => $res, 'logs' => baidu_get_logs()));

        case 'baidu_sitemap':
            $sm = baidu_generate_sitemap(trim((string)($_POST['site'] ?? '')));
            json_out(array('ok' => $sm['ok'], 'msg' => $sm['message'], 'count' => $sm['count'], 'time' => date('Y-m-d H:i:s')));

        case 'baidu_clear_logs':
            baidu_clear_logs();
            json_out(array('ok' => true, 'msg' => '推送记录已清空'));

        case 'ai_save':
            $ac = isset($_POST['cfg']) && is_array($_POST['cfg']) ? $_POST['cfg'] : array();
            ai_save_config($ac);
            json_out(array('ok' => true, 'msg' => 'AI 智能客服配置已保存'));

        case 'ai_test':
            $ac = isset($_POST['cfg']) && is_array($_POST['cfg']) ? $_POST['cfg'] : array();
            $old = ai_get_config();
            $testKey = isset($ac['api_key']) ? trim((string)$ac['api_key']) : '';
            if ($testKey === '' || $testKey === ai_mask_key($old['api_key'])) $testKey = '';
            $res = ai_chat('你好，请用一句话介绍本医院。', array(), array(
                'api_key'     => $testKey,
                'api_base'    => $ac['api_base'] ?? '',
                'model'       => $ac['model'] ?? '',
                'temperature' => $ac['temperature'] ?? '',
            ));
            json_out(array('ok' => $res['ok'], 'msg' => $res['ok'] ? '连接成功：' . $res['reply'] : $res['msg'], 'reply' => $res['reply'] ?? ''));

        case 'ai_article':
            $params = array(
                'topic'   => trim((string)($_POST['topic'] ?? '')),
                'style'   => trim((string)($_POST['style'] ?? 'science')),
                'words'   => (int)($_POST['words'] ?? 1200),
                'extra'   => trim((string)($_POST['extra'] ?? '')),
            );
            if ($params['topic'] === '') json_out(array('ok' => false, 'msg' => '请填写文章主题或关键词'));
            $res = ai_generate_article($params);
            json_out($res);

        default:
            json_out(array('ok' => false, 'msg' => '未知操作'), 400);
    }
} catch (Exception $e) {
    json_out(array('ok' => false, 'msg' => '操作失败：' . $e->getMessage()), 500);
}
