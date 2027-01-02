<?php
/**
 * 宠物诊所/宠物医院官网 · 单文件一键安装程序
 * ------------------------------------------------------------------
 * 用法一（浏览器）：
 *   1) 把站点文件（或安装包 zip）上传到网站根目录，并确保本文件 install.php 位于根目录；
 *   2) 浏览器访问 http://你的域名/install.php ；
 *   3) 填写数据库信息与后台管理员账号，选择「空白数据表」或「演示数据」，点击「开始安装」；
 *   4) 安装完成后按提示删除本安装脚本（页面提供一键清理）。
 *
 * 用法二（命令行）：
 *   php install.php --db-host=127.0.0.1 --db-port=3306 --db-name=your_database \
 *       --db-user=your_db_user --db-pass=你的数据库密码 --admin-user=admin --admin-pass=你的密码 \
 *       [--mode=blank|demo] [--rewrite] [--site-url=http://example.com] \
 *       [--zip=安装包.zip] [--overwrite] [--reextract] [--force] [--dry-run]
 *
 * 说明：
 *   - 空白数据表 install_blank.sql：仅建表 + 栏目/系统设置默认值 + 默认管理员；
 *   - 演示数据 install.sql：在空白结构基础上附带示例服务、医生、案例、资讯、评价等内容；
 *   - 安装完成后生成 .install.lock 防止重复执行；重装需删除该文件或加 --force。
 *   - 本文件不依赖第三方库，安装完成后请删除。
 */
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
@ini_set('display_errors', '0');
@set_time_limit(0);
@date_default_timezone_set('Asia/Shanghai');
@mb_internal_encoding('UTF-8');

define('INS_ROOT', __DIR__);
define('INS_LOCK', INS_ROOT . '/.install.lock');
define('INS_VERSION', '2.0');

/* =====================================================================
 * 通用工具
 * ===================================================================== */
function ins_h($s)
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function ins_fmt_bytes($bytes)
{
    if ($bytes >= 1048576) return round($bytes / 1048576, 2) . ' MB';
    if ($bytes >= 1024) return round($bytes / 1024, 1) . ' KB';
    return $bytes . ' B';
}

/** 站点程序文件是否已就绪 */
function ins_app_ready()
{
    return is_file(INS_ROOT . '/index.php')
        && is_file(INS_ROOT . '/includes/functions.php')
        && is_file(INS_ROOT . '/includes/config.php')
        && (is_file(INS_ROOT . '/install.sql') || is_file(INS_ROOT . '/install_blank.sql'));
}

/** 按安装模式取 SQL 文件路径 */
function ins_sql_file($mode)
{
    return INS_ROOT . '/' . ($mode === 'demo' ? 'install.sql' : 'install_blank.sql');
}

/** 读取已有 config.php 中的数据库配置，用于表单预填 */
function ins_config_values()
{
    $vals = array(
        'DB_HOST' => '127.0.0.1',
        'DB_PORT' => '3306',
        'DB_NAME' => 'your_database',
        'DB_USER' => 'your_db_user',
        'DB_PASS' => '',
    );
    $file = INS_ROOT . '/includes/config.php';
    if (is_file($file)) {
        $s = @file_get_contents($file);
        if ($s !== false) {
            foreach ($vals as $k => $default) {
                if (preg_match("/define\\(\\s*'" . $k . "'\\s*,\\s*'((?:[^'\\\\]|\\\\.)*)'\\s*\\);/", $s, $m)) {
                    $vals[$k] = str_replace(array("\\'", '\\\\'), array("'", '\\'), $m[1]);
                }
            }
        }
    }
    return $vals;
}

/** 写入 includes/config.php 的数据库配置（保留其余站点配置项） */
function ins_write_config($host, $port, $name, $user, $pass)
{
    if (!is_dir(INS_ROOT . '/includes')) {
        return '缺少 includes 目录，请确认站点文件已完整上传。';
    }
    $file = INS_ROOT . '/includes/config.php';
    if (is_file($file)) {
        if (!is_writable($file)) return 'includes/config.php 不可写，请调整文件权限（如 chmod 664 或设为 Web 运行用户可写）后重试。';
        $content = file_get_contents($file);
        if ($content === false) return '无法读取 includes/config.php。';
    } else {
        if (!is_writable(INS_ROOT . '/includes')) return 'includes 目录不可写，无法生成 config.php。';
                $content = "<?php\n/**\n * 数据库与站点基础配置\n */\n"
            . "date_default_timezone_set('Asia/Shanghai');\n\n"
            . "define('DB_HOST', '127.0.0.1');\n"
            . "define('DB_PORT', '3306');\n"
            . "define('DB_NAME', 'your_database');\n"
            . "define('DB_USER', 'your_db_user');\n"
            . "define('DB_PASS', '');\n"
            . "define('DB_CHARSET', 'utf8mb4');\n\n"
            . "define('ROOT_PATH', dirname(__DIR__));\n"
            . "define('UPLOAD_PATH', ROOT_PATH . '/uploads');\n"
            . "define('BASE_URL', '/');\n\n"
            . "// 后台会话名称\n"
            . "define('ADMIN_SESSION', 'cak_admin_session');\n\n"
            . "error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);\n"
            . "ini_set('display_errors', '0');\n";
    }
    $map = array(
        'DB_HOST' => $host,
        'DB_PORT' => (string)$port,
        'DB_NAME' => $name,
        'DB_USER' => $user,
        'DB_PASS' => $pass,
    );
    foreach ($map as $key => $val) {
        $esc  = str_replace(array('\\', "'"), array('\\\\', "\\'"), (string)$val);
        $line = "define('" . $key . "', '" . $esc . "');";
        $n = 0;
        $content = preg_replace_callback(
            "/define\\(\\s*'" . $key . "'\\s*,\\s*'(?:[^'\\\\]|\\\\.)*'\\s*\\);/",
            function () use ($line) { return $line; },
            $content,
            1,
            $n
        );
        if ($n === 0) {
            // 原配置缺少该项（如 DB_PORT），追加到 DB_CHARSET 之后或文件末尾
            if (preg_match("/define\\(\\s*'DB_CHARSET'[^;]*\\);/", $content)) {
                $content = preg_replace(
                    "/(define\\(\\s*'DB_CHARSET'[^;]*\\);)/",
                    "$1\n" . str_replace('$', '\\$', $line),
                    $content,
                    1
                );
            } else {
                $content = rtrim($content) . "\n" . $line . "\n";
            }
        }
    }
    if (@file_put_contents($file, $content) === false) {
        return '写入 includes/config.php 失败，请检查目录与文件权限。';
    }
    return '';
}

/** 检测当前访问域名（含子目录），用于写入 robots.txt 与百度推送站点 */
function ins_detect_site_url()
{
    if (PHP_SAPI === 'cli') return '';
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string)$_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443)
        || (isset($_SERVER['SERVER_PORT']) && (int)$_SERVER['SERVER_PORT'] === 443);
    $host = isset($_SERVER['HTTP_HOST']) ? (string)$_SERVER['HTTP_HOST'] : '';
    if ($host === '' || !preg_match('/^[A-Za-z0-9.\-:\[\]]+$/', $host)) return '';
    $base = '';
    if (!empty($_SERVER['SCRIPT_NAME'])) {
        $dir = str_replace('\\', '/', dirname((string)$_SERVER['SCRIPT_NAME']));
        $base = ($dir === '/' || $dir === '.' || $dir === '') ? '' : rtrim($dir, '/');
    }
    return ($https ? 'https' : 'http') . '://' . $host . $base;
}

/* =====================================================================
 * 安装包识别与解压（可选）
 * ===================================================================== */
/** 检测压缩包是否为本站安装包（根目录含 index.php 与 SQL 文件） */
function ins_zip_valid($path)
{
    if (!class_exists('ZipArchive') || !is_file($path)) return false;
    $z = new ZipArchive();
    if ($z->open($path) !== true) return false;
    $ok = $z->locateName('index.php') !== false
        && ($z->locateName('install.sql') !== false || $z->locateName('install_blank.sql') !== false);
    $z->close();
    return $ok;
}

/** 找出根目录下可用的安装包 zip */
function ins_find_zips()
{
    $out = array();
    $files = glob(INS_ROOT . '/*.zip');
    if (!$files) return $out;
    foreach ($files as $f) {
        if (ins_zip_valid($f)) $out[] = basename($f);
    }
    usort($out, function ($a, $b) {
        $pa = (stripos($a, 'install') !== false || stripos($a, 'guanwang') !== false) ? 0 : 1;
        $pb = (stripos($b, 'install') !== false || stripos($b, 'guanwang') !== false) ? 0 : 1;
        return $pa === $pb ? strcmp($a, $b) : $pa - $pb;
    });
    return $out;
}

