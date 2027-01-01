<?php
require_once __DIR__ . '/db.php';

/** HTML 转义 */
function e($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

/** 读取站点配置 */
function cfg($key, $default = '') {
    static $cache = null;
    if ($cache === null) {
        $cache = array();
        foreach (fetch_all('SELECT cfg_key, cfg_value FROM site_config') as $row) {
            $cache[$row['cfg_key']] = $row['cfg_value'];
        }
    }
    return isset($cache[$key]) ? $cache[$key] : $default;
}

/** 支持独立 SEO 设置的栏目页 */
function seo_pages() {
    return array(
        'index'    => array('name' => '首页',     'path' => '/'),
        'services' => array('name' => '服务项目', 'path' => '/services.html'),
        'cremation'=> array('name' => '宠物殡葬', 'path' => '/cremation.html'),
        'cases'    => array('name' => '专家案例', 'path' => '/cases.html'),
        'doctors'  => array('name' => '医生风采', 'path' => '/doctors.html'),
        'news'     => array('name' => '信息资讯', 'path' => '/news.html'),
        'reviews'  => array('name' => '客户评价', 'path' => '/reviews.html'),
        'jobs'     => array('name' => '人才招聘', 'path' => '/jobs.html'),
        'contact'  => array('name' => '联系我们', 'path' => '/contact.html'),
        'about'    => array('name' => '关于我们', 'path' => '/about.html'),
        'time'     => array('name' => '疫苗时间', 'path' => '/time.html'),
    );
}

/** 前台栏目分类标签：取后台已启用且存在内容的分类，按后台排序输出 */
function front_categories($module) {
    $module = in_array($module, array('services', 'cases', 'news'), true) ? $module : 'services';
    $rows = array();
    try {
        $rows = fetch_all(
            'SELECT c.name AS category FROM categories c WHERE c.module=? AND c.status=1 AND EXISTS (SELECT 1 FROM `' . $module . '` t WHERE t.status=1 AND t.category=c.name) ORDER BY c.sort ASC, c.id ASC',
            array($module)
        );
    } catch (Exception $e) {}
    if (!$rows) {
        $rows = fetch_all('SELECT DISTINCT category FROM `' . $module . '` WHERE status=1 ORDER BY category');
    }
    return $rows;
}

/** 各页面默认 keywords / description（后台未填写时回退） */
function seo_defaults($page = '') {
    $site = cfg('site_name', '宠爱康宠物诊所');
    $all = array(
        'index' => array(
            'keywords'    => '宠物诊所,动物诊所,宠物诊疗,宠物美容,宠物急诊,宠物疫苗,宠物绝育,' . $site,
            'description' => '24小时宠物急诊、内科外科诊疗、疫苗接种、驱虫、绝育手术、美容洗护与寄养，' . $site . '为爱宠提供一站式专业医疗服务。',
        ),
        'services' => array(
            'keywords'    => '宠物诊所服务项目,宠物内科,宠物外科,宠物疫苗,宠物驱虫,宠物美容洗护,宠物寄养,宠物急诊,' . $site,
            'description' => '预防性宠物护理和兽医服务，涵盖内科、外科、检验、疫苗、美容洗护与寄养。',
        ),
        'cremation' => array(
            'keywords'    => '宠物殡葬,宠物火化,宠物安乐,宠物善后,宠物遗体接送,宠物骨灰寄存,宠物纪念品,宠物殡仪服务,' . $site,
            'description' => $site . '提供专业宠物殡葬善后服务，包括24小时上门接运、遗体清洁冷藏、告别仪式、集体/单独火化、骨灰寄存与纪念品定制，用温度与专业送每一位毛孩子体面告别。',
        ),
        'cases' => array(
            'keywords'    => '宠物诊疗案例,宠物疾病治疗,宠物骨科手术,宠物绝育手术,宠物手术案例,宠物诊所案例,' . $site,
            'description' => '真实诊疗案例记录，涵盖疾病诊疗、常规手术、化验检测与美容护理。',
        ),
        'doctors' => array(
            'keywords'    => '宠物医生,兽医团队,宠物医师,宠物外科医生,宠物诊所医生,' . $site,
            'description' => '专业兽医团队，兼具海外进修经历与丰富临床经验，温柔对待每一个小生命。',
        ),
        'news' => array(
            'keywords'    => '宠物诊所动态,养宠科普,宠物健康知识,宠物养护,宠物疾病预防,' . $site,
            'description' => '诊所动态与养宠科普，分享科学养护知识。',
        ),
        'reviews' => array(
            'keywords'    => '宠物诊所评价,宠主口碑,宠物诊所客户评价,宠物诊疗评价,' . $site,
            'description' => '始终坚持患病动物需求至上，用真诚与专业收获每一位宠主的信赖。',
        ),
        'jobs' => array(
            'keywords'    => '宠物诊所招聘,兽医招聘,宠物医生招聘,宠物美容师招聘,宠物诊所工作,' . $site,
            'description' => '加入宠爱康，与热爱动物的伙伴一起，做有温度的专业医疗。',
        ),
        'contact' => array(
            'keywords'    => '宠物诊所地址,宠物诊所电话,24小时宠物急诊,宠物诊所联系方式,' . $site,
            'description' => '24小时急诊热线、门诊时间、院区地址与在线留言咨询。',
        ),
        'about' => array(
            'keywords'    => '宠物诊所简介,宠物诊所资质,宠物诊所设备,宠物诊所发展历程,' . $site,
            'description' => $site . '以追求卓越医疗、提供优质服务为己任，配备 IDEXX 临床检测设备、彩色多普勒超声、数字 DR 与层流手术室，提供预防保健、疾病诊疗、外科手术、急诊救治与美容洗护一站式服务。',
        ),
        'time' => array(
            'keywords'    => '犬猫疫苗接种时间,宠物疫苗时间计算器,幼犬疫苗间隔,幼猫疫苗间隔,狂犬疫苗时间,宠物打疫苗时间表,' . $site,
            'description' => '犬猫疫苗接种时间自动计算器：输入首针日期，自动推算三针接种周期、狂犬疫苗接种时间与年度加强针参考，方便宠主安排免疫计划。',
        ),
    );
    if ($page === '') return $all;
    return isset($all[$page]) ? $all[$page] : array('keywords' => '宠物诊所,动物诊所,宠物诊疗,宠物美容,' . $site, 'description' => cfg('slogan'));
}

/** 读取某个页面的独立 SEO 信息（优先取后台 SEO 设置，留空回退默认） */
function page_seo($page) {
    $d = seo_defaults($page);
    $kw   = trim((string)cfg('seo_' . $page . '_keywords', ''));
    $desc = trim((string)cfg('seo_' . $page . '_description', ''));
    return array(
        'keywords'    => $kw !== '' ? $kw : $d['keywords'],
        'description' => $desc !== '' ? $desc : $d['description'],
    );
}

/** 定点小数展示 */
function h($str) {
    return e($str);
}

/** 富文本内容安全过滤（保留常见排版标签） */
function safe_html($str) {
    return strip_tags((string)$str, '<p><br><strong><b><em><i><u><h1><h2><h3><h4><h5><h6><ul><ol><li><blockquote><table><thead><tbody><tr><td><th><img><a><span><div><hr><s><del>');
}

/** 富文本/历史纯文本安全输出：无 HTML 标签的旧数据按换行输出，有标签的经白名单过滤 */
function render_rich($str) {
    $str = (string)$str;
    if (trim($str) === '') return '';
    if (!preg_match('/<\s*[a-z][^>]*>/i', $str)) {
        return nl2br(e($str), false);
    }
    return safe_html($str);
}

/** 中文友好截断 */
function cut_str($str, $len = 100, $suffix = '...') {
    $str = trim(strip_tags((string)$str));
    if (mb_strlen($str, 'UTF-8') <= $len) return $str;
    return mb_substr($str, 0, $len, 'UTF-8') . $suffix;
}

/** JSON 输出 */
function json_out($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/** 页面跳转 */
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

/** 获取客户端 IP */
function client_ip() {
    return $_SERVER['REMOTE_ADDR'] ?? '';
}

/** 上传图片，返回以 / 开头的相对路径；失败返回 array('error'=>...) */
function upload_image($file, $subdir = '') {
    if (!isset($file['error']) || is_array($file['error'])) {
        return array('error' => '无效的文件参数');
    }
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return array('error' => '未选择文件');
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return array('error' => '上传失败（错误码 ' . $file['error'] . '）');
    }
    if ($file['size'] > 8 * 1024 * 1024) {
        return array('error' => '图片大小不能超过 8MB');
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $map = array(
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    );
    if (!isset($map[$mime])) {
        return array('error' => '仅支持 JPG / PNG / GIF / WEBP 图片');
    }
    $dir = UPLOAD_PATH . ($subdir ? '/' . trim($subdir, '/') : '');
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        return array('error' => '上传目录创建失败，请检查目录写权限');
    }
    $name = date('Ymd') . '_' . bin2hex(random_bytes(8)) . '.' . $map[$mime];
    $dest = $dir . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return array('error' => '文件保存失败，请检查目录权限');
    }
    return '/uploads/' . ($subdir ? trim($subdir, '/') . '/' : '') . $name;
}

