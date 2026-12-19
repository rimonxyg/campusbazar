<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'campusbazar');

// Create connection (procedural)
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');

// Start session if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper: escape
function db_escape($str) {
    global $conn;
    return mysqli_real_escape_string($conn, $str);
}

// Helper: prepare & execute query
function db_query($sql, $params = [], $types = '') {
    global $conn;
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return false;
    }
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    return $stmt;
}

// Helper: fetch one row as array
function db_fetch_one($sql, $params = [], $types = '') {
    $stmt = db_query($sql, $params, $types);
    if (!$stmt) return null;
    $result = mysqli_stmt_get_result($stmt);
    if (!$result) return null;
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $row;
}

// Helper: fetch all rows
function db_fetch_all($sql, $params = [], $types = '') {
    $stmt = db_query($sql, $params, $types);
    if (!$stmt) return [];
    $result = mysqli_stmt_get_result($stmt);
    $rows = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    mysqli_stmt_close($stmt);
    return $rows;
}

// Helper: execute insert/update/delete, return affected rows
function db_execute($sql, $params = [], $types = '') {
    global $conn;
    $stmt = db_query($sql, $params, $types);
    if (!$stmt) return -1;
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $affected;
}

// Helper: get last inserted id
function db_last_id() {
    global $conn;
    return mysqli_insert_id($conn);
}

// Helper: auth check
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function current_user() {
    if (!is_logged_in()) return null;
    return db_fetch_one("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']], 'i');
}

// Helper: flash messages
function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

// Helper: redirect
function redirect($url) {
    header("Location: $url");
    exit;
}

// Helper: sanitize output
function h($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