/** 解压安装包到站点根目录（含路径穿越校验） */
function ins_extract($zipName, &$log)
{
    if (!class_exists('ZipArchive')) {
        return '服务器未启用 PHP 的 zip 扩展（ZipArchive），无法自动解压。请先在主机面板启用 zip 扩展，或手动解压安装包后再运行本脚本导入数据。';
    }
    $zipPath = INS_ROOT . '/' . basename($zipName);
    if (!is_file($zipPath)) return '找不到安装包文件：' . basename($zipName);
    $z = new ZipArchive();
    if ($z->open($zipPath) !== true) return '无法打开安装包：' . basename($zipName);

    $hasIndex = false;
    for ($i = 0; $i < $z->numFiles; $i++) {
        $name = $z->getNameIndex($i);
        $norm = str_replace('\\', '/', $name);
        if (preg_match('#(^/|^[A-Za-z]:|(^|/)\.\.(/|$))#', $norm)) {
            $z->close();
            return '安装包内包含不安全的路径（' . $name . '），已中止解压。';
        }
        if ($norm === 'index.php') $hasIndex = true;
    }
    if (!$hasIndex) {
        $z->close();
        return '压缩包结构不正确：根目录未找到 index.php。请使用本站安装包，并确认没有把整个文件夹多套一层。';
    }
    if (!is_writable(INS_ROOT)) {
        $z->close();
        return '站点根目录不可写，无法解压。请给站点根目录写入权限后重试。';
    }
    $ok = $z->extractTo(INS_ROOT);
    $z->close();
    if (!$ok) return '解压失败，请检查站点根目录权限与磁盘空间。';
    if (!ins_app_ready()) {
        return '解压完成，但未找到完整的站点文件（index.php / includes / install.sql），请检查安装包是否完整。';
    }
    $log[] = '已解压安装包：' . basename($zipName);
    return '';
}

/* =====================================================================
 * SQL 解析（支持字符串内分号、转义、-- / # / 块注释）
 * ===================================================================== */
function ins_split_sql($sql)
{
    if (substr($sql, 0, 3) === "\xEF\xBB\xBF") $sql = substr($sql, 3);
    $stmts = array();
    $buf = '';
    $len = strlen($sql);
    $inSingle = false;
    $inDouble = false;
    $inBacktick = false;
    $inLineComment = false;
    $inBlockComment = false;

    for ($i = 0; $i < $len; $i++) {
        $ch = $sql[$i];
        $next = ($i + 1 < $len) ? $sql[$i + 1] : '';

        if ($inLineComment) {
            if ($ch === "\n") { $inLineComment = false; $buf .= "\n"; }
            continue;
        }
        if ($inBlockComment) {
            if ($ch === '*' && $next === '/') { $inBlockComment = false; $i++; }
            continue;
        }
        if ($inSingle) {
            $buf .= $ch;
            if ($ch === '\\') {
                if ($next !== '') { $buf .= $next; $i++; }
                continue;
            }
            if ($ch === "'") {
                if ($next === "'") { $buf .= $next; $i++; continue; }
                $inSingle = false;
            }
            continue;
        }
        if ($inDouble) {
            $buf .= $ch;
            if ($ch === '\\') {
                if ($next !== '') { $buf .= $next; $i++; }
                continue;
            }
            if ($ch === '"') {
                if ($next === '"') { $buf .= $next; $i++; continue; }
                $inDouble = false;
            }
            continue;
        }
        if ($inBacktick) {
            $buf .= $ch;
            if ($ch === '`') {
                if ($next === '`') { $buf .= $next; $i++; continue; }
                $inBacktick = false;
            }
            continue;
        }

        if ($ch === "'") { $inSingle = true; $buf .= $ch; continue; }
        if ($ch === '"') { $inDouble = true; $buf .= $ch; continue; }
        if ($ch === '`') { $inBacktick = true; $buf .= $ch; continue; }
        if ($ch === '#') { $inLineComment = true; continue; }
        if ($ch === '-' && $next === '-') {
            $after = ($i + 2 < $len) ? $sql[$i + 2] : '';
            if ($after === '' || $after === ' ' || $after === "\t" || $after === "\r" || $after === "\n") {
                $inLineComment = true;
                $i++;
                continue;
            }
        }
        if ($ch === '/' && $next === '*') { $inBlockComment = true; $i++; continue; }
        if ($ch === ';') {
            $t = trim($buf);
            if ($t !== '') $stmts[] = $t;
            $buf = '';
            continue;
        }
        $buf .= $ch;
    }
    $t = trim($buf);
    if ($t !== '') $stmts[] = $t;
    return $stmts;
}

/** 写入或更新一条站点配置 */
function ins_set_setting($pdo, $key, $value, $group, $sort)
{
    $stmt = $pdo->prepare(
        'INSERT INTO `site_config` (`cfg_key`,`cfg_value`,`cfg_group`,`sort`) VALUES (?,?,?,?) '
        . 'ON DUPLICATE KEY UPDATE `cfg_value` = VALUES(`cfg_value`)'
    );
    $stmt->execute(array($key, $value, $group, $sort));
}
/* =====================================================================
 * 执行安装
 * ===================================================================== */