/** 分页 HTML */
function pagination($page, $total, $perPage, $baseUrl) {
    $pages = max(1, (int)ceil($total / $perPage));
    if ($pages <= 1) return '';
    $page = min(max(1, (int)$page), $pages);
    $parts = explode('?', $baseUrl, 2);
    $pathPart = $parts[0];
    $queryPart = isset($parts[1]) ? $parts[1] : '';
    $link = function ($p) use ($pathPart, $queryPart) {
        $m = null;
        if (preg_match('#^/([a-z0-9_-]+)\.html$#i', $pathPart, $m) && strtolower($m[1]) !== 'index') {
            $u = '/' . $m[1] . '-' . (int)$p . '.html' . ($queryPart !== '' ? '?' . $queryPart : '');
            return e($u);
        }
        $u = $pathPart . '?page=' . (int)$p . ($queryPart !== '' ? '&' . $queryPart : '');
        return e($u);
    };

    if ($pages <= 7) {
        $nums = range(1, $pages);
    } else {
        $nums = array(1);
        if ($page > 4) $nums[] = '...';
        for ($i = max(2, $page - 1); $i <= min($pages - 1, $page + 1); $i++) { $nums[] = $i; }
        if ($page < $pages - 3) $nums[] = '...';
        $nums[] = $pages;
    }

    $html = '<nav class="pagination" aria-label="分页导航"><ul>';
    $html .= ($page > 1)
        ? '<li class="page-prev"><a href="' . $link($page - 1) . '" rel="prev">上一页</a></li>'
        : '<li class="page-prev is-disabled"><span>上一页</span></li>';
    foreach ($nums as $n) {
        if ($n === '...') {
            $html .= '<li class="ellipsis"><span>…</span></li>';
        } elseif ($n === $page) {
            $html .= '<li class="active"><a href="' . $link($n) . '" aria-current="page">' . $n . '</a></li>';
        } else {
            $html .= '<li><a href="' . $link($n) . '">' . $n . '</a></li>';
        }
    }
    $html .= ($page < $pages)
        ? '<li class="page-next"><a href="' . $link($page + 1) . '" rel="next">下一页</a></li>'
        : '<li class="page-next is-disabled"><span>下一页</span></li>';
    $html .= '</ul></nav>';
    return $html;
}

