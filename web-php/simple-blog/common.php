<?php
// 共通処理: DB接続・XSS対策・CSRF対策
session_start();

$mysqli = new mysqli("localhost", "root", "", "simple_blog");
$mysqli->set_charset("utf8mb4");

// HTML出力時のエスケープ (XSS対策)
function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// URLの id を整数として取得 (不正な値は 0)
function get_id($source) {
    return isset($source['id']) ? (int)$source['id'] : 0;
}

// CSRFトークンの発行と検証
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf() {
    if (!isset($_POST['csrf_token']) || !hash_equals(csrf_token(), $_POST['csrf_token'])) {
        http_response_code(400);
        exit('不正なリクエストです。');
    }
}