function ins_run($in, &$log, &$warnings)
{
    $log = array();
    $warnings = array();

    /* 1. 基础环境 */
    if (version_compare(PHP_VERSION, '7.4.0', '<')) {
        return array('ok' => false, 'error' => '当前 PHP 版本为 ' . PHP_VERSION . '，需要 PHP 7.4 及以上。');
    }
    foreach (array('pdo', 'pdo_mysql', 'mbstring') as $ext) {
        if (!extension_loaded($ext)) {
            return array('ok' => false, 'error' => '缺少必需的 PHP 扩展：' . $ext . '，请在主机面板启用后重试。');
        }
    }

    /* 2. 校验数据库参数 */
    $host = trim((string)($in['db_host'] ?? ''));
    $port = trim((string)($in['db_port'] ?? '3306'));
    $name = trim((string)($in['db_name'] ?? ''));
    $user = trim((string)($in['db_user'] ?? ''));
    $pass = (string)($in['db_pass'] ?? '');

    if ($host === '' || !preg_match('/^[A-Za-z0-9_.\-:\[\]]{1,255}$/', $host)) {
        return array('ok' => false, 'error' => '数据库地址格式不正确（示例：127.0.0.1 或 localhost）。');
    }
    if (!preg_match('/^[0-9]{1,5}$/', $port) || (int)$port < 1 || (int)$port > 65535) {
        return array('ok' => false, 'error' => '数据库端口不正确（默认 3306）。');
    }
    if (!preg_match('/^[A-Za-z0-9_]{1,64}$/', $name)) {
        return array('ok' => false, 'error' => '数据库名只能包含字母、数字、下划线，且不超过 64 个字符。');
    }
    if ($user === '' || strlen($user) > 128) {
        return array('ok' => false, 'error' => '请填写数据库用户名。');
    }

    /* 3. 校验管理员账号 */
    $adminUser = trim((string)($in['admin_user'] ?? ''));
    $adminPass = (string)($in['admin_pass'] ?? '');
    $adminPass2 = (string)($in['admin_pass2'] ?? '');
    if (!preg_match('/^[A-Za-z0-9_]{2,30}$/', $adminUser)) {
        return array('ok' => false, 'error' => '后台管理员账号只能包含字母、数字、下划线，长度 2—30 位。');
    }
    if (strlen($adminPass) < 6) {
        return array('ok' => false, 'error' => '后台管理员密码至少 6 位。');
    }
    if ($adminPass2 !== '' && $adminPass2 !== $adminPass) {
        return array('ok' => false, 'error' => '两次输入的管理员密码不一致，请重新输入。');
    }

    /* 4. 安装模式 */
    $mode = (isset($in['mode']) && $in['mode'] === 'demo') ? 'demo' : 'blank';
    $sqlFile = ins_sql_file($mode);
    $rewrite = !empty($in['rewrite']);
    $siteUrl = trim((string)($in['site_url'] ?? ''));
    if ($siteUrl !== '' && !preg_match('#^https?://[A-Za-z0-9.\-:\[\]]+(/[^\s]*)?$#', $siteUrl)) {
        return array('ok' => false, 'error' => '站点地址格式不正确（示例：http://www.example.com）。');
    }
    $siteUrl = rtrim($siteUrl, '/');

    /* 5. 若站点文件不完整则解压 */
    $reextract = !empty($in['reextract']);
    if (!ins_app_ready() || $reextract) {
        if ($reextract && ins_app_ready()) {
            $log[] = '按选择重新解压安装包（覆盖程序文件）';
        }
        if (empty($in['zip'])) {
            return array('ok' => false, 'error' => '未检测到完整的站点文件，且根目录没有可用的安装包 zip。请把安装包 zip 与本安装脚本放在同一目录后重试。');
        }
        $err = ins_extract($in['zip'], $log);
        if ($err !== '') return array('ok' => false, 'error' => $err);
    } else {
        $log[] = '检测到站点文件已就绪，跳过解压步骤';
    }
    if (!ins_app_ready()) {
        return array('ok' => false, 'error' => '站点文件不完整：缺少 index.php / includes / install.sql，请检查上传是否完整。');
    }
    if (!is_file($sqlFile)) {
        return array('ok' => false, 'error' => '缺少 SQL 文件：' . basename($sqlFile) . '，请确认已上传。');
    }

    /* 6. 连接 MySQL（先不选库，便于自动建库） */
    try {
        $pdo = new PDO(
            'mysql:host=' . $host . ';port=' . $port . ';charset=utf8mb4',
            $user,
            $pass,
            array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_TIMEOUT => 5,
                PDO::ATTR_EMULATE_PREPARES => false,
            )
        );
    } catch (PDOException $e) {
        return array('ok' => false, 'error' => '数据库连接失败：' . $e->getMessage() . '。请检查数据库地址、端口、用户名和密码（注意：这里需要 MySQL 数据库账号，不是面板登录账号）。');
    }

    /* 7. 检查/创建数据库，检查覆盖确认 */
    $stmt = $pdo->prepare('SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?');
    $stmt->execute(array($name));
    $exists = (bool)$stmt->fetchColumn();

    if (!$exists) {
        try {
            $pdo->exec("CREATE DATABASE `" . $name . "` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $log[] = '数据库 `' . $name . '` 不存在，已自动创建（utf8mb4）';
        } catch (PDOException $e) {
            return array('ok' => false, 'error' => '数据库 `' . $name . '` 不存在，且当前账号无权创建数据库（' . $e->getMessage() . '）。请先在主机面板中创建同名数据库（字符集 utf8mb4），再回到本页重试。');
        }
    } else {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = ?');
        $stmt->execute(array($name));
        $existingTables = (int)$stmt->fetchColumn();
        if ($existingTables > 0 && empty($in['overwrite'])) {
            return array(
                'ok' => false,
                'need_confirm' => true,
                'error' => '数据库 `' . $name . '` 中已经存在 ' . $existingTables . ' 张数据表。继续安装会删除并重建同名数据表（SQL 内含 DROP TABLE），原有数据将丢失。请确认后勾选「覆盖已有数据表」再点击安装。',
            );
        }
        $log[] = $existingTables > 0
            ? '数据库 `' . $name . '` 已存在，已确认覆盖其中 ' . $existingTables . ' 张数据表'
            : '数据库 `' . $name . '` 已存在（空库）';
    }

    /* 8. 预检配置可写（在改动数据库之前） */
    $cfgFile = INS_ROOT . '/includes/config.php';
    if (is_file($cfgFile)) {
        if (!is_writable($cfgFile)) {
            return array('ok' => false, 'error' => 'includes/config.php 不可写，无法保存数据库配置。请先给该文件写权限后重试（此时数据库尚未改动）。');
        }
    } elseif (!is_writable(INS_ROOT . '/includes')) {
        return array('ok' => false, 'error' => 'includes 目录不可写，无法生成 config.php。请调整权限后重试。');
    }

    /* 9. 导入 SQL */
    try {
        $pdo->exec('USE `' . $name . '`');
    } catch (PDOException $e) {
        return array('ok' => false, 'error' => '无法切换到数据库 `' . $name . '`：' . $e->getMessage());
    }

    $sql = @file_get_contents($sqlFile);
    if ($sql === false || trim($sql) === '') {
        return array('ok' => false, 'error' => '读取 ' . basename($sqlFile) . ' 失败或文件为空。');
    }
    $statements = ins_split_sql($sql);
    if (count($statements) === 0) {
        return array('ok' => false, 'error' => basename($sqlFile) . ' 解析结果为空，请检查文件是否完整。');
    }

    $executed = 0;
    $skipped = 0;
    foreach ($statements as $stmtText) {
        /* 建库与 USE 由脚本自行处理，以支持自定义数据库名 */
        if (preg_match('/^\s*(?:USE\s+|CREATE\s+(?:DATABASE|SCHEMA)\b|DROP\s+DATABASE\b)/i', $stmtText)) {
            $skipped++;
            continue;
        }
        try {
            $pdo->exec($stmtText);
            $executed++;
        } catch (PDOException $e) {
            $brief = preg_replace('/\s+/', ' ', $stmtText);
            return array(
                'ok' => false,
                'error' => '导入 SQL 失败（第 ' . ($executed + 1) . ' 条）：' . $e->getMessage()
                    . '。语句开头：' . mb_substr($brief, 0, 90, 'UTF-8') . ' …'
                    . '。常见原因：MySQL 版本过低（需 5.7+）或账号权限不足。',
            );
        }
    }
    try {
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
    } catch (PDOException $e) {
        /* 忽略 */
    }
    $log[] = '已导入 ' . basename($sqlFile) . '：执行 ' . $executed . ' 条语句'
        . ($skipped > 0 ? '（跳过 ' . $skipped . ' 条建库/USE 语句）' : '')
        . ($mode === 'demo' ? '（演示数据）' : '（空白数据表）');

    /* 10. 核对导入结果 */
    try {
        $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        $tableCount = count($tables);
        $mustHave = array(
            'site_config', 'admins', 'categories', 'banners', 'services', 'doctors', 'cases', 'news',
            'reviews', 'jobs', 'appointments', 'messages', 'applications', 'notify_logs',
            'about_honors', 'about_history', 'about_facilities',
            'cremation_features', 'cremation_services', 'cremation_packages',
        );
        $missing = array();
        foreach ($mustHave as $t) {
            if (!in_array($t, $tables, true)) $missing[] = $t;
        }
    } catch (PDOException $e) {
        return array('ok' => false, 'error' => '导入后校验失败：' . $e->getMessage());
    }
    if ($tableCount === 0) {
        return array('ok' => false, 'error' => 'SQL 已执行，但目标数据库中没有任何数据表，请检查 SQL 文件是否被截断。');
    }
    if (!empty($missing)) {
        return array('ok' => false, 'error' => '导入后缺少数据表：' . implode('、', $missing) . '，请检查 ' . basename($sqlFile) . ' 是否完整。');
    }

    /* 11. 创建后台管理员（以安装页填写为准，bcrypt 加密） */
    try {
        $pdo->exec('DELETE FROM `admins`');
        $stmt = $pdo->prepare(
            'INSERT INTO `admins` (`username`,`password`,`nickname`,`role`) VALUES (?,?,?,?)'
        );
        $stmt->execute(array($adminUser, password_hash($adminPass, PASSWORD_DEFAULT), '超级管理员', 'admin'));
        $log[] = '已创建后台管理员：' . $adminUser;
    } catch (PDOException $e) {
        return array('ok' => false, 'error' => '创建管理员失败：' . $e->getMessage());
    }

    /* 12. 写入站点地址到系统设置（百度推送与 Sitemap 使用） */
    if ($rewrite && $siteUrl !== '') {
        try {
            ins_set_setting($pdo, 'baidu_site', $siteUrl, 'baidu', 201);
            $log[] = '已写入站点地址：' . $siteUrl;
        } catch (PDOException $e) {
            $warnings[] = '写入站点地址失败：' . $e->getMessage() . '，可登录后台「百度推送」手动设置。';
        }
    }
    /* 13. 写入 includes/config.php */
    $werr = ins_write_config($host, $port, $name, $user, $pass);
    if ($werr !== '') {
        return array('ok' => false, 'error' => $werr . '（数据库数据已导入，修复权限后重新运行并勾选覆盖即可完成）');
    }
    $log[] = '已写入数据库配置：includes/config.php';

    /* 14. 上传目录 */
    $dirs = array('uploads', 'uploads/admin', 'uploads/resume');
    foreach ($dirs as $dir) {
        $full = INS_ROOT . '/' . $dir;
        if (!is_dir($full)) @mkdir($full, 0775, true);
        @chmod($full, 0775);
        if (!is_writable($full)) {
            $warnings[] = '目录 ' . $dir . ' 不可写，后台上传图片/简历会失败，请手动设置写入权限（例如 chmod -R 775 uploads）。';
        }
    }
    $log[] = '上传目录检查完成：uploads / uploads/admin / uploads/resume';

    /* 15. robots.txt（按当前站点地址更新 Sitemap 地址） */
    if ($rewrite && $siteUrl !== '') {
        $sitemapUrl = $siteUrl . '/sitemap.xml';
        $robotsFile = INS_ROOT . '/robots.txt';
        $lines = is_file($robotsFile) ? file($robotsFile, FILE_IGNORE_NEW_LINES) : array();
        $kept = array();
        foreach ((array)$lines as $line) {
            if (preg_match('/^\s*Sitemap\s*:/i', $line)) continue;
            $kept[] = $line;
        }
        if (!$kept) {
            $kept = array('# robots.txt', 'User-agent: *', 'Allow: /', 'Disallow: /backend/', 'Disallow: /admin/', 'Disallow: /api.php');
        }
        $kept[] = '';
        $kept[] = 'Sitemap: ' . $sitemapUrl;
        if (@file_put_contents($robotsFile, implode("\n", $kept) . "\n") !== false) {
            $log[] = '已生成 robots.txt（Sitemap: ' . $sitemapUrl . '）';
        } else {
            $warnings[] = 'robots.txt 写入失败，请手动创建或调整根目录写权限。';
        }
    } elseif ($siteUrl === '') {
        $warnings[] = '未检测到站点域名，robots.txt 与百度推送站点地址未自动更新，请安装后在后台补充。';
    }
    /* 16. 写入安装锁 */
    $lockBody = "installed_at=" . date('Y-m-d H:i:s') . "\ninstaller=" . INS_VERSION . "\nmode=" . $mode . "\nadmin=" . $adminUser . "\nsite_url=" . $siteUrl . "\n";
    if (@file_put_contents(INS_LOCK, $lockBody) === false) {
        $warnings[] = '无法写入安装锁 .install.lock，建议手动在根目录新建该文件，或安装完成后立即删除 install.php 防止被重复执行。';
    } else {
        $log[] = '已写入安装锁：.install.lock';
    }

    return array(
        'ok'       => true,
        'log'      => $log,
        'warnings' => $warnings,
        'db'       => $name,
        'tables'   => $tableCount,
        'mode'     => $mode,
        'admin'    => $adminUser,
        'rewrite'  => $rewrite,
        'site_url' => $siteUrl,
        'zip'      => isset($in['zip']) ? basename((string)$in['zip']) : '',
        'self'     => basename(__FILE__),
    );
}