/** 当前页高亮 */
function nav_active($key) {
    global $nav_active;
    return ($nav_active === $key) ? ' active' : '';
}

/** 栏目映射 */
function detail_type_map() {
    return array(
        'service' => array('table' => 'services', 'name' => '服务项目', 'list' => '/services.html'),
        'case'    => array('table' => 'cases',    'name' => '专家案例', 'list' => '/cases.html'),
        'doctor'  => array('table' => 'doctors',  'name' => '医生风采', 'list' => '/doctors.html'),
        'news'    => array('table' => 'news',     'name' => '信息资讯', 'list' => '/news.html'),
    );
}

/** 详情页伪静态链接：/news/12.html */
function detail_url($type, $id) {
    if (!in_array($type, array('service', 'case', 'doctor', 'news'), true)) $type = 'news';
    return '/' . $type . '/' . (int)$id . '.html';
}

/** 管理员登录状态 */
function admin_logged() {
    return !empty($_SESSION[ADMIN_SESSION]['id']);
}

function admin_user() {
    return $_SESSION[ADMIN_SESSION] ?? null;
}

/** 后台 CSRF token */
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf_token'];
}

function csrf_check($token = null) {
    $token = $token ?? ($_POST['_token'] ?? $_GET['_token'] ?? '');
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * 宠物殡葬体重推算价格（体重单位：斤）
 * 10 斤以内 588 元，每增加 10 斤加 100 元；80 斤以上每增加 10 斤加收 100 元。
 */
function cremation_quote($weight) {
    $w = (float)$weight;
    if ($w <= 0) return null;
    $tiers = array(
        10 => array('tier' => '01', 'price' => 588,  'range' => '≤10 斤'),
        20 => array('tier' => '02', 'price' => 688,  'range' => '11-20 斤'),
        30 => array('tier' => '03', 'price' => 788,  'range' => '21-30 斤'),
        40 => array('tier' => '04', 'price' => 888,  'range' => '31-40 斤'),
        50 => array('tier' => '05', 'price' => 988,  'range' => '41-50 斤'),
        60 => array('tier' => '06', 'price' => 1088, 'range' => '51-60 斤'),
        70 => array('tier' => '07', 'price' => 1188, 'range' => '61-70 斤'),
        80 => array('tier' => '08', 'price' => 1288, 'range' => '71-80 斤'),
    );
    foreach ($tiers as $max => $t) {
        if ($w <= $max) {
            $t['extra'] = 0;
            $t['total'] = $t['price'];
            return $t;
        }
    }
    $steps = (int)ceil(($w - 80) / 10);
    $extra = $steps * 100;
    return array(
        'tier'  => '09',
        'price' => 1288,
        'range' => '超过 80 斤',
        'extra' => $extra,
        'total' => 1288 + $extra,
    );
}

/**
 * 主题配色方案（后台「站点设置 → 主题配色」选择，前台通过 html[data-theme] 生效）
 */
function site_themes() {
    return array(
        'blue' => array(
            'name' => '经典商务蓝', 'primary' => '#1F8CEB', 'accent' => '#05B5DE', 'bg' => '#FFFFFF', 'text' => '#333333',
            'desc' => '复刻爱宠康官网全站配色：亮蓝 #1F8CEB 主色 + 白底浅灰分区 #F6F6F6 + 深灰文字 #333 + 深灰页脚 #2F2F2F',
            'tags' => array('主色 #1F8CEB', '浅灰 #F6F6F6', '文字 #333/#666', '页脚 #2F2F2F'),
        ),
        'green' => array(
            'name' => '清新自然绿', 'primary' => '#00A870', 'accent' => '#ED7B2F', 'bg' => '#F5F7FA', 'text' => '#333333',
            'desc' => '米白浅灰背景 + 深灰文字，绿色用于按钮、选中态与链接，清新有活力',
            'tags' => array('主色 #00A870', '背景 #F5F7FA', '深灰文字', '绿色按钮/链接'),
        ),
        'orange' => array(
            'name' => '温暖活力橙', 'primary' => '#ED7B2F', 'accent' => '#C2410C', 'bg' => '#FFFDFA', 'text' => '#3F2C20',
            'desc' => '暖白背景 + 深棕文字，橙色用于 CTA 按钮与高亮标签，亲切有信任感',
            'tags' => array('主色 #ED7B2F', '暖白背景', '深棕文字', '橙色 CTA / 标签'),
        ),
        'pink' => array(
            'name' => '温柔莫兰迪粉', 'primary' => '#B58282', 'accent' => '#C98A6B', 'bg' => '#FDFBFA', 'text' => '#4A3C3C',
            'desc' => '低饱和玫瑰粉 + 奶油白背景 + 深灰文字，粉色用于图标与强调元素，优雅不幼稚',
            'tags' => array('主色 #B58282（渐变 #D8A7A7）', '奶油白背景', '深灰文字', '柔和强调'),
        ),
        // ===== 以下为暖色 / 自然系主题 =====
        'coral' => array(
            'name' => '温暖治愈风', 'primary' => '#FF8C69', 'accent' => '#C2552F', 'bg' => '#FFF8F0', 'text' => '#3E3E3E',
            'desc' => '珊瑚橙 #FF8C69 配奶油白 #FFF8F0，深炭灰文字 #3E3E3E 保证可读，柔和亲切降低距离感',
            'tags' => array('主色 #FF8C69', '奶油白 #FFF8F0', '炭灰文字 #3E3E3E', '柔棕强调'),
        ),
        'wood' => array(
            'name' => '木质温馨风', 'primary' => '#B07A40', 'accent' => '#8C9B7D', 'bg' => '#FBF3E8', 'text' => '#4A3B2C',
            'desc' => '米白 #F5E6D3 背景、浅棕导航 #D4A574、柔和橙按钮 #FFB366 与苔绿 #8C9B7D 点缀，温暖安心',
            'tags' => array('背景 #F5E6D3', '导航浅棕 #D4A574', '按钮 #FFB366', '苔绿 #8C9B7D'),
        ),
        'nature' => array(
            'name' => '温暖自然系', 'primary' => '#5F9E7E', 'accent' => '#C8A97E', 'bg' => '#FAF7F0', 'text' => '#33443A',
            'desc' => '米白 #FAF7F0 + 浅绿 #5F9E7E + 原木 #C8A97E，低饱和自然色系，适合强调关怀与日常护理',
            'tags' => array('主色浅绿 #5F9E7E', '米白 #FAF7F0', '原木 #C8A97E', '深林绿页脚'),
        ),
        'teal' => array(
            'name' => '清新健康系', 'primary' => '#0F7B74', 'accent' => '#3BB49A', 'bg' => '#F6FAF9', 'text' => '#334155',
            'desc' => '深青绿 #0F7B74 搭配薄荷绿 #3BB49A 与石板灰 #334155 文字，清新稳重，缓解焦虑情绪',
            'tags' => array('主色深青绿 #0F7B74', '薄荷绿 #3BB49A', '石板灰 #334155', '深青灰页脚'),
        ),
        'indigo' => array(
            'name' => '简约靛蓝', 'primary' => '#4E6EF2', 'accent' => '#F97316', 'bg' => '#F7F9FD', 'text' => '#1A2138',
            'desc' => '现代简约靛蓝 #4E6EF2 主色配 #EEF1FE 浅蓝底与 #F7F9FD 冷白背景，橙色 #F97316 点缀，12px 圆角与柔和蓝调阴影',
            'tags' => array('主色 #4E6EF2', '冷白背景 #F7F9FD', '文字 #1A2138', '橙点缀 #F97316'),
        ),
        'element' => array(
            'name' => 'Element 经典蓝', 'primary' => '#409EFF', 'accent' => '#E6A23C', 'bg' => '#F2F6FC', 'text' => '#606266',
            'desc' => 'Element UI 标准配色：主色 #409EFF、成功 #67C23A、警告 #E6A23C、危险 #F56C6C、信息 #909399，配 #303133 主文字与 #DCDFE6 边框、4px 圆角',
            'tags' => array('主色 #409EFF', '警告 #E6A23C', '边框 #DCDFE6', '文字 #303133/#606266'),
        ),
    );
}

/** 当前启用的主题 key（非法值回退为默认经典商务蓝） */
function site_theme() {
    $t = trim((string)cfg('site_theme', 'blue'));
    $themes = site_themes();
    return isset($themes[$t]) ? $t : 'blue';
}

/**
 * 管理后台配色（与前台当前主题保持一致；数值取自 assets/css/style.css 各主题变量）
 */
function admin_theme_palette($key = null) {
    if ($key === null) $key = site_theme();
    $map = array(
        'blue'   => array('pri'=>'#1F8CEB','pri_d'=>'#197FD9','pri_soft'=>'#E9F4FE','pri_tint'=>'#F4FAFF','pri_border'=>'#BFE0FB','pri_rgb'=>'31,140,235','on_pri'=>'#fff','side'=>'#2F2F2F','side_2'=>'#232323','side_text'=>'#D9D9D9','side_link'=>'#8FD0FA','side_muted'=>'#9A9A9A','bg'=>'#F4FAFF','text'=>'#333333','muted'=>'#666666','border'=>'#E5E5E5'),
        'green'  => array('pri'=>'#00A870','pri_d'=>'#00875A','pri_soft'=>'#E4F6EF','pri_tint'=>'#F3FBF7','pri_border'=>'#B4E6D2','pri_rgb'=>'0,168,112','on_pri'=>'#fff','side'=>'#0B3B2D','side_2'=>'#072A20','side_text'=>'#C4D6CE','side_link'=>'#7ADBB8','side_muted'=>'#8FA79E','bg'=>'#F3FBF7','text'=>'#333333','muted'=>'#666666','border'=>'#E3E6EB'),
        'orange' => array('pri'=>'#ED7B2F','pri_d'=>'#D26118','pri_soft'=>'#FDEFE3','pri_tint'=>'#FFF8F1','pri_border'=>'#F7D3B4','pri_rgb'=>'237,123,47','on_pri'=>'#fff','side'=>'#3A2214','side_2'=>'#2A1809','side_text'=>'#E2D0BF','side_link'=>'#FFB27A','side_muted'=>'#A7907E','bg'=>'#FFF8F1','text'=>'#3F2C20','muted'=>'#7A6558','border'=>'#EFE4D8'),
        'pink'   => array('pri'=>'#B58282','pri_d'=>'#9C6A6A','pri_soft'=>'#F7ECEC','pri_tint'=>'#FCF7F7','pri_border'=>'#E6CBCB','pri_rgb'=>'181,130,130','on_pri'=>'#fff','side'=>'#3B3030','side_2'=>'#2A2222','side_text'=>'#D8CCCC','side_link'=>'#F0BFBF','side_muted'=>'#9C8E8E','bg'=>'#FCF7F7','text'=>'#4A3C3C','muted'=>'#857474','border'=>'#EAE0DD'),
        'coral'  => array('pri'=>'#FF8C69','pri_d'=>'#F0714B','pri_soft'=>'#FFEDE6','pri_tint'=>'#FFF6F1','pri_border'=>'#FFD0BF','pri_rgb'=>'255,140,105','on_pri'=>'#3E2218','side'=>'#5A3324','side_2'=>'#402217','side_text'=>'#EBD9CF','side_link'=>'#FFB79E','side_muted'=>'#B39A8D','bg'=>'#FFF6F1','text'=>'#3E3E3E','muted'=>'#777070','border'=>'#F2E3D8'),
        'wood'   => array('pri'=>'#B07A40','pri_d'=>'#966533','pri_soft'=>'#F4E7D5','pri_tint'=>'#FBF4EA','pri_border'=>'#E3CBA9','pri_rgb'=>'176,122,64','on_pri'=>'#fff','side'=>'#4A3320','side_2'=>'#33220F','side_text'=>'#E6D6C3','side_link'=>'#FFC98A','side_muted'=>'#B49B82','bg'=>'#FBF4EA','text'=>'#4A3B2C','muted'=>'#7D6A57','border'=>'#E5D2BB'),
        'nature' => array('pri'=>'#5F9E7E','pri_d'=>'#4C8869','pri_soft'=>'#E8F3EC','pri_tint'=>'#F3F9F5','pri_border'=>'#BFDCCB','pri_rgb'=>'95,158,126','on_pri'=>'#102A1E','side'=>'#2F4A3C','side_2'=>'#22382C','side_text'=>'#CFDDD4','side_link'=>'#E3C99A','side_muted'=>'#95A89D','bg'=>'#F3F9F5','text'=>'#33443A','muted'=>'#6F8176','border'=>'#E6E0D3'),
        'teal'   => array('pri'=>'#0F7B74','pri_d'=>'#0B635E','pri_soft'=>'#E1F4F1','pri_tint'=>'#F0FAF8','pri_border'=>'#AEDFD8','pri_rgb'=>'15,123,116','on_pri'=>'#fff','side'=>'#0E3B3A','side_2'=>'#0A2C2B','side_text'=>'#C2D6D3','side_link'=>'#6FE0C6','side_muted'=>'#88A6A3','bg'=>'#F0FAF8','text'=>'#334155','muted'=>'#64748B','border'=>'#DDE8E5'),
        'indigo' => array('pri'=>'#4E6EF2','pri_d'=>'#3B5AE0','pri_soft'=>'#EEF1FE','pri_tint'=>'#F7F9FD','pri_border'=>'#CFD8FD','pri_rgb'=>'78,110,242','on_pri'=>'#fff','side'=>'#141A2E','side_2'=>'#0D1222','side_text'=>'#C9D0E2','side_link'=>'#9FB0FF','side_muted'=>'#7E88A3','bg'=>'#F7F9FD','text'=>'#1A2138','muted'=>'#8B94AB','border'=>'#E6EAF3'),
        'element' => array('pri'=>'#409EFF','pri_d'=>'#3A8EE6','pri_soft'=>'#ECF5FF','pri_tint'=>'#F2F6FC','pri_border'=>'#B3D8FF','pri_rgb'=>'64,158,255','on_pri'=>'#fff','side'=>'#303133','side_2'=>'#1F2124','side_text'=>'#C0C4CC','side_link'=>'#79BBFF','side_muted'=>'#909399','bg'=>'#F2F6FC','text'=>'#303133','muted'=>'#909399','border'=>'#DCDFE6'),
    );
    if (!isset($map[$key])) $key = 'blue';
    return $map[$key];
}

/** 后台内联主题样式：覆盖 admin.css 中的 :root 变量，使后台与前台主题同步 */
function admin_theme_style($key = null) {
    $p = admin_theme_palette($key);
    $css = ':root{'
        . '--pri:' . $p['pri'] . ';--pri-d:' . $p['pri_d'] . ';--pri-soft:' . $p['pri_soft'] . ';'
        . '--pri-tint:' . $p['pri_tint'] . ';--pri-border:' . $p['pri_border'] . ';--pri-rgb:' . $p['pri_rgb'] . ';'
        . '--on-pri:' . $p['on_pri'] . ';--side:' . $p['side'] . ';--side-2:' . $p['side_2'] . ';'
        . '--side-text:' . $p['side_text'] . ';--side-link:' . $p['side_link'] . ';--side-muted:' . $p['side_muted'] . ';'
        . '--bg:' . $p['bg'] . ';--text:' . $p['text'] . ';--muted:' . $p['muted'] . ';--border:' . $p['border']
        . '}';
    return '<style id="adminThemeVars">' . $css . '</style>';
}

/** 当前站点协议与域名（不含末尾斜杠，供社交分享绝对地址使用） */
function site_origin() {
    static $origin = null;
    if ($origin !== null) return $origin;
    $https = (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443)
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && stripos((string)$_SERVER['HTTP_X_FORWARDED_PROTO'], 'https') === 0)
        || (isset($_SERVER['HTTP_X_FORWARDED_SSL']) && (string)$_SERVER['HTTP_X_FORWARDED_SSL'] === 'on');
    $host = '';
    foreach (array('HTTP_HOST', 'SERVER_NAME') as $k) {
        if (!empty($_SERVER[$k])) { $host = trim((string)$_SERVER[$k]); break; }
    }
    $host = preg_replace('/[^a-zA-Z0-9.\-:]/', '', $host);
    if ($host === '') $host = 'guanwang.pet';
    $origin = ($https ? 'https://' : 'http://') . $host;
    return $origin;
}

