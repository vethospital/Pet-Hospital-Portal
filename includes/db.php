<?php
require_once __DIR__ . '/config.php';

/**
 * PDO 数据库连接单例
 */
function db() {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, array(
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ));
        } catch (PDOException $e) {
            http_response_code(500);
            if (PHP_SAPI === 'cli') {
                die('数据库连接失败：' . $e->getMessage());
            }
            die('数据库连接失败，请检查数据库配置与账号密码。');
        }
    }
    return $pdo;
}

function fetch_one($sql, $params = array()) {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch();
}

function fetch_all($sql, $params = array()) {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function db_insert($table, $data) {
    $fields = array_keys($data);
    $placeholders = array_fill(0, count($fields), '?');
    $sql = 'INSERT INTO `' . $table . '` (`' . implode('`,`', $fields) . '`) VALUES (' . implode(',', $placeholders) . ')';
    $stmt = db()->prepare($sql);
    $stmt->execute(array_values($data));
    return (int)db()->lastInsertId();
}

function db_update($table, $data, $where, $whereParams = array()) {
    $sets = array();
    foreach (array_keys($data) as $f) {
        $sets[] = '`' . $f . '` = ?';
    }
    $sql = 'UPDATE `' . $table . '` SET ' . implode(', ', $sets) . ' WHERE ' . $where;
    $params = array_merge(array_values($data), $whereParams);
    $stmt = db()->prepare($sql);
    return $stmt->execute($params);
}

function db_delete($table, $where, $whereParams = array()) {
    $sql = 'DELETE FROM `' . $table . '` WHERE ' . $where;
    $stmt = db()->prepare($sql);
    return $stmt->execute($whereParams);
}

function db_count($table, $where = '1=1', $params = array()) {
    return (int)fetch_one('SELECT COUNT(*) AS n FROM `' . $table . '` WHERE ' . $where, $params)['n'];
}