/** 删除安装包与安装脚本（安装成功后可用；Windows 下脚本自身可能无法自动删除） */
function ins_cleanup($zipName)
{
    $msgs = array();
    $zipName = basename((string)$zipName);
    if ($zipName !== '' && preg_match('/\.zip$/i', $zipName) && is_file(INS_ROOT . '/' . $zipName)) {
        $msgs[] = @unlink(INS_ROOT . '/' . $zipName)
            ? '已删除安装包：' . $zipName
            : '安装包删除失败，请手动删除：' . $zipName;
    }
    foreach (array('install.sql', 'install_blank.sql') as $sqlName) {
        if (is_file(INS_ROOT . '/' . $sqlName)) {
            $msgs[] = @unlink(INS_ROOT . '/' . $sqlName)
                ? '已删除 SQL 文件：' . $sqlName
                : 'SQL 文件删除失败，请手动删除：' . $sqlName;
        }
    }
    $self = __FILE__;
    if (is_file($self)) {
        $msgs[] = @unlink($self)
            ? '已删除安装脚本：' . basename($self)
            : '安装脚本无法自动删除（Windows 下文件被占用属正常），请手动删除：' . basename($self);
    }
    return $msgs;
}

/* =====================================================================
 * 命令行入口
 * ===================================================================== */
if (PHP_SAPI === 'cli') {
    $argvList = isset($argv) ? $argv : array();
    $args = array();
    foreach (array_slice($argvList, 1) as $arg) {
        if (substr($arg, 0, 2) === '--') {
            $arg = substr($arg, 2);
            if (strpos($arg, '=') !== false) {
                list($k, $v) = explode('=', $arg, 2);
                $args[$k] = $v;
            } else {
                $args[$arg] = true;
            }
        }
    }
    if (!empty($args['help']) || !empty($args['h'])) {
        echo "用法: php " . basename(__FILE__) . " [--db-host=127.0.0.1] [--db-port=3306] [--db-name=your_database]\n"
            . "       [--db-user=your_db_user] [--db-pass=你的数据库密码] [--admin-user=admin] [--admin-pass=密码]\n"
            . "       [--mode=blank|demo] [--rewrite] [--site-url=http://example.com]\n"
            . "       [--zip=安装包.zip] [--overwrite] [--reextract] [--force] [--dry-run]\n";
        exit(0);
    }
    if (!empty($args['dry-run'])) {
        $dryMode = (isset($args['mode']) && $args['mode'] === 'demo') ? 'demo' : 'blank';
        $sqlPath = ins_sql_file($dryMode);
        if (!is_file($sqlPath)) {
            $dryZip = !empty($args['zip']) ? basename((string)$args['zip']) : '';
            if ($dryZip === '') {
                $zs = ins_find_zips();
                if ($zs) $dryZip = $zs[0];
            }
            if ($dryZip !== '' && class_exists('ZipArchive') && is_file(INS_ROOT . '/' . $dryZip)) {
                $z = new ZipArchive();
                if ($z->open(INS_ROOT . '/' . $dryZip) === true) {
                    $sql = (string)$z->getFromName(basename($sqlPath));
                    $z->close();
                    if ($sql !== '') {
                        $st = ins_split_sql($sql);
                        echo "[dry-run] 模式 " . $dryMode . "，解析到 " . count($st) . " 条语句\n";
                        exit(0);
                    }
                }
            }
            fwrite(STDERR, "[dry-run] 未找到 " . basename($sqlPath) . "（请先放好站点文件或安装包 zip）\n");
            exit(1);
        }
        $sql = file_get_contents($sqlPath);
        $st = ins_split_sql($sql);
        $skip = 0; $exec = 0; $bad = array();
        foreach ($st as $s) {
            if (preg_match('/^\s*(?:USE\s+|CREATE\s+(?:DATABASE|SCHEMA)\b|DROP\s+DATABASE\b)/i', $s)) { $skip++; continue; }
            $exec++;
            if (!preg_match('/^\s*(SET|CREATE|DROP|ALTER|INSERT|REPLACE|UPDATE|DELETE|LOCK|UNLOCK)\b/i', $s)) $bad[] = substr($s, 0, 60);
        }
        echo "[dry-run] 模式 " . $dryMode . "（" . basename($sqlPath) . "）：解析到 " . count($st) . " 条语句，将执行 " . $exec . " 条，跳过建库/USE " . $skip . " 条\n";
        if ($bad) { echo "[dry-run] 非预期语句: " . implode(' | ', $bad) . "\n"; exit(1); }
        exit(0);
    }
    if (is_file(INS_LOCK) && empty($args['force'])) {
        fwrite(STDERR, "检测到 .install.lock，站点已安装。如需重装请删除 .install.lock，或追加 --force（会覆盖数据库同名表，慎用）。\n");
        exit(1);
    }
    $zips = ins_find_zips();
    $cfg = ins_config_values();
    $in = array(
        'zip'         => isset($args['zip']) ? basename((string)$args['zip']) : (isset($zips[0]) ? $zips[0] : ''),
        'db_host'     => isset($args['db-host']) ? $args['db-host'] : $cfg['DB_HOST'],
        'db_port'     => isset($args['db-port']) ? $args['db-port'] : $cfg['DB_PORT'],
        'db_name'     => isset($args['db-name']) ? $args['db-name'] : $cfg['DB_NAME'],
        'db_user'     => isset($args['db-user']) ? $args['db-user'] : $cfg['DB_USER'],
        'db_pass'     => isset($args['db-pass']) ? $args['db-pass'] : $cfg['DB_PASS'],
        'admin_user'  => isset($args['admin-user']) ? $args['admin-user'] : 'admin',
        'admin_pass'  => isset($args['admin-pass']) ? $args['admin-pass'] : 'admin123',
        'admin_pass2' => '',
        'mode'        => isset($args['mode']) ? (string)$args['mode'] : 'blank',
        'rewrite'     => !empty($args['rewrite']),
        'site_url'    => isset($args['site-url']) ? (string)$args['site-url'] : '',
        'overwrite'   => !empty($args['overwrite']),
        'reextract'   => !empty($args['reextract']),
    );
    $res = ins_run($in, $log, $warnings);
    if (!empty($res['ok'])) {
        echo "[OK] 安装完成\n";
        foreach ($log as $l) echo "  - $l\n";
        if ($warnings) { echo "[注意]\n"; foreach ($warnings as $w) echo "  ! $w\n"; }
        echo "数据库: {$res['db']}  数据表: {$res['tables']}  安装模式: " . ($res['mode'] === 'demo' ? '演示数据' : '空白数据表') . "\n";
        echo "前台: /    后台: /backend/login.php    管理员: {$res['admin']}\n";
        echo "请立即删除服务器上的安装包 zip 与安装脚本 " . basename(__FILE__) . "。\n";
        exit(0);
    }
    fwrite(STDERR, "[失败] " . $res['error'] . "\n");
    if (!empty($res['need_confirm'])) fwrite(STDERR, "确认覆盖请追加 --overwrite 重试。\n");
    exit(1);
}

/* =====================================================================
 * 浏览器入口
 * ===================================================================== */
$postAction = isset($_POST['action']) ? (string)$_POST['action'] : '';
$locked = is_file(INS_LOCK);

/* 安装后清理（锁存在时才允许） */
if ($locked && $postAction === 'cleanup') {
    $msgs = ins_cleanup(isset($_POST['zip']) ? $_POST['zip'] : '');
    ins_page_start('安装后清理');
    echo '<div class="ins-card"><div class="ins-ok-ico">✓</div><h2>清理完成</h2><ul class="ins-ul">';
    foreach ($msgs as $m) echo '<li>' . ins_h($m) . '</li>';
    echo '</ul><p class="ins-muted">站点与数据库不受影响。如仍有残留文件（如安装包 zip），请手动删除。</p>';
    echo '<div class="ins-links"><a class="ins-btn" href="./">访问网站首页</a><a class="ins-btn ins-btn-primary" href="./backend/login.php">进入后台</a></div></div>';
    ins_page_end();
    exit;
}