/** 站内路径转完整 URL；已是 http(s) // 的地址原样返回 */
function abs_url($path) {
    $path = trim((string)$path);
    if ($path === '') return '';
    if (preg_match('#^https?://#i', $path)) return $path;
    if (substr($path, 0, 2) === '//') return (strpos(site_origin(), 'https://') === 0 ? 'https:' : 'http:') . $path;
    if ($path[0] !== '/') $path = '/' . $path;
    return site_origin() . $path;
}

/** 当前页面完整 URL（社交分享 og:url / canonical） */
function current_page_url() {
    $uri = isset($_SERVER['REQUEST_URI']) ? preg_replace('/\s+/', '', (string)$_SERVER['REQUEST_URI']) : '/';
    if ($uri === '' || $uri[0] !== '/') $uri = '/' . $uri;
    return site_origin() . $uri;
}

/** 社交分享默认缩略图（后台「默认分享缩略图」可覆盖） */
function default_share_image() {
    $v = trim((string)cfg('og_image', ''));
    return $v !== '' ? $v : '/assets/images/banner-1.jpg';
}

/** 读取本站图片的真实宽高（仅本地文件，不发起远程请求） */
function share_image_size($url) {
    $path = (string)$url;
    $origin = site_origin();
    if (strpos($path, $origin . '/') === 0) $path = substr($path, strlen($origin));
    if ($path === '' || $path[0] !== '/' || strpos($path, '..') !== false || strpos($path, '?') !== false) return null;
    $file = dirname(__DIR__) . '/' . ltrim($path, '/');
    if (!is_file($file)) return null;
    $size = @getimagesize($file);
    return is_array($size) && !empty($size[0]) && !empty($size[1]) ? array((int)$size[0], (int)$size[1]) : null;
}

