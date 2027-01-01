<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out(array('ok' => false, 'msg' => '请求方式不正确'), 405);
}
session_start();

// 简单防刷：同一会话 5 秒内不可重复提交
$last_submit = $_SESSION['last_submit'] ?? 0;
if (time() - $last_submit < 5) {
    json_out(array('ok' => false, 'msg' => '提交过于频繁，请稍后再试'));
}
$_SESSION['last_submit'] = time();

$action = $_POST['action'] ?? '';
$name   = trim($_POST['name'] ?? $_POST['customer_name'] ?? '');
$phone  = trim($_POST['phone'] ?? '');

if ($name === '' || mb_strlen($name, 'UTF-8') > 50) {
    json_out(array('ok' => false, 'msg' => '请填写有效的称呼'));
}
if ($action !== 'review' && !preg_match('/^[0-9+\-\s]{7,20}$/', $phone)) {
    json_out(array('ok' => false, 'msg' => '请填写有效的联系电话'));
}

try {
    switch ($action) {
        case 'appointment':
            $weight_raw = trim($_POST['pet_weight'] ?? '');
            $pet_weight = '';
            $estimate_price = '';
            $weight_note = '';
            if ($weight_raw !== '') {
                $weight = (float)$weight_raw;
                if ($weight <= 0 || $weight > 500) {
                    json_out(array('ok' => false, 'msg' => '请填写有效的爱宠体重（斤）'));
                }
                $quote = cremation_quote($weight);
                $pet_weight = rtrim(rtrim(number_format($weight, 2, '.', ''), '0'), '.');
                $total = $quote['total'];
                $ritual = (string)($_POST['ritual'] ?? '') === '1';
                if ($ritual) {
                    $total += 300;
                    $weight_note = '【加选】佛家超度仪式（+300元）' . "\n";
                }
                $estimate_price = (string)$total;
            }
            $message = cut_str($_POST['message'] ?? '', 800, '');
            if ($weight_note !== '') {
                $message = $weight_note . $message;
            }
            $appointment = array(
                'name'             => $name,
                'phone'            => $phone,
                'pet_name'         => cut_str($_POST['pet_name'] ?? '', 50, ''),
                'pet_type'         => cut_str($_POST['pet_type'] ?? '', 50, ''),
                'pet_weight'       => $pet_weight,
                'estimate_price'   => $estimate_price,
                'service_name'     => cut_str($_POST['service_name'] ?? '', 100, ''),
                'appointment_date' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['appointment_date'] ?? '') ? $_POST['appointment_date'] : '',
                'appointment_time' => cut_str($_POST['appointment_time'] ?? '', 30, ''),
                'message'          => $message,
            );
            db_insert('appointments', array_merge($appointment, array(
                'appointment_date' => $appointment['appointment_date'] !== '' ? $appointment['appointment_date'] : null,
            )));
            notify_admin('appointment', $appointment);
            json_out(array('ok' => true, 'msg' => '预约提交成功！我们将尽快电话与您确认。'));

        case 'message':
            $msg_data = array(
                'name'    => $name,
                'phone'   => $phone,
                'email'   => cut_str($_POST['email'] ?? '', 100, ''),
                'subject' => cut_str($_POST['subject'] ?? '', 150, ''),
                'content' => cut_str($_POST['content'] ?? '', 1500, ''),
            );
            db_insert('messages', $msg_data);
            notify_admin('message', $msg_data);
            json_out(array('ok' => true, 'msg' => '留言已收到，我们会尽快联系您。'));

        case 'review':
            $content = trim($_POST['content'] ?? '');
            if (mb_strlen($content, 'UTF-8') < 5) {
                json_out(array('ok' => false, 'msg' => '评价内容请至少填写 5 个字'));
            }
            $category = (string)($_POST['category'] ?? 'general');
            if (!in_array($category, array('general', 'cremation'), true)) {
                $category = 'general';
            }
            $review_data = array(
                'customer_name' => $name,
                'pet_name'      => cut_str($_POST['pet_name'] ?? '', 50, ''),
                'rating'        => max(1, min(5, (int)($_POST['rating'] ?? 5))),
                'tag'           => cut_str($_POST['tag'] ?? ($category === 'cremation' ? '体面告别' : '服务贴心'), 60, ''),
                'category'      => $category,
                'content'       => cut_str($content, 800, ''),
                'sort'          => 0,
                'status'        => 0, // 待后台审核
            );
            db_insert('reviews', $review_data);
            notify_admin('review', $review_data);
            json_out(array('ok' => true, 'msg' => '感谢您的分享！评价审核通过后将展示在页面。'));

        case 'application':
            $job_id = max(0, (int)($_POST['job_id'] ?? 0));
            $job = $job_id ? fetch_one('SELECT title FROM jobs WHERE id=? AND status=1', array($job_id)) : null;
            $resume_file = '';
            if (!empty($_FILES['resume']) && $_FILES['resume']['error'] !== UPLOAD_ERR_NO_FILE) {
                $file = $_FILES['resume'];
                if ($file['size'] > 8 * 1024 * 1024) {
                    json_out(array('ok' => false, 'msg' => '简历文件不能超过 8MB'));
                }
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                if (!in_array($ext, array('pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'), true)) {
                    json_out(array('ok' => false, 'msg' => '简历仅支持 PDF / Word / 图片格式'));
                }
                $dir = UPLOAD_PATH . '/resume';
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $fname = date('Ymd') . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
                if (move_uploaded_file($file['tmp_name'], $dir . '/' . $fname)) {
                    $resume_file = '/uploads/resume/' . $fname;
                }
            }
            $app_data = array(
                'job_id'      => $job_id,
                'job_title'   => $job['title'] ?? '自荐',
                'name'        => $name,
                'phone'       => $phone,
                'email'       => cut_str($_POST['email'] ?? '', 100, ''),
                'resume_file' => $resume_file,
                'note'        => cut_str($_POST['note'] ?? '', 1200, ''),
            );
            db_insert('applications', $app_data);
            notify_admin('application', $app_data);
            json_out(array('ok' => true, 'msg' => '应聘申请已提交，HR 将尽快与您联系。'));

        default:
            json_out(array('ok' => false, 'msg' => '未知的操作类型'), 400);
    }
} catch (Exception $e) {
    json_out(array('ok' => false, 'msg' => '提交失败，请稍后重试'), 500);
}