/* 已安装：锁定页面 */
if ($locked) {
    $zips = ins_find_zips();
    ins_page_start('站点已安装');
    echo '<div class="ins-card"><div class="ins-ok-ico">✓</div><h2>站点已完成安装</h2>'
        . '<p class="ins-muted">检测到根目录存在安装锁 <code>.install.lock</code>，为避免误删数据，安装程序已锁定，不会再次导入数据库。</p>'
        . '<div class="ins-links"><a class="ins-btn" href="./">访问网站首页</a><a class="ins-btn ins-btn-primary" href="./backend/login.php">进入后台</a></div>'
        . '<div class="ins-tips"><b>安全提示：</b><ol><li>请删除服务器上的安装脚本 <code>install.php</code>、SQL 文件与安装包 zip。</li>'
        . '<li>如需重新安装，请先手动删除根目录下的 <code>.install.lock</code>（会覆盖数据库同名表，请先备份）。</li></ol></div>';
    echo '<form method="post" class="ins-cleanup-form" onsubmit="return confirm(\'确定删除安装包 zip、SQL 文件与安装脚本吗？此操作不影响已安装的站点与数据库。\');">'
        . '<input type="hidden" name="action" value="cleanup">'
        . '<input type="hidden" name="zip" value="' . ins_h(isset($zips[0]) ? $zips[0] : '') . '">'
        . '<button type="submit" class="ins-btn ins-btn-danger">一键清理：删除安装脚本与 SQL 文件</button>'
        . '</form>';
    echo '</div>';
    ins_page_end();
    exit;
}

$ready = ins_app_ready();
$zips  = ins_find_zips();
$cfg   = ins_config_values();

$values = array(
    'db_host'    => $cfg['DB_HOST'],
    'db_port'    => $cfg['DB_PORT'],
    'db_name'    => $cfg['DB_NAME'],
    'db_user'    => $cfg['DB_USER'],
    'db_pass'    => $cfg['DB_PASS'],
    'admin_user' => 'admin',
    'admin_pass' => '',
    'admin_pass2'=> '',
    'mode'       => 'blank',
    'rewrite'    => true,
    'zip'        => isset($zips[0]) ? $zips[0] : '',
    'overwrite'  => false,
    'reextract'  => false,
);
$error = '';
$needConfirm = false;
$result = null;
$currentStep = 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $postAction === 'install') {
    $values['db_host']     = isset($_POST['db_host']) ? trim((string)$_POST['db_host']) : '';
    $values['db_port']     = isset($_POST['db_port']) ? trim((string)$_POST['db_port']) : '';
    $values['db_name']     = isset($_POST['db_name']) ? trim((string)$_POST['db_name']) : '';
    $values['db_user']     = isset($_POST['db_user']) ? trim((string)$_POST['db_user']) : '';
    $values['db_pass']     = isset($_POST['db_pass']) ? (string)$_POST['db_pass'] : '';
    $values['admin_user']  = isset($_POST['admin_user']) ? trim((string)$_POST['admin_user']) : '';
    $values['admin_pass']  = isset($_POST['admin_pass']) ? (string)$_POST['admin_pass'] : '';
    $values['admin_pass2'] = isset($_POST['admin_pass2']) ? (string)$_POST['admin_pass2'] : '';
    $values['mode']        = (isset($_POST['mode']) && $_POST['mode'] === 'demo') ? 'demo' : 'blank';
    $values['rewrite']     = !empty($_POST['rewrite']);
    $values['zip']         = isset($_POST['zip']) ? basename((string)$_POST['zip']) : '';
    $values['overwrite']   = !empty($_POST['overwrite']);
    $values['reextract']   = !empty($_POST['reextract']);

    $input = array(
        'db_host'     => $values['db_host'],
        'db_port'     => $values['db_port'],
        'db_name'     => $values['db_name'],
        'db_user'     => $values['db_user'],
        'db_pass'     => $values['db_pass'],
        'admin_user'  => $values['admin_user'],
        'admin_pass'  => $values['admin_pass'],
        'admin_pass2' => $values['admin_pass2'],
        'mode'        => $values['mode'],
        'rewrite'     => $values['rewrite'],
        'site_url'    => ins_detect_site_url(),
        'zip'         => $values['zip'],
        'overwrite'   => $values['overwrite'],
        'reextract'   => $values['reextract'],
    );
    $res = ins_run($input, $log, $warnings);
    if (!empty($res['ok'])) {
        $result = $res;
        $ready = true;
        $zips = ins_find_zips();
    } else {
        $error = $res['error'];
        $needConfirm = !empty($res['need_confirm']);
        $ready = ins_app_ready();
        $zips = ins_find_zips();
        if ($values['zip'] === '' && !empty($zips)) $values['zip'] = $zips[0];
        /* 按错误类型回到对应步骤，方便直接修改 */
        if ($needConfirm) {
            $currentStep = 3;
        } elseif (preg_match('/数据库连接失败|数据库地址|数据库端口|数据库名|数据库用户名|无法切换到数据库|无权创建数据库|includes\/config\.php|includes 目录/u', $error)) {
            $currentStep = 2;
        } elseif (preg_match('/管理员/u', $error)) {
            $currentStep = 3;
        } elseif (preg_match('/站点文件|安装包|解压|压缩包|根目录/u', $error)) {
            $currentStep = 1;
        } else {
            $currentStep = 3;
        }
    }
}

/* ---------- 环境检测（表单展示） ---------- */
$checks = array();
$checks[] = array('label' => 'PHP 版本 ≥ 7.4', 'ok' => version_compare(PHP_VERSION, '7.4.0', '>='), 'tip' => '当前 ' . PHP_VERSION, 'required' => true);
$checks[] = array('label' => 'PDO 扩展', 'ok' => extension_loaded('pdo'), 'tip' => extension_loaded('pdo') ? '已启用' : '未启用', 'required' => true);
$checks[] = array('label' => 'PDO MySQL 扩展', 'ok' => extension_loaded('pdo_mysql'), 'tip' => extension_loaded('pdo_mysql') ? '已启用' : '未启用', 'required' => true);
$checks[] = array('label' => 'mbstring 扩展', 'ok' => extension_loaded('mbstring'), 'tip' => extension_loaded('mbstring') ? '已启用' : '未启用', 'required' => true);
$needZip = !$ready || $values['reextract'];
$hasZipExt = class_exists('ZipArchive');
$checks[] = array(
    'label' => 'zip 扩展（自动解压用）',
    'ok' => $needZip ? $hasZipExt : true,
    'tip' => $hasZipExt ? '已启用' : ($needZip ? '未启用，无法自动解压' : '未启用（文件已解压，可继续）'),
    'required' => $needZip,
);
$checks[] = array('label' => 'GD 扩展（图片处理，建议）', 'ok' => extension_loaded('gd'), 'tip' => extension_loaded('gd') ? '已启用' : '未启用（不影响安装，建议开启）', 'required' => false);
$checks[] = array('label' => 'cURL 扩展（百度推送等，建议）', 'ok' => extension_loaded('curl'), 'tip' => extension_loaded('curl') ? '已启用' : '未启用（不影响安装，建议开启）', 'required' => false);
$checks[] = array('label' => '站点根目录可写', 'ok' => is_writable(INS_ROOT), 'tip' => is_writable(INS_ROOT) ? '可写' : '不可写，无法写配置/生成 robots.txt', 'required' => true);
$cfgPath = INS_ROOT . '/includes/config.php';
$cfgOk = is_file($cfgPath) ? is_writable($cfgPath) : (is_dir(INS_ROOT . '/includes') ? is_writable(INS_ROOT . '/includes') : false);
$cfgTip = is_file($cfgPath) ? ($cfgOk ? '可写' : '不可写') : '文件不存在，将尝试生成';
$checks[] = array('label' => 'includes/config.php 可写', 'ok' => $cfgOk, 'tip' => $cfgTip, 'required' => true);
$upDir = INS_ROOT . '/uploads';
$upOk = is_dir($upDir) ? is_writable($upDir) : is_writable(INS_ROOT);
$checks[] = array('label' => 'uploads 上传目录可写', 'ok' => $upOk, 'tip' => is_dir($upDir) ? ($upOk ? '可写' : '不可写') : ($upOk ? '不存在，安装时自动创建' : '不存在且根目录不可写'), 'required' => true);

$fatal = false;
foreach ($checks as $c) {
    if ($c['required'] && !$c['ok']) $fatal = true;
}
if (!$ready && empty($zips)) {
    $fatal = true;
}

$wizardSteps = array(
    1 => array('环境检测', 'PHP 扩展与目录权限'),
    2 => array('数据库配置', '写入 includes/config.php'),
    3 => array('管理员与安装内容', '导入数据表'),
    4 => array('完成', '生成 .install.lock'),
);