/**
 * 输出 Open Graph / Twitter Card / canonical 元信息
 * 供微信、微博、QQ、Facebook、X 等平台生成分享卡片
 */
function social_meta_tags($title, $desc, $image, $url, $type = 'website', $published = '') {
    $title = trim((string)$title);
    $desc  = cut_str(preg_replace('/\s+/u', ' ', trim(strip_tags((string)$desc))), 160, '');
    $image = abs_url($image !== '' ? $image : default_share_image());
    $url   = abs_url($url !== '' ? $url : current_page_url());
    $type  = $type === 'article' ? 'article' : 'website';
    $site  = trim((string)cfg('site_name'));
    $https = strpos($url, 'https://') === 0;

    $out = array(
        '<link rel="canonical" href="' . e($url) . '">',
        '<meta property="og:type" content="' . $type . '">',
        '<meta property="og:site_name" content="' . e($site) . '">',
        '<meta property="og:locale" content="zh_CN">',
        '<meta property="og:title" content="' . e($title) . '">',
        '<meta property="og:description" content="' . e($desc) . '">',
        '<meta property="og:url" content="' . e($url) . '">',
    );
    if ($image !== '') {
        $out[] = '<meta property="og:image" content="' . e($image) . '">';
        if ($https && strpos($image, 'https://') === 0) {
            $out[] = '<meta property="og:image:secure_url" content="' . e($image) . '">';
        }
        $out[] = '<meta property="og:image:alt" content="' . e($title) . '">';
        $size = share_image_size($image);
        if ($size) {
            $out[] = '<meta property="og:image:width" content="' . $size[0] . '">';
            $out[] = '<meta property="og:image:height" content="' . $size[1] . '">';
        }
    }
    if ($type === 'article' && trim((string)$published) !== '') {
        $out[] = '<meta property="article:published_time" content="' . e(trim((string)$published)) . '">';
    }
    $out[] = '<meta name="twitter:card" content="summary_large_image">';
    $out[] = '<meta name="twitter:title" content="' . e($title) . '">';
    $out[] = '<meta name="twitter:description" content="' . e($desc) . '">';
    if ($image !== '') $out[] = '<meta name="twitter:image" content="' . e($image) . '">';
    return implode("\n", $out);
}

// 前台提交消息提醒（邮件 + 短信）
require_once __DIR__ . '/notify.php';

// 百度主动推送 / sitemap
require_once __DIR__ . '/baidu.php';
