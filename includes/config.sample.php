<?php
/**
 * 数据库与站点基础配置模板
 * 部署时复制为 includes/config.php 并填写实际数据库信息；
 * 使用 install.php 安装时会自动生成该文件，无需手动复制。
 */
date_default_timezone_set('Asia/Shanghai');

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'your_database');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('DB_CHARSET', 'utf8mb4');

define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('BASE_URL', '/');

// 后台会话名称
define('ADMIN_SESSION', 'cak_admin_session');

error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
ini_set('display_errors', '0');