ins_page_start('一键安装');
if ($result !== null):
?>
<div class="ins-card">
  <div class="ins-steps">
    <?php foreach ($wizardSteps as $n => $st): ?>
    <div class="ins-step<?php echo $n < 4 ? ' done' : ' active'; ?>" data-step="<?php echo $n; ?>"><span><?php echo $n; ?></span><b><?php echo ins_h($st[0]); ?></b><small><?php echo ins_h($st[1]); ?></small></div>
    <?php endforeach; ?>
  </div>
  <div class="ins-ok-ico">✓</div>
  <h2>安装成功！</h2>
  <p class="ins-muted">数据库 <b><?php echo ins_h($result['db']); ?></b> · 共 <?php echo (int)$result['tables']; ?> 张数据表 · 安装方式：<?php echo $result['mode'] === 'demo' ? '演示数据' : '空白数据表'; ?> · 后台账号：<b><?php echo ins_h($result['admin']); ?></b></p>
  <ul class="ins-log">
    <?php foreach ($result['log'] as $l): ?><li><?php echo ins_h($l); ?></li><?php endforeach; ?>
  </ul>
  <?php if (!empty($result['warnings'])): ?>
  <div class="ins-warn"><b>需要留意：</b><ul><?php foreach ($result['warnings'] as $w): ?><li><?php echo ins_h($w); ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <div class="ins-links">
    <a class="ins-btn ins-btn-primary" href="./">访问网站首页</a>
    <a class="ins-btn" href="./backend/login.php">进入后台</a>
  </div>
  <div class="ins-tips">
    <b>后台账号：<code><?php echo ins_h($result['admin']); ?></code></b>（密码为你刚才设置的管理员密码，请妥善保管）。
    <ol>
      <li><b>立即删除</b>安装脚本 <code><?php echo ins_h($result['self']); ?></code>、SQL 文件与安装包 zip，避免被他人访问。</li>
      <li>如需重新安装：删除根目录下的 <code>.install.lock</code> 后刷新即可（会覆盖数据库同名表，请先备份）。</li>
      <li>如需启用 .html 伪静态地址：在宝塔「网站 → 伪静态」粘贴根目录 <code>nginx.rewrite.conf</code> 规则，然后重载 Nginx 即可生效。</li>
      <li>空白数据表安装后，请登录后台完善：站点信息/LOGO/联系方式、服务项目、医生风采、案例与资讯等内容。</li>
    </ol>
  </div>
  <form method="post" class="ins-cleanup-form" onsubmit="return confirm('确定删除安装包 zip、SQL 文件与安装脚本吗？此操作不影响已安装的站点与数据库。');">
    <input type="hidden" name="action" value="cleanup">
    <input type="hidden" name="zip" value="<?php echo ins_h($result['zip']); ?>">
    <button type="submit" class="ins-btn ins-btn-danger">一键清理：删除安装脚本与 SQL 文件</button>
  </form>
</div>
<?php
else:
?>
<div class="ins-card">
  <div class="ins-steps" id="insSteps">
    <?php foreach ($wizardSteps as $n => $st): ?>
    <div class="ins-step<?php echo $n === $currentStep ? ' active' : ($n < $currentStep ? ' done' : ''); ?>" data-step="<?php echo $n; ?>"><span><?php echo $n; ?></span><b><?php echo ins_h($st[0]); ?></b><small><?php echo ins_h($st[1]); ?></small></div>
    <?php endforeach; ?>
  </div>

  <?php if ($error !== ''): ?>
  <div class="ins-error<?php echo $needConfirm ? ' ins-confirm' : ''; ?>">
    <b><?php echo $needConfirm ? '需要确认覆盖' : '安装未能完成'; ?></b>
    <p><?php echo ins_h($error); ?></p>
  </div>
  <?php endif; ?>

  <form method="post" id="insForm" autocomplete="off" novalidate>
    <input type="hidden" name="action" value="install">

    <!-- 第 1 步：环境检测 -->
    <div class="ins-pane<?php echo $currentStep === 1 ? ' active' : ''; ?>" data-step="1">
      <h3 class="ins-h3">环境检测</h3>
      <div class="ins-checks">
        <?php foreach ($checks as $c):
            $cls = $c['ok'] ? 'ok' : ($c['required'] ? 'fail' : 'warn');
            $txt = $c['ok'] ? '通过' : ($c['required'] ? '未通过' : '建议');
        ?>
        <div class="ins-check <?php echo $cls; ?>">
          <span class="ins-dot"></span>
          <div><b><?php echo ins_h($c['label']); ?></b><small><?php echo ins_h($c['tip']); ?></small></div>
          <em><?php echo $txt; ?></em>
        </div>
        <?php endforeach; ?>
      </div>

      <h3 class="ins-h3">站点文件</h3>
      <?php if ($ready && empty($values['reextract'])): ?>
        <p class="ins-pkgline ok">已检测到站点文件（index.php / includes / install.sql / install_blank.sql），无需解压，将直接导入数据库。</p>
      <?php endif; ?>
      <?php if (!empty($zips)): ?>
        <div class="ins-field">
          <label for="zip">根目录安装包 zip</label>
          <select id="zip" name="zip">
            <?php foreach ($zips as $z): ?>
            <option value="<?php echo ins_h($z); ?>"<?php echo $z === $values['zip'] ? ' selected' : ''; ?>><?php echo ins_h($z); ?>（<?php echo ins_h(ins_fmt_bytes(filesize(INS_ROOT . '/' . $z))); ?>）</option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php if ($ready): ?>
        <label class="ins-checkbox"><input type="checkbox" name="reextract" value="1"<?php echo $values['reextract'] ? ' checked' : ''; ?>> 重新解压并覆盖现有程序文件（不会删除数据库配置外的用户上传内容）</label>
        <?php endif; ?>
      <?php elseif (!$ready): ?>
        <p class="ins-pkgline fail">根目录未找到可用的安装包 zip。请将站点文件（或安装包 zip）与本脚本一起上传到站点根目录后刷新本页。</p>
      <?php else: ?>
        <p class="ins-pkgline ok">根目录没有安装包 zip（可忽略，站点文件已存在）。</p>
      <?php endif; ?>

      <div class="ins-nav">
        <?php if ($fatal): ?>
        <span class="ins-pkgline fail" style="margin:0">请先解决上方标红的必需项后再继续安装。</span>
        <?php else: ?>
        <span class="ins-muted ins-small">环境检测通过，点击右侧按钮继续</span>
        <button type="button" class="ins-btn ins-btn-primary ins-next" data-next="2">下一步：数据库配置</button>
        <?php endif; ?>
      </div>
    </div>

    <!-- 第 2 步：数据库配置 -->
    <div class="ins-pane<?php echo $currentStep === 2 ? ' active' : ''; ?>" data-step="2">
      <h3 class="ins-h3">数据库配置</h3>
      <p class="ins-muted ins-small">请填写 MySQL 数据库信息（不是面板或 FTP 账号）。数据库不存在且账号有权限时会自动创建（utf8mb4）。</p>
      <div class="ins-grid">
        <div class="ins-row-host">
          <div class="ins-field"><label for="db_host">数据库地址</label><input type="text" id="db_host" name="db_host" value="<?php echo ins_h($values['db_host']); ?>" required></div>
          <div class="ins-field"><label for="db_port">端口</label><input type="text" id="db_port" name="db_port" value="<?php echo ins_h($values['db_port']); ?>" required></div>
        </div>
        <div class="ins-field"><label for="db_name">数据库名</label><input type="text" id="db_name" name="db_name" value="<?php echo ins_h($values['db_name']); ?>" required pattern="[A-Za-z0-9_]{1,64}"></div>
        <div class="ins-field"><label for="db_user">数据库用户名</label><input type="text" id="db_user" name="db_user" value="<?php echo ins_h($values['db_user']); ?>" required></div>
        <div class="ins-field ins-col-full"><label for="db_pass">数据库密码</label><input type="password" id="db_pass" name="db_pass" value="<?php echo ins_h($values['db_pass']); ?>" autocomplete="new-password"></div>
      </div>

      <div class="ins-nav">
        <button type="button" class="ins-btn ins-prev" data-prev="1">上一步</button>
        <button type="button" class="ins-btn ins-btn-primary ins-next" data-next="3">下一步：管理员与安装内容</button>
      </div>
    </div>

    <!-- 第 3 步：管理员与安装内容 -->
    <div class="ins-pane<?php echo $currentStep === 3 ? ' active' : ''; ?>" data-step="3">
      <h3 class="ins-h3">后台管理员账号</h3>
      <p class="ins-muted ins-small">用于登录后台 <code>/backend/login.php</code>，请设置强度较高的密码并妥善保管。</p>
      <div class="ins-grid">
        <div class="ins-field"><label for="admin_user">管理员账号</label><input type="text" id="admin_user" name="admin_user" value="<?php echo ins_h($values['admin_user']); ?>" required pattern="[A-Za-z0-9_]{2,30}"></div>
        <div class="ins-field"><label for="admin_pass">登录密码（至少 6 位）</label><input type="password" id="admin_pass" name="admin_pass" value="<?php echo ins_h($values['admin_pass']); ?>" required minlength="6" autocomplete="new-password"></div>
        <div class="ins-field ins-col-full"><label for="admin_pass2">确认密码</label><input type="password" id="admin_pass2" name="admin_pass2" value="<?php echo ins_h($values['admin_pass2']); ?>" required minlength="6" autocomplete="new-password"></div>
      </div>

      <h3 class="ins-h3">安装内容</h3>
      <div class="ins-modes">
        <label class="ins-mode<?php echo $values['mode'] === 'blank' ? ' active' : ''; ?>">
          <input type="radio" name="mode" value="blank"<?php echo $values['mode'] === 'blank' ? ' checked' : ''; ?>>
          <div>
            <b>空白数据表 <span class="ins-tag">推荐正式上线</span></b>
            <small>只创建数据表结构与基础栏目、系统设置默认值，不含任何演示服务、医生、案例、资讯等内容，所有业务数据由你登录后台录入。</small>
          </div>
        </label>
        <label class="ins-mode<?php echo $values['mode'] === 'demo' ? ' active' : ''; ?>">
          <input type="radio" name="mode" value="demo"<?php echo $values['mode'] === 'demo' ? ' checked' : ''; ?>>
          <div>
            <b>演示数据 <span class="ins-tag ins-tag-gray">便于预览效果</span></b>
            <small>在空白结构基础上附带示例轮播、服务项目、医生风采、专家案例、信息资讯、客户评价、人才招聘与宠物殡葬套餐，上线前需替换为真实信息。</small>
          </div>
        </label>
      </div>

      <label class="ins-checkbox">
        <input type="checkbox" name="rewrite" value="1"<?php echo $values['rewrite'] ? ' checked' : ''; ?>>
        自动配置站点地址与 robots.txt（写入百度推送站点地址与 <code>Sitemap</code>；.html 伪静态规则见根目录 <code>nginx.rewrite.conf</code>，需在 Nginx / 宝塔中配置后生效）
      </label>

      <label class="ins-checkbox ins-overwrite<?php echo $needConfirm ? ' ins-overwrite-hi' : ''; ?>">
        <input type="checkbox" name="overwrite" value="1"<?php echo $values['overwrite'] ? ' checked' : ''; ?>>
        <?php echo $needConfirm ? '<b>覆盖已有数据表（请确认已备份）</b>' : '覆盖目标库中已有的同名数据表（SQL 内含 DROP TABLE，首次安装无需勾选）'; ?>
      </label>

      <div class="ins-nav">
        <button type="button" class="ins-btn ins-prev" data-prev="2">上一步</button>
        <div class="ins-submit-row" style="margin:0">
          <span class="ins-muted ins-small" id="insWait" style="display:none">正在导入数据库，请勿关闭页面…</span>
          <button type="submit" class="ins-btn ins-btn-primary ins-submit" id="insSubmit"><?php echo $needConfirm ? '确认覆盖并继续安装' : '开始安装'; ?></button>
        </div>
      </div>
    </div>
  </form>

  <div class="ins-tips">
    <b>安装前请知悉：</b>
    <ol>
      <li>脚本会写入 <code>includes/config.php</code>、导入所选 SQL（<code>install_blank.sql</code> 或 <code>install.sql</code>）、创建管理员账号、检查 <code>uploads</code> 目录并生成 <code>.install.lock</code>。</li>
      <li>如需使用 <code>.html</code> 伪静态地址，请在宝塔「网站 → 伪静态」粘贴根目录 <code>nginx.rewrite.conf</code> 规则并重载 Nginx。</li>
      <li>安装完成后请立即删除 <code>install.php</code>、SQL 文件与安装包 zip。</li>
    </ol>
  </div>
</div>
<script>
(function () {
  var f = document.getElementById('insForm');
  if (!f) return;
  var panes = document.querySelectorAll('.ins-pane');
  var stepEls = document.querySelectorAll('#insSteps .ins-step');
  var cur = <?php echo (int)$currentStep; ?>;
  var maxStep = cur;

  function paneOf(n) { return document.querySelector('.ins-pane[data-step="' + n + '"]'); }

  function show(n) {
    if (n < 1 || n > 3) return;
    cur = n;
    if (n > maxStep) maxStep = n;
    Array.prototype.forEach.call(panes, function (p) {
      p.classList.toggle('active', +p.getAttribute('data-step') === n);
    });
    Array.prototype.forEach.call(stepEls, function (s) {
      var sn = +s.getAttribute('data-step');
      s.classList.toggle('active', sn === n);
      s.classList.toggle('done', sn < n);
    });
    window.scrollTo(0, 0);
  }

  function validateStep(n) {
    var pane = paneOf(n);
    if (!pane) return true;
    var fields = pane.querySelectorAll('input[required], select[required]');
    for (var i = 0; i < fields.length; i++) {
      var el = fields[i];
      if (el.type === 'checkbox' || el.type === 'radio') continue;
      if (!el.value.trim()) {
        el.setCustomValidity('请填写此项');
        el.reportValidity();
        el.setCustomValidity('');
        el.focus();
        return false;
      }
      if (el.pattern && !(new RegExp('^(?:' + el.pattern + ')$')).test(el.value)) {
        el.setCustomValidity('格式不正确');
        el.reportValidity();
        el.setCustomValidity('');
        el.focus();
        return false;
      }
      if (el.minLength > 0 && el.value.length < el.minLength) {
        el.setCustomValidity('至少 ' + el.minLength + ' 位');
        el.reportValidity();
        el.setCustomValidity('');
        el.focus();
        return false;
      }
    }
    if (n === 3) {
      var p1 = document.getElementById('admin_pass'), p2 = document.getElementById('admin_pass2');
      if (p1 && p2 && p1.value !== p2.value) {
        p2.setCustomValidity('两次输入的管理员密码不一致');
        p2.reportValidity();
        p2.setCustomValidity('');
        p2.focus();
        return false;
      }
    }
    return true;
  }

  Array.prototype.forEach.call(document.querySelectorAll('.ins-next'), function (b) {
    b.addEventListener('click', function () {
      var target = +b.getAttribute('data-next');
      for (var i = cur; i < target; i++) {
        if (!validateStep(i)) { show(i); return; }
      }
      show(target);
    });
  });

  Array.prototype.forEach.call(document.querySelectorAll('.ins-prev'), function (b) {
    b.addEventListener('click', function () {
      show(+b.getAttribute('data-prev'));
    });
  });

  Array.prototype.forEach.call(stepEls, function (s) {
    s.addEventListener('click', function () {
      var sn = +s.getAttribute('data-step');
      if (sn === 4 || sn === cur || sn > maxStep) return;
      if (sn < cur) { show(sn); return; }
      for (var i = cur; i < sn; i++) {
        if (!validateStep(i)) { show(i); return; }
      }
      show(sn);
    });
  });

  f.addEventListener('keydown', function (e) {
    if (e.key !== 'Enter' || !e.target || e.target.tagName !== 'INPUT') return;
    var t = e.target.type;
    if (t === 'checkbox' || t === 'radio' || t === 'submit' || t === 'button') return;
    e.preventDefault();
    if (cur === 1) {
      if (!validateStep(1)) return;
      show(2);
    } else if (cur === 2) {
      if (!validateStep(2)) return;
      show(3);
    }
  });

  f.addEventListener('submit', function () {
    if (!validateStep(3)) return;
    var b = document.getElementById('insSubmit'), w = document.getElementById('insWait');
    if (b) { b.disabled = true; b.textContent = '正在安装，请稍候…'; }
    if (w) w.style.display = 'inline';
  });

  var modes = document.querySelectorAll('.ins-mode input[type=radio]');
  Array.prototype.forEach.call(modes, function (r) {
    r.addEventListener('change', function () {
      Array.prototype.forEach.call(document.querySelectorAll('.ins-mode'), function (m) { m.classList.remove('active'); });
      var p = r.closest ? r.closest('.ins-mode') : r.parentNode;
      if (p && p.classList) p.classList.add('active');
    });
  });
})();
</script>
<?php
endif;
ins_page_end();

/* =====================================================================
 * 页面外壳
 * ===================================================================== */
function ins_page_start($title)
{
    header('Content-Type: text/html; charset=utf-8');
    header('X-UA-Compatible: IE=edge');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    ?><!doctype html>
<html lang="zh-CN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title><?php echo ins_h($title); ?> - 宠物诊所/宠物医院官网安装程序</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI","PingFang SC","Microsoft YaHei",sans-serif;color:#1f2937;background:#f1f5f9;line-height:1.6}
.ins-top{background:linear-gradient(135deg,#0b4f8a,#1a78c2);color:#fff;padding:26px 20px}
.ins-top-in{max-width:900px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap}
.ins-brand{display:flex;align-items:center;gap:12px;font-weight:700;font-size:18px;letter-spacing:.5px}
.ins-brand span{width:38px;height:38px;border-radius:50%;background:rgba(255,255,255,.18);display:inline-flex;align-items:center;justify-content:center;font-size:18px}
.ins-brand small{display:block;font-weight:400;font-size:11px;opacity:.78;letter-spacing:1.5px}
.ins-top-meta{font-size:12px;opacity:.85}
.ins-main{max-width:900px;margin:26px auto 40px;padding:0 16px}
.ins-card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 10px 30px rgba(15,23,42,.06);padding:26px 28px}
.ins-steps{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:22px}
.ins-step{background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:11px 12px;display:flex;flex-direction:column;gap:2px;min-width:0;cursor:pointer;transition:.15s}
.ins-step:hover{border-color:#b9d4ef}
.ins-step.active{background:#f2f8fe;border-color:#1a78c2;box-shadow:0 0 0 2px #dbeafe}
.ins-step.done{background:#f3faf6;border-color:#cde8d9}
.ins-step.done span{background:#1b9e5a;font-size:0}
.ins-step.done span::before{content:"✓";font-size:12px}
.ins-pane{display:none}
.ins-pane.active{display:block}
.ins-nav{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:22px;padding-top:16px;border-top:1px solid #eef2f7}
.ins-nav .ins-btn{min-width:132px}
.ins-step span{width:22px;height:22px;border-radius:50%;background:#1a78c2;color:#fff;font-size:12px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;margin-bottom:4px}
.ins-step b{font-size:13px;color:#0f172a}
.ins-step small{font-size:11px;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ins-h3{font-size:14px;margin:22px 0 10px;color:#0f172a;padding-left:9px;border-left:3px solid #1a78c2;line-height:1.3}
.ins-card > .ins-h3:first-of-type{margin-top:4px}
.ins-checks{display:grid;grid-template-columns:1fr 1fr;gap:8px}
.ins-check{display:flex;align-items:center;gap:9px;padding:9px 11px;border-radius:9px;background:#f8fafc;border:1px solid #e2e8f0;font-size:12.5px}
.ins-check .ins-dot{width:8px;height:8px;border-radius:50%;background:#1b9e5a;flex:none}
.ins-check div{flex:1;min-width:0}
.ins-check b{display:block;font-weight:600;font-size:12.5px;color:#1e293b;line-height:1.4}
.ins-check small{display:block;font-size:11px;color:#64748b;line-height:1.4;word-break:break-all}
.ins-check em{font-style:normal;font-size:11px;font-weight:600;flex:none;padding:2px 7px;border-radius:99px;background:#e7f6ee;color:#1b8a50}
.ins-check.warn .ins-dot{background:#d98a1c}
.ins-check.warn em{background:#fff4e2;color:#b26a0f}
.ins-check.fail .ins-dot{background:#d64545}
.ins-check.fail{border-color:#f3c6c6;background:#fff7f7}
.ins-check.fail em{background:#fde8e8;color:#c53030}
.ins-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px 14px}
.ins-row-host{grid-column:1 / -1;display:grid;grid-template-columns:1fr 150px;gap:14px}
.ins-field{display:flex;flex-direction:column;gap:5px;min-width:0}
.ins-field label{font-size:12px;color:#475569;font-weight:600}
.ins-field input,.ins-field select{width:100%;padding:10px 12px;border:1.5px solid #cbd5e1;border-radius:9px;font-size:14px;font-family:inherit;color:#0f172a;background:#fff;outline:none;transition:.15s}
.ins-field input:focus,.ins-field select:focus{border-color:#1a78c2;box-shadow:0 0 0 3px #dbeafe}
.ins-col-full{grid-column:1 / -1}
.ins-pkgline{font-size:12.5px;margin:6px 0 10px;padding:9px 12px;border-radius:9px;line-height:1.7}
.ins-pkgline.ok{background:#f0f8f4;color:#186b42;border:1px solid #cde8d9}
.ins-pkgline.fail{background:#fff5f5;color:#b83232;border:1px solid #f5caca}
.ins-muted{color:#64748b;font-size:12.5px}
.ins-small{font-size:12px}
.ins-checkbox{display:flex;align-items:flex-start;gap:8px;font-size:12.5px;color:#475569;margin-top:12px;cursor:pointer;line-height:1.6}
.ins-checkbox input{width:16px;height:16px;margin-top:2px;flex:none;accent-color:#1a78c2}
.ins-overwrite{padding:10px 12px;border:1px solid #e2e8f0;border-radius:9px;background:#f8fafc;margin-top:14px}
.ins-overwrite-hi{border-color:#f0b46a;background:#fff8ec;color:#8a5415}
.ins-modes{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.ins-mode{display:flex;align-items:flex-start;gap:9px;padding:12px 13px;border:1.5px solid #e2e8f0;border-radius:10px;background:#f8fafc;cursor:pointer;transition:.15s}
.ins-mode:hover{border-color:#b9d4ef}
.ins-mode.active{border-color:#1a78c2;background:#f2f8fe;box-shadow:0 0 0 2px #dbeafe}
.ins-mode input{margin-top:3px;flex:none;accent-color:#1a78c2}
.ins-mode b{display:block;font-size:13px;color:#0f172a;margin-bottom:3px;line-height:1.5}
.ins-mode small{display:block;font-size:11.5px;color:#64748b;line-height:1.65}
.ins-tag{display:inline-block;margin-left:4px;padding:1px 6px;border-radius:99px;font-size:10px;font-weight:600;background:#e3f3ea;color:#187a4a;vertical-align:1px}
.ins-tag-gray{background:#eef2f7;color:#5b6b7f}
.ins-submit-row{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-top:18px}
.ins-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 22px;border-radius:9px;border:1.5px solid #cbd5e1;background:#fff;color:#1e293b;font-size:14px;font-weight:600;text-decoration:none;cursor:pointer;font-family:inherit;transition:.15s;line-height:1.4}
.ins-btn:hover{border-color:#1a78c2;color:#1a78c2}
.ins-btn-primary{background:#1a78c2;border-color:#1a78c2;color:#fff;min-width:168px}
.ins-btn-primary:hover{background:#155fa0;border-color:#155fa0;color:#fff}
.ins-btn-primary:disabled{opacity:.6;cursor:not-allowed}
.ins-btn-danger{background:#fff;border-color:#e2a3a3;color:#b83232}
.ins-btn-danger:hover{background:#fff5f5;border-color:#d64545;color:#b83232}
.ins-submit{font-size:15px;padding:11px 30px}
.ins-error{background:#fff5f5;border:1px solid #f3c3c3;color:#9b2c2c;border-radius:10px;padding:12px 14px;margin-bottom:16px;font-size:13px}
.ins-error b{display:block;margin-bottom:3px}
.ins-error p{margin:0;line-height:1.75;word-break:break-word}
.ins-error.ins-confirm{background:#fff8ec;border-color:#f0c58a;color:#8a5415}
.ins-tips{margin-top:20px;padding:13px 15px;border-radius:10px;background:#f8fafc;border:1px dashed #cbd5e1;font-size:12.5px;color:#475569;line-height:1.85}
.ins-tips b{color:#1e293b}
.ins-tips ol{margin:5px 0 0;padding-left:19px}
.ins-tips code,.ins-muted code{background:#eef2f7;border-radius:4px;padding:1px 5px;font-size:12px;color:#0b4f8a;font-family:Consolas,Menlo,monospace}
.ins-ok-ico{width:52px;height:52px;border-radius:50%;background:#e7f6ee;color:#1b9e5a;font-size:26px;font-weight:700;display:flex;align-items:center;justify-content:center;margin-bottom:12px}
.ins-card h2{font-size:21px;margin:0 0 8px;color:#0f172a}
.ins-log{list-style:none;margin:14px 0;padding:0;border-top:1px solid #eef2f7}
.ins-log li{position:relative;padding:7px 0 7px 22px;border-bottom:1px dashed #e2e8f0;font-size:13px;color:#334155}
.ins-log li::before{content:"✓";position:absolute;left:0;top:7px;color:#1b9e5a;font-weight:700}
.ins-warn{background:#fff8ec;border:1px solid #f0c58a;border-radius:10px;padding:11px 14px;font-size:12.5px;color:#8a5415;margin:10px 0;line-height:1.75}
.ins-warn ul{margin:4px 0 0;padding-left:18px}
.ins-links{display:flex;gap:10px;flex-wrap:wrap;margin:16px 0}
.ins-cleanup-form{margin-top:8px;padding-top:14px;border-top:1px dashed #e2e8f0}
.ins-ul{padding-left:18px;font-size:13px;color:#334155;line-height:1.9}
@media(max-width:700px){
  .ins-steps{grid-template-columns:1fr 1fr}
  .ins-checks{grid-template-columns:1fr}
  .ins-modes{grid-template-columns:1fr}
  .ins-grid{grid-template-columns:1fr 1fr;gap:10px}
  .ins-row-host{grid-template-columns:1fr 110px;gap:10px}
  .ins-col-full{grid-column:1 / -1}
  .ins-card{padding:18px 16px;border-radius:13px}
  .ins-top{padding:18px 16px}
  .ins-main{margin:16px auto 28px;padding:0 10px}
  .ins-submit{width:100%}
  .ins-submit-row .ins-btn{width:100%}
  .ins-nav .ins-btn{width:100%}
  .ins-nav{flex-direction:column-reverse;align-items:stretch}
}
</style>
</head>
<body>
<div class="ins-top">
  <div class="ins-top-in">
    <div class="ins-brand">
      <span>宠</span>
      <div>宠物诊所/宠物医院官网<small>ONE-CLICK INSTALLER</small></div>
    </div>
    <div class="ins-top-meta">单文件安装程序 v<?php echo INS_VERSION; ?> · PHP 7.4+ / MySQL 5.7+</div>
  </div>
</div>
<main class="ins-main">
<?php
}

function ins_page_end()
{
    ?></main>
</body>
</html><?php
}
